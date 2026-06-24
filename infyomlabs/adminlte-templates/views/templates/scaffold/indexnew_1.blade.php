@@extends('{{ $config->prefixes->view }}.layouts.app')
@@section('title',trans('lang.$MODEL_NAME_SNAKE$_plural'))
@@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0 text-dark">{{trans('lang.$MODEL_NAME_SNAKE$_plural')}}</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{url('/admin')}}"><i class="fa fa-dashboard"></i> {{trans('lang.dashboard')}}</a></li>
          </li>
          <li class="breadcrumb-item active">{{trans('lang.$MODEL_NAME_SNAKE$_plural')}}</li>
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->

<div class="content">
  <div class="clearfix"></div>
  @@include('flash::message')
  <div class="card">
    <div class="card-header">
      <ul class="nav nav-tabs align-items-end card-header-tabs w-100">
        <li class="nav-item">
          <a class="nav-link active" href="{!! url()->current() !!}"><i class="fa fa-list mr-2"></i>@lang('lang.$MODEL_NAME_SNAKE$_plural')</a>
        </li>
        @@can('{!! $config->prefixes->getRoutePrefixWith('.') !!}{!! $config->modelNames->camelPlural !!}.create')
        <li class="nav-item">
          <a class="nav-link" href="@{{ route('{!! $config->prefixes->getRoutePrefixWith('.') !!}{!! $config->modelNames->camelPlural !!}.create') }}"><i class="fa fa-plus mr-2"></i>
          @if($config->options->localized)
                         @@lang('crud.add_new')
@else
                        Add New
@endif
          </a>
        </li>
        @@endcan
                    

      </ul>
    </div>
    <div class="card-body">
    @@include('{{ $config->prefixes->view }}.layouts.table')
      <div class="clearfix"></div>
    </div>
  </div>
</div>
@@endsection


