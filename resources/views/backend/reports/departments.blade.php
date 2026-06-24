@extends('backend.layouts.app')
@section('title','تقرير الأقسام')

@section('content')

<div class="content-header row">
    <div class="content-header-left col-12 mb-2 mt-1">
        <h3 class="pr-1 mb-0">تقرير الأقسام</h3>

        <div class="row breadcrumbs-top">
            <div class="col-lg-8 col-md-8 col-xs-12">
                <div class="breadcrumb-wrapper col-12">
                    <ol class="breadcrumb p-0 mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminHome') }}">
                                <i class="bx bx-home-alt"></i> لوحة التحكم
                            </a>
                        </li>
                        <li class="breadcrumb-item">التقارير</li>
                        <li class="breadcrumb-item active">تقرير الأقسام</li>
                    </ol>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 col-xs-12">
                <a class="btn btn-outline-primary glow shadow round mr-1 mb-1 pull-right"
                   href="{{ route('reports.index') }}">
                    رجوع للتقارير
                </a>
            </div>
        </div>
    </div>
</div>

<div class="content">

    <div class="card">
        <div class="card-body">

            {{-- الفلاتر --}}
            <div class="row mb-2">

                <div class="col-md-4">
                    <label>الكلية</label>
                    <select id="college_id" class="form-control">
                        <option value="">كل الكليات</option>
                        @foreach($colleges as $college)
                            <option value="{{ $college->id }}">{{ $college->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label>اسم القسم</label>
                    <input type="text" id="department_name" class="form-control" placeholder="ابحث باسم القسم">
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button type="button" id="filter-btn" class="btn btn-primary mr-1">
                         بحث
                    </button>

                    <button type="button" id="reset-btn" class="btn btn-light">
                         إعادة
                    </button>
                </div>

            </div>

            {{-- الجدول --}}
            <div class="table-responsive">
                @include('backend.layouts.table')
            </div>

        </div>
    </div>

</div>

@endsection


@section('datatable-styles')
    @include('backend.layouts.datatables_css')
@endsection


@section('datatable-scripts')
    @include('backend.layouts.datatables_js')
    {!! $dataTable->scripts() !!}

    <script>
        $(function () {

            // زر البحث
            $('#filter-btn').on('click', function () {
                window.LaravelDataTables["dataTableBuilder"].draw();
            });

            // زر إعادة
            $('#reset-btn').on('click', function () {
                $('#college_id').val('');
                $('#department_name').val('');
                window.LaravelDataTables["departments-report-table"].draw();;
            });

        });
    </script>
@endsection