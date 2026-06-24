<!-- Title Field -->
<div class="col-sm-12">
{!! Form::label('title', trans("lang.advertisements_title").':') !!}
    <p>{{ $advertisements->title }}</p>
</div>

<!-- Details Field -->
<div class="col-sm-12">
{!! Form::label('details', trans("lang.advertisements_details").':') !!}
    <p>{{ $advertisements->details }}</p>
</div>

<!-- Image Field -->
<div class="col-sm-12">
{!! Form::label('image', trans("lang.advertisements_image").':') !!}
    <p>{{ $advertisements->image }}</p>
</div>

<!-- Status Field -->
<div class="col-sm-12">
{!! Form::label('status', trans("lang.advertisements_status").':') !!}
    <p>{{ $advertisements->status }}</p>
</div>

<!-- Sort Id Field -->
<div class="col-sm-12">
{!! Form::label('sort_id', trans("lang.advertisements_sort_id").':') !!}
    <p>{{ $advertisements->sort_id }}</p>
</div>

