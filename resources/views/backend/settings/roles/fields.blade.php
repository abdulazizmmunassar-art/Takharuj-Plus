<div class="row col-12">
<div class="col-6">

<div class="form-group row">
    {!! Form::label('title', 'title:', ['class' => 'col-4 control-label text-right']) !!}
    <div class="col-8">
        {!! Form::text('title', null, ['class' => 'form-control','placeholder'=>
          "title  here"]) !!}

    </div>
</div>

<div class="form-group row ">
    {!! Form::label('name', 'Name:', ['class' => 'col-4 control-label text-right']) !!}
    <div class="col-8">
        {!! Form::text('name', null, ['class' => 'form-control','placeholder'=>
        (Lang::has("lang.role_name_placeholder")) ? trans("lang.role_name_placeholder") : "Name here"]) !!}

    </div>
</div>
<!-- Guard Name Field -->
<div class="form-group row hidden">
    {!! Form::label('guard_name', 'Guard Name:', ['class' => 'col-4 control-label text-right']) !!}
    <div class="col-8">
        {!! Form::text('guard_name','web', ['class' => 'form-control','placeholder'=>
      (Lang::has("lang.role_name_placeholder")) ? trans("lang.role_guard_name_placeholder") : "Name guard_name"]) !!}
        <div class="form-text text-muted">
            {{(Lang::has("lang.role_guard_name_help")) ? trans("lang.role_guard_name_help") : "Insert the guard_name"}}
        </div>
    </div>
</div>
</div>
<div class="col-6">
<div class="form-group row">
    {!! Form::label('default', trans("lang.role_default"),['class' => 'col-4 control-label text-right']) !!}
    <div class="checkbox">
        <label class="col-8 ml-2 form-check-inline">
            {!! Form::hidden('default', 0) !!}
            {!! Form::checkbox('default', 1, null) !!}
        </label>

    </div>
</div>
<!-- Guard Name Field -->
<div class="form-group row">
    {!! Form::label('description', 'description:', ['class' => 'col-4 control-label text-right']) !!}
    <div class="col-8">
        {!! Form::textarea('description', null, ['class' => 'form-control','maxlength' => 255,'maxlength' => 255]) !!}

    </div>
</div>


</div>


</div>
<!-- Submit Field -->
<div class="form-group col-sm-12 text-right">
    <button type="submit" class="btn btn-{{setting('theme_color')}}" ><i class="fa fa-save"></i> {{trans('lang.save')}} {{trans('lang.role')}}</button>
    <a href="{!! route('roles.index') !!}" class="btn btn-default"><i class="fa fa-undo"></i> {{trans('lang.cancel')}}</a>
</div>
