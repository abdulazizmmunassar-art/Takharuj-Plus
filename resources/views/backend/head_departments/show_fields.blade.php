<div class="col-sm-12">
    {!! Form::label('name', 'الاسم:') !!}
    <p>{{ $headDepartment->name }}</p>
</div>

<div class="col-sm-12">
    {!! Form::label('colleges_id', 'الكلية:') !!}
    <p>{{ optional($headDepartment->colleges)->name }}</p>
</div>

<div class="col-sm-12">
    {!! Form::label('department_management_id', 'القسم:') !!}
    <p>{{ optional($headDepartment->department)->name }}</p>
</div>

<div class="col-sm-12">
    {!! Form::label('job_number', 'الرقم الوظيفي:') !!}
    <p>{{ $headDepartment->job_number }}</p>
</div>

<div class="col-sm-12">
    {!! Form::label('details', 'التفاصيل:') !!}
    <p>{!! $headDepartment->details !!}</p>
</div>