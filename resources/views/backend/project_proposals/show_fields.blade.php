<!-- Title Field -->
<div class="col-sm-12">
{!! Form::label('title', trans("lang.project_proposal_title").':') !!}
    <p>{{ $projectProposal->title }}</p>
</div>

<!-- Details Field -->
<div class="col-sm-12">
{!! Form::label('details', trans("lang.project_proposal_details").':') !!}
    <p>{{ $projectProposal->details }}</p>
</div>

<!-- File Field -->
<div class="col-sm-12">
{!! Form::label('file', trans("lang.project_proposal_file").':') !!}
    <p>{{ $projectProposal->file }}</p>
</div>

<!-- User Id Field -->
<div class="col-sm-12">
{!! Form::label('user_id', trans("lang.project_proposal_user_id").':') !!}
    <p>{{ $projectProposal->user_id }}</p>
</div>

<!-- User Details Field -->
<div class="col-sm-12">
{!! Form::label('user_details', trans("lang.project_proposal_user_details").':') !!}
    <p>{{ $projectProposal->user_details }}</p>
</div>

<!-- Status Field -->
<div class="col-sm-12">
{!! Form::label('status', trans("lang.project_proposal_status").':') !!}
    <p>{{ $projectProposal->status }}</p>
</div>

