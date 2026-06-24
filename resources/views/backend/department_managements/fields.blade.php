<!-- Colleges Id Field -->
<div class="form-group col-sm-6">
<div class="row">
    <div class="col-sm-3">
        {!! Form::label('colleges_id', 'الكلية:') !!}
    </div>
    <div class="col-sm-9">
        <?php
        $colleges = App\Models\colleges::pluck('name','id')->toArray();
        ?>
        {!! Form::select('colleges_id', $colleges, null, ['class' => 'form-control select2', 'required']) !!}
    </div>
</div>
</div>

<!-- Name Field -->
<div class="form-group col-sm-6">
<div class="row">
    <div class="col-sm-3">
        {!! Form::label('name', 'اسم القسم:') !!}
    </div>
    <div class="col-sm-9">
        {!! Form::text('name', null, ['class' => 'form-control', 'required']) !!}
    </div>
</div>
</div>

<!-- Team Minimum -->
<div class="form-group col-sm-6">
<div class="row">
    <div class="col-sm-4">
        {!! Form::label('team_minimum', 'الحد الأدنى للفريق:') !!}
    </div>
    <div class="col-sm-8">
        {!! Form::number('team_minimum', null, ['class' => 'form-control', 'required']) !!}
    </div>
</div>
</div>

<!-- Team Maximum -->
<div class="form-group col-sm-6">
<div class="row">
    <div class="col-sm-4">
        {!! Form::label('team_maximum', 'الحد الأعلى للفريق:') !!}
    </div>
    <div class="col-sm-8">
        {!! Form::number('team_maximum', null, ['class' => 'form-control', 'required']) !!}
    </div>
</div>
</div>



<!-- Head Department -->
<div class="form-group col-sm-6">
<div class="row">
    
    <div class="col-sm-9">
        <?php
        $heads = App\Models\head_department::with('user')->get()->mapWithKeys(function ($item) {
            return [$item->id => optional($item->user)->name];
        })->toArray();
        ?>
        {!! Form::select('head_department_id', $heads, null, ['class' => 'form-control select2']) !!}
    </div>
</div>
</div>

<!-- Status -->
<div class="form-group col-sm-6">
    <div class="form-check">
        {!! Form::hidden('status', 0) !!}
        {!! Form::checkbox('status', 1, null, ['class' => 'form-check-input']) !!}
        {!! Form::label('status', 'الحالة', ['class' => 'form-check-label']) !!}
    </div>
</div>