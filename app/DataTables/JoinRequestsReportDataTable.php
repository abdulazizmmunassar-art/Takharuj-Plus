<?php

namespace App\DataTables;

use App\Models\application_join;
use App\Models\students;
use App\Models\department_management;
use App\Models\colleges;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class JoinRequestsReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable
            ->addColumn('student_name', function ($row) {
                return optional(students::find($row->students_id))->name ?? '--';
            })
            ->addColumn('leader_name', function ($row) {
                return optional(students::find($row->team_leader_id))->name ?? '--';
            })
            ->addColumn('college_name', function ($row) {
                $student = students::find($row->students_id);
                if (!$student) return '--';

                $department = department_management::find($student->department_management_id);
                if (!$department) return '--';

                return optional(colleges::find($department->colleges_id))->name ?? '--';
            })
            ->addColumn('department_name', function ($row) {
                $student = students::find($row->students_id);
                if (!$student) return '--';

                return optional(department_management::find($student->department_management_id))->name ?? '--';
            })
            ->editColumn('status', function ($row) {
                if ((int) $row->status === 1) {
                    return "<span class='badge badge-success'>مقبول</span>";
                }

                if ((int) $row->status === 2) {
                    return "<span class='badge badge-danger'>مرفوض</span>";
                }

                return "<span class='badge badge-warning'>قيد الانتظار</span>";
            })
            ->editColumn('created_at', function ($row) {
                return optional($row->created_at)->format('Y-m-d') ?? '--';
            })
            ->rawColumns(['status']);
    }

    public function query(application_join $model)
    {
        $query = $model->newQuery();

        if ($this->request()->filled('student_id')) {
            $query->where('students_id', $this->request()->get('student_id'));
        }

        if ($this->request()->filled('leader_id')) {
            $query->where('team_leader_id', $this->request()->get('leader_id'));
        }

        if ($this->request()->get('status') !== null && $this->request()->get('status') !== '') {
            $query->where('status', $this->request()->get('status'));
        }

        if ($this->request()->filled('college_id') || $this->request()->filled('department_id')) {
            $requestIds = [];
            $rows = $model->newQuery()->get();

            foreach ($rows as $row) {
                $student = students::find($row->students_id);
                if (!$student) continue;

                $department = department_management::find($student->department_management_id);
                if (!$department) continue;

                if ($this->request()->filled('department_id') && (int) $department->id !== (int) $this->request()->get('department_id')) {
                    continue;
                }

                if ($this->request()->filled('college_id') && (int) $department->colleges_id !== (int) $this->request()->get('college_id')) {
                    continue;
                }

                $requestIds[] = $row->id;
            }

            if (empty($requestIds)) {
                $query->whereRaw('1 = 0');
            } else {
                $query->whereIn('id', $requestIds);
            }
        }

        return $query;
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('join-requests-report-table')
            ->columns($this->getColumns())
            ->minifiedAjax('', null, [
                'student_id'    => 'function() { return $("#student_id").val(); }',
                'leader_id'     => 'function() { return $("#leader_id").val(); }',
                'college_id'    => 'function() { return $("#college_id").val(); }',
                'department_id' => 'function() { return $("#department_id").val(); }',
                'status'        => 'function() { return $("#status").val(); }',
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
            'student_name' => new Column([
                'title' => 'اسم الطالب',
                'data' => 'student_name',
                'orderable' => false,
                'searchable' => false
            ]),
            'leader_name' => new Column([
                'title' => 'قائد الفريق',
                'data' => 'leader_name',
                'orderable' => false,
                'searchable' => false
            ]),
            'college_name' => new Column([
                'title' => 'الكلية',
                'data' => 'college_name',
                'orderable' => false,
                'searchable' => false
            ]),
            'department_name' => new Column([
                'title' => 'القسم',
                'data' => 'department_name',
                'orderable' => false,
                'searchable' => false
            ]),
            'status' => new Column([
                'title' => 'الحالة',
                'data' => 'status'
            ]),
            'created_at' => new Column([
                'title' => 'تاريخ الطلب',
                'data' => 'created_at'
            ]),
        ];
    }

    protected function filename(): string
    {
        return 'join_requests_report_' . time();
    }
}