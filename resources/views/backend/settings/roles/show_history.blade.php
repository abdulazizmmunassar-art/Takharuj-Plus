@extends('backend.layouts.app')
@push('css_lib')
<!-- iCheck -->
<link rel="stylesheet" href="{{asset('plugins/iCheck/flat/blue.css')}}">
<!-- select2 -->
<link rel="stylesheet" href="{{asset('plugins/select2/select2.min.css')}}">
<!-- bootstrap wysihtml5 - text editor -->
<link rel="stylesheet" href="{{asset('plugins/summernote/summernote-bs4.css')}}">
{{--dropzone--}}
<link rel="stylesheet" href="{{asset('plugins/dropzone/bootstrap.min.css')}}">
@endpush
@section('content')
@push('css_lib')
@include('backend.layouts.datatables_css')
@endpush
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
         <h1 class="m-0 text-dark">{{trans('lang.user_plural')}} <small>{{trans('lang.all_operations')}}</small></h1>

      </div><!-- /.col -->
      <div class="col-sm-6">
    
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{url('/')}}"><i class="fa fa-dashboard"></i> {{trans('lang.dashboard')}}</a></li>
            <li class="breadcrumb-item"><a href="{!! route('users.index') !!}">{{trans('lang.user_plural')}}</a>
            </li>
          </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->
<div class="content">
  <div class="clearfix"></div>
  @include('flash::message')
  @include('adminlte-templates::common.errors')
  <div class="clearfix"></div>
   
    <div class="card-body">


      {{Form::open(['url'=>'/LoadOfferPartNumber','id'=>'addonsproductupdate','method'=>'post'])}}
               

       <table id="addons-table" class="table table-striped table-bordered">
  <thead>

    <tr>

    
       {{-- <th>اسم الجدول</th> --}}
      <th>{{trans('lang.operation_type')}}</th>
      <th>{{trans('lang.date_and_time')}}</th>
      <th>{{trans('lang.user_name')}}</th>
      <th>{{trans('lang.note')}}</th>
        
    </tr>
  </thead>
   
    
    @foreach($user as $use )   
    <tr>
 
     <th>{{$use['process_number']}}</th>
    <th>{{$use['Date']}}</th>
    <th>{{$use['id_user']}}</th>
    <th>{{$use['note']}}</th>
     
</tr> 
@endforeach  
</table>
<div class="form-group col-12 text-right">
    <a href="{!! route('roles.index') !!}" class="btn btn-default"><i class="fa fa-undo"></i> {{trans('lang.back')}}</a>
  </div>
 
      {!! Form::close() !!}

     
      {{--  @include('special_offers.table') --}}
      <div class="clearfix"></div>
    </div>
  </div>
</div>
@endsection
 