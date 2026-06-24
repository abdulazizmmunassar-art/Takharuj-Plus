<?php

namespace App\DataTables;

use App\Models\User;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Barryvdh\DomPDF\Facade as PDF;
use Carbon;

class UserDataTable extends DataTable
{


    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function ajax(): \Illuminate\Http\JsonResponse
    {
        //$dataTable = new EloquentDataTable($query);
        $columns = array_column($this->getColumns(), 'data');
        $dataTable = datatables()
            ->eloquent($this->query())

            ->editColumn('created_at', function ($user) {




                $html = '<p data-toggle="tooltip" data-placement="bottom" title="${date}">${dateHuman}</p>';
                $dateObj = new Carbon\Carbon($user->updated_at);
                $replace = preg_replace('/\$\{date\}/', $dateObj->format('l jS F Y (h:i:s)'), $html);
                $ppp = preg_replace('/\$\{dateHuman\}/', $dateObj->diffForHumans(), $replace);

                return $ppp;
                // return Helper::getDateColumn($user, 'updated_at');
    
            })
            ->editColumn('role', function ($user) {

                return getArrayColumn($user->roles, 'name');
            })
            // ->editColumn('email', function ($user) {
            //     return getEmailColumn($user, 'email');
            // })
            ->editColumn('photo', function ($user) {
                return getMediaDataTable($user->photo);
            })
            ->addColumn('action', 'backend.settings.users.datatables_actions')
            ->rawColumns(array_merge($columns, ['action']))
            ->escapeColumns([])
            ->make(true);
        return $dataTable;
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\User $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query()
    {
        //return $model->newQuery()->with('roles');
        return User::select()->with('roles');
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
            ->minifiedAjax('')
            ->addAction(['width' => '80px', 'printable' => false, 'responsivePriority' => '100'])
            ->parameters(
                array_merge(
                    config('datatables-buttons.parameters'),
                    [
                        'language' => json_decode(
                            file_get_contents(
                                base_path('resources/lang/' . app()->getLocale() . '/datatable.json')
                            ),
                            true
                        )
                    ]
                )
            );
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        // TODO custom element generator
        $columns = [
            [
                'data' => 'id',
                'title' => "id",
                'orderable' => true,
                'searchable' => true,

            ],
            [
                'data' => 'photo',
                'title' => trans('lang.user_avatar'),
                'orderable' => false,
                'searchable' => false,

            ],
            [
                'data' => 'name',
                'title' => trans('lang.user_name'),

            ],
            [
                'data' => 'phone',
                'title' => trans('lang.phone'),

            ],
            [
                'data' => 'email',
                'title' => trans('lang.user_email'),

            ],
            [
                'data' => 'role',
                'title' => trans('lang.user_role_id'),
                'orderable' => false,
                'searchable' => false,

            ],
            [
                'data' => 'email_verified',
                'title' => "تححق  البريد",

            ],
            [
                'data' => 'mobile_verified',
                'title' => "تحقق من الجوال",

            ],
            [
                'data' => 'verification_code',
                'title' => trans('lang.verification_code_img'),

            ],
            [
                'data' => 'firebase_id',
                'title' => trans('lang.firebase_id'),
                'visible' => false,

            ],
            [
                'data' => 'created_at',
                'title' => trans('lang.created_at'),
                'searchable' => false,
            ]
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
        return 'usersdatatable_' . time();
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

