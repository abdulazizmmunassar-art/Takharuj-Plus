<div class='btn-group'>
    <a href="{{ route('project_discussion.show', $id) }}" class='btn btn-default btn-xs'>
        <i class="fa fa-eye"></i>
    </a>

    @php
        $student = \App\Models\students::where('users_id', auth()->id())->first();
    @endphp

    @if(auth()->user()->hasRole(['admin', 'dean', 'head_department', 'supervisor']))
        <a href="{{ route('project_discussion.edit', $id) }}" class='btn btn-default btn-xs'>
            <i class="fa fa-edit"></i>
        </a>
    @endif

    @if(
        auth()->user()->hasRole(['students']) &&
        $student &&
        (int) $student->team_leader === 1 &&
        (int) $team_leader_id === (int) $student->id &&
        (int) $status === 2
    )
        <a href="{{ route('project_discussion.edit', $id) }}" class='btn btn-default btn-xs'>
            <i class="fa fa-edit"></i>
        </a>
    @endif
</div>