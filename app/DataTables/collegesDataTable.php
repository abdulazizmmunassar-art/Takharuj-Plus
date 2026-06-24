<?php

namespace App\DataTables;

use App\Models\colleges;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Barryvdh\DomPDF\Facade as PDF;

class collegesDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);
        $columns = array_column($this->getColumns(), 'data');

        return $dataTable
            ->editColumn('status', function ($table) {
                return getStatusBoolean($table->status);
            })
            ->addColumn('action', 'backend.colleges.datatables_actions')
            ->rawColumns(array_merge($columns, ['status', 'action']))
            ->escapeColumns([]);
    }

    public function query(colleges $model)
    {
        return $model->newQuery();
    }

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
                        file_get_contents(base_path('resources/lang/' . app()->getLocale() . '/datatable.json')),
                        true
                    ),
                ]
            ));
    }

    protected function getColumns()
    {
        return [
            'name' => new Column([
                'title' => trans('lang.colleges_name'),
                'data' => 'name'
            ]),
            'status' => new Column([
                'title' => trans('lang.colleges_status'),
                'data' => 'status'
            ]),
        ];
    }

    protected function filename(): string
    {
        return 'colleges_datatable_' . time();
    }

    public function pdf()
    {
        $data = $this->getDataForPrint();
        $pdf = PDF::loadView($this->printPreview, compact('data'));
        return $pdf->download($this->filename() . '.pdf');
    }
}