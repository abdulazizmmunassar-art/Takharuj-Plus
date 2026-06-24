<!-- Team Leader Id Field -->
<div class="form-group col-sm-6">
<div class="row">
        <div class="col-sm-4">
            {!! Form::label('team_leader_id', trans("lang.projects_team_leader_id").':') !!}
        </div>
        <div class="form-group col-sm-8">
        {!! Form::number('team_leader_id', null, ['class' => 'form-control', 'required']) !!}

        </div>
    </div>
</div>




<!-- Title Field -->
<div class="form-group col-sm-6">
<div class="row">
        <div class="col-sm-4">
            {!! Form::label('title', trans("lang.projects_title").':') !!}
        </div>
        <div class="form-group col-sm-8">
        {!! Form::text('title', null, ['class' => 'form-control', 'required', 'maxlength' => 255, 'maxlength' => 255]) !!}

        </div>
    </div>
</div>



<!-- Details Field -->
<div class="form-group col-sm-6">
<!-- <div class="form-group col-sm-12 col-lg-12"> -->
    {!! Form::label('details', trans("lang.projects_details").':') !!}
    {!! Form::textarea('details', null, ['class' => 'form-control summernote', 'required', 'maxlength' => 65535, 'maxlength' => 65535]) !!}
</div>





<!-- File Field -->
<div class="form-group col-sm-6">
<div class="row">
        <div class="col-sm-4">
            {!! Form::label('file', trans("lang.projects_file").':') !!}
        </div>
        <div class="form-group col-sm-8">
        {!! Form::text('file', null, ['class' => 'form-control', 'required', 'maxlength' => 255, 'maxlength' => 255]) !!}

        </div>
    </div>
</div>



<!-- Supervisor Id Field -->
<div class="form-group col-sm-6">
<div class="row">
        <div class="col-sm-4">
            {!! Form::label('supervisor_id', trans("lang.projects_supervisor_id").':') !!}
        </div>
        <div class="form-group col-sm-8">
        {!! Form::number('supervisor_id', null, ['class' => 'form-control', 'required']) !!}

        </div>
    </div>
</div>




<!-- Supervisor Details Field -->
<div class="form-group col-sm-6">
<!-- <div class="form-group col-sm-12 col-lg-12"> -->
    {!! Form::label('supervisor_details', trans("lang.projects_supervisor_details").':') !!}
    {!! Form::textarea('supervisor_details', null, ['class' => 'form-control summernote', 'required', 'maxlength' => 65535, 'maxlength' => 65535]) !!}
</div>





<!-- Status Field -->
<div class="form-group col-sm-6">
    <div class="form-check">
        {!! Form::hidden('status', 0, ['class' => 'form-check-input']) !!}
        {!! Form::checkbox('status', '1', null, ['class' => 'form-check-input']) !!}
        {!! Form::label('status',  trans("lang.projects_status").'', ['class' => 'form-check-label']) !!}
    </div>
</div>