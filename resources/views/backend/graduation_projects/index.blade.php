@extends('backend.layouts.app')
@section('title',trans('lang.graduation_projects'))
@section('content')


  <div class="content-header row">
                <div class="content-header-left col-12 mb-2 mt-1">
                   <h3 class=" pr-1 mb-0"> {!!trans('lang.graduation_projects_plural') !!}</h3>
                    <div class="row breadcrumbs-top">
                        <div class="col-lg-8 col-md-8 col-xs-12">


                            <div class="breadcrumb-wrapper col-12">
                                <ol class="breadcrumb p-0 mb-0">
                                    <li class="breadcrumb-item"><a href="http://localhost:8181/project_management/public/admin"><i class="bx bx-home-alt"></i>&nbsp;لوحة التحكم</a>
                                    </li>
                                    <li class="breadcrumb-item"> {!!trans('lang.graduation_projects_plural') !!}
                                    </li>
                                     <li class="breadcrumb-item active"> الرئيسية
                                    </li>
                                </ol>
                            </div>
                        </div>
                           <div class="col-lg-4 col-md-4  col-xs-12">
                       




                       
  @can('graduation_projects.create')
  <a class=" btn btn-outline-primary glow shadow round mr-1 mb-1 pull-right" style="margin-top: -10px;margin-bottom: 5px" href="{{ route('graduation_projects.create') }}">
                     @lang('crud.add_new')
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
        <div class="text-center">

        </div>
    </div>
    @endsection