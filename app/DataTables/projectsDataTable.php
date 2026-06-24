<?php

namespace App\DataTables;

use App\Models\projects;
use App\Models\students;
use App\Models\supervisor;
use App\Models\dean;
use App\Models\team;
use App\Models\head_department;
use App\Models\department_management;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Barryvdh\DomPDF\Facade as PDF;

class projectsDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query
     * @return \Illuminate\Http\JsonResponse|\Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {
        return (new EloquentDataTable($query))
            ->addColumn('team_info', function ($project) {
                $leaderName = optional($project->team_leader)->name ?? '--';
                $members = optional($project->team_leader)->teamMembers ?? collect();

                $membersHtml = '';

                foreach ($members as $member) {
                    // إخفاء القائد من قائمة الأعضاء
                    if ((int) $member->students_id === (int) $project->team_leader_id) {
                        continue;
                    }

                    $memberName = optional($member->students)->name;

                    if ($memberName) {
                        $membersHtml .= '<li>' . e($memberName) . '</li>';
                    }
                }

                if (empty($membersHtml)) {
                    $membersHtml = '<li>لا يوجد أعضاء</li>';
                }

                return '
                    <div class="dropdown text-center">
                        <button class="btn btn-sm btn-outline-info dropdown-toggle" type="button" data-toggle="dropdown">
                            عرض الفريق
                        </button>
                        <div class="dropdown-menu p-3" style="min-width:270px; text-align:right;">
                            <div class="mb-2"><strong>قائد الفريق:</strong> ' . e($leaderName) . '</div>
                            <hr>
                            <div><strong>الأعضاء:</strong></div>
                            <ul class="mb-0 pr-3">' . $membersHtml . '</ul>
                        </div>
                    </div>
                ';
            })
            ->editColumn('supervisor_id', function ($project) {
                return optional($project->supervisor)->name ?? '--';
            })
            ->editColumn('details', function ($project) {
                $text = html_entity_decode(strip_tags($project->details));
                $text = preg_replace('/\s+/', ' ', $text);
                return \Illuminate\Support\Str::limit(trim($text), 80);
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
            ->editColumn('file', function ($project) {
                $lastDiscussionFile = \App\Models\project_discussion::where('team_leader_id', $project->team_leader_id)
                    ->whereNotNull('file')
                    ->where('file', '!=', '')
                    ->orderByDesc('created_at')
                    ->first();

                if ($lastDiscussionFile && !empty($lastDiscussionFile->file)) {
                    return '<a href="' . asset('files/' . $lastDiscussionFile->file) . '" class="btn btn-sm btn-primary" download>تحميل</a>';
                }

                if (!empty($project->file)) {
                    return '<a href="' . asset('files/' . $project->file) . '" class="btn btn-sm btn-primary" download>تحميل</a>';
                }

                return '<span class="text-muted">لا يوجد ملف</span>';
            })
            ->addColumn('action', 'backend.projects.datatables_actions')
            ->rawColumns(['team_info', 'status', 'file', 'action']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\projects $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(\App\Models\projects $model)
    {
        $user = auth()->user();

        $query = $model->newQuery()->with([
            'supervisor',
            'team_leader.teamMembers.students',
        ]);

        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        // الأدمن: كل المشاريع
        if ($user->hasRole('admin')) {
            return $query;
        }

        // العميد: مشاريع طلاب كليته عبر الأقسام التابعة للكلية
        if ($user->hasRole('dean')) {
            $dean = dean::where('users_id', $user->id)->first();

            if (!$dean) {
                return $query->whereRaw('1 = 0');
            }

            $departmentIds = department_management::where('colleges_id', $dean->colleges_id)
                ->pluck('id');

            $leaderIds = students::whereIn('department_management_id', $departmentIds)
                ->where('team_leader', 1)
                ->pluck('id');

            return $query->whereIn('team_leader_id', $leaderIds);
        }

        // رئيس القسم: مشاريع طلاب قسمه
        if ($user->hasRole('head_department')) {
            $head = head_department::where('users_id', $user->id)->first();

            if (!$head) {
                return $query->whereRaw('1 = 0');
            }

            $leaderIds = students::where('department_management_id', $head->department_management_id)
                ->where('team_leader', 1)
                ->pluck('id');

            return $query->whereIn('team_leader_id', $leaderIds);
        }

        // المشرف: مشاريعه فقط
        if ($user->hasRole('supervisor')) {
            $super = supervisor::where('users_id', $user->id)->first();

            if (!$super) {
                return $query->whereRaw('1 = 0');
            }

            return $query->where('supervisor_id', $super->id);
        }

        // الطالب: مشروع فريقه فقط
        if ($user->hasRole('students')) {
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

            return $query->where('team_leader_id', $leaderId);
        }

        return $query->whereRaw('1 = 0');
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
            ->setTableId('projects-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->addAction([
                'width' => '120px',
                'title' => trans('crud.action'),
                'printable' => false,
                'exportable' => false,
                'orderable' => false,
                'searchable' => false,
            ])
            ->parameters([
                'dom'        => 'Bfrtip',
                'stateSave'  => false,
                'order'      => [[1, 'asc']],
                'responsive' => true,
                'autoWidth'  => false,
                'language'   => json_decode(
                    file_get_contents(resource_path('lang/' . app()->getLocale() . '/datatable.json')),
                    true
                ),
                'buttons'    => [
                    ['extend' => 'create', 'className' => 'btn btn-default btn-sm no-corner'],
                    ['extend' => 'export', 'className' => 'btn btn-default btn-sm no-corner'],
                    ['extend' => 'print', 'className' => 'btn btn-default btn-sm no-corner'],
                    ['extend' => 'reset', 'className' => 'btn btn-default btn-sm no-corner'],
                    ['extend' => 'reload', 'className' => 'btn btn-default btn-sm no-corner'],
                ],
            ]);
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            new Column([
                'title'      => 'الفريق',
                'data'       => 'team_info',
                'name'       => 'team_leader_id',
                'orderable'  => false,
                'searchable' => false,
            ]),
            new Column([
                'title' => trans('lang.projects_title'),
                'data'  => 'title',
                'name'  => 'title',
            ]),
            new Column([
                'title' => trans('lang.projects_details'),
                'data'  => 'details',
                'name'  => 'details',
            ]),
            new Column([
                'title'      => trans('lang.projects_file'),
                'data'       => 'file',
                'name'       => 'file',
                'orderable'  => false,
                'searchable' => false,
            ]),
            new Column([
                'title' => trans('lang.projects_supervisor_id'),
                'data'  => 'supervisor_id',
                'name'  => 'supervisor_id',
            ]),
            new Column([
                'title' => trans('lang.projects_status'),
                'data'  => 'status',
                'name'  => 'status',
            ]),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename(): string
    {
        return 'projectsdatatable_' . time();
    }

    /**
     * Export PDF
     *
     * @return mixed
     */
    public function pdf()
    {
        $data = $this->getDataForPrint();
        $pdf = PDF::loadView($this->printPreview, compact('data'));

        return $pdf->download($this->filename() . '.pdf');
    }
}