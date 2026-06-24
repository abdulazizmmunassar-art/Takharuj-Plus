<?php

namespace App\DataTables;

use App\Models\project_discussion;
use App\Models\students;
use App\Models\supervisor;
use App\Models\projects;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Barryvdh\DomPDF\Facade as PDF;

class project_discussionDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);
        $columns = array_column($this->getColumns(), 'data');

        $dataTable = $dataTable
            ->addIndexColumn()

            ->addColumn('team_info', function ($table) {
                $leaderName = optional($table->team_leader)->name ?? '--';
                $members = optional($table->team_leader)->teamMembers ?? collect();

                $membersHtml = '';

                foreach ($members as $member) {
                    if ((int) $member->students_id === (int) $table->team_leader_id) {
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
                        <div class="dropdown-menu p-3" style="min-width: 320px; text-align:right;">
                            <div class="mb-2"><strong>قائد الفريق:</strong> ' . e($leaderName) . '</div>
                            <hr>
                            <div class="mb-2"><strong>الأعضاء:</strong></div>
                            <ul class="mb-0 pr-3">' . $membersHtml . '</ul>
                        </div>
                    </div>
                ';
            })

            ->editColumn('title', function ($table) {
                return '<a href="' . route('project_discussion.show', $table->id) . '">' . e($table->title) . '</a>';
            })

            ->editColumn('details', function ($table) {
                $text = html_entity_decode(strip_tags($table->details));
                $text = preg_replace('/\s+/', ' ', $text);
                return \Illuminate\Support\Str::limit(trim($text), 80);
            })

            ->addColumn('status_text', function ($table) {
                if ((int) $table->status === 1) {
                    return '<span class="badge badge-success">تم الاطلاع</span>';
                }

                if ((int) $table->status === 2) {
                    return '<span class="badge badge-danger">يحتاج إلى تعديل</span>';
                }

                return '<span class="badge badge-warning">قيد المراجعة</span>';
            })

            ->addColumn('project_status', function ($table) {
                $projectStatus = optional($table->project)->status;

                // fallback إذا العلاقة project لم تُحمّل أو لم تكن مرتبطة مباشرة
                if ($projectStatus === null) {
                    $projectStatus = optional(
                        projects::where('team_leader_id', $table->team_leader_id)->latest('id')->first()
                    )->status;
                }

                if ((int) $projectStatus === 1) {
                    return '<span class="badge badge-success">تم إنجاز المشروع</span>';
                }

                return '<span class="badge badge-warning">قيد العمل</span>';
            })

            ->editColumn('created_at', function ($table) {
                return $table->created_at
                    ? '<span data-order="' . $table->created_at->timestamp . '">' . $table->created_at->format('Y-m-d h:i A') . '</span>'
                    : '--';
            })

            ->editColumn('file', function ($table) {
                $lastFile = project_discussion::where('team_leader_id', $table->team_leader_id)
                    ->whereNotNull('file')
                    ->where('file', '!=', '')
                    ->orderByDesc('created_at')
                    ->first();

                if ($lastFile && !empty($lastFile->file)) {
                    $filePath = asset('files/' . $lastFile->file);
                    return '<a href="' . $filePath . '" class="btn btn-primary btn-sm" download>تحميل</a>';
                }

                return "--";
            })

            ->addColumn('action', 'backend.project_discussions.datatables_actions')
            ->rawColumns(array_merge($columns, [
                'action',
                'title',
                'file',
                'team_info',
                'status_text',
                'project_status',
                'created_at'
            ]))
            ->escapeColumns([]);

        return $dataTable;
    }

    public function query(project_discussion $model)
    {
        $baseQuery = $model->newQuery()
            ->with([
                'team_leader.teamMembers.students',
                'supervisor',
                'project'
            ])
            ->whereIn('id', function ($query) {
                $query->selectRaw('MAX(id)')
                    ->from('project_discussion')
                    ->groupBy('team_leader_id');
            });

        // المشرف
        if (auth()->user()->hasRole(['supervisor'])) {
            $super = supervisor::where('users_id', auth()->id())->first();

            if (!$super) {
                return $model->newQuery()->whereRaw('1 = 0');
            }

            return $baseQuery
                ->where('supervisor_id', $super->id)
                ->orderByDesc('id');
        }

        // الطالب
        if (auth()->user()->hasRole(['students'])) {
            $student = students::where('users_id', auth()->id())->first();

            if (!$student) {
                return $model->newQuery()->whereRaw('1 = 0');
            }

            $team_leader_id = ((int) $student->team_leader === 1)
                ? $student->id
                : $student->team_leader_id;

            if (!$team_leader_id) {
                $team_leader_id = \App\Models\team::where('students_id', $student->id)->value('team_leader_id');
            }

            if (!$team_leader_id) {
                return $model->newQuery()->whereRaw('1 = 0');
            }

            return $baseQuery
                ->where('team_leader_id', $team_leader_id)
                ->orderByDesc('id');
        }

        // العميد / رئيس القسم / الأدمن
        return $baseQuery->orderByDesc('id');
    }

    public function html()
    {
        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->addAction([
                'width' => '120px',
                'printable' => false,
                'title' => 'الخيارات'
            ])
            ->parameters(array_merge(
                config('datatables-buttons.parameters'),
                [
                    'Language' => json_decode(
                        file_get_contents(base_path('resources/lang/' . app()->getLocale() . '/datatable.json')),
                        true
                    ),
                    'order' => [[1, 'desc']]
                ]
            ));
    }

    protected function getColumns()
    {
        return [
            'DT_RowIndex' => new Column([
                'title' => 'م',
                'data' => 'DT_RowIndex',
                'searchable' => false,
                'orderable' => false,
                'width' => '40px'
            ]),

            'team_info' => new Column([
                'title' => 'الفريق',
                'data' => 'team_info',
                'searchable' => false,
                'orderable' => false
            ]),

            'title' => new Column([
                'title' => 'عنوان المناقشة',
                'data' => 'title'
            ]),

            'details' => new Column([
                'title' => 'التفاصيل',
                'data' => 'details',
                'orderable' => false
            ]),

            'status_text' => new Column([
                'title' => 'حالة المناقشة',
                'data' => 'status_text',
                'searchable' => false,
                'orderable' => false
            ]),

            'project_status' => new Column([
                'title' => 'حالة المشروع',
                'data' => 'project_status',
                'searchable' => false,
                'orderable' => false
            ]),

            'created_at' => new Column([
                'title' => 'تاريخ الإضافة',
                'data' => 'created_at'
            ]),

            'file' => new Column([
                'title' => 'الملف',
                'data' => 'file',
                'searchable' => false,
                'orderable' => false
            ]),
        ];
    }

    protected function filename(): string
    {
        return 'project_discussions_datatable_' . time();
    }

    public function pdf()
    {
        $data = $this->getDataForPrint();
        $pdf = PDF::loadView($this->printPreview, compact('data'));
        return $pdf->download($this->filename() . '.pdf');
    }
}