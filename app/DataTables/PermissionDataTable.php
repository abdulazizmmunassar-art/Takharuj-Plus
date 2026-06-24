<?php

namespace App\DataTables;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use \Illuminate\Http\JsonResponse;

class PermissionDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function ajax(): JsonResponse
    {
        // $dataTable = new EloquentDataTable($query);

        return datatables()
            ->eloquent($this->query())
            ->editColumn('class', function ($permission) {
                return explode('.', $permission->name)[0];
            })
            ->addColumn('action', backend_dot() . 'settings.permissions.datatables_actions')
            ->make(true);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Post $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query()
    {
        //return $model->newQuery();
        return Permission::select();
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {

        $config = config('datatables-buttons.parameters');

        $config['dom'] = '<".row"<".col-lg-4 col-xs-12"l><".ml-auto"f>>rtip';
        $config['buttons'] = "[  'create',
            'export',
            'print',
            'reset',
            'reload',
            'colvis']";
        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            // ->addAction(['width' => '80px', 'printable' => false ,'responsivePriority'=>'100'])
            ->parameters(
                [
                    'dom' => '<".row"<".col-lg-6 col-xs-12"l><".ml-auto"f>>rtip',
                    'order' => [[0, 'desc']],
                    'buttons' => [
                        'create',
                        'export',
                        'print',
                        'reset',
                        'reload',
                        'colvis'
                    ],
                    'colReorder' => true,
                    'responsive' => true,
                    'stateSave' => true,
                    'language' => json_decode(
                        file_get_contents(
                            base_path('resources/lang/' . app()->getLocale() . '/datatable.json')
                        ),
                        true
                    ),
                    'rowGroup' => [
                        'dataSrc' => 'class'
                    ],
                    'colReorder' => false,
                    "initComplete" => "function(settings){renderButtons( settings.sTableId); renderiCheck(settings.sTableId)}",
                ]
            );
    }

    /**
     * Get columns.
     *
     * @return array
     */

    protected function getColumns()
    {
        $columns = [
            [
                'data' => 'id',
                'title' => "id",
                'orderable' => true,
                'searchable' => true,

            ],
            [
                'data' => 'name',
                'title' => trans('lang.permission_name'),
                'searchable' => true
            ],

            // [
            //      'data' => 'name_screen_'.app()->getLocale(),
            //     'title' =>trans('lang.name_screen'),
            //     'searchable' => true
            // ],
            // [
            //     'data' => 'name_'.app()->getLocale(),
            //     // 'title' => trans('lang.permission_name_ar'),
            //     'title' => trans('lang.permission_name'),
            //     'searchable' => true
            // ]

        ];


        $roles = Role::select('id', 'name', ('title_' . app()->getLocale()))->get();
        foreach ($roles as $role) {
            $newColumn['data'] = 'name';
            $newColumn['title'] = (app()->getLocale() == 'ar' ? $role->title_ar : $role->title_en);
            $newColumn['searchable'] = 'false';
            $newColumn['exportable'] = 'false';
            $newColumn['printable'] = 'false';
            $newColumn['render'] = 'function(){return "<div class=\'checkbox icheck\'><label><input  type=\'checkbox\' name=\'namehere\' class=\'permission\' data-role-id=\'' . $role->id . '\' data-permission=\'"+data+"\'></label></div>"}';
            $columns[] = $newColumn;
        }
        return $columns;
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename(): string
    {
        return 'permissionsdatatable_' . time();
    }
}
