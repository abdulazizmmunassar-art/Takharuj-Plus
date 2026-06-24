@extends('backend.layouts.app')
@section('title', trans('crud.edit').' '.trans('lang.team'))

@section('content')
<section class="content-header">
    <div class="content-header-left col-12 mb-2 mt-1">
        <h3 class="pr-1 mb-0">تعديل الفريق</h3>

        <div class="row breadcrumbs-top">
            <div class="col-lg-8 col-md-8 col-xs-12">
                <div class="breadcrumb-wrapper col-12">
                    <ol class="breadcrumb p-0 mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminHome') }}">
                                <i class="bx bx-home-alt"></i>&nbsp;لوحة التحكم
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('team.management') }}">إدارة الفرق</a>
                        </li>
                        <li class="breadcrumb-item active">تعديل</li>
                    </ol>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 col-xs-12 text-right">
                <a href="{{ route('team.management') }}" class="btn btn-outline-dark round mr-1 mb-1">
                    الرجوع للقائمة
                </a>
            </div>
        </div>
    </div>
</section>

<div class="content">
    @include('adminlte-templates::common.errors')

    <div class="card">
        <div class="card-header border-bottom">
            <h4 class="card-title mb-0">بيانات الفريق</h4>
            <small class="text-muted">اختر الكلية والقسم ثم ابحث عن الطالب بالاسم أو الرقم الأكاديمي</small>
        </div>

                {!! Form::model($team, ['route' => ['team.updateGroup', $team->id], 'method' => 'patch']) !!}            <div class="card-body">
                <div class="row">
                    @include('backend.teams.fields')
                </div>
            </div>

            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('team.management') }}" class="btn btn-light-secondary">
                    @lang('crud.cancel')
                </a>
                {!! Form::submit('حفظ التعديلات', ['class' => 'btn btn-primary']) !!}
            </div>
        {!! Form::close() !!}
    </div>
</div>
@endsection