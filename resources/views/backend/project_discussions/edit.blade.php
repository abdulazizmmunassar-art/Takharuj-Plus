@extends('backend.layouts.app')
@section('title',trans('crud.edit').' '.trans('lang.project_discussion'))
@section('content')


       <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h3> 
                                            @lang('crud.edit_new') {!!trans('lang.project_discussion') !!}
                    
                    </h3>
                </div>

                       <div class="col-lg-8 col-md-8 col-xs-12">


                            <div class="breadcrumb-wrapper col-12">
                                <ol class="breadcrumb p-0 mb-0">
                                 <li class="breadcrumb-item"><a href="http://localhost:8181/project_management/public/admin"> <i class="bx bx-home-alt"></i>&nbsp;لوحة التحكم</a>
                                    </li>
                                    <li class="breadcrumb-item"> {!!trans('lang.project_discussion_plural') !!}</li>
                                    <li class="breadcrumb-item active"> تعديل                                    </li>
                                </ol>
                            </div>
                        </div>
                          <div class="col-lg-4 col-md-4  col-xs-12">

                          @can('project_discussion.index')
          <a href="{{ route('project_discussion.index') }}" class="btn btn-outline-dark  round  mr-1 mb-1 pull-right">
  الرجوع للقائمة</a>
@endcan
            
                           </div>
            </div>
        </div>
    </section>


   
   
    <div class="content ">

@include('adminlte-templates::common.errors')

<div class="card">

    {!! Form::model($projectDiscussion, ['route' => ['project_discussion.update', $projectDiscussion->id], 'method' => 'patch']) !!}

    <div class="card-body">
        <div class="row">
            @include('backend.project_discussions.fields_edit')
        </div>
    </div>

    <div class="card-footer">
        {!! Form::submit('Save', ['class' => 'btn btn-primary']) !!}
        <a href="{{ route('project_discussion.index') }}" class="btn btn-default"> @lang('crud.cancel') </a>
    </div>

    {!! Form::close() !!}

</div>
</div>

   @endsection




  