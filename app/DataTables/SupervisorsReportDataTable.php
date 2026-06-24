<?php

namespace App\DataTables;

use App\Models\supervisor;
use App\Models\dean;
use App\Models\head_department;
use App\Models\department_management;
use App\Models\students;
use App\Models\projects;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class SupervisorsReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        return (new EloquentDataTable($query))
            ->editColumn('name', function ($row) {
                return $row->User->name ?? $row->name ?? '-';
            })
            ->editColumn('colleges_id', function ($row) {
                return $row->colleges->name ?? '-';
            })
            ->addColumn('projects_count', function ($row) {
                return projects::where('supervisor_id', $row->id)->count();
            })
            ->editColumn('details', function ($row) {
                return $row->details ? Str::limit($row->details, 20) : '-';
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at
                    ? Carbon::parse($row->created_at)->format('Y-m-d h:i A')
                    : '-';
            });
    }

    public function query(supervisor $model)
    {
        $user = auth()->user();

        $query = $model->newQuery()->with(['User', 'colleges']);

        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        // admin: كل المشرفين
        if ($user->hasRole('admin')) {
            // بدون فلترة
        }

        // dean: مشرفو كليته فقط
        elseif ($user->hasRole('dean')) {
            $dean = dean::where('users_id', $user->id)->first();

            if (!$dean) {
                return $query->whereRaw('1 = 0');
            }

            $query->where('colleges_id', $dean->colleges_id);
        }

        // head_department: المشرفون المرتبطون بقسمه فقط
        elseif ($user->hasRole('head_department')) {
            $head = head_department::where('users_id', $user->id)->first();

            if (!$head) {
                return $query->whereRaw('1 = 0');
            }

            $supervisorIds = department_management::where('id', $head->department_management_id)
                ->pluck('supervisor_id')
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            if (empty($supervisorIds)) {
                return $query->whereRaw('1 = 0');
            }

            $query->whereIn('id', $supervisorIds);
        }

        // supervisor: نفسه فقط
        elseif ($user->hasRole('supervisor')) {
            $super = supervisor::where('users_id', $user->id)->first();

            if (!$super) {
                return $query->whereRaw('1 = 0');
            }

            $query->where('id', $super->id);
        }

        // student: المشرف المرتبط بمشروعه أو بقسمه
        elseif ($user->hasRole('students')) {
            $student = students::where('users_id', $user->id)->first();

            if (!$student) {
                return $query->whereRaw('1 = 0');
            }

            $leaderId = ((int) $student->team_leader === 1)
                ? $student->id
                : ($student->team_leader_id ?: \App\Models\team::where('students_id', $student->id)->value('team_leader_id'));

            $projectSupervisorId = null;
            if ($leaderId) {
                $projectSupervisorId = projects::where('team_leader_id', $leaderId)->value('supervisor_id');
            }

            if ($projectSupervisorId) {
                $query->where('id', $projectSupervisorId);
            } else {
                $departmentSupervisorId = department_management::where('id', $student->department_management_id)->value('supervisor_id');

                if (!$departmentSupervisorId) {
                    return $query->whereRaw('1 = 0');
                }

                $query->where('id', $departmentSupervisorId);
            }
        }

        // فلاتر الصفحة
        if ($this->request()->filled('supervisor_name')) {
            $query->whereHas('User', function ($q) {
                $q->where('name', 'like', '%' . $this->request()->get('supervisor_name') . '%');
            });
        }

        if ($this->request()->filled('college_id')) {
            $query->where('colleges_id', $this->request()->get('college_id'));
        }

        return $query;
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('supervisors-report-table')
            ->columns($this->getColumns())
            ->minifiedAjax('', null, [
                'supervisor_name' => 'function() { return $("#supervisor_name").val(); }',
                'college_id' => 'function() { return $("#college_id").val(); }',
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
            'id' => new Column([
                'title' => '#',
                'data' => 'id'
            ]),
            'name' => new Column([
                'title' => 'اسم المشرف',
                'data' => 'name'
            ]),
            'colleges_id' => new Column([
                'title' => 'الكلية',
                'data' => 'colleges_id'
            ]),
            'job_number' => new Column([
                'title' => 'الرقم الوظيفي',
                'data' => 'job_number'
            ]),
            'projects_count' => new Column([
                'title' => 'عدد المشاريع',
                'data' => 'projects_count',
                'searchable' => false
            ]),
            'details' => new Column([
                'title' => 'التفاصيل',
                'data' => 'details'
            ]),
            'created_at' => new Column([
                'title' => 'تاريخ الإضافة',
                'data' => 'created_at'
            ]),
        ];
    }

    protected function filename(): string
    {
        return 'supervisors_report_' . time();
    }
}