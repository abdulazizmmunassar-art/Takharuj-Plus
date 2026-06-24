<?php

namespace App\DataTables;

use App\Models\department_management;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Barryvdh\DomPDF\Facade as PDF;

class department_managementDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);
        $columns = array_column($this->getColumns(), 'data');

        return $dataTable
            ->editColumn('colleges_id', function ($row) {
                return optional($row->college)->name ?? '-';
            })
            ->addColumn('head_department_name', function ($row) {
                return optional(optional($row->headDepartment)->user)->name ?? '-';
            })
            ->editColumn('status', function ($row) {
                return getStatusBoolean($row->status);
            })
            ->addColumn('action', function ($row) {
                return view('backend.department_managements.datatables_actions', ['id' => $row->id])->render();
            })
            ->rawColumns(array_merge($columns, ['action']))
            ->escapeColumns([]);
    }

    public function query(department_management $model)
    {
        return $model->newQuery()
            ->with(['college', 'headDepartment.user']);
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('department-management-table')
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
                    'stateSave' => false,
                    'language' => json_decode(
                        file_get_contents(
                            base_path('resources/lang/' . app()->getLocale() . '/datatable.json')
                        ),
                        true
                    ),
                    'columnDefs' => [
                        ['targets' => [-2], 'visible' => false]
                    ]
                ]
            ));
    }

    protected function getColumns()
    {
        return [
            'colleges_id' => new Column([
                'title' => trans('lang.department_management_colleges_id'),
                'data'  => 'colleges_id',
                'name'  => 'colleges_id'
            ]),
            'name' => new Column([
                'title' => trans('lang.department_management_name'),
                'data'  => 'name',
                'name'  => 'name'
            ]),
            'head_department_name' => new Column([
                'title' => 'رئيس القسم',
                'data'  => 'head_department_name',
                'name'  => 'head_department_name',
                'orderable' => false,
                'searchable' => false
            ]),
            'team_minimum' => new Column([
                'title' => trans('lang.department_management_team_minimum'),
                'data'  => 'team_minimum',
                'name'  => 'team_minimum'
            ]),
            'team_maximum' => new Column([
                'title' => trans('lang.department_management_team_maximum'),
                'data'  => 'team_maximum',
                'name'  => 'team_maximum'
            ]),
            'status' => new Column([
                'title' => trans('lang.department_management_status'),
                'data'  => 'status',
                'name'  => 'status'
            ]),
        ];
    }

    protected function filename(): string
    {
        return 'department_managements_datatable_' . time();
    }

    public function pdf()
    {
        $data = $this->getDataForPrint();
        $pdf = PDF::loadView($this->printPreview, compact('data'));
        return $pdf->download($this->filename() . '.pdf');
    }
}