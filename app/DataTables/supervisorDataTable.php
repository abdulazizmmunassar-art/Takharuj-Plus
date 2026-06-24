<?php

namespace App\DataTables;

use App\Models\supervisor;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Barryvdh\DomPDF\Facade as PDF;
use Carbon;

class supervisorDataTable extends DataTable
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

        

  ->editColumn('created_at', function ($table) {


 if (isset($table->User->name)) {
              
                  $html = '<p data-toggle="tooltip" data-placement="bottom" title="${date}">${dateHuman}</p>';
                $dateObj = new Carbon\Carbon($table->User->updated_at);
                $replace = preg_replace('/\$\{date\}/', $dateObj->format('l jS F Y (h:i:s)'), $html);
                $ppp = preg_replace('/\$\{dateHuman\}/', $dateObj->diffForHumans(), $replace);

                return $ppp;
            }
             return $table->users_id;

              
                // return Helper::getDateColumn($user, 'updated_at');
    
            })
        
        


                   ->editColumn('phone', function ($table) {
            if (isset($table->User->phone)) {
                return $table->User->phone;
            }
             return $table->users_id;
         })

  ->editColumn('email', function ($table) {
            if (isset($table->User->name)) {
                return $table->User->email;
            }
             return $table->users_id;
         })
       ->editColumn('users_id', function ($table) {
            if (isset($table->User->name)) {
                return $table->User->name;
            }
             return $table->users_id;
         })

            ->editColumn('colleges_id', function ($table) {
            if (isset($table->colleges->name)) {
                return $table->colleges->name;
            }
             return $table->colleges_id;
         })
        

            ->addColumn('action', 'backend.supervisors.datatables_actions')
            ->rawColumns(array_merge($columns, ['action']))
            ->escapeColumns([]);
        return $dataTable;

    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\supervisor $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(supervisor $model)
    {
        return $model->newQuery()->with('User')->with('colleges');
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
            'name' => new Column(['title' => trans("lang.supervisor_name") , 'data' => 'name']),
            'colleges_id' => new Column(['title' => trans("lang.department_management_colleges_id") , 'data' => 'colleges_id']),
            'phone' => new Column(['title' => trans("lang.phone") , 'data' => 'phone']),
            'email' => new Column(['title' => trans("lang.user_email") , 'data' => 'email']),
            'job_number' => new Column(['title' => trans("lang.job_number") , 'data' => 'job_number']),
            'created_at' => new Column(['title' => trans("lang.created_at") , 'data' => 'created_at']),
            'details' => new Column(['title' => trans("lang.supervisor_details") , 'data' => 'details'])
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
        return 'supervisors_datatable_' . time();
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
