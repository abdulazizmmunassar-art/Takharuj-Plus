<!-- Title Field -->
<div class="form-group col-sm-12">
<div class="row">
        <div class="col-sm-2">
            {!! Form::label('title', trans("lang.advertisements_title").':') !!}
        </div>
        <div class="form-group col-sm-10">
        {!! Form::text('title', null, ['class' => 'form-control', 'required', 'maxlength' => 255, 'maxlength' => 255]) !!}

        </div>
    </div>
</div>



<!-- Details Field -->
<div class="form-group col-sm-12">
<!-- <div class="form-group col-sm-12 col-lg-12"> -->
    {!! Form::label('details', trans("lang.advertisements_details").':') !!}
    {!! Form::textarea('details', null, ['class' => 'form-control summernote', 'required', 'maxlength' => 65535, 'maxlength' => 65535]) !!}
</div>





<!-- Image Field -->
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
 @include('backend.layouts.UploadMediaWithId',['model'=> (isset($image))?$image:null ,'fieldname'=>'image','foldername'=>'image',"translable"=>'advertisements_image'])
</div>
</div>


  

<!-- Status Field -->
<div class="form-group col-sm-6">
    <div class="form-check">
        {!! Form::hidden('status', 0, ['class' => 'form-check-input']) !!}
        {!! Form::checkbox('status', '1', null, ['class' => 'form-check-input']) !!}
        {!! Form::label('status',  trans("lang.advertisements_status").'', ['class' => 'form-check-label']) !!}
    </div>
</div>

<!-- Sort Id Field -->
<div class="form-group col-sm-6">
<div class="row">
        <div class="col-sm-4">
            {!! Form::label('sort_id', trans("lang.advertisements_sort_id").':') !!}
        </div>
        <div class="form-group col-sm-8">
        {!! Form::number('sort_id', null, ['class' => 'form-control', 'required']) !!}

        </div>
    </div>
</div>


