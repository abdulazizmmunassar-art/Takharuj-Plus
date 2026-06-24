<?php

namespace App\DataTables;

use App\Models\projects;
use App\Models\students;
use App\Models\supervisor;
use App\Models\dean;
use App\Models\head_department;
use App\Models\department_management;
use App\Models\team;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class ProjectsReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable
            ->editColumn('status', function ($row) {
                if ((int) $row->status === 1) {
                    return "<span class='badge badge-success'>نشط</span>";
                }

                if ((int) $row->status === 2) {
                    return "<span class='badge badge-warning'>مكتمل</span>";
                }

                return "<span class='badge badge-primary'>قيد التنفيذ</span>";
            })
            ->rawColumns(['status']);
    }

    public function query(projects $model)
    {
        $user = auth()->user();

        $query = $model->newQuery()
            ->leftJoin('students', 'students.id', '=', 'projects.team_leader_id')
            ->leftJoin('department_management', 'department_management.id', '=', 'students.department_management_id')
            ->leftJoin('colleges', 'colleges.id', '=', 'department_management.colleges_id')
            ->leftJoin('supervisor', 'supervisor.id', '=', 'projects.supervisor_id')
            ->select([
                'projects.id',
                'projects.title',
                'projects.status',
                'students.name as team_leader_name',
                'department_management.name as department_name',
                'colleges.name as college_name',
                'supervisor.name as supervisor_name',
            ]);

        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        // admin: كل المشاريع
        if ($user->hasRole('admin')) {
            // بدون فلترة
        }

        // dean: مشاريع كليته فقط
        elseif ($user->hasRole('dean')) {
            $dean = dean::where('users_id', $user->id)->first();

            if (!$dean) {
                return $query->whereRaw('1 = 0');
            }

            $departmentIds = department_management::where('colleges_id', $dean->colleges_id)->pluck('id');

            $leaderIds = students::whereIn('department_management_id', $departmentIds)
                ->where('team_leader', 1)
                ->pluck('id');

            if ($leaderIds->isEmpty()) {
                return $query->whereRaw('1 = 0');
            }

            $query->whereIn('projects.team_leader_id', $leaderIds);
        }

        // head_department: مشاريع القسم فقط
        elseif ($user->hasRole('head_department')) {
            $head = head_department::where('users_id', $user->id)->first();

            if (!$head) {
                return $query->whereRaw('1 = 0');
            }

            $leaderIds = students::where('department_management_id', $head->department_management_id)
                ->where('team_leader', 1)
                ->pluck('id');

            if ($leaderIds->isEmpty()) {
                return $query->whereRaw('1 = 0');
            }

            $query->whereIn('projects.team_leader_id', $leaderIds);
        }

        // supervisor: مشاريعه فقط
        elseif ($user->hasRole('supervisor')) {
            $super = supervisor::where('users_id', $user->id)->first();

            if (!$super) {
                return $query->whereRaw('1 = 0');
            }

            $query->where('projects.supervisor_id', $super->id);
        }

        // students: مشروع فريقه فقط
        elseif ($user->hasRole('students')) {
            $student = students::where('users_id', $user->id)->first();

            if (!$student) {
                return $query->whereRaw('1 = 0');
            }

            $leaderId = ((int) $student->team_leader === 1)
                ? $student->id
                : $student->team_leader_id;

            if (!$leaderId) {
                $leaderId = team::where('students_id', $student->id)->value('team_leader_id');
            }

            if (!$leaderId) {
                return $query->whereRaw('1 = 0');
            }

            $query->where('projects.team_leader_id', $leaderId);
        }

        // فلاتر الصفحة
        if ($this->request()->filled('college_id')) {
            $query->where('colleges.id', $this->request()->get('college_id'));
        }

        if ($this->request()->filled('department_id')) {
            $query->where('department_management.id', $this->request()->get('department_id'));
        }

        if ($this->request()->filled('supervisor_id')) {
            $query->where('supervisor.id', $this->request()->get('supervisor_id'));
        }

        if ($this->request()->filled('project_title')) {
            $query->where('projects.title', 'like', '%' . $this->request()->get('project_title') . '%');
        }

        if ($this->request()->get('status') !== null && $this->request()->get('status') !== '') {
            $query->where('projects.status', $this->request()->get('status'));
        }

        return $query->groupBy(
            'projects.id',
            'projects.title',
            'projects.status',
            'students.name',
            'department_management.name',
            'colleges.name',
            'supervisor.name'
        );
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('projects-report-table')
            ->columns($this->getColumns())
            ->minifiedAjax('', null, [
                'college_id'    => 'function() { return $("#college_id").val(); }',
                'department_id' => 'function() { return $("#department_id").val(); }',
                'supervisor_id' => 'function() { return $("#supervisor_id").val(); }',
                'project_title' => 'function() { return $("#project_title").val(); }',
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
            'title' => new Column([
                'title' => 'عنوان المشروع',
                'data' => 'title'
            ]),
            'team_leader_name' => new Column([
                'title' => 'قائد الفريق',
                'data' => 'team_leader_name',
                'defaultContent' => '--'
            ]),
            'college_name' => new Column([
                'title' => 'الكلية',
                'data' => 'college_name',
                'defaultContent' => '--'
            ]),
            'department_name' => new Column([
                'title' => 'القسم',
                'data' => 'department_name',
                'defaultContent' => '--'
            ]),
            'supervisor_name' => new Column([
                'title' => 'المشرف',
                'data' => 'supervisor_name',
                'defaultContent' => '--'
            ]),
            'status' => new Column([
                'title' => 'الحالة',
                'data' => 'status'
            ]),
        ];
    }

    protected function filename(): string
    {
        return 'projects_report_' . time();
    }
}