<?php

namespace App\DataTables;

use App\Models\department_management;
use App\Models\dean;
use App\Models\head_department;
use App\Models\students;
use App\Models\projects;
use App\Models\supervisor;
use App\Models\team;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Carbon\Carbon;

class DepartmentsReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        return (new EloquentDataTable($query))
            ->addColumn('college', function ($row) {
                return optional(\App\Models\colleges::find($row->colleges_id))->name ?? '-';
            })
            ->addColumn('students_count', function ($row) {
                return students::where('department_management_id', $row->id)->count();
            })
            ->addColumn('projects_count', function ($row) {
                $studentIds = students::where('department_management_id', $row->id)
                    ->where('team_leader', 1)
                    ->pluck('id');

                return projects::whereIn('team_leader_id', $studentIds)->count();
            })
            ->editColumn('created_at', function ($row) {
                return Carbon::parse($row->created_at)->diffForHumans();
            });
    }

    public function query(department_management $model)
    {
        $user = auth()->user();

        $query = $model->newQuery();

        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        // admin: كل الأقسام
        if ($user->hasRole('admin')) {
            // بدون فلترة
        }

        // dean: أقسام كليته فقط
        elseif ($user->hasRole('dean')) {
            $dean = dean::where('users_id', $user->id)->first();

            if (!$dean) {
                return $query->whereRaw('1 = 0');
            }

            $query->where('colleges_id', $dean->colleges_id);
        }

        // head_department: قسمه فقط
        elseif ($user->hasRole('head_department')) {
            $head = head_department::where('users_id', $user->id)->first();

            if (!$head) {
                return $query->whereRaw('1 = 0');
            }

            $query->where('id', $head->department_management_id);
        }

        // supervisor: الأقسام المرتبطة بمشاريعه فقط
        elseif ($user->hasRole('supervisor')) {
            $super = supervisor::where('users_id', $user->id)->first();

            if (!$super) {
                return $query->whereRaw('1 = 0');
            }

            $leaderIds = projects::where('supervisor_id', $super->id)->pluck('team_leader_id');

            $departmentIds = students::whereIn('id', $leaderIds)
                ->pluck('department_management_id')
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            if (empty($departmentIds)) {
                return $query->whereRaw('1 = 0');
            }

            $query->whereIn('id', $departmentIds);
        }

        // student: قسمه فقط
        elseif ($user->hasRole('students')) {
            $student = students::where('users_id', $user->id)->first();

            if (!$student) {
                return $query->whereRaw('1 = 0');
            }

            $query->where('id', $student->department_management_id);
        }

        // فلتر الكلية
        if ($this->request()->filled('college_id')) {
            $query->where('colleges_id', $this->request()->get('college_id'));
        }

        // فلتر اسم القسم
        if ($this->request()->filled('department_name')) {
            $query->where('name', 'like', '%' . $this->request()->get('department_name') . '%');
        }

        return $query;
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('departments-report-table')
            ->columns($this->getColumns())
            ->minifiedAjax('', null, [
                'college_id' => 'function() { return $("#college_id").val(); }',
                'department_name' => 'function() { return $("#department_name").val(); }',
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
                'title' => 'اسم القسم',
                'data' => 'name'
            ]),

            'college' => new Column([
                'title' => 'الكلية',
                'data' => 'college',
                'orderable' => false,
                'searchable' => false
            ]),

            'students_count' => new Column([
                'title' => 'عدد الطلاب',
                'data' => 'students_count',
                'orderable' => false,
                'searchable' => false
            ]),

            'projects_count' => new Column([
                'title' => 'عدد المشاريع',
                'data' => 'projects_count',
                'orderable' => false,
                'searchable' => false
            ]),

            'created_at' => new Column([
                'title' => 'تاريخ الإضافة',
                'data' => 'created_at'
            ]),
        ];
    }

    protected function filename(): string
    {
        return 'departments_report_' . time();
    }
}