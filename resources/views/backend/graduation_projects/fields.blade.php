<!-- Name Field -->
<div class="form-group col-sm-12">
<div class="row">
        <div class="col-sm-2">
            {!! Form::label('name', trans("lang.graduation_projects_name").':') !!}
        </div>
        <div class="form-group col-sm-10">
        {!! Form::text('name', null, ['class' => 'form-control', 'required', 'maxlength' => 255, 'maxlength' => 255]) !!}

        </div>
    </div>
</div>



<!-- Details Field -->
<div class="form-group col-sm-12">
<!-- <div class="form-group col-sm-12 col-lg-12"> -->
    {!! Form::label('details', trans("lang.graduation_projects_details").':') !!}
    {!! Form::textarea('details', null, ['class' => 'form-control summernote', 'required', 'maxlength' => 65535, 'maxlength' => 65535]) !!}
</div>





<!-- File Field -->
<div class="form-group col-sm-6">

        <!-- <div class="col-sm-4">
            {!! Form::label('file', trans("lang.graduation_projects_file").':') !!}
        </div>
        <div class="form-group col-sm-8">
        {!! Form::text('file', null, ['class' => 'form-control', 'required', 'maxlength' => 255, 'maxlength' => 255]) !!}

        </div> -->
         <div class="custom-height-dropzone">
 @include('backend.layouts.UploadMediaWithId',['model'=> (isset($graduation_projects))?$graduation_projects:null ,'fieldname'=>'file','foldername'=>'file',"translable"=>'graduation_projects_file'])

    </div>
</div>

    