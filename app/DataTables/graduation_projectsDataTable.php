<?php

namespace App\DataTables;

use App\Models\graduation_projects;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Barryvdh\DomPDF\Facade\Pdf;
class graduation_projectsDataTable extends DataTable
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

            //   ->editColumn('file', function ($table) {
            //     return getMediaDataTable($table->file);

            // })

            ->editColumn('file', function ($table) {
    return '<a href="' . asset('files/' . basename($table->file)) . '" class="btn btn-primary" target="_blank" download>تحميل</a>';
})
            ->addColumn('action', 'backend.graduation_projects.datatables_actions')
->rawColumns(array_merge($columns, ['action', 'file']))        
    ->escapeColumns([]);
        return $dataTable;

    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\graduation_projects $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(graduation_projects $model)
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
            'name' => new Column(['title' => trans("lang.graduation_projects_name") , 'data' => 'name']),
            'details' => new Column(['title' => trans("lang.graduation_projects_details") , 'data' => 'details']),
            'file' => new Column(['title' => trans("lang.graduation_projects_file") , 'data' => 'file'])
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
        return 'graduation_projects_datatable_' . time();
    }

            /**
     * Export PDF using DOMPDF
     * @return mixed
     */
    public function pdf()
    {
        $data = $this->getDataForPrint();
$pdf = Pdf::loadView($this->printPreview, compact('data'));
        return $pdf->download($this->filename() . '.pdf');
    }
}
