@extends('backend.layouts.app')
@section('title', trans('crud.add').' رئيس قسم')
@section('content')

<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12">
                <h3>
                    @lang('crud.add') رئيس قسم
                </h3>
            </div>

            <div class="col-lg-8 col-md-8 col-xs-12">
                <div class="breadcrumb-wrapper col-12">
                    <ol class="breadcrumb p-0 mb-0">
             <li class="breadcrumb-item"><a href="http://localhost:8181/project_management/public/admin"> <i class="bx bx-home-alt"></i>&nbsp;لوحة التحكم</a>
                </li>
                            </a>
                        </li>
                        <li class="breadcrumb-item">رؤساء الأقسام</li>
                        <li class="breadcrumb-item active">اضافة جديد</li>
                    </ol>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 col-xs-12">
                @can('head_department.index')
                    <a href="{{ route('head_department.index') }}" class="btn btn-outline-dark round mr-1 mb-1 pull-right">
                        الرجوع للقائمة
                    </a>
                @endcan
            </div>
        </div>
    </div>
</section>

<div class="content">
    @include('adminlte-templates::common.errors')

    <div class="card">
        {!! Form::open(['route' => 'head_department.store']) !!}

        <div class="card-body">
            <div class="row">
                @include('backend.head_departments.fields')
            </div>
        </div>

        <div class="card-footer">
            {!! Form::submit('حفظ', ['class' => 'btn btn-primary']) !!}
            <a href="{{ route('head_department.index') }}" class="btn btn-default">@lang('crud.cancel')</a>
        </div>

        {!! Form::close() !!}
    </div>
</div>
@endsection