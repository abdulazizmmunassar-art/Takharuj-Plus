<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectChatPageController extends Controller
{
    public function index()
{
    $user = auth()->user();

    // 👨‍🎓 الطالب
    if ($user->hasRole('students')) {

        $student = \App\Models\students::where('users_id', $user->id)->first();

        if (!$student) {
            return back()->with('error', 'لا يوجد طالب مرتبط');
        }

        $team_leader_id = ($student->team_leader == 1)
            ? $student->id
            : $student->team_leader_id;

        $project = \App\Models\projects::where('team_leader_id', $team_leader_id)->first();

        if (!$project) {
            return back()->with('error', 'لا يوجد مشروع لهذا الفريق');
        }

        return redirect()->route('projects.chat', $project->id);
    }

    // 👨‍🏫 المشرف
    elseif ($user->hasRole('supervisor')) {

        $super = \App\Models\supervisor::where('users_id', $user->id)->first();

        if (!$super) {
            $projects = collect([]);
        } else {
            $projects = \App\Models\projects::where('supervisor_id', $super->id)->get();
        }

        return view('backend.projects.discussions', compact('projects'));
    }

    // 👑 الأدمن
    else {
        $projects = \App\Models\projects::all();

        return view('backend.projects.discussions', compact('projects'));
    }
}
}
