<?php

namespace App\DataTables;

use App\Models\students;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class StudentsReportDataTable extends DataTable
{
    public function dataTable($query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('is_leader', function ($row) {
                return (int) $row->team_leader === 1
                    ? '<span class="report-badge report-badge-active">نعم</span>'
                    : '<span class="report-badge report-badge-inactive">لا</span>';
            })
            ->editColumn('has_project', function ($row) {
                return (int) $row->has_project === 1
                    ? '<span class="report-badge report-badge-active">نعم</span>'
                    : '<span class="report-badge report-badge-pending">لا</span>';
            })
            ->rawColumns(['is_leader', 'has_project']);
    }

                public function query(students $model)
{
    $user = auth()->user();

    $query = $model->newQuery()
        ->leftJoin('department_management', 'department_management.id', '=', 'students.department_management_id')
        ->leftJoin('colleges', 'colleges.id', '=', 'department_management.colleges_id')
        ->leftJoin('projects', 'projects.team_leader_id', '=', 'students.id')
        ->select([
            'students.id',
            'students.name',
            'students.team_leader',
            'department_management.name as department_name',
            'colleges.name as college_name',
            DB::raw('CASE WHEN projects.id IS NULL THEN 0 ELSE 1 END as has_project'),
        ]);

    if (!$user) {
        return $query->whereRaw('1 = 0');
    }

    // admin: كل الطلاب
    if ($user->hasRole('admin')) {
        // بدون فلترة
    }

    // dean: طلاب كليته فقط
    elseif ($user->hasRole('dean')) {
        $dean = \App\Models\dean::where('users_id', $user->id)->first();

        if (!$dean) {
            return $query->whereRaw('1 = 0');
        }

        $departmentIds = \App\Models\department_management::where('colleges_id', $dean->colleges_id)
            ->pluck('id');

        $query->whereIn('students.department_management_id', $departmentIds);
    }

    // head_department: طلاب قسمه فقط
    elseif ($user->hasRole('head_department')) {
        $head = \App\Models\head_department::where('users_id', $user->id)->first();

        if (!$head) {
            return $query->whereRaw('1 = 0');
        }

        $query->where('students.department_management_id', $head->department_management_id);
    }

    // supervisor: الطلاب المرتبطون بمشاريعه فقط
    elseif ($user->hasRole('supervisor')) {
        $super = \App\Models\supervisor::where('users_id', $user->id)->first();

        if (!$super) {
            return $query->whereRaw('1 = 0');
        }

        $leaderIds = \App\Models\projects::where('supervisor_id', $super->id)->pluck('team_leader_id');
        $teamMemberIds = \App\Models\team::whereIn('team_leader_id', $leaderIds)->pluck('students_id');
        $studentIds = $leaderIds->merge($teamMemberIds)->unique()->filter()->values()->toArray();

        if (empty($studentIds)) {
            return $query->whereRaw('1 = 0');
        }

        $query->whereIn('students.id', $studentIds);
    }

    // students: نفسه فقط
    elseif ($user->hasRole('students')) {
        $query->where('students.users_id', $user->id);
    }

    // فلاتر الصفحة
    if ($this->request()->filled('college_id')) {
        $query->where('colleges.id', $this->request()->get('college_id'));
    }

    if ($this->request()->filled('department_id')) {
        $query->where('department_management.id', $this->request()->get('department_id'));
    }

    if ($this->request()->filled('student_name')) {
        $query->where('students.name', 'like', '%' . $this->request()->get('student_name') . '%');
    }

    if ($this->request()->get('is_leader') !== null && $this->request()->get('is_leader') !== '') {
        $query->where('students.team_leader', $this->request()->get('is_leader'));
    }

    if ($this->request()->get('has_project') !== null && $this->request()->get('has_project') !== '') {
        $hasProject = (int) $this->request()->get('has_project');

        if ($hasProject === 1) {
            $query->whereNotNull('projects.id');
        } else {
            $query->whereNull('projects.id');
        }
    }

    return $query->groupBy(
        'students.id',
        'students.name',
        'students.team_leader',
        'students.users_id',
        'department_management.name',
        'colleges.name',
        'projects.id'
    );
}

public function html()
{
    return $this->builder()
        ->setTableId('students-report-table')
        ->columns($this->getColumns())
        ->minifiedAjax('', null, [
            'college_id'    => 'function() { return $("#college_id").val(); }',
            'department_id' => 'function() { return $("#department_id").val(); }',
            'student_name'  => 'function() { return $("#student_name").val(); }',
            'is_leader'     => 'function() { return $("#is_leader").val(); }',
            'has_project'   => 'function() { return $("#has_project").val(); }',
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

            Column::make('name')->title('اسم الطالب'),
            Column::make('college_name')->title('الكلية'),
            Column::make('department_name')->title('القسم'),
            Column::make('is_leader')->title('قائد فريق'),
            Column::make('has_project')->title('لديه مشروع'),
        ];
    }

    protected function filename(): string
    {
        return 'StudentsReport_' . date('YmdHis');
    }
}