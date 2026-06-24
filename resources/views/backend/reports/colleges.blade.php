@extends('backend.layouts.app')
@section('title','تقرير الكليات')

@section('content')

<div class="content-header row">
    <div class="content-header-left col-12 mb-2 mt-1">
        <h3 class=" pr-1 mb-0">تقرير الكليات</h3>

        <div class="row breadcrumbs-top">
            <div class="col-lg-8 col-md-8 col-xs-12">
                <div class="breadcrumb-wrapper col-12">
                    <ol class="breadcrumb p-0 mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminHome') }}">
                                <i class="bx bx-home-alt"></i> لوحة التحكم
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            التقارير
                        </li>
                        <li class="breadcrumb-item active">
                            تقرير الكليات
                        </li>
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
                    <label>اسم الكلية</label>
                    <input type="text" id="college_name" class="form-control" placeholder="ابحث">
                </div>

                <div class="col-md-4">
                    <label>الحالة</label>
                    <select id="status" class="form-control">
                        <option value="">الكل</option>
                        <option value="1">نشط</option>
                        <option value="0">غير نشط</option>
                    </select>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button id="filter-btn" class="btn btn-primary mr-1">بحث</button>
                    <button id="reset-btn" class="btn btn-light">إعادة</button>
                </div>

            </div>

            {{-- الجدول --}}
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

    $('#filter-btn').click(function () {
        window.LaravelDataTables["dataTableBuilder"].draw();
    });

    $('#reset-btn').click(function () {
        $('#college_name').val('');
        $('#status').val('');
        window.LaravelDataTables["dataTableBuilder"].draw();
    });

});
</script>
@endsection