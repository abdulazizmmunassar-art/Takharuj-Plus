<?php

namespace App\Http\Controllers;

use App\Models\projects;
use App\Models\project_task;
use App\Models\students;
use App\Models\supervisor;
use App\Models\team;
use Illuminate\Http\Request;
use Flash;

class project_taskController extends Controller
{
    public function store(Request $request, $projectId)
    {
        $project = projects::find($projectId);

        if (!$project) {
            Flash::error('المشروع غير موجود');
            return redirect()->back();
        }

        if (!$this->isSupervisorForProject($project)) {
            abort(403, 'غير مصرح لك بإضافة مهام لهذا المشروع');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'details' => 'nullable|string',
            'due_date' => 'nullable|date',
            'due_time' => 'nullable',
        ]);

        project_task::create([
            'project_id' => $project->id,
            'created_by' => auth()->id(),
            'title' => $request->title,
            'details' => $request->details,
            'due_date' => $request->due_date,
            'due_time' => $request->due_time,
            'status' => 0,
        ]);

        Flash::success('تمت إضافة المهمة');
        return redirect()->back();
    }

    public function updateStatus(Request $request, $projectId, $taskId)
    {
        $project = projects::find($projectId);

        if (!$project) {
            Flash::error('المشروع غير موجود');
            return redirect()->back();
        }

        $task = project_task::where('project_id', $project->id)->find($taskId);

        if (!$task) {
            Flash::error('المهمة غير موجودة');
            return redirect()->back();
        }

        if (!$this->isTeamMemberOrLeader($project) && !$this->isSupervisorForProject($project)) {
            abort(403, 'غير مصرح لك بتحديث حالة هذه المهمة');
        }

        $request->validate([
            'status' => 'required|in:1,2',
        ]);

        $task->update([
            'status' => (int) $request->status,
        ]);

        Flash::success('تم تحديث حالة المهمة');
        return redirect()->back();
    }

    private function isSupervisorForProject($project): bool
    {
        $super = supervisor::where('users_id', auth()->id())->first();
        return $super && (int) $super->id === (int) $project->supervisor_id;
    }

    private function isTeamMemberOrLeader($project): bool
    {
        $student = students::where('users_id', auth()->id())->first();

        if (!$student) {
            return false;
        }

        $isLeader = (int) $student->id === (int) $project->team_leader_id;

        $isMember = team::where('team_leader_id', $project->team_leader_id)
            ->where('students_id', $student->id)
            ->exists();

        return $isLeader || $isMember;
    }
}