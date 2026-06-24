{!! Form::open(['route' => ['head_department.destroy', $id], 'method' => 'delete']) !!}
<div class='btn-group'>
    <a href="{{ route('head_department.show', $id) }}" class='btn btn-sm btn-light-primary'>
        <i class="bx bx-show"></i>
    </a>
    <a href="{{ route('head_department.edit', $id) }}" class='btn btn-sm btn-light-warning'>
        <i class="bx bx-edit"></i>
    </a>
    {!! Form::button('<i class="bx bx-trash"></i>', [
        'type' => 'submit',
        'class' => 'btn btn-sm btn-light-danger',
        'onclick' => "return confirm('هل أنت متأكد؟')"
    ]) !!}
</div>
{!! Form::close() !!}