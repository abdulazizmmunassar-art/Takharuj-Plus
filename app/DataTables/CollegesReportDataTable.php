<?php

namespace App\DataTables;

use App\Models\colleges;
use App\Models\department_management;
use App\Models\students;
use App\Models\projects;
use App\Models\dean;
use App\Models\head_department;
use App\Models\supervisor;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Barryvdh\DomPDF\Facade as PDF;
use Carbon\Carbon;

class CollegesReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        return (new EloquentDataTable($query))
            ->addColumn('departments_count', function ($row) {
                return department_management::where('colleges_id', $row->id)->count();
            })

            ->addColumn('students_count', function ($row) {
                $deptIds = department_management::where('colleges_id', $row->id)->pluck('id');
                return students::whereIn('department_management_id', $deptIds)->count();
            })

            ->addColumn('projects_count', function ($row) {
                $deptIds = department_management::where('colleges_id', $row->id)->pluck('id');
                $leaderIds = students::whereIn('department_management_id', $deptIds)
                    ->where('team_leader', 1)
                    ->pluck('id');

                return projects::whereIn('team_leader_id', $leaderIds)->count();
            })

            ->editColumn('status', function ($row) {
                if ($row->status == 1) {
                    return "<span class='badge badge-success'>نشط</span>";
                }

                return "<span class='badge badge-danger'>غير نشط</span>";
            })

            ->editColumn('created_at', function ($row) {
                return $row->created_at
                    ? Carbon::parse($row->created_at)->format('Y-m-d H:i')
                    : '-';
            })

            ->rawColumns(['status']);
    }

    public function query(colleges $model)
    {
        $user = auth()->user();

        $query = $model->newQuery();

        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        // admin: كل الكليات
        if ($user->hasRole('admin')) {
            // بدون فلترة
        }

        // dean: كليته فقط
        elseif ($user->hasRole('dean')) {
            $dean = dean::where('users_id', $user->id)->first();

            if (!$dean) {
                return $query->whereRaw('1 = 0');
            }

            $query->where('id', $dean->colleges_id);
        }

        // head_department: كلية قسمه فقط
        elseif ($user->hasRole('head_department')) {
            $head = head_department::where('users_id', $user->id)->first();

            if (!$head) {
                return $query->whereRaw('1 = 0');
            }

            $department = department_management::find($head->department_management_id);

            if (!$department) {
                return $query->whereRaw('1 = 0');
            }

            $query->where('id', $department->colleges_id);
        }

        // supervisor: الكليات المرتبطة بمشاريعه فقط
        elseif ($user->hasRole('supervisor')) {
            $super = supervisor::where('users_id', $user->id)->first();

            if (!$super) {
                return $query->whereRaw('1 = 0');
            }

            $leaderIds = projects::where('supervisor_id', $super->id)->pluck('team_leader_id');

            $collegeIds = students::whereIn('id', $leaderIds)
                ->pluck('colleges_id')
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            if (empty($collegeIds)) {
                return $query->whereRaw('1 = 0');
            }

            $query->whereIn('id', $collegeIds);
        }

        // student: كليته فقط
        elseif ($user->hasRole('students')) {
            $student = students::where('users_id', $user->id)->first();

            if (!$student || !$student->colleges_id) {
                return $query->whereRaw('1 = 0');
            }

            $query->where('id', $student->colleges_id);
        }

        if ($this->request()->filled('college_name')) {
            $query->where('name', 'like', '%' . $this->request()->get('college_name') . '%');
        }

        if ($this->request()->get('status') !== null && $this->request()->get('status') !== '') {
            $query->where('status', $this->request()->get('status'));
        }

        return $query;
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('colleges-report-table')
            ->columns($this->getColumns())
            ->minifiedAjax('', null, [
                'college_name' => 'function() { return $("#college_name").val(); }',
                'status' => 'function() { return $("#status").val(); }',
            ])
            ->parameters(array_merge(
                config('datatables-buttons.parameters'),
                [
                    'language' => json_decode(
                        file_get_contents(base_path('resources/lang/' . app()->getLocale() . '/datatable.json')),
                        true
                    ),
                    'searching' => false,
                    'order' => [[0, 'desc']],
                ]
            ));
    }

    protected function getColumns()
    {
        return [
            'name' => new Column([
                'title' => 'اسم الكلية',
                'data' => 'name'
            ]),

            'departments_count' => new Column([
                'title' => 'عدد الأقسام',
                'data' => 'departments_count',
                'searchable' => false
            ]),

            'students_count' => new Column([
                'title' => 'عدد الطلاب',
                'data' => 'students_count',
                'searchable' => false
            ]),

            'projects_count' => new Column([
                'title' => 'عدد المشاريع',
                'data' => 'projects_count',
                'searchable' => false
            ]),

            'status' => new Column([
                'title' => 'الحالة',
                'data' => 'status'
            ]),

            'created_at' => new Column([
                'title' => 'تاريخ الإضافة',
                'data' => 'created_at'
            ]),
        ];
    }

    protected function filename(): string
    {
        return 'colleges_report_' . time();
    }

    public function pdf()
    {
        $data = $this->getDataForPrint();
        $pdf = PDF::loadView($this->printPreview, compact('data'));
        return $pdf->download($this->filename() . '.pdf');
    }
}