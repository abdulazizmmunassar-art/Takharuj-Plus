@php
    use App\Models\dean;
    use App\Models\students;
    use App\Models\supervisor;
    use App\Models\department_management;

    $user = auth()->user();
    $canManage = false;

    if ($user->hasRole('admin')) {
        $canManage = true;
    }

    // العميد: يدير فقط فرق كليته
    elseif ($user->hasRole('dean')) {
        $dean = dean::where('users_id', $user->id)->first();

        if ($dean && optional($team->students)->colleges_id == $dean->colleges_id) {
            $canManage = true;
        }
    }

    // رئيس القسم / المشرف: يدير فقط فرق قسمه
    elseif ($user->hasRole('supervisor')) {
        $supervisor = supervisor::where('users_id', $user->id)->first();

        if ($supervisor) {
            $departmentIds = department_management::where('supervisor_id', $supervisor->id)
                ->pluck('id')
                ->toArray();

            if (in_array(optional($team->students)->department_management_id, $departmentIds)) {
                $canManage = true;
            }
        }
    }

    // الطالب: فقط على فريقه، والأفضل بدون حذف/تعديل إداري
    elseif ($user->hasRole('students')) {
        $student = students::where('users_id', $user->id)->first();

        if ($student) {
            $teamRow = \App\Models\team::where('students_id', $student->id)
                ->orWhere('team_leader_id', $student->id)
                ->first();

            if ($teamRow && $team->team_leader_id == $teamRow->team_leader_id) {
                $canManage = false; // نخليه مشاهدة فقط
            }
        }
    }
@endphp

<div class='btn-group'>
    <a href="{{ route('teams.show', $id) }}" class='btn btn-light btn-sm'>
        <i class="fa fa-eye"></i>
    </a>

    @if($canManage)
        <a href="{{ route('teams.edit', $id) }}" class='btn btn-light btn-sm'>
            <i class="fa fa-edit"></i>
        </a>

        {!! Form::open(['route' => ['teams.destroy', $id], 'method' => 'delete', 'style' => 'display:inline']) !!}
            <button type="submit" class="btn btn-light btn-sm"
                onclick="return confirm('هل أنت متأكد من الحذف؟')">
                <i class="fa fa-trash"></i>
            </button>
        {!! Form::close() !!}
    @endif
</div>