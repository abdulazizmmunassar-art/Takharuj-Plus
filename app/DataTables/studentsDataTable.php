<?php

namespace App\DataTables;

use App\Models\students;
use App\Models\dean;
use App\Models\supervisor;
use App\Models\projects;
use App\Models\team;
use App\Models\head_department;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Barryvdh\DomPDF\Facade as PDF;
use Carbon;

class studentsDataTable extends DataTable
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
                    $dateObj = new Carbon\Carbon($table->User->created_at);
                    $replace = preg_replace('/\$\{date\}/', $dateObj->format('l jS F Y (h:i:s)'), $html);
                    $ppp = preg_replace('/\$\{dateHuman\}/', $dateObj->diffForHumans(), $replace);

                    return $ppp;
                }

                return $table->users_id;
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

            ->editColumn('team_leader', function ($table) {
                if ($table->team_leader == "1") {
                    return "<span class='badge badge-success'>قائد الفريق</span>";
                }

                return "<span class='badge badge-error'>عضو</span>";
            })

            ->addColumn('action', 'backend.students.datatables_actions')
            ->rawColumns(array_merge($columns, ['action']))
            ->escapeColumns([]);

        return $dataTable;
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\students $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(\App\Models\students $model)
    {
        $user = auth()->user();

        $query = $model->newQuery()->with(['User']);

        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        // فلترة إضافية واردة من الكنترولر إن وجدت
        if (!empty($this->department_filter)) {
            $query->where('department_management_id', $this->department_filter);
        }

        if (!empty($this->college_filter)) {
            $query->where('colleges_id', $this->college_filter);
        }

        if (!empty($this->student_ids_filter) && is_array($this->student_ids_filter)) {
            $ids = array_filter($this->student_ids_filter);
            if (count($ids) > 0) {
                $query->whereIn('id', $ids);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        // الأدمن: كل الطلاب
        if ($user->hasRole('admin')) {
            return $query;
        }

        // العميد: طلاب كليته فقط
        if ($user->hasRole('dean')) {
            $dean = dean::where('users_id', $user->id)->first();

            if (!$dean) {
                return $query->whereRaw('1 = 0');
            }

            return $query->where('colleges_id', $dean->colleges_id);
        }

        // رئيس القسم: طلاب قسمه فقط
        if ($user->hasRole('head_department')) {
            $head = head_department::where('users_id', $user->id)->first();

            if (!$head) {
                return $query->whereRaw('1 = 0');
            }

            return $query->where('department_management_id', $head->department_management_id);
        }

        // المشرف: فقط الطلاب المرتبطون بمشاريعه
        if ($user->hasRole('supervisor')) {
            $supervisor = supervisor::where('users_id', $user->id)->first();

            if (!$supervisor) {
                return $query->whereRaw('1 = 0');
            }

            $leaderIds = projects::where('supervisor_id', $supervisor->id)
                ->pluck('team_leader_id');

            $teamStudentIds = team::whereIn('team_leader_id', $leaderIds)
                ->pluck('students_id');

            $studentIds = $leaderIds->merge($teamStudentIds)->unique()->filter()->values()->toArray();

            if (count($studentIds) === 0) {
                return $query->whereRaw('1 = 0');
            }

            return $query->whereIn('id', $studentIds);
        }

        // الطالب: نفسه فقط
        if ($user->hasRole('students')) {
            return $query->where('users_id', $user->id);
        }

        return $query->whereRaw('1 = 0');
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
                config('datatables-buttons.parameters'),
                [
                    'Language' => json_decode(
                        file_get_contents(base_path('resources/lang/' . app()->getLocale() . '/datatable.json')),
                        true
                    ),
                    'columnDefs' => [
                        ['targets' => [-2], 'visible' => false]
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
            'name' => new Column(['title' => trans("lang.students_name"), 'data' => 'name']),
            'phone' => new Column(['title' => trans("lang.phone"), 'data' => 'phone']),
            'email' => new Column(['title' => trans("lang.user_email"), 'data' => 'email']),
            'academic_number' => new Column(['title' => trans("lang.academic_number"), 'data' => 'academic_number']),
            'team_leader' => new Column(['title' => trans("lang.team_leader"), 'data' => 'team_leader']),
            'created_at' => new Column(['title' => trans("lang.created_at"), 'data' => 'created_at']),
            'details' => new Column(['title' => trans("lang.students_details"), 'data' => 'details']),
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
        return 'students_datatable_' . time();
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