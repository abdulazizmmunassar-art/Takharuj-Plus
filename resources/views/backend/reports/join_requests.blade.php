@extends('backend.layouts.app')
@section('title', 'تقرير طلبات الانضمام')

@section('content')

<div class="content-header row">
    <div class="content-header-left col-12 mb-2 mt-1">
        <h3 class="pr-1 mb-0">تقرير طلبات الانضمام</h3>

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
                            تقرير طلبات الانضمام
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
                    <label>الطالب</label>
                    <select id="student_id" class="form-control">
                        <option value="">الكل</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label>قائد الفريق</label>
                    <select id="leader_id" class="form-control">
                        <option value="">الكل</option>
                        @foreach($leaders as $leader)
                            <option value="{{ $leader->id }}">{{ $leader->name }}</option>
                        @endforeach
                    </select>
                </div>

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
                    <label>الحالة</label>
                    <select id="status" class="form-control">
                        <option value="">الكل</option>
                        <option value="0">قيد الانتظار</option>
                        <option value="1">مقبول</option>
                        <option value="2">مرفوض</option>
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
                window.LaravelDataTables["join-requests-report-table"].ajax.reload();
            });

            $('#reset-btn').on('click', function () {
                $('#student_id').val('');
                $('#leader_id').val('');
                $('#college_id').val('');
                $('#department_id').val('');
                $('#status').val('');
                window.LaravelDataTables["join-requests-report-table"].ajax.reload();
            });
        });
    </script>
@endsection