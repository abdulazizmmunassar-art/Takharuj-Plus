@extends(backend_dot().'layouts.app')

@section('title',trans('lang.role_edit'))
@section('content')
    @include('adminlte-templates::common.errors')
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
                    <a class="nav-link" href="{!! route('roles.index') !!}"><i class="fa fa-list mr-2"></i>{{trans('lang.role_table')}}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{!! route('roles.edit', $role->id) !!}"><i class="fa fa-pencil mr-2"></i>{{trans('lang.role_edit')}}</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            {!! Form::model($role, ['route' => ['roles.update', $role->id], 'method' => 'patch']) !!}
            <div class="row">
                @include(backend_dot().'settings.roles.fields')
            </div>
        </div>
        {!! Form::close() !!}
        <div class="clearfix"></div>
    </div>
    </div>
@endsection
