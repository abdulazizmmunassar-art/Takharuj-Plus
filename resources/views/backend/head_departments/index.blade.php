@extends('backend.layouts.app')
@section('title', 'رؤساء الأقسام')

@section('content')

<div class="content-header row">
    <div class="content-header-left col-12 mb-2 mt-1">
        <h3 class="pr-1 mb-0">رؤساء الأقسام</h3>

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
                            رؤساء الأقسام
                        </li>
                    </ol>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 col-xs-12">
                @can('head_department.create')
                    <a class="btn btn-outline-primary glow shadow round mr-1 mb-1 pull-right"
                       style="margin-top: -10px;margin-bottom: 5px"
                       href="{{ route('head_department.create') }}">
                        إضافة رئيس قسم
                    </a>
                @endcan
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="clearfix"></div>

    @include('flash::message')

    <div class="clearfix"></div>
    <div class="card">
        <div class="card-body">
            @include('backend.layouts.table')
        </div>
    </div>
</div>
@endsection