<?php

namespace App\DataTables;

use App\Models\projects;
use App\Models\students;
use App\Models\department_management;
use App\Models\colleges;
use App\Models\supervisor;
use App\Models\project_task;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class ProjectFollowupReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable
            ->addColumn('team_leader_name', function ($row) {
                return optional(students::find($row->team_leader_id))->name ?? '--';
            })
            ->addColumn('college_name', function ($row) {
                $student = students::find($row->team_leader_id);
                if (!$student) return '--';

                $department = department_management::find($student->department_management_id);
                if (!$department) return '--';

                return optional(colleges::find($department->colleges_id))->name ?? '--';
            })
            ->addColumn('department_name', function ($row) {
                $student = students::find($row->team_leader_id);
                if (!$student) return '--';

                return optional(department_management::find($student->department_management_id))->name ?? '--';
            })
            ->addColumn('supervisor_name', function ($row) {
                return optional(supervisor::find($row->supervisor_id))->name ?? '--';
            })
            ->addColumn('tasks_count', function ($row) {
                return project_task::where('project_id', $row->id)->count();
            })
            ->addColumn('completed_tasks', function ($row) {
                return project_task::where('project_id', $row->id)
                    ->where('status', 1)
                    ->count();
            })
            ->addColumn('messages_count', function ($row) {
                if (\Schema::hasTable('project_massages')) {
                    return DB::table('project_massages')->where('project_id', $row->id)->count();
                }

                return 0;
            })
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
        $query = $model->newQuery();

        if ($this->request()->filled('title')) {
            $query->where('title', 'like', '%' . $this->request()->get('title') . '%');
        }

        if ($this->request()->filled('supervisor_id')) {
            $query->where('supervisor_id', $this->request()->get('supervisor_id'));
        }

        if ($this->request()->get('status') !== null && $this->request()->get('status') !== '') {
            $query->where('status', $this->request()->get('status'));
        }

        if ($this->request()->filled('college_id') || $this->request()->filled('department_id')) {
            $projectIds = [];
            $projects = $model->newQuery()->get();

            foreach ($projects as $project) {
                $student = students::find($project->team_leader_id);
                if (!$student) continue;

                $department = department_management::find($student->department_management_id);
                if (!$department) continue;

                if ($this->request()->filled('department_id') && (int) $department->id !== (int) $this->request()->get('department_id')) {
                    continue;
                }

                if ($this->request()->filled('college_id') && (int) $department->colleges_id !== (int) $this->request()->get('college_id')) {
                    continue;
                }

                $projectIds[] = $project->id;
            }

            if (empty($projectIds)) {
                $query->whereRaw('1 = 0');
            } else {
                $query->whereIn('id', $projectIds);
            }
        }

        return $query;
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('project-followup-report-table')
            ->columns($this->getColumns())
            ->minifiedAjax('', null, [
                'title'         => 'function() { return $("#title").val(); }',
                'college_id'    => 'function() { return $("#college_id").val(); }',
                'department_id' => 'function() { return $("#department_id").val(); }',
                'supervisor_id' => 'function() { return $("#supervisor_id").val(); }',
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
            'supervisor_name' => new Column([
                'title' => 'المشرف',
                'data' => 'supervisor_name',
                'orderable' => false,
                'searchable' => false
            ]),
            'messages_count' => new Column([
                'title' => 'عدد الرسائل',
                'data' => 'messages_count',
                'orderable' => false,
                'searchable' => false
            ]),
            'tasks_count' => new Column([
                'title' => 'عدد المهام',
                'data' => 'tasks_count',
                'orderable' => false,
                'searchable' => false
            ]),
            'completed_tasks' => new Column([
                'title' => 'المهام المكتملة',
                'data' => 'completed_tasks',
                'orderable' => false,
                'searchable' => false
            ]),
            'status' => new Column([
                'title' => 'الحالة',
                'data' => 'status'
            ]),
        ];
    }

    protected function filename(): string
    {
        return 'project_followup_report_' . time();
    }
}