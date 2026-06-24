<?php

namespace App\DataTables;

use App\Models\projects;
use App\Models\students;
use App\Models\supervisor;
use App\Models\dean;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class project_chat_listDataTable extends DataTable
{
    public function dataTable($query)
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            ->editColumn('team_leader_id', function ($project) {
                return optional($project->team_leader)->name ?? '--';
            })

            ->editColumn('supervisor_id', function ($project) {
                return optional($project->supervisor)->name ?? '--';
            })

            ->editColumn('details', function ($project) {
                return \Illuminate\Support\Str::limit(strip_tags($project->details), 80);
            })

            ->editColumn('status', function ($project) {
                if ((int) $project->status === 0) {
                    return '<span class="badge badge-warning">قيد العمل</span>';
                }

                if ((int) $project->status === 1) {
                    return '<span class="badge badge-success">تم إنجاز المشروع</span>';
                }

                return '<span class="badge badge-secondary">غير محدد</span>';
            })

            ->addColumn('chat', function ($project) {
                return '<a href="' . route('projects.chat', $project->id) . '" class="btn btn-sm btn-primary">فتح الشات</a>';
            })

            ->rawColumns(['status', 'chat']);
    }

    public function query(projects $model)
    {
        $query = $model->newQuery()->with(['team_leader', 'supervisor']);
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return $query->select('projects.*');
        }

        if ($user->hasRole('dean')) {
            $dean = dean::where('users_id', $user->id)->first();

            if ($dean) {
                return $query->whereHas('team_leader', function ($q) use ($dean) {
                    $q->where('colleges_id', $dean->colleges_id);
                })->select('projects.*');
            }

            return $query->whereRaw('1=0');
        }

        if ($user->hasRole('supervisor')) {
            $super = supervisor::where('users_id', $user->id)->first();

            if ($super) {
                return $query->where('supervisor_id', $super->id)->select('projects.*');
            }

            return $query->whereRaw('1=0');
        }

        if ($user->hasRole('students')) {
            $student = students::where('users_id', $user->id)->first();

            if (!$student) {
                return $query->whereRaw('1=0');
            }

            $teamLeaderId = ((int) $student->team_leader === 1)
                ? $student->id
                : $student->team_leader_id;

            return $query->where('team_leader_id', $teamLeaderId)->select('projects.*');
        }

        return $query->whereRaw('1=0');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('project-chat-list-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->parameters([
                'dom'       => 'Bfrtip',
                'stateSave' => false,
                'order'     => [[1, 'desc']],
                'responsive'=> true,
                'autoWidth' => false,
                'language'  => json_decode(
                    file_get_contents(resource_path('lang/' . app()->getLocale() . '/datatable.json')),
                    true
                ),
                'buttons'   => [
                    ['extend' => 'export', 'className' => 'btn btn-default btn-sm no-corner'],
                    ['extend' => 'print', 'className' => 'btn btn-default btn-sm no-corner'],
                    ['extend' => 'reset', 'className' => 'btn btn-default btn-sm no-corner'],
                    ['extend' => 'reload', 'className' => 'btn btn-default btn-sm no-corner'],
                ],
            ]);
    }

    protected function getColumns()
    {
        return [
            Column::computed('DT_RowIndex')
                ->title('م')
                ->searchable(false)
                ->orderable(false)
                ->width(40),

            new Column([
                'title' => 'قائد الفريق',
                'data' => 'team_leader_id',
                'name' => 'team_leader_id',
            ]),

            new Column([
                'title' => 'اسم المشروع',
                'data' => 'title',
                'name' => 'title',
            ]),

            new Column([
                'title' => 'التفاصيل',
                'data' => 'details',
                'name' => 'details',
                'orderable' => false,
            ]),

            new Column([
                'title' => 'المشرف',
                'data' => 'supervisor_id',
                'name' => 'supervisor_id',
            ]),

            new Column([
                'title' => 'الحالة',
                'data' => 'status',
                'name' => 'status',
                'searchable' => true,
            ]),

            Column::computed('chat')
                ->title('المناقشة')
                ->searchable(false)
                ->orderable(false)
                ->width(120),
        ];
    }

    protected function filename(): string
    {
        return 'project_chat_list_' . time();
    }
}