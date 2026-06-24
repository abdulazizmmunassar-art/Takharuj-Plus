<!-- Name Field -->
<div class="form-group col-sm-6">
<div class="row">
        <div class="col-sm-4">
            {!! Form::label('name', trans("lang.colleges_name").':') !!}
        </div>
        <div class="form-group col-sm-8">
        {!! Form::text('name', null, ['class' => 'form-control', 'required', 'maxlength' => 255, 'maxlength' => 255]) !!}

        </div>
    </div>
</div>



<!-- Status Field -->
<div class="form-group col-sm-6">
    <div class="form-check">
        {!! Form::hidden('status', 0, ['class' => 'form-check-input']) !!}
        {!! Form::checkbox('status', '1', null, ['class' => 'form-check-input']) !!}
        {!! Form::label('status',  trans("lang.colleges_status").'', ['class' => 'form-check-label']) !!}
    </div>
</div>