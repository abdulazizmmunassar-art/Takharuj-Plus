<!-- Name Field -->
<div class="form-group col-sm-6">
    <div class="row">
        <div class="col-sm-4">
            {!! Form::label('name', trans("lang.dean_name").':') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::text('name', isset($dean) ? $dean->name : null, ['class' => 'form-control', 'required']) !!}
        </div>
    </div>
</div>

<!-- Email Field -->
<div class="form-group col-sm-6">
    <div class="row">
        <div class="col-sm-4">
            {!! Form::label('email', trans("lang.user_email").':') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::email('email', isset($dean) && isset($dean->User) ? $dean->User->email : null, ['class' => 'form-control', !isset($dean) ? 'required' : '']) !!}
        </div>
    </div>
</div>

<!-- Phone Field -->
<div class="form-group col-sm-6">
    <div class="row">
        <div class="col-sm-4">
            {!! Form::label('phone', trans("lang.phone").':') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::text('phone', isset($dean) && isset($dean->User) ? $dean->User->phone : null, ['class' => 'form-control']) !!}
        </div>
    </div>
</div>

<!-- Password Field -->
<div class="form-group col-sm-6">
    <div class="row">
        <div class="col-sm-4">
            {!! Form::label('password', 'كلمة المرور:') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::password('password', ['class' => 'form-control', !isset($dean) ? 'required' : '']) !!}
            @if(isset($dean))
                <small class="text-muted">اتركها فارغة إذا ما تريد تغيير كلمة المرور</small>
            @endif
        </div>
    </div>
</div>

<!-- College Field -->
<div class="form-group col-sm-6">
    <div class="row">
        <div class="col-sm-4">
            {!! Form::label('colleges_id', trans("lang.department_management_colleges_id").':') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::select('colleges_id', \App\Models\colleges::pluck('name', 'id'), isset($dean) ? $dean->colleges_id : null, ['class' => 'form-control', 'required']) !!}
        </div>
    </div>
</div>

<!-- Job Number Field -->
<div class="form-group col-sm-6">
    <div class="row">
        <div class="col-sm-4">
            {!! Form::label('job_number', trans("lang.job_number").':') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::text('job_number', isset($dean) ? $dean->job_number : null, ['class' => 'form-control']) !!}
        </div>
    </div>
</div>

<!-- Details Field -->
<div class="form-group col-sm-12">
    <div class="row">
        <div class="col-sm-2">
            {!! Form::label('details', trans("lang.dean_details").':') !!}
        </div>
        <div class="form-group col-sm-10">
            {!! Form::textarea('details', isset($dean) ? $dean->details : null, ['class' => 'form-control', 'rows' => 4, 'required']) !!}
        </div>
    </div>
</div>