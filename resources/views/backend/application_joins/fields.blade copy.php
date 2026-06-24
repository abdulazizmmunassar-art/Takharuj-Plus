<!-- Team Leader Id Field -->
<div class="form-group col-sm-6">
<div class="row">
        <div class="col-sm-4">
            {!! Form::label('team_leader_id', trans("lang.application_join_team_leader_id").':') !!}
        </div>
        <div class="form-group col-sm-8">
        {!! Form::number('team_leader_id', null, ['class' => 'form-control', 'required']) !!}

        </div>
    </div>
</div>




<!-- Team Leader Details Field -->
<div class="form-group col-sm-6">
<!-- <div class="form-group col-sm-12 col-lg-12"> -->
    {!! Form::label('team_leader_details', trans("lang.application_join_team_leader_details").':') !!}
    {!! Form::textarea('team_leader_details', null, ['class' => 'form-control summernote', 'required', 'maxlength' => 65535, 'maxlength' => 65535]) !!}
</div>





<!-- Students Id Field -->
<div class="form-group col-sm-6">
<div class="row">
        <div class="col-sm-4">
            {!! Form::label('students_id', trans("lang.application_join_students_id").':') !!}
        </div>
        <div class="form-group col-sm-8">
        {!! Form::number('students_id', null, ['class' => 'form-control', 'required']) !!}

        </div>
    </div>
</div>




<!-- Students Details Field -->
<div class="form-group col-sm-6">
<!-- <div class="form-group col-sm-12 col-lg-12"> -->
    {!! Form::label('students_details', trans("lang.application_join_students_details").':') !!}
    {!! Form::textarea('students_details', null, ['class' => 'form-control summernote', 'required', 'maxlength' => 65535, 'maxlength' => 65535]) !!}
</div>





<!-- Status Field -->
<div class="form-group col-sm-6">
    <div class="form-check">
        {!! Form::hidden('status', 0, ['class' => 'form-check-input']) !!}
        {!! Form::checkbox('status', '1', null, ['class' => 'form-check-input']) !!}
        {!! Form::label('status',  trans("lang.application_join_status").'', ['class' => 'form-check-label']) !!}
    </div>
</div>