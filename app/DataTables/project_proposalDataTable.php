<?php

namespace App\DataTables;
use App\Models\department_management;
use App\Models\project_proposal;
use App\Models\projects;
use App\Models\students;
use App\Models\supervisor;
use App\Models\dean;
use App\Models\head_department;
use App\Models\team;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Barryvdh\DomPDF\Facade as PDF;

class project_proposalDataTable extends DataTable
{
    public function dataTable($query)
    {
       
        $dataTable = new EloquentDataTable($query);
        $columns = array_column($this->getColumns(), 'data');

        return $dataTable

            ->editColumn('status', function ($table) {
                if ($table->status == "0") {
                    return "<span class='badge badge-warning'>قيد المراجعة</span>";
                } elseif ($table->status == "1") {
                    return "<span class='badge badge-success'>تم قبول المقترح</span>";
                } elseif ($table->status == "2") {
                    return "<span class='badge badge-danger'>رفض المقترح</span>";
                } elseif ($table->status == "3") {
                    return "<span class='badge badge-info'>قبول مع التعديل</span>";
                }

                return "--";
            })

            ->editColumn('team_leader_id', function ($table) {
                return optional($table->team_leader)->name ?? '--';
            })

            ->addColumn('department_name', function ($table) {
                if (!empty($table->team_leader) && !empty($table->team_leader->department_management_id)) {
                    $department = department_management::find($table->team_leader->department_management_id);
                    return $department->name ?? '--';
                }

                return '--';
            })

             ->editColumn('user_id', function ($table) {
                if ((int) $table->status !== 1) {
                    return '--';
                }

                $project = projects::with('supervisor')
                    ->where('team_leader_id', $table->team_leader_id)
                    ->latest('id')
                    ->first();

                return optional(optional($project)->supervisor)->name ?? '--';
            })

            ->editColumn('file', function ($table) {
                if (!empty($table->file)) {
                    $filePath = asset('files/' . $table->file);
                    return '<a href="' . $filePath . '" class="btn btn-primary btn-sm" download>تحميل</a>';
                }

                return "--";
            })

            ->editColumn('details', function ($table) {
                return $table->details ?? '--';
            })

            ->addColumn('action', function ($row) {
    return view('backend.project_proposals.datatables_actions', [
        'id' => $row->id,
        'team_leader_id' => $row->team_leader_id,
        'status' => $row->status,
    ])->render();
})
            ->rawColumns(array_merge($columns, ['action', 'status', 'file', 'details']))
            ->escapeColumns([]);
    }

