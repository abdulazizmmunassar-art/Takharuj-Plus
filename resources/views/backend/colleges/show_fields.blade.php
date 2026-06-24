<!-- Name Field -->
<div class="col-sm-12">
{!! Form::label('name', trans("lang.colleges_name").':') !!}
    <p>{{ $colleges->name }}</p>
</div>

<!-- Status Field -->
<div class="col-sm-12">
{!! Form::label('status', trans("lang.colleges_status").':') !!}
    <p>{{ $colleges->status }}</p>
</div>

