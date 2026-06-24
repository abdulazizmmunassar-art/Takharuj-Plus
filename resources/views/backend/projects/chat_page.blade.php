@extends('backend.layouts.app')

@section('content')
<div class="container">

    <h3>مناقشة المشاريع</h3>

    @if($projects->count() == 0)
        <div class="alert alert-warning">
            لا توجد مشاريع حالياً
        </div>
    @endif

    <ul class="list-group">
        @foreach($projects as $project)
            <li class="list-group-item">
                <a href="{{ route('projects.chat', $project->id) }}">
                    {{ $project->title }}
                </a>
            </li>
        @endforeach
    </ul>

</div>
@endsection