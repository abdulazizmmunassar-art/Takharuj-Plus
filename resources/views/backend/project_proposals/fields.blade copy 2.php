<!-- Title Field -->
<div class="form-group col-sm-6">
<div class="row">
        <div class="col-sm-4">
            {!! Form::label('title', trans("lang.project_proposal_title").':') !!}
        </div>
        <div class="form-group col-sm-8">
        {!! Form::text('title', null, ['class' => 'form-control', 'required', 'maxlength' => 255, 'maxlength' => 255]) !!}

        </div>
    </div>
</div>



<!-- Details Field -->
<div class="form-group col-sm-6">
<!-- <div class="form-group col-sm-12 col-lg-12"> -->
    {!! Form::label('details', trans("lang.project_proposal_details").':') !!}
    {!! Form::textarea('details', null, ['class' => 'form-control summernote', 'required', 'maxlength' => 65535, 'maxlength' => 65535]) !!}
</div>





<!-- File Field -->
<!-- <div class="form-group col-sm-6">
<div class="row">
        <div class="col-sm-4">
            {!! Form::label('file', trans("lang.project_proposal_file").':') !!}
        </div>
        <div class="form-group col-sm-8">
        {!! Form::text('file', null, ['class' => 'form-control', 'required', 'maxlength' => 255, 'maxlength' => 255]) !!}

        </div>
    </div>
</div> -->
<div class="form-group col-sm-6">
<!-- <div class="row">
        <div class="col-sm-4">
            {!! Form::label('image', trans("lang.advertisements_image").':') !!}
        </div>
        <div class="form-group col-sm-8">
        {!! Form::text('image', null, ['class' => 'form-control', 'required', 'maxlength' => 255, 'maxlength' => 255]) !!}

        </div>
    </div> -->
       <div class="custom-height-dropzone">
 @include('backend.layouts.UploadMediaWithId',['model'=> (isset($image))?$image:null ,'fieldname'=>'file','foldername'=>'file',"translable"=>'file'])
</div>
</div>


<!-- User Id Field -->
<div class="form-group col-sm-6">
<div class="row">
        <div class="col-sm-4">
            {!! Form::label('user_id', trans("lang.project_proposal_user_id").':') !!}
        </div>
        <div class="form-group col-sm-8">
        {!! Form::number('user_id', null, ['class' => 'form-control', 'required']) !!}

        </div>
    </div>
</div>




<!-- User Details Field -->
<div class="form-group col-sm-6">
<!-- <div class="form-group col-sm-12 col-lg-12"> -->
    {!! Form::label('user_details', trans("lang.project_proposal_user_details").':') !!}
    {!! Form::textarea('user_details', null, ['class' => 'form-control summernote', 'required', 'maxlength' => 65535, 'maxlength' => 65535]) !!}
</div>





<!-- Status Field -->
<div class="form-group col-sm-6">
    <div class="form-check">
        {!! Form::hidden('status', 0, ['class' => 'form-check-input']) !!}
        {!! Form::checkbox('status', '1', null, ['class' => 'form-check-input']) !!}
        {!! Form::label('status',  trans("lang.project_proposal_status").'', ['class' => 'form-check-label']) !!}
    </div>
</div>