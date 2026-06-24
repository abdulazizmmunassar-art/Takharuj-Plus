<!-- Team Leader Id Field -->
<div class="col-sm-12">
{!! Form::label('team_leader_id', trans("lang.projects_team_leader_id").':') !!}
    <p>{{ $projects->team_leader_id }}</p>
</div>

<!-- Title Field -->
<div class="col-sm-12">
{!! Form::label('title', trans("lang.projects_title").':') !!}
    <p>{{ $projects->title }}</p>
</div>

<!-- Details Field -->
<div class="col-sm-12">
{!! Form::label('details', trans("lang.projects_details").':') !!}
    <p>{{ $projects->details }}</p>
</div>

<!-- File Field -->
<div class="col-sm-12">
{!! Form::label('file', trans("lang.projects_file").':') !!}
    <p>{{ $projects->file }}</p>
</div>

<!-- Supervisor Id Field -->
<div class="col-sm-12">
{!! Form::label('supervisor_id', trans("lang.projects_supervisor_id").':') !!}
    <p>{{ $projects->supervisor_id }}</p>
</div>

<!-- Supervisor Details Field -->
<div class="col-sm-12">
{!! Form::label('supervisor_details', trans("lang.projects_supervisor_details").':') !!}
    <p>{{ $projects->supervisor_details }}</p>
</div>

<!-- Status Field -->
<div class="col-sm-12">
{!! Form::label('status', trans("lang.projects_status").':') !!}
    <p>{{ $projects->status }}</p>
</div>

