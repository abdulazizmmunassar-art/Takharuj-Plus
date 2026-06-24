@extends('backend.layouts.app')
@section('title', 'إدارة الفرق')

@section('content')

<div class="content-header row">
    <div class="content-header-left col-12 mb-2 mt-1">
        <h3 class="pr-1 mb-0">إدارة الفرق</h3>

        <div class="row breadcrumbs-top">
            <div class="col-lg-8 col-md-8 col-xs-12">
                <div class="breadcrumb-wrapper col-12">
                    <ol class="breadcrumb p-0 mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminHome') }}">
                                <i class="bx bx-home-alt"></i>&nbsp;لوحة التحكم
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            إدارة الفرق
                        </li>
                    </ol>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 col-xs-12">
                @can('team.create')
                    <a class="btn btn-outline-primary glow shadow round mr-1 mb-1 pull-right"
                       style="margin-top: -10px;margin-bottom: 5px"
                       href="{{ route('team.create') }}">
                        إضافة فريق
                    </a>
                @endcan
            </div>
        </div>
    </div>
</div>

<div class="content">
    @include('flash::message')

    <div class="card">
        <div class="card-body">

            <div class="row mb-2">
                <div class="col-md-4">
                    {!! Form::label('filter_college_id', 'الكلية') !!}
                    {!! Form::select('filter_college_id', $colleges, 0, [
                        'class' => 'form-control',
                        'id' => 'filter_college_id'
                    ]) !!}
                </div>

                <div class="col-md-4">
                    {!! Form::label('filter_department_id', 'القسم') !!}
                    <select class="form-control" id="filter_department_id">
                        <option value="0">كل الأقسام</option>
                    </select>
                </div>

               
            </div>

            @include('backend.layouts.table')
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#filter_college_id').on('change', function () {
            let collegeId = $(this).val();

            if (!collegeId || collegeId == 0) {
                $('#filter_department_id').html('<option value="0">كل الأقسام</option>');
                return;
            }

            $.ajax({
                url: "{{ url('LoadAjaxdepartment_management') }}/" + collegeId,
                success: function (result) {
                    $('#filter_department_id').html('<option value="0">كل الأقسام</option>' + result);
                }
            });
        });

        $('#apply_team_filters').on('click', function () {
            window.LaravelDataTables["dataTableBuilder"].draw();
        });

        $('#reset_team_filters').on('click', function () {
            $('#filter_college_id').val(0).trigger('change');
            $('#filter_department_id').html('<option value="0">كل الأقسام</option>');
            window.LaravelDataTables["dataTableBuilder"].draw();
        });
    });
</script>
@endpush