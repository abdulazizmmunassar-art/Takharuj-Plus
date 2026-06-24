<?php

namespace App\DataTables;

use App\Models\graduation_projects;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class PreviousProjectsReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable
            ->editColumn('created_at', function ($row) {
                return optional($row->created_at)->format('Y-m-d') ?? '--';
            })
            ->addColumn('has_file', function ($row) {
                if (!empty($row->file)) {
                    return "<span class='badge badge-success'>يوجد</span>";
                }

                return "<span class='badge badge-warning'>لا يوجد</span>";
            })
            ->rawColumns(['has_file']);
    }

    public function query(graduation_projects $model)
    {
        $query = $model->newQuery();

        if ($this->request()->filled('name')) {
            $query->where('name', 'like', '%' . $this->request()->get('name') . '%');
        }

        if ($this->request()->filled('details')) {
            $query->where('details', 'like', '%' . $this->request()->get('details') . '%');
        }

        if ($this->request()->get('has_file') !== null && $this->request()->get('has_file') !== '') {
            if ((int) $this->request()->get('has_file') === 1) {
                $query->whereNotNull('file')->where('file', '!=', '');
            } else {
                $query->where(function ($q) {
                    $q->whereNull('file')->orWhere('file', '');
                });
            }
        }

        return $query;
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('previous-projects-report-table')
            ->columns($this->getColumns())
            ->minifiedAjax('', null, [
                'name'     => 'function() { return $("#name").val(); }',
                'details'  => 'function() { return $("#details").val(); }',
                'has_file' => 'function() { return $("#has_file").val(); }',
            ])
            ->parameters(array_merge(
                config('datatables-buttons.parameters'),
                [
                    'language' => json_decode(
                        file_get_contents(base_path('resources/lang/' . app()->getLocale() . '/datatable.json')),
                        true
                    ),
                    'searching' => false,
                    'order' => [[0, 'desc']],
                ]
            ));
    }

    protected function getColumns()
    {
        return [
            'name' => new Column([
                'title' => 'اسم المشروع',
                'data' => 'name'
            ]),
            'details' => new Column([
                'title' => 'الوصف',
                'data' => 'details'
            ]),
            'has_file' => new Column([
                'title' => 'مرفق',
                'data' => 'has_file',
                'orderable' => false,
                'searchable' => false
            ]),
            'created_at' => new Column([
                'title' => 'تاريخ الإضافة',
                'data' => 'created_at'
            ]),
        ];
    }

    protected function filename(): string
    {
        return 'previous_projects_report_' . time();
    }
}