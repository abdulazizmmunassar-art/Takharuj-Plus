{{-- @if($customFields)
    <h5 class="col-12 pb-4">{!! trans('lang.main_fields') !!}</h5>
@endif --}}


<div style="flex: 50%;max-width: 50%;padding: 0 4px;" class="column">
    <!-- Name Field -->
          <div class="row">
        <div class="col-sm-4">
           {!! Form::label('name', trans("lang.user_name").':') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::text('name',null , ['class' => 'form-control']) !!}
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

     <div class="row">
        <div class="col-sm-4">
           {!! Form::label('firebase_id', trans("lang.firebase_id").':') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::text('firebase_id',null , ['class' => 'form-control']) !!}
        </div>
    </div>
    <!-- Password Field -->
    <!-- Avalability Field -->

    <div class="row">
         <div class="col-sm-4 col-lg-4">
               {!! Form::label('mobile_verified', trans("lang.mobile_verified"), ['class' => 'control-label  form-check-label text-right']) !!}
        </div>
       <div class="form-group col-sm-6 col-lg-8">
           <div class="radio">
              <label class="ui-check ui-check-md">
                  {!! Form::radio('mobile_verified','1',(isset($user->mobile_verified) && $user->mobile_verified==1) ? true : false, array('id' => 'mobile_verified1','class'=>'has-value','checked'=>'')) !!}
                  <i class="dark-white"></i>
                  {{ trans('lang.active') }}
              </label>
              &nbsp; &nbsp;
              <label class="ui-check ui-check-md">
                  {!! Form::radio('mobile_verified','0',(isset($user->mobile_verified) && $user->mobile_verified==0) ? true : false, array('id' => 'mobile_verified2','class'=>'has-value')) !!}
                  <i class="dark-white"></i>
                  {{ trans('lang.notActive') }}
              </label>
        </div>
     </div>
</div>

<div class="row">
         <div class="col-sm-4 col-lg-4">
               {!! Form::label('email_verified', trans("lang.email_verified"), ['class' => 'control-label  form-check-label text-right']) !!}
        </div>
       <div class="form-group col-sm-6 col-lg-8">
           <div class="radio">
              <label class="ui-check ui-check-md">
                  {!! Form::radio('email_verified','1',(isset($user->email_verified) && $user->email_verified==1) ? true : false, array('id' => 'email_verified1','class'=>'has-value','checked'=>'')) !!}
                  <i class="dark-white"></i>
                  {{ trans('lang.active') }}
              </label>
              &nbsp; &nbsp;
              <label class="ui-check ui-check-md">
                  {!! Form::radio('email_verified','0',(isset($user->email_verified) && $user->email_verified==0) ? true : false, array('id' => 'email_verified2','class'=>'has-value')) !!}
                  <i class="dark-white"></i>
                  {{ trans('lang.notActive') }}
              </label>
        </div>
     </div>
</div>


   @if(isset($user))

    <div class="row">
        <div class="col-sm-4">
           {!! Form::label('change_password', trans("lang.change_password").':') !!}
        </div>
        <div class="form-group col-sm-8">
             <div class="radio">
                            <label class="ui-check ui-check-md">
                                {!! Form::radio('change_password',1,false, array('id' => 'change_password1','class'=>'has-value','onclick'=>'document.getElementById("password_input").style.display="block";')) !!}
                                <i class="dark-white"></i>
                                {{ trans('lang.yes') }}
                            </label>
                            &nbsp; &nbsp;
                            <label class="ui-check ui-check-md">
                                {!! Form::radio('change_password',0,true, array('id' => 'change_password2','class'=>'has-value','onclick'=>'document.getElementById("password_input").style.display="none";')) !!}
                                <i class="dark-white"></i>
                                {{ trans('lang.no') }}
                            </label>


                        </div>
        </div>
    </div>


  @endif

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
             {!! Form::textarea('about_me', null,  ['class' => 'form-control','placeholder'=>  trans("lang.user_about_me")]) !!}
        </div>
    </div>

 <div class="row">
        <div class="col-sm-4">
           {!! Form::label('roles[]', trans("lang.users_roles").':') !!}
        </div>
        <div class="form-group col-sm-8">
              {!! Form::select('roles[]', $role, $rolesSelected, ['class' => 'select2 form-control' , 'multiple'=>'multiple']) !!}
        </div>
    </div>
<!-- Roles Field -->
{{--  <div class="form-group bordered-input w-100">
                    <div class="form-group pl-0  d-flex">
                        {!! Form::checkbox('is_subscribed',$isSubscribed,$isSubscribed, ['id' => 'webNotification']) !!}
                        &nbsp;<lable for="is_subscribed" class="mb-0">Enable Web Notification</lable>
                    </div>
  </div>
 --}}
</div>
<hr>

<!-- Submit Field -->
<div class="form-group col-12 text-right">
    <button type="submit" class="btn btn-{{setting('theme_color')}}"><i class="fa fa-save"></i> {{trans('lang.save')}} {{trans('lang.user')}}</button>
    <a href="{!! route('users.index') !!}" class="btn btn-default"><i class="fa fa-undo"></i> {{trans('lang.cancel')}}</a>
</div>
