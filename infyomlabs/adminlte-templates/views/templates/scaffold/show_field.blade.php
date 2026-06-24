<!-- {{ $fieldTitle }} Field -->
<div class="col-sm-12">
@if($config->options->localized)
@{!! Form::label('{{ $fieldName }}', trans("lang.{{ $config->modelNames->snake }}_{{ $fieldName }}").':') !!}
@else
    @{!! Form::label('{{ $fieldName }}', '{{ $fieldTitle }}:') !!}
@endif
    <p>@{{ ${!! $config->modelNames->camel !!}->{!! $fieldName !!} }}</p>
</div>