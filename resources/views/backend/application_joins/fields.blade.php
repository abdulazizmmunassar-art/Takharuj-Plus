



<!-- Students Id Field -->
<div class="form-group col-sm-12">
<div class="row">
        <div class="col-sm-2">
            {!! Form::label('students_id', trans("lang.application_join_students_id").':') !!}
        </div>
        <div class="form-group col-sm-10">
  <?php

    $student=App\Models\students::where('users_id', auth()->user()->id)->first();

           $List=App\Models\students::where('department_management_id', $student->department_management_id)->where('team_leader', 0)->where('team_leader_id', 0)->pluck('name','id')->toArray();
            ?>
           {!! Form::select('students_id', $List, null, ['class' => 'form-control select2', 'required']) !!}

        </div>
    </div>
</div>




<!-- Team Leader Details Field -->
<div class="form-group col-sm-12">
<!-- <div class="form-group col-sm-12 col-lg-12"> -->
    {!! Form::label('team_leader_details', trans("lang.application_join_team_leader_details").':') !!}
    {!! Form::textarea('team_leader_details', null, ['class' => 'form-control summernote', 'required', 'maxlength' => 65535, 'maxlength' => 65535]) !!}
</div>



