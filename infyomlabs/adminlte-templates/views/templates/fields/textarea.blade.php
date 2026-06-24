<!-- {{ $fieldTitle }} Field -->
<div class="form-group col-sm-6">
<!-- <div class="form-group col-sm-12 col-lg-12"> -->
@if($config->options->localized)
    @{!! Form::label('{{ $fieldName }}', trans("lang.{{ $config->modelNames->snake }}_{{ $fieldName }}").':') !!}
@else
    @{!! Form::label('{{ $fieldName }}', '{{ $fieldTitle }}:') !!}
@endif
    @{!! Form::textarea('{{ $fieldName }}', null, ['class' => 'form-control summernote'@php if(isset($options)) { echo htmlspecialchars_decode($options); } @endphp]) !!}
</div>



