<?php

namespace App\Http\Controllers;

use App\Models\projects;
use App\Models\project_message;
use App\Models\students;
use App\Models\supervisor;
use App\Models\team;
use Illuminate\Http\Request;
use Flash;

class project_chatController extends Controller
{
    public function show($projectId)
    {
        $project = projects::with([
            'team_leader',
            'messages.user',
            'tasks.creator'
        ])->find($projectId);

        if (!$project) {
            Flash::error('المشروع غير موجود');
            return redirect()->back();
        }

        if (!$this->canAccessProjectChat($project)) {
            abort(403, 'غير مصرح لك بالدخول إلى شات هذا المشروع');
        }

        $teamMembers = team::with('students')
            ->where('team_leader_id', $project->team_leader_id)
            ->get();

        $isSupervisor = $this->isSupervisorForProject($project);

        return view('backend.projects.chat', compact('project', 'teamMembers', 'isSupervisor'));
    }

    public function store(Request $request, $projectId)
    {
        $project = projects::find($projectId);

        if (!$project) {
            Flash::error('المشروع غير موجود');
            return redirect()->back();
        }

        if (!$this->canAccessProjectChat($project)) {
            abort(403, 'غير مصرح لك بالإرسال في شات هذا المشروع');
        }

        $request->validate([
            'message' => 'nullable|string',
            'file' => 'nullable|mimes:pdf,doc,docx,png,jpg,jpeg|max:2048',
        ]);

        if (!$request->filled('message') && !$request->hasFile('file')) {
            Flash::error('يجب كتابة رسالة أو رفع ملف');
            return redirect()->back();
        }

        $data = [
            'project_id' => $project->id,
            'user_id' => auth()->id(),
            'message' => $request->message,
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $destinationPath = public_path('files/chat');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            $originalFileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $fileName = $originalFileName . '_' . time() . '.' . $extension;

            $file->move($destinationPath, $fileName);
            $data['file'] = $fileName;
        }

        project_message::create($data);

        return redirect()->back();
    }

    private function canAccessProjectChat($project): bool
    {
        $student = students::where('users_id', auth()->id())->first();
        $super = supervisor::where('users_id', auth()->id())->first();

        $isLeader = $student && (int) $student->id === (int) $project->team_leader_id;

        $isMember = false;
        if ($student) {
            $isMember = team::where('team_leader_id', $project->team_leader_id)
                ->where('students_id', $student->id)
                ->exists();
        }

        $isSupervisor = $super && (int) $super->id === (int) $project->supervisor_id;

        return $isLeader || $isMember || $isSupervisor;
    }

    private function isSupervisorForProject($project): bool
    {
        $super = supervisor::where('users_id', auth()->id())->first();
        return $super && (int) $super->id === (int) $project->supervisor_id;
    }
}