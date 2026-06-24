@extends(backend_dot().'layouts.app')
@section('title',trans('lang.role_table'))
@section('content')


    @include('flash::message')
    <div class="card">
        <div class="card-header">
            <ul class="nav nav-tabs align-items-end card-header-tabs w-100">
                <li class="nav-item">
                    <a class="nav-link" href="{!! route('permissions.index') !!}"><i class="fa fa-list mr-2"></i>{{trans('lang.permission_table')}}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{!! route('permissions.create') !!}"><i class="fa fa-plus mr-2"></i>{{trans('lang.permission_create')}}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{!! route('roles.index') !!}"><i class="fa fa-list mr-2"></i>{{trans('lang.role_table')}}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{!! route('roles.create') !!}"><i class="fa fa-plus mr-2"></i>{{trans('lang.role_create')}}</a>
                </li>

               {{--  @include(backend_dot().'layouts.right_toolbar', compact('dataTable')) --}}
            </ul>
        </div>

            <div class="card-content">
                <br>
         <div class="card-body card-dashboard">

            @include(backend_dot().'settings.roles.table')

        </div>
      </div>
    </div>
@endsection

