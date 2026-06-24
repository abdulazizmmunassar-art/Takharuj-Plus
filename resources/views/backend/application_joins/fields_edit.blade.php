
<!-- Students Id Field -->
<div class="form-group col-sm-12">
<div class="row">
        <div class="col-sm-2">
            {!! Form::label('status', trans("lang.application_join_status").':') !!}
        </div>
        <div class="form-group col-sm-10">
  <?php
           $List = [
    1 => 'قبول الدعوة',
    2 => 'رفض الدعوة',
    // يمكنك إضافة المزيد من البيانات هنا
]; ?>
           {!! Form::select('status', $List, null, ['class' => 'form-control select2', 'required']) !!}

        </div>
    </div>
</div>


<!-- Students Details Field -->
<div class="form-group col-sm-12">
<!-- <div class="form-group col-sm-12 col-lg-12"> -->
    {!! Form::label('students_details', trans("lang.application_join_students_details").':') !!}
    {!! Form::textarea('students_details', null, ['class' => 'form-control summernote', 'required', 'maxlength' => 65535, 'maxlength' => 65535]) !!}
</div>

