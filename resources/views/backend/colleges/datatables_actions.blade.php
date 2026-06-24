{!! Form::open(['route' => ['colleges.destroy', $id], 'method' => 'delete']) !!}
<div class='btn-group'>
          @can('colleges.show')
    <a href="{{ route('colleges.show', $id) }}" class='btn btn-default btn-xs'>
        <i class="fa fa-eye"></i>
    </a>
        @endcan

          @can('colleges.edit')
    <a href="{{ route('colleges.edit', $id) }}" class='btn btn-default btn-xs'>
        <i class="fa fa-edit"></i>
    </a>
    @endcan

    @can('colleges.destroy')
    {!! Form::button('<i class="fa fa-trash"></i>', [
        'type' => 'submit',
        'class' => 'btn btn-danger btn-xs',
        'onclick' => "return confirm('Are you sure?')"

    ]) !!}
        @endcan
</div>
{!! Form::close() !!}
