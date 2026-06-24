<?php

namespace App\DataTables;

use App\Models\application_join;
use App\Models\students;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Barryvdh\DomPDF\Facade as PDF;

class application_joinDataTable extends DataTable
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
 

    ->editColumn('students_id', function ($table) {
            if (isset($table->students->name)) {
                return $table->students->name;
            }
             return $table->students_id;
         })

       ->editColumn('team_leader_id', function ($table) {
            if (isset($table->team_leader->name)) {
                return $table->team_leader->name;
            }
             return $table->team_leader_id;
         })


         
               ->editColumn('status', function ($table) {
            if ($table->status== "0") {
                 return "<span class='badge badge-warning '>" . "قيد الأنتظار" . "</span>";
            }else if ($table->status== "1"){
                 return "<span class='badge badge-success'>" . "تم قبول الدعوة" . "</span>";
            } else if ($table->status== "2"){
  return "<span class='badge badge-danger'>" . "رفض الأنظمام" . "</span>";
            }
               
        
         })
            ->addColumn('action', 'backend.application_joins.datatables_actions')
            ->rawColumns(array_merge($columns, ['action']))
            ->escapeColumns([]);
        return $dataTable;

    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\application_join $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(application_join $model)
    {
    //    return application_join::where('students_id', 7)->with('team_leader')->with('students');
     $student=students::where('users_id', auth()->user()->id)->first();
  if($student->team_leader == 1){
             return $model->newQuery()->with('team_leader')->with('students')->where('team_leader_id', $student->id);
       }else{
              return $model->newQuery()->with('team_leader')->with('students')->where('students_id', $student->id); 
       }
   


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
            'team_leader_id' => new Column(['title' => trans("lang.application_join_team_leader_id") , 'data' => 'team_leader_id']),
            'team_leader_details' => new Column(['title' => trans("lang.application_join_team_leader_details") , 'data' => 'team_leader_details']),
            'students_id' => new Column(['title' => trans("lang.application_join_students_id") , 'data' => 'students_id']),
            'status' => new Column(['title' => trans("lang.application_join_status") , 'data' => 'status']),
          'students_details' => new Column(['title' => trans("lang.application_join_students_details") , 'data' => 'students_details']),
        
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
        return 'application_joins_datatable_' . time();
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
