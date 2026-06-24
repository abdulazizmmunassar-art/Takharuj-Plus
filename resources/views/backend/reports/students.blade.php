@extends('backend.layouts.app')
@section('title', 'تقرير الطلاب')

@section('content')

<div class="content-header row">
    <div class="content-header-left col-12 mb-2 mt-1">
        <h3 class="pr-1 mb-0">تقرير الطلاب</h3>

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
                            تقرير الطلاب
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

            <div class="row mb-2">
                <div class="col-md-2">
                    <label>الكلية</label>
                    <select id="college_id" class="form-control">
                        <option value="">كل الكليات</option>
                        @foreach($colleges as $college)
                            <option value="{{ $college->id }}">{{ $college->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label>القسم</label>
                    <select id="department_id" class="form-control">
                        <option value="">كل الأقسام</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label>اسم الطالب</label>
                    <input type="text" id="student_name" class="form-control" placeholder="ابحث باسم الطالب">
                </div>

                <div class="col-md-2">
                    <label>قائد فريق</label>
                    <select id="is_leader" class="form-control">
                        <option value="">الكل</option>
                        <option value="1">نعم</option>
                        <option value="0">لا</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label>لديه مشروع</label>
                    <select id="has_project" class="form-control">
                        <option value="">الكل</option>
                        <option value="1">نعم</option>
                        <option value="0">لا</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" id="filter-btn" class="btn btn-primary mr-1">بحث</button>
                    <button type="button" id="reset-btn" class="btn btn-light">إعادة</button>
                </div>
            </div>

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
                window.LaravelDataTables["dataTableBuilder"].reload();
            });

            $('#reset-btn').on('click', function () {
                $('#college_id').val('');
                $('#department_id').val('');
                $('#student_name').val('');
                $('#is_leader').val('');
                $('#has_project').val('');
                window.LaravelDataTables["dataTableBuilder"].draw();
            });
        });
    </script>
@endsection