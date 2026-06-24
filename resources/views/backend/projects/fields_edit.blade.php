
<!-- Students Id Field -->
<div class="form-group col-sm-12">
<div class="row">
        <div class="col-sm-2">
            {!! Form::label('status', trans("lang.application_join_status").':') !!}
        </div>
        <div class="form-group col-sm-10">
  <?php
           $List = [
    1 => 'أكتمل المشروع',
    // يمكنك إضافة المزيد من البيانات هنا
]; ?>
           {!! Form::select('status', $List, null, ['class' => 'form-control select2', 'required']) !!}

        </div>
    </div>
</div>

<!-- User Details Field -->
<div class="form-group col-sm-12">
<!-- <div class="form-group col-sm-12 col-lg-12"> -->
    {!! Form::label('supervisor_details', trans("lang.projects_supervisor_details").':') !!}
    {!! Form::textarea('supervisor_details', null, ['class' => 'form-control summernote', 'required', 'maxlength' => 65535, 'maxlength' => 65535]) !!}
</div>



