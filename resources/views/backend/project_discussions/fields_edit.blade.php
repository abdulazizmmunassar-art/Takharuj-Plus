
<!-- Details Field -->
<div class="form-group col-sm-12">
<!-- <div class="form-group col-sm-12 col-lg-12"> -->
    {!! Form::label('supervisor_details', trans("lang.project_discussion_supervisor_details").':') !!}
    {!! Form::textarea('supervisor_details', null, ['class' => 'form-control summernote', 'required', 'maxlength' => 65535, 'maxlength' => 65535]) !!}
</div>



