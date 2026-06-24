<!-- Users Id Field -->
<div class="col-sm-12">
{!! Form::label('users_id', trans("lang.dean_users_id").':') !!}
    <p>{{ $dean->users_id }}</p>
</div>

<!-- Name Field -->
<div class="col-sm-12">
{!! Form::label('name', trans("lang.dean_name").':') !!}
    <p>{{ $dean->name }}</p>
</div>

<!-- Details Field -->
<div class="col-sm-12">
{!! Form::label('details', trans("lang.dean_details").':') !!}
    <p>{{ $dean->details }}</p>
</div>

