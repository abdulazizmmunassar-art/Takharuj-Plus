<!-- Name Field -->
<div class="form-group">
    {!! Form::label('name', 'Name:') !!}
    <p>{{ $permission->name }}</p>
</div>

<!-- Guard Name Field -->
<div class="form-group">
    {!! Form::label('guard_name', 'Guard Name:') !!}
    <p>{{ $permission->guard_name }}</p>
</div>

<!-- Title Field -->
<div class="form-group">
    {!! Form::label('title ar', 'Title:') !!}
    <p>{{ $permission->title_ar }}</p>
</div>
<!-- Title Field -->
<div class="form-group">
    {!! Form::label('title en', 'Title:') !!}
    <p>{{ $permission->title_en }}</p>
</div>

<!-- Description Field -->
<div class="form-group">
    {!! Form::label('description', 'Description:') !!}
    <p>{{ $permission->description }}</p>
</div>

