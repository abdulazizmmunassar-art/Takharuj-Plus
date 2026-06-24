<!-- Title Field -->
<div class="form-group col-sm-12">
<div class="row">
        <div class="col-sm-2">
            {!! Form::label('title', trans("lang.project_discussion_title").':') !!}
        </div>
        <div class="form-group col-sm-10">
        {!! Form::text('title', null, ['class' => 'form-control', 'required', 'maxlength' => 255, 'maxlength' => 255]) !!}

        </div>
    </div>
</div>



<!-- Details Field -->
<div class="form-group col-sm-12">
<!-- <div class="form-group col-sm-12 col-lg-12"> -->
    {!! Form::label('details', trans("lang.project_discussion_details").':') !!}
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
<!-- <div class="form-group col-sm-6">

       <div class="custom-height-dropzone">
 @include('backend.layouts.UploadMediaWithId',['model'=> (isset($image))?$image:null ,'fieldname'=>'file','foldername'=>'file',"translable"=>'file'])
</div>
</div> -->
<div class="form-group col-sm-6">
   <div class="form-group">
        <label for="file">اختر ملفاً:</label>
        <div class="file-upload-area">
            <input type="file" name="file" id="file" class="form-control" required>
        </div>
    </div>
    </div>
<style>
.upload-form {
    max-width: 400px; /* عرض النموذج */
    margin: 20px auto; /* توسيط النموذج في الصفحة */
}

.file-upload-area {
    border: 2px dashed #007bff; /* خط دائري */
    padding: 20px;
    border-radius: 8px; /* زوايا دائرية */
    text-align: center; /* توسيط النص */
    background-color: #f8f9fa; /* لون الخلفية */
}

.file-upload-area input[type="file"] {
    display: none; /* إخفاء حقل الملف لإظهار منطقة التحميل */
}

.file-upload-area:before {
    content: "اختر ملف"; /* نص يظهر في منطقة التحميل */
    display: inline-block;
    margin-bottom: 10px;
    color: #007bff; /* لون النص */
    cursor: pointer; /* تغيير المؤشر عند التمرير فوق */
}

.file-upload-area:hover {
    background-color: #e2e6ea; /* تغيير لون الخلفية عند التمرير */
}

</style>


