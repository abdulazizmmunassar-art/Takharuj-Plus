<div class="btn-group" role="group">
    <a href="{{ $showUrl }}" class="btn btn-sm btn-light-primary">
        <i class="bx bx-show"></i>
    </a>

    <a href="{{ $editUrl }}" class="btn btn-sm btn-light-warning">
        <i class="bx bx-edit"></i>
    </a>

    {!! Form::open(['route' => ['team.destroy', $firstRow->id], 'method' => 'delete', 'style' => 'display:inline']) !!}
        <button type="submit" class="btn btn-sm btn-light-danger" onclick="return confirm('هل أنت متأكد؟')">
            <i class="bx bx-trash"></i>
        </button>
    {!! Form::close() !!}
</div>