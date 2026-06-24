{!! Form::open(['route' => ['roles.destroy', $id], 'method' => 'delete']) !!}
<div class='btn-group btn-group-sm'>
    <a href="{{ route('roles.edit', $id) }}" class='btn btn-link'>
        <i class="bx bx-edit"></i>
    </a>
    {!! Form::button('<i class="bx bx-trash"></i>', [
        'type' => 'submit',
        'class' => 'btn btn-link text-danger',
        'onclick' => "return confirm('Are you sure?')"
    ]) !!}
</div>
{!! Form::close() !!}
