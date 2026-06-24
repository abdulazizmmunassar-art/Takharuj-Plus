<?php

namespace App\DataTables;

use App\Models\team;
use App\Models\dean;
use App\Models\students;
use App\Models\supervisor;
use App\Models\department_management;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Barryvdh\DomPDF\Facade as PDF;

class teamDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);
        $columns = array_column($this->getColumns(), 'data');

        $dataTable = $dataTable
            ->editColumn('students_id', function ($table) {
                return optional($table->students)->name ?? $table->students_id;
            })

            ->editColumn('team_leader_id', function ($table) {
                return optional($table->team_leader)->name ?? $table->team_leader_id;
            })

            ->editColumn('status', function ($table) {
                if ((int) $table->students_id === (int) $table->team_leader_id) {
                    return "<span class='badge badge-success'>قائد الفريق</span>";
                }

                return "<span class='badge badge-warning'>عضو</span>";
            })

            ->addColumn('action', 'backend.teams.datatables_actions')
            ->rawColumns(array_merge($columns, ['status', 'action']))
            ->escapeColumns([]);

        return $dataTable;
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\team $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
       public function query(team $model)
{
    $user = auth()->user();

    if (!$user || !$user->hasRole('students')) {
        return $model->newQuery()
            ->with(['team_leader', 'students'])
            ->whereRaw('1 = 0');
    }

    $student = students::where('users_id', $user->id)->first();

    if (!$student) {
        return $model->newQuery()
            ->with(['team_leader', 'students'])
            ->whereRaw('1 = 0');
    }

    $t = team::where('students_id', $student->id)->first();

    if ($t) {
        return $model->newQuery()
            ->with(['team_leader', 'students'])
            ->where('team_leader_id', $t->team_leader_id);
    }

    return $model->newQuery()
        ->with(['team_leader', 'students'])
        ->where('team_leader_id', 0);
}

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->addAction([
                'width' => '120px',
                'printable' => false,
                'title' => __('crud.action')
            ])
            ->parameters(array_merge(
                config('datatables-buttons.parameters'),
                [
                    'language' => json_decode(
                        file_get_contents(
                            base_path('resources/lang/' . app()->getLocale() . '/datatable.json')
                        ),
                        true
                    ),
                    'columnDefs' => [
                        ['targets' => [-2], 'visible' => false],
                    ],
                ]
            ));
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            'students_id' => new Column([
                'title' => trans("lang.team_students_id"),
                'data' => 'students_id',
                'name' => 'students_id',
            ]),

            'status' => new Column([
                'title' => trans("lang.advertisements_status"),
                'data' => 'status',
                'name' => 'status',
                'searchable' => false,
                'orderable' => false,
            ]),

            'team_leader_id' => new Column([
                'title' => trans("lang.team_team_leader_id"),
                'data' => 'team_leader_id',
                'name' => 'team_leader_id',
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
        return 'teams_datatable_' . time();
    }

    /**
     * Export PDF using DOMPDF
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