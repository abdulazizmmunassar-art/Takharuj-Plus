<div class='btn-group'>

    @can('graduation_projects.show')
        <a href="{{ route('graduation_projects.show', $id) }}" class='btn btn-default btn-xs'>
            <i class="fa fa-eye"></i>
        </a>
    @endcan

    @can('graduation_projects.edit')
        <a href="{{ route('graduation_projects.edit', $id) }}" class='btn btn-default btn-xs'>
            <i class="fa fa-edit"></i>
        </a>
    @endcan

    @can('graduation_projects.destroy')
        {!! Form::open([
            'route' => ['graduation_projects.destroy', $id],
            'method' => 'delete',
            'style' => 'display:inline'
        ]) !!}
            {!! Form::button('<i class="fa fa-trash"></i>', [
                'type' => 'submit',
                'class' => 'btn btn-danger btn-xs',
                'onclick' => "return confirm('هل أنت متأكد؟')"
            ]) !!}
        {!! Form::close() !!}
    @endcan

</div>