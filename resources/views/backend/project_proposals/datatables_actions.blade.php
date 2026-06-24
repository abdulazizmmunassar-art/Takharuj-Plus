{!! Form::open(['route' => ['project_proposal.destroy', $id], 'method' => 'delete']) !!}
<div class='btn-group'>

    @php
        $student = \App\Models\students::where('users_id', auth()->id())->first();
    @endphp

    {{-- العميد / رئيس القسم / الأدمن / المشرف --}}
    @if(auth()->user()->hasRole(['admin', 'dean', 'head_department', 'supervisor']))
        <a href="{{ route('project_proposal.edit', $id) }}" class='btn btn-default btn-xs'>
            <i class="fa fa-edit"></i>
        </a>
    @endif

    {{-- الطالب القائد --}}
    @if(
        auth()->user()->hasRole(['students']) &&
        $student &&
        (int) $student->team_leader === 1 &&
        (int) $team_leader_id === (int) $student->id &&
        (int) $status === 3
    )
        <a href="{{ route('project_proposal.edit', $id) }}" class='btn btn-default btn-xs'>
            <i class="fa fa-edit"></i>
        </a>
    @endif

</div>
{!! Form::close() !!}