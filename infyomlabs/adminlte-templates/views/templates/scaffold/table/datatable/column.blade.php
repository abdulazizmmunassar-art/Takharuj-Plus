@if($config->options->localized)
    '{{ $fieldName }}' => new Column(['title' => trans("lang.{{ $config->modelNames->snake }}_{{ $fieldName }}") , 'data' => '{{ $fieldName }}'])
@else
    '{{ $fieldName }}'
@endif