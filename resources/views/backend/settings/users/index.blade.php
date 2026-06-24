@extends('backend.layouts.app')
@section('title',trans('lang.user_table'))
@section('content')
  @include('flash::message')
  <div class="card">
    <div class="card-header">
      <ul class="nav nav-tabs align-items-end card-header-tabs w-100">
        <li class="nav-item">
          <a class="nav-link active" href="{!! url()->current() !!}"><i class="fa fa-list mr-2"></i>{{trans('lang.user_table')}}</a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="{!! route('users.create') !!}"><i class="fa fa-plus mr-2"></i>{{trans('lang.user_create')}}</a>
        </li>

      {{--   @include('backend.layouts.right_toolbar', compact('dataTable')) --}}
      </ul>
    </div>
    <div class="card-body">
              @include('backend.layouts.table')

    </div>
  </div>
</div>
@endsection

