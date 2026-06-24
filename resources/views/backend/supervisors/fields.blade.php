


<div style="flex: 50%;max-width: 50%;padding: 0 4px;" class="column">
    <!-- Colleges Id Field -->
       <div class="row">
        <div class="col-sm-4">
               {!! Form::label('colleges_id', trans("lang.department_management_colleges_id").':') !!}
     
        </div>
        <div class="form-group col-sm-8">
            <?php
           $List=array(0=>trans("lang.select"))+App\Models\colleges::pluck('name','id')->toArray();
            ?>
           {!! Form::select('colleges_id', $List, null, ['class' => 'form-control select2', 'required']) !!}

        </div>
    </div>

    <!-- Name Field -->
          <div class="row">
        <div class="col-sm-4">
           {!! Form::label('name', trans("lang.user_name").':') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::text('name',null , ['class' => 'form-control']) !!}
        </div>
    </div>

    
           <!-- Name Field -->
          <div class="row">
        <div class="col-sm-4">
           {!! Form::label('job_number', trans("lang.job_number").':') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::number('job_number',null , ['class' => 'form-control']) !!}
        </div>
    </div>

      <div class="row">
        <div class="col-sm-4">
           {!! Form::label('email', trans("lang.email").':') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::email('email',null , ['class' => 'form-control']) !!}
        </div>
    </div>
   <div class="row">
        <div class="col-sm-4">
           {!! Form::label('phone', trans("lang.phone").':') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::text('phone',null , ['class' => 'form-control']) !!}
        </div>
    </div>

 <div class="row">
        <div class="col-sm-4">
           {!! Form::label('address', trans("lang.address").':') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::text('address',null , ['class' => 'form-control']) !!}
        </div>
    </div>

  
    <!-- Password Field -->





    <div id="password_input" style="display:{{ (isset($user))?'none':'' }};">

         <div class="row">
        <div class="col-sm-4">
           {!! Form::label('password', trans("lang.user_password").':') !!}
        </div>
        <div class="form-group col-sm-8">
             {!! Form::password('password', ['class' => 'form-control','placeholder'=>  trans("lang.user_password_placeholder")]) !!}
        </div>
    </div>

  </div>
</div>
<div style="flex: 50%;max-width: 50%;padding: 0 4px;" class="column">
    <!-- $FIELD_NAME_TITLE$ Field -->

        <div class="custom-height-dropzone">
 @include('backend.layouts.UploadMediaWithId',['model'=> (isset($user))?$user:null ,'fieldname'=>'photo','foldername'=>'users'])

</div>


 <div class="row">
        <div class="col-sm-4">
           {!! Form::label('about_me', trans("lang.user_about_me").':') !!}
        </div>
        <div class="form-group col-sm-8">
             {!! Form::textarea('details', null,  ['class' => 'form-control','placeholder'=>  trans("lang.user_about_me")]) !!}
        </div>
    </div>



</div>


<!-- users_id
name
details -->
