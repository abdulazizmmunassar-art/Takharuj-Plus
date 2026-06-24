<!-- Team Leader Id Field -->
<div class="col-sm-12">
{!! Form::label('team_leader_id', trans("lang.application_join_team_leader_id").':') !!}
    <p>{{ $applicationJoin->team_leader_id }}</p>
</div>

<!-- Team Leader Details Field -->
<div class="col-sm-12">
{!! Form::label('team_leader_details', trans("lang.application_join_team_leader_details").':') !!}
    <p>{{ $applicationJoin->team_leader_details }}</p>
</div>

<!-- Students Id Field -->
<div class="col-sm-12">
{!! Form::label('students_id', trans("lang.application_join_students_id").':') !!}
    <p>{{ $applicationJoin->students_id }}</p>
</div>

<!-- Students Details Field -->
<div class="col-sm-12">
{!! Form::label('students_details', trans("lang.application_join_students_details").':') !!}
    <p>{{ $applicationJoin->students_details }}</p>
</div>

<!-- Status Field -->
<div class="col-sm-12">
{!! Form::label('status', trans("lang.application_join_status").':') !!}
    <p>{{ $applicationJoin->status }}</p>
</div>

