<!-- Team Leader Id Field -->
<div class="col-sm-12">
{!! Form::label('team_leader_id', trans("lang.project_discussion_team_leader_id").':') !!}
    <p>{{ $projectDiscussion->team_leader_id }}</p>
</div>

<!-- Title Field -->
<div class="col-sm-12">
{!! Form::label('title', trans("lang.project_discussion_title").':') !!}
    <p>{{ $projectDiscussion->title }}</p>
</div>

<!-- Details Field -->
<div class="col-sm-12">
{!! Form::label('details', trans("lang.project_discussion_details").':') !!}
    <p>{{ $projectDiscussion->details }}</p>
</div>

<!-- File Field -->
<div class="col-sm-12">
{!! Form::label('file', trans("lang.project_discussion_file").':') !!}
    <p>{{ $projectDiscussion->file }}</p>
</div>

<!-- Supervisor Id Field -->
<div class="col-sm-12">
{!! Form::label('supervisor_id', trans("lang.project_discussion_supervisor_id").':') !!}
    <p>{{ $projectDiscussion->supervisor_id }}</p>
</div>

<!-- Supervisor Details Field -->
<div class="col-sm-12">
{!! Form::label('supervisor_details', trans("lang.project_discussion_supervisor_details").':') !!}
    <p>{{ $projectDiscussion->supervisor_details }}</p>
</div>

<!-- Status Field -->
<div class="col-sm-12">
{!! Form::label('status', trans("lang.project_discussion_status").':') !!}
    <p>{{ $projectDiscussion->status }}</p>
</div>

