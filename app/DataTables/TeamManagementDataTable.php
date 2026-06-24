<?php

namespace App\DataTables;

use App\Models\team;
use App\Models\dean;
use App\Models\head_department;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade as PDF;

class TeamManagementDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        $dataTable = $dataTable
            ->editColumn('team_leader_id', function ($row) {
                return optional($row->leader)->name ?? '-';
            })
            ->addColumn('members', function ($row) {
                $members = team::with('students')
                    ->where('team_leader_id', $row->team_leader_id)
                    ->get()
                    ->map(function ($item) {
                        return optional($item->students)->name;
                    })
                    ->filter()
                    ->unique()
                    ->values();

                if ($members->isEmpty()) {
                    return '-';
                }

                $html = '';
                foreach ($members as $member) {
                    $html .= "<span class='badge badge-light-primary mr-25 mb-25'>{$member}</span> ";
                }

                return $html;
            })
            ->addColumn('members_count', function ($row) {
                return team::where('team_leader_id', $row->team_leader_id)
                    ->distinct('students_id')
                    ->count('students_id');
            })
            ->addColumn('college', function ($row) {
                return optional(optional($row->leader)->colleges)->name ?? '-';
            })
            ->addColumn('department', function ($row) {
                return optional(optional($row->leader)->department)->name ?? '-';
            })
            ->addColumn('status', function ($row) {
                $leader = $row->leader;

                if (!$leader || !$leader->department) {
                    return "<span class='badge badge-secondary'>غير محدد</span>";
                }

                $department = $leader->department;
                $max = $department->team_maximum ?? 5;

                $membersCount = team::where('team_leader_id', $row->team_leader_id)
                    ->distinct('students_id')
                    ->count('students_id');

                if ($membersCount == $max) {
                    return "<span class='badge badge-success'>مكتمل</span>";
                }

                return "<span class='badge badge-warning'>غير مكتمل</span>";
            })
            ->addColumn('action', function ($row) {
                $firstRow = team::where('team_leader_id', $row->team_leader_id)->first();

                if (!$firstRow) {
                    return '-';
                }

                $showUrl = route('team.show', $firstRow->id);
                $editUrl = route('team.edit', $firstRow->id);

                return view('backend.teams.management_actions', compact('showUrl', 'editUrl', 'firstRow'))->render();
            })
            ->rawColumns(['members', 'status', 'action']);

        return $dataTable;
    }

    public function query(team $model)
    {
        $user = auth()->user();

        $query = $model->newQuery()
            ->select('team_leader_id', DB::raw('MIN(id) as id'))
            ->groupBy('team_leader_id');

        if ($user && $user->hasRole('admin')) {
            // الأدمن يشوف كل الفرق
        } elseif ($user && $user->hasRole('dean')) {
            $dean = dean::where('users_id', $user->id)->first();

            if (!$dean) {
                return $model->newQuery()->whereRaw('1 = 0');
            }

            $query->whereHas('team_leader', function ($q) use ($dean) {
                $q->where('colleges_id', $dean->colleges_id);
            });
        } elseif ($user && $user->hasRole('head_department')) {
            $headDepartment = head_department::where('users_id', $user->id)->first();

            if (!$headDepartment) {
                return $model->newQuery()->whereRaw('1 = 0');
            }

            $query->whereHas('team_leader', function ($q) use ($headDepartment) {
                $q->where('department_management_id', $headDepartment->department_management_id);
            });
        } else {
            return $model->newQuery()->whereRaw('1 = 0');
        }

        if ($this->request()->filled('college_id') && $this->request()->get('college_id') != 0) {
            $collegeId = $this->request()->get('college_id');

            $query->whereHas('team_leader', function ($q) use ($collegeId) {
                $q->where('colleges_id', $collegeId);
            });
        }

        if ($this->request()->filled('department_id') && $this->request()->get('department_id') != 0) {
            $departmentId = $this->request()->get('department_id');

            $query->whereHas('team_leader', function ($q) use ($departmentId) {
                $q->where('department_management_id', $departmentId);
            });
        }

        return $query->with(['team_leader.colleges', 'team_leader.department', 'leader.colleges', 'leader.department']);
    }

    public function html()
    {
        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax('', null, [
                'college_id' => '$("#filter_college_id").val()',
                'department_id' => '$("#filter_department_id").val()',
            ])
            ->addAction([
                'width' => '120px',
                'printable' => false,
                'title' => __('crud.action')
            ])
            ->parameters(array_merge(
                config('datatables-buttons.parameters'),
                [
                    'responsive' => true,
                    'autoWidth' => false,
                    'Language' => json_decode(
                        file_get_contents(base_path('resources/lang/' . app()->getLocale() . '/datatable.json')),
                        true
                    ),
                ]
            ));
    }

    protected function getColumns()
    {
        return [
            'team_leader_id' => new Column([
                'title' => 'قائد الفريق',
                'data' => 'team_leader_id'
            ]),
            'members' => new Column([
                'title' => 'أعضاء الفريق',
                'data' => 'members',
                'orderable' => false,
                'searchable' => false
            ]),
            'members_count' => new Column([
                'title' => 'عدد الأعضاء',
                'data' => 'members_count',
                'searchable' => false
            ]),
            'college' => new Column([
                'title' => 'الكلية',
                'data' => 'college',
                'searchable' => false
            ]),
            'department' => new Column([
                'title' => 'القسم',
                'data' => 'department',
                'searchable' => false
            ]),
            'status' => new Column([
                'title' => 'الحالة',
                'data' => 'status',
                'orderable' => false,
                'searchable' => false
            ]),
        ];
    }

    protected function filename(): string
    {
        return 'team_management_' . time();
    }

    public function pdf()
    {
        $data = $this->getDataForPrint();
        $pdf = PDF::loadView($this->printPreview, compact('data'));
        return $pdf->download($this->filename() . '.pdf');
    }
}