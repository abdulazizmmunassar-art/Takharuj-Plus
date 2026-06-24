<!-- Name Field -->
<div class="form-group col-sm-6">
    <div class="row">
        <div class="col-sm-4">
            {!! Form::label('name', 'الاسم:') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::text('name', isset($headDepartment) ? $headDepartment->name : null, ['class' => 'form-control', 'required']) !!}
        </div>
    </div>
</div>

<!-- Email Field -->
<div class="form-group col-sm-6">
    <div class="row">
        <div class="col-sm-4">
            {!! Form::label('email', 'البريد الإلكتروني:') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::email('email', isset($headDepartment) && isset($headDepartment->User) ? $headDepartment->User->email : null, ['class' => 'form-control', !isset($headDepartment) ? 'required' : '']) !!}
        </div>
    </div>
</div>

<!-- Phone Field -->
<div class="form-group col-sm-6">
    <div class="row">
        <div class="col-sm-4">
            {!! Form::label('phone', 'رقم الهاتف:') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::text('phone', isset($headDepartment) && isset($headDepartment->User) ? $headDepartment->User->phone : null, ['class' => 'form-control']) !!}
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
            {!! Form::password('password', ['class' => 'form-control', !isset($headDepartment) ? 'required' : '']) !!}
            @if(isset($headDepartment))
                <small class="text-muted">اتركها فارغة إذا ما تريد تغيير كلمة المرور</small>
            @endif
        </div>
    </div>
</div>

<!-- College Field -->
<div class="form-group col-sm-6">
    <div class="row">
        <div class="col-sm-4">
            {!! Form::label('colleges_id', 'الكلية:') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::select('colleges_id', $colleges ?? [], isset($headDepartment) ? $headDepartment->colleges_id : null, ['class' => 'form-control', 'required']) !!}
        </div>
    </div>
</div>


<!-- Job Number Field -->
<div class="form-group col-sm-6">
    <div class="row">
        <div class="col-sm-4">
            {!! Form::label('job_number', 'الرقم الوظيفي:') !!}
        </div>
        <div class="form-group col-sm-8">
            {!! Form::text('job_number', isset($headDepartment) ? $headDepartment->job_number : null, ['class' => 'form-control']) !!}
        </div>
    </div>
</div>

<!-- Details Field -->
<div class="form-group col-sm-12">
    <div class="row">
        <div class="col-sm-2">
            {!! Form::label('details', 'التفاصيل:') !!}
        </div>
        <div class="form-group col-sm-10">
            {!! Form::textarea('details', isset($headDepartment) ? $headDepartment->details : null, ['class' => 'form-control', 'rows' => 4, 'required']) !!}
        </div>
    </div>
</div>