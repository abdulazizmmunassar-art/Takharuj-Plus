<!-- Colleges Id Field -->
<div class="col-sm-12">
{!! Form::label('colleges_id', trans("lang.department_management_colleges_id").':') !!}
    <p>{{ $departmentManagement->colleges_id }}</p>
</div>

<!-- Name Field -->
<div class="col-sm-12">
{!! Form::label('name', trans("lang.department_management_name").':') !!}
    <p>{{ $departmentManagement->name }}</p>
</div>

<!-- Status Field -->
<div class="col-sm-12">
{!! Form::label('status', trans("lang.department_management_status").':') !!}
    <p>{{ $departmentManagement->status }}</p>
</div>

