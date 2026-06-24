<!-- Name Field -->
<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
<div class="form-group row">
    {!! Form::label('title', 'title:', ['class' => 'col-sm-3 control-label text-right']) !!}
    <div class="col-sm-9">
        {!! Form::text('title_ar', null, ['class' => 'form-control','placeholder'=>
          "عنوان  الصلاحية "]) !!}

    </div>
</div>
<!-- Name Field -->
<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
<div class="form-group row">
    {!! Form::label('title', 'title:', ['class' => 'col-sm-3 control-label text-right']) !!}
    <div class="col-sm-9">
        {!! Form::text('title_en', null, ['class' => 'form-control','placeholder'=>
          "عنوان  الصلاحية "]) !!}

    </div>
</div>
<div class="form-group row">
    {!! Form::label('name', 'Name:', ['class' => 'col-sm-3 control-label text-right']) !!}
    <div class="col-sm-9">
        {!! Form::text('name', null, ['class' => 'form-control','placeholder'=>trans("lang.permission_name_placeholder")]) !!}

    </div>
</div>

<!-- Guard Name Field -->
<div class="form-group row">
    {!! Form::label('guard_name', 'Guard Name:', ['class' => 'col-sm-3 control-label text-right']) !!}
    <div class="col-sm-9">
        {!! Form::text('guard_name',(isset($permission))?$permission->guard_name:'web', ['class' => 'form-control','placeholder'=>
        (Lang::has("lang.permission_name_placeholder")) ? trans("lang.permission_guard_name_placeholder") : "Name guard_name"]) !!}
        <small class="form-text text-muted">
            {{(Lang::has("lang.permission_guard_name_help")) ? trans("lang.permission_guard_name_help") : "Insert the guard_name"}}
        </small>
    </div>
</div>
<!-- Out Of Stock Field -->
@if(!isset($permission))
<div class="row">
         <div class="col-sm-4 col-lg-4">
               {!! Form::label('AllPrivliage', trans("lang.generateAllPrivliage"), ['class' => 'control-label  form-check-label text-right']) !!}
        </div>
       <div class="form-group col-sm-6 col-lg-8">
           <div class="radio">
              <label class="ui-check ui-check-md">
                  {!! Form::radio('AllPrivliage',1,true, array('id' => 'AllPrivliage1','class'=>'has-value','checked'=>'')) !!}
                  <i class="dark-white"></i>
                  {{ trans('lang.yes') }}
              </label>
              &nbsp; &nbsp;
              <label class="ui-check ui-check-md">
                  {!! Form::radio('AllPrivliage',0,false, array('id' => 'issub_agent2','class'=>'has-value')) !!}
                  <i class="dark-white"></i>
                  {{ trans('lang.no') }}
              </label>
        </div>
     </div>
</div>


@endif
<!-- Guard Name Field -->
<div class="form-group row">
    {!! Form::label('description', 'description:', ['class' => 'col-sm-3 control-label text-right']) !!}
    <div class="col-sm-9">
        {!! Form::textarea('description', null, ['class' => 'form-control','maxlength' => 255,'maxlength' => 255]) !!}

    </div>
</div>
</div>
<!-- Submit Field -->
<div class="form-group col-sm-12 text-right">
    <button type="submit" class="btn btn-{{setting('theme_color')}}"><i class="fa fa-save"></i> {{trans('lang.save')}} {{trans('lang.permission')}}</button>
    <a href="{!! route('permissions.index') !!}" class="btn btn-default"><i class="fa fa-undo"></i> {{trans('lang.cancel')}}</a>
</div>
