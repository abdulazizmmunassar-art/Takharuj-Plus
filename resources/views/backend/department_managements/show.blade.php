@extends('backend.layouts.app')
@section('title',trans('crud.show').' '.trans('lang.department_management'))
@section('content')



      <div class="content-header row">
                <div class="content-header-left col-12 mb-2 mt-1">
                   <h1 class=" pr-1 mb-0">  {!!trans('lang.department_management_plural') !!}</h1>
                    <div class="row breadcrumbs-top">
                        <div class="col-lg-8 col-md-8 col-xs-12">


                            <div class="breadcrumb-wrapper col-12">
                                <ol class="breadcrumb p-0 mb-0">
                                    <li class="breadcrumb-item"><a href="http://localhost:8181/project_management/public/admin"> <i class="bx bx-home-alt"></i>&nbsp;لوحة التحكم</a>
                                    </li>
                                    <li class="breadcrumb-item">  {!!trans('lang.department_management_plural') !!}</li>
                                    <li class="breadcrumb-item active"> التفاصيل                                    </li>
                                </ol>
                            </div>
                        </div>
                           <div class="col-lg-4 col-md-4  col-xs-12">

                           
                          @can('department_management.index')
          <a href="{{ route('department_management.index') }}" class="btn btn-outline-dark  round  mr-1 mb-1 pull-right">
  الرجوع للقائمة</a>
@endcan
                          \
                           </div>
                    </div>
                </div>
            </div>

    <div class="content">
        <div class="card">
            <div class="card-body">
                <div class="row">
                @include('backend.department_managements.show_fields')
                </div>
            </div>
        </div>
    </div>
    @endsection
