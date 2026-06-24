@extends('backend.layouts.app')
@section('title', 'تقرير المقترحات')

@section('content')

<div class="content-header row">
    <div class="content-header-left col-12 mb-2 mt-1">
        <h3 class="pr-1 mb-0">تقرير المقترحات</h3>

        <div class="row breadcrumbs-top">
            <div class="col-lg-8 col-md-8 col-xs-12">
                <div class="breadcrumb-wrapper col-12">
                    <ol class="breadcrumb p-0 mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminHome') }}">
                                <i class="bx bx-home-alt"></i>&nbsp;لوحة التحكم
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('reports.index') }}">التقارير</a>
                        </li>
                        <li class="breadcrumb-item active">
                            تقرير المقترحات
                        </li>
                    </ol>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 col-xs-12">
                <a class="btn btn-outline-primary glow shadow round mr-1 mb-1 pull-right"
                   style="margin-top: -10px;margin-bottom: 5px"
                   href="{{ route('reports.index') }}">
                    رجوع للتقارير
                </a>
            </div>
        </div>
    </div>
</div>

<div class="content">
    @include('flash::message')

    <div class="card">
        <div class="card-body">

           

          

            @include('backend.layouts.table')

        </div>
    </div>
</div>

@endsection

@section('datatable-scripts')
    @include('backend.layouts.datatables_js')
    {!! $dataTable->scripts() !!}

    <script>
        $(function () {
            $('#filter-btn').on('click', function () {
                window.LaravelDataTables["proposals-report-table"].ajax.reload();
            });

            $('#reset-btn').on('click', function () {
                $('#title').val('');
                $('#team_leader_id').val('');
                $('#college_id').val('');
                $('#department_id').val('');
                $('#status').val('');
                window.LaravelDataTables["proposals-report-table"].ajax.reload();
            });
        });
    </script>
@endsection