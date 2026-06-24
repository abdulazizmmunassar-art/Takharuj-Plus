{!! Form::open(['route' => ['permissions.destroy', $id], 'method' => 'delete']) !!}
<div class='btn-group'>
    <a href="{{ route('permissions.show', $id) }}" class='btn btn-default btn-xs'>
        <i class="bx bx-show-alt"></i>
    </a>
    <a href="{{ route('permissions.edit', $id) }}" class='btn btn-default btn-xs'>
        <i class="bx bx-edit-alt"></i>
    </a>
    {!! Form::button('<i class="bx bx-trash-alt"></i>', [
        'type' => 'submit',
        'class' => 'btn btn-danger btn-xs',
        'onclick' => "return confirm('Are you sure?')"
    ]) !!}
</div>
{!! Form::close() !!}
