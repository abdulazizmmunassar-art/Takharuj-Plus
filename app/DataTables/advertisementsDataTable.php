<?php

namespace App\DataTables;

use App\Models\advertisements;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Barryvdh\DomPDF\Facade as PDF;

class advertisementsDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {

         $dataTable = new EloquentDataTable($query);
        $columns = array_column($this->getColumns(), 'data');
        $dataTable = $dataTable

                    ->editColumn('image', function ($table) {
                return getMediaDataTable($table->image);

            })

                 ->editColumn('status', function ($table) {
                return getStatusBoolean($table->status);
            })


            ->addColumn('action', 'backend.advertisements.datatables_actions')
            ->rawColumns(array_merge($columns, ['action']))
            ->escapeColumns([]);
        return $dataTable;

    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\advertisements $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(advertisements $model)
    {
        return $model->newQuery();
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
            ->addAction(['width' => '120px', 'printable' => false, 'title' => __('crud.action')])
               ->parameters(array_merge(
                config('datatables-buttons.parameters'), [
                    'Language' => json_decode(
                        file_get_contents(base_path('resources/lang/'.app()->getLocale().'/datatable.json')
                        ),true),
                      'columnDefs' => [
                            ['targets' => [-2], "visible"=>false]
                        ]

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

        $columns = [
            'title' => new Column(['title' => trans("lang.advertisements_title") , 'data' => 'title']),
            'details' => new Column(['title' => trans("lang.advertisements_details") , 'data' => 'details']),
            'image' => new Column(['title' => trans("lang.advertisements_image") , 'data' => 'image']),
            'status' => new Column(['title' => trans("lang.advertisements_status") , 'data' => 'status']),
            'sort_id' => new Column(['title' => trans("lang.advertisements_sort_id") , 'data' => 'sort_id'])
            ];


        return $columns;
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename(): string
    {
        return 'advertisements_datatable_' . time();
    }

            /**
     * Export PDF using DOMPDF
     * @return mixed
     */
    public function pdf()
    {
        $data = $this->getDataForPrint();
        $pdf = PDF::loadView($this->printPreview, compact('data'));
        return $pdf->download($this->filename() . '.pdf');
    }
}
