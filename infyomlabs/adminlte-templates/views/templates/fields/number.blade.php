<!-- {{ $fieldTitle }} Field -->
<div class="form-group col-sm-6">
<div class="row">
        <div class="col-sm-4">
        @if($config->options->localized)
    @{!! Form::label('{{ $fieldName }}', trans("lang.{{ $config->modelNames->snake }}_{{ $fieldName }}").':') !!}
@else
    @{!! Form::label('{{ $fieldName }}', '{{ $fieldTitle }}:') !!}
@endif
        </div>
        <div class="form-group col-sm-8">
        @{!! Form::number('{{ $fieldName }}', null, ['class' => 'form-control'@php if(isset($options)) { echo htmlspecialchars_decode($options); } @endphp]) !!}

        </div>
    </div>
</div>


