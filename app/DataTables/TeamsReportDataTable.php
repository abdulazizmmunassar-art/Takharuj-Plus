<?php

namespace App\DataTables;

use App\Models\team;
use App\Models\students;
use App\Models\dean;
use App\Models\head_department;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class TeamsReportDataTable extends DataTable
{
    public function dataTable($query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('members_count', function ($row) {
                return (int) $row->members_count;
            });
    }

    public function query(team $model)
    {
        $user = auth()->user();

        $query = $model->newQuery()
            ->leftJoin('students as leader', 'leader.id', '=', 'team.team_leader_id')
            ->leftJoin('department_management', 'department_management.id', '=', 'leader.department_management_id')
            ->leftJoin('colleges', 'colleges.id', '=', 'department_management.colleges_id')
            ->select([
                'team.team_leader_id',
                'leader.name as leader_name',
                'department_management.name as department_name',
                'colleges.name as college_name',
                DB::raw('(SELECT COUNT(*) FROM team t2 WHERE t2.team_leader_id = team.team_leader_id) as members_count'),
            ])
            ->whereColumn('team.students_id', 'team.team_leader_id');

        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        // admin: كل الفرق
        if ($user->hasRole('admin')) {
            // بدون فلترة
        }

        // dean: فرق كليته فقط
        elseif ($user->hasRole('dean')) {
            $dean = dean::where('users_id', $user->id)->first();

            if (!$dean) {
                return $query->whereRaw('1 = 0');
            }

            $departmentIds = \App\Models\department_management::where('colleges_id', $dean->colleges_id)->pluck('id');

            $query->whereIn('leader.department_management_id', $departmentIds);
        }

        // head_department: فرق قسمه فقط
        elseif ($user->hasRole('head_department')) {
            $head = head_department::where('users_id', $user->id)->first();

            if (!$head) {
                return $query->whereRaw('1 = 0');
            }

            $query->where('leader.department_management_id', $head->department_management_id);
        }

        // supervisor: الفرق المرتبطة بمشاريعه فقط
        elseif ($user->hasRole('supervisor')) {
            $super = \App\Models\supervisor::where('users_id', $user->id)->first();

            if (!$super) {
                return $query->whereRaw('1 = 0');
            }

            $leaderIds = \App\Models\projects::where('supervisor_id', $super->id)->pluck('team_leader_id');

            if ($leaderIds->isEmpty()) {
                return $query->whereRaw('1 = 0');
            }

            $query->whereIn('team.team_leader_id', $leaderIds);
        }

        // students: فريقه فقط
        elseif ($user->hasRole('students')) {
            $student = students::where('users_id', $user->id)->first();

            if (!$student) {
                return $query->whereRaw('1 = 0');
            }

            $leaderId = ((int) $student->team_leader === 1)
                ? $student->id
                : ($student->team_leader_id ?: team::where('students_id', $student->id)->value('team_leader_id'));

            if (!$leaderId) {
                return $query->whereRaw('1 = 0');
            }

            $query->where('team.team_leader_id', $leaderId);
        }

        // فلاتر الصفحة
        if ($this->request()->filled('college_id')) {
            $query->where('colleges.id', $this->request()->get('college_id'));
        }

        if ($this->request()->filled('department_id')) {
            $query->where('department_management.id', $this->request()->get('department_id'));
        }

        if ($this->request()->filled('leader_name')) {
            $query->where('leader.name', 'like', '%' . $this->request()->get('leader_name') . '%');
        }

        return $query->groupBy(
            'team.team_leader_id',
            'leader.name',
            'department_management.name',
            'colleges.name',
            'leader.department_management_id',
            'colleges.id',
            'department_management.id'
        );
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('teams-report-table')
            ->columns($this->getColumns())
            ->minifiedAjax('', null, [
                'college_id'    => 'function() { return $("#college_id").val(); }',
                'department_id' => 'function() { return $("#department_id").val(); }',
                'leader_name'   => 'function() { return $("#leader_name").val(); }',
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

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')
                ->title('#')
                ->searchable(false)
                ->orderable(false),

            Column::make('leader_name')->title('قائد الفريق'),
            Column::make('college_name')->title('الكلية'),
            Column::make('department_name')->title('القسم'),
            Column::make('members_count')->title('عدد الأعضاء'),
        ];
    }

    protected function filename(): string
    {
        return 'TeamsReport_' . date('YmdHis');
    }
}