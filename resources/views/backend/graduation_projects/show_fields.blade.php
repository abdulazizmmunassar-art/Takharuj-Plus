<!-- Name Field -->
<div class="col-sm-12">
    {!! Form::label('name', trans("lang.graduation_projects_name").':') !!}
    <p>{{ $graduationProjects->name }}</p>
</div>

<!-- Details Field -->
<div class="col-sm-12">
    {!! Form::label('details', trans("lang.graduation_projects_details").':') !!}
    <p>{{ $graduationProjects->details }}</p>
</div>


</div>