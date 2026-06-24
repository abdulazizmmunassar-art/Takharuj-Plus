<!-- Users Id Field -->
<div class="col-sm-12">
{!! Form::label('users_id', trans("lang.supervisor_users_id").':') !!}
    <p>{{ $supervisor->users_id }}</p>
</div>

<!-- Name Field -->
<div class="col-sm-12">
{!! Form::label('name', trans("lang.supervisor_name").':') !!}
    <p>{{ $supervisor->name }}</p>
</div>

<!-- Details Field -->
<div class="col-sm-12">
{!! Form::label('details', trans("lang.supervisor_details").':') !!}
    <p>{{ $supervisor->details }}</p>
</div>

