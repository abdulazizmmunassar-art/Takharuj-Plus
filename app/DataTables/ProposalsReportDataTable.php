<?php

namespace App\DataTables;

use App\Models\project_proposal;
use App\Models\students;
use App\Models\supervisor;
use App\Models\dean;
use App\Models\head_department;
use App\Models\department_management;
use App\Models\team;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class ProposalsReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        return (new EloquentDataTable($query))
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
            ->addColumn('members', function ($table) {
    $leaderId = $table->team_leader_id;

    $members = \App\Models\students::where('id', $leaderId)
        ->orWhereIn('id', \App\Models\team::where('team_leader_id', $leaderId)->pluck('students_id'))
        ->pluck('name')
        ->unique()
        ->values()
        ->toArray();

    return !empty($members) ? implode('، ', $members) : '-';
})
               ->editColumn('team_leader_id', function ($table) {
                $name = optional($table->team_leader)->name ?? '--';
                $url = route('reports.proposals.show', $table->id);

                return '<a href="' . $url . '" class="font-weight-bold text-primary">' . e($name) . '</a>';
            })
                ->editColumn('details', function ($table) {
        $url = route('reports.proposals.show', $table->id);
        $text = \Illuminate\Support\Str::limit(strip_tags($table->details ?? '--'), 60);

        return '<a href="' . $url . '" class="text-dark">' . e($text) . '</a>';
    })
            ->editColumn('file', function ($table) {
                if (!empty($table->file)) {
                    $filePath = asset('files/' . $table->file);
                    return '<a href="' . $filePath . '" class="btn btn-primary btn-sm" download>تحميل</a>';
                }

                return '--';
            })
            ->editColumn('user_id', function ($table) {
            if ((int) $table->status !== 1) {
                return '--';
            }

            return optional($table->supervisor)->name ?? '--';
        })
            ->addColumn('department_name', function ($table) {
                if (!empty($table->team_leader) && !empty($table->team_leader->department_management_id)) {
                    $department = department_management::find($table->team_leader->department_management_id);
                    return $department->name ?? '--';
                }

                return '--';
            })
            ->rawColumns(['team_leader_id', 'members', 'status', 'details', 'file']);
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

        if ($user->hasRole('admin')) {
            return $query;
        }

        if ($user->hasRole('dean')) {
            $dean = dean::where('users_id', $user->id)->first();

            if (!$dean) {
                return $query->whereRaw('1 = 0');
            }

            $departmentIds = department_management::where('colleges_id', $dean->colleges_id)->pluck('id');

            $leaderIds = students::whereIn('department_management_id', $departmentIds)
                ->where('team_leader', 1)
                ->pluck('id');

            return $query->whereIn('team_leader_id', $leaderIds);
        }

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

        if ($user->hasRole('supervisor')) {
            $super = supervisor::where('users_id', $user->id)->first();

            if (!$super) {
                return $query->whereRaw('1 = 0');
            }

            return $query->where('user_id', $super->id);
        }

        if ($user->hasRole('students')) {
            $student = students::where('users_id', $user->id)->first();

            if (!$student) {
                return $query->whereRaw('1 = 0');
            }

            $teamLeaderId = ((int) $student->team_leader === 1)
                ? $student->id
                : $student->team_leader_id;

            if (!$teamLeaderId) {
                $teamLeaderId = team::where('students_id', $student->id)->value('team_leader_id');
            }

            if (!$teamLeaderId) {
                return $query->whereRaw('1 = 0');
            }

            return $query->where('team_leader_id', $teamLeaderId);
        }

        return $query->whereRaw('1 = 0');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('proposals-report-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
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
            'team_leader_id' => new Column([
                'title' => 'قائد الفريق',
                'data'  => 'team_leader_id',
                'name'  => 'team_leader_id'
            ]),
           'details' => new Column([
            'title' => 'عنوان / وصف المقترح',
            'data'  => 'details',
            'name'  => 'details',
            'orderable' => false,
            'searchable' => false
        ]),
            'members' => new Column([
            'title' => 'الأعضاء',
            'data'  => 'members',
            'name'  => 'members',
            'orderable' => false,
            'searchable' => false
             ]),
            'details' => new Column([
                'title'      => 'التفاصيل',
                'data'       => 'details',
                'name'       => 'details',
                'orderable'  => false,
                'searchable' => false
            ]),
            'file' => new Column([
                'title'      => 'الملف',
                'data'       => 'file',
                'name'       => 'file',
                'orderable'  => false,
                'searchable' => false
            ]),
            'department_name' => new Column([
                'title'      => 'القسم',
                'data'       => 'department_name',
                'name'       => 'department_name',
                'orderable'  => false,
                'searchable' => false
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
        return 'proposals_report_' . time();
    }
}