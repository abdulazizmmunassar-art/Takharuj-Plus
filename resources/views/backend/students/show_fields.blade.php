<!-- Users Id Field -->
<div class="col-sm-12">
{!! Form::label('users_id', trans("lang.students_users_id").':') !!}
    <p>{{ $students->users_id }}</p>
</div>

<!-- Name Field -->
<div class="col-sm-12">
{!! Form::label('name', trans("lang.students_name").':') !!}
    <p>{{ $students->name }}</p>
</div>

<!-- Details Field -->
<div class="col-sm-12">
{!! Form::label('details', trans("lang.students_details").':') !!}
    <p>{{ $students->details }}</p>
</div>

