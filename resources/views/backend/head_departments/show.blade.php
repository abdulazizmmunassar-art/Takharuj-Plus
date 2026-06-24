@extends('backend.layouts.app')
@section('title', 'عرض رئيس قسم')

@section('content')
<section class="content-header">
    <h1>عرض رئيس قسم</h1>
</section>

<div class="content">
    <div class="card">
        <div class="card-body">
            <div class="row" style="padding-left: 20px">
                @include('backend.head_departments.show_fields')
                <a href="{{ route('head_department.index') }}" class="btn btn-default">رجوع</a>
            </div>
        </div>
    </div>
</div>
@endsection