 public function query(project_proposal $model)
{
    $user = auth()->user();

    $query = $model->newQuery()
        ->with(['supervisor', 'team_leader'])
        ->orderByDesc('id');

    if (!$user) {
        return $query->whereRaw('1 = 0');
    }

    // الأدمن: كل المقترحات
    if ($user->hasRole('admin')) {
        return $query;
    }

    // العميد: مقترحات طلاب كليته
    if ($user->hasRole('dean')) {
        $dean = dean::where('users_id', $user->id)->first();

        if (!$dean) {
            return $query->whereRaw('1 = 0');
        }

        $departmentIds = \App\Models\department_management::where('colleges_id', $dean->colleges_id)
            ->pluck('id');

        $leaderIds = students::whereIn('department_management_id', $departmentIds)
            ->where('team_leader', 1)
            ->pluck('id');

        return $query->whereIn('team_leader_id', $leaderIds);
    }

    // رئيس القسم: مقترحات طلاب قسمه
    // رئيس القسم: مقترحات طلاب قسمه

    if ($user->hasRole('admin')) {
        return $query;
    }

    if ($user->hasRole('head_department')) {
        $head = \App\Models\head_department::where('users_id', $user->id)->first();

        if (!$head) {
            return $query->whereRaw('1 = 0');
        }

        $departmentId = $head->department_management_id;

        if (!$departmentId || (int)$departmentId === 0) {
            $departmentId = \App\Models\department_management::where('head_department_id', $head->id)->value('id');
        }

        if (!$departmentId) {
            return $query->whereRaw('1 = 0');
        }

        $leaderIds = \App\Models\students::where('department_management_id', $departmentId)
            ->pluck('id');

        return $query->whereIn('team_leader_id', $leaderIds);
    

    return $query->whereRaw('1 = 0');
}
    // المشرف: المقترحات المسندة له فقط
    if ($user->hasRole('supervisor')) {
        $super = supervisor::where('users_id', $user->id)->first();

        if (!$super) {
            return $query->whereRaw('1 = 0');
        }

        $leaderIds = projects::where('supervisor_id', $super->id)
            ->pluck('team_leader_id');

        return $query->whereIn('team_leader_id', $leaderIds);  
      }

    // الطالب: مقترحات فريقه فقط
    if ($user->hasRole('students')) {
        $student = students::where('users_id', $user->id)->first();

        if (!$student) {
            return $query->whereRaw('1 = 0');
        }

        $team_leader_id = ((int) $student->team_leader === 1)
            ? $student->id
            : $student->team_leader_id;

        if (!$team_leader_id) {
            $team_leader_id = team::where('students_id', $student->id)->value('team_leader_id');
        }

        if (!$team_leader_id) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where('team_leader_id', $team_leader_id);
    }

    return $query->whereRaw('1 = 0');
}

 public function html()
{
    return $this->builder()
        ->setTableId('project-proposal-table')
        ->columns($this->getColumns())
        ->minifiedAjax()
        ->addAction([
            'width' => '120px',
            'printable' => false,
            'title' => 'الخيارات'
        ])
        ->parameters([
            'dom'        => 'Bfrtip',
            'stateSave'  => false,
            'processing' => true,
            'serverSide' => true,
            'responsive' => true,
            'autoWidth'  => false,
            'searching'  => false,
            'ordering'   => false,
            'language'   => json_decode(
                file_get_contents(base_path('resources/lang/' . app()->getLocale() . '/datatable.json')),
                true
            ),
            'buttons'    => [
                ['extend' => 'reload', 'className' => 'btn btn-default btn-sm no-corner'],
                ['extend' => 'reset', 'className' => 'btn btn-default btn-sm no-corner'],
                ['extend' => 'print', 'className' => 'btn btn-default btn-sm no-corner'],
                ['extend' => 'export', 'className' => 'btn btn-default btn-sm no-corner'],
            ],
        ]);
}

   protected function getColumns()
{
    return [
        'team_leader_id' => new Column([
            'title' => 'قائد الفريق',
            'data'  => 'team_leader_id',
            'name'  => 'team_leader_id'
        ]),

        'title' => new Column([
            'title' => 'المقترح',
            'data'  => 'title',
            'name'  => 'title'
        ]),

        'details' => new Column([
            'title' => 'التفاصيل',
            'data'  => 'details',
            'name'  => 'details'
        ]),

        'file' => new Column([
            'title'      => 'الملف',
            'data'       => 'file',
            'name'       => 'file',
            'searchable' => false,
            'orderable'  => false
        ]),

        'department_name' => new Column([
            'title'      => 'القسم',
            'data'       => 'department_name',
            'name'       => 'department_name',
            'searchable' => false,
            'orderable'  => false
        ]),

        'user_id' => new Column([
            'title' => 'المشرف',
            'data'  => 'user_id',
            'name'  => 'user_id'
        ]),

        'status' => new Column([
            'title' => 'الحالة',
            'data'  => 'status',
            'name'  => 'status'
        ]),
    ];
}

    protected function filename(): string
    {
        return 'project_proposals_datatable_' . time();
    }

    public function pdf()
    {
        $data = $this->getDataForPrint();
        $pdf = PDF::loadView($this->printPreview, compact('data'));
        return $pdf->download($this->filename() . '.pdf');
    }
}