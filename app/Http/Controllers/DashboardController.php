<?php

namespace App\Http\Controllers;

use App\Models\students;
use App\Models\supervisor;
use App\Models\projects;
use App\Models\project_proposal;
use App\Models\team;
use App\Models\colleges;
use App\Models\project_discussion;
use App\Models\department_management;
use App\Models\dean;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function HomePage()
    {
        $user = auth()->user();

        if ($user->hasRole('students')) {
            $student = students::where('users_id', $user->id)->first();

            $collegeName = '--';
            $departmentName = '--';
            $teamRole = '--';
            $projectTitle = '--';
            $projectStatus = '--';
            $supervisorName = '--';
            $proposalTitle = '--';
            $proposalStatus = '--';
            $teamMembers = collect();

            if ($student) {
                $college = colleges::find($student->colleges_id);
                $department = department_management::find($student->department_management_id);

                $collegeName = $college->name ?? '--';
                $departmentName = $department->name ?? '--';
                $teamRole = $student->team_leader ? 'قائد فريق' : 'عضو فريق';

                $leaderId = $student->team_leader
                    ? $student->id
                    : team::where('students_id', $student->id)->value('team_leader_id');

                if ($leaderId) {
                    $project = projects::with('supervisor')
                        ->where('team_leader_id', $leaderId)
                        ->latest()
                        ->first();

                    $proposal = project_proposal::where('team_leader_id', $leaderId)
                        ->latest()
                        ->first();

                    if ($project) {
                        $projectTitle = $project->title ?? '--';

                        if ((int) $project->status === 1) {
                            $projectStatus = 'نشط';
                        } elseif ((int) $project->status === 0) {
                            $projectStatus = 'غير نشط';
                        } else {
                            $projectStatus = '--';
                        }

                        $supervisorName = optional($project->supervisor)->name ?? '--';
                    }

                    if ($proposal) {
                        $proposalTitle = $proposal->title ?? '--';

                        if ((int) $proposal->status === 0) {
                            $proposalStatus = 'جديد';
                        } elseif ((int) $proposal->status === 1) {
                            $proposalStatus = 'مقبول';
                        } elseif ((int) $proposal->status === 2) {
                            $proposalStatus = 'مرفوض';
                        } elseif ((int) $proposal->status === 3) {
                            $proposalStatus = 'تعديل';
                        } else {
                            $proposalStatus = '--';
                        }
                    }

                    $teamMembers = students::where('id', $leaderId)
                        ->orWhereIn('id', team::where('team_leader_id', $leaderId)->pluck('students_id'))
                        ->get();
                }
            }

            return view('backend.students.dashboard', compact(
                'student',
                'collegeName',
                'departmentName',
                'teamRole',
                'projectTitle',
                'projectStatus',
                'supervisorName',
                'proposalTitle',
                'proposalStatus',
                'teamMembers'
            ));
        }
        if ($user->hasRole('head_department')) {
    $head = \App\Models\head_department::where('users_id', $user->id)->first();

    $headCollegeName = '--';
    $headDepartmentName = '--';
    $headStudentsCount = 0;
    $headTeamsCount = 0;
    $headProjectsCount = 0;
    $latestHeadProjects = collect();

    if ($head) {
        $college = \App\Models\colleges::find($head->colleges_id);
        $headCollegeName = $college->name ?? '--';

        $department = \App\Models\department_management::where('head_department_id', $head->id)->first();

        if (!$department && !empty($head->department_management_id)) {
            $department = \App\Models\department_management::find($head->department_management_id);
        }

        if ($department) {
            $headDepartmentName = $department->name ?? '--';

            $headStudentsCount = \App\Models\students::where('department_management_id', $department->id)->count();

            $leaderIds = \App\Models\students::where('department_management_id', $department->id)
                ->where('team_leader', 1)
                ->pluck('id');

            $headTeamsCount = $leaderIds->count();

            $headProjectsCount = \App\Models\projects::whereIn('team_leader_id', $leaderIds)->count();

            $latestHeadProjects = \App\Models\projects::whereIn('team_leader_id', $leaderIds)
                ->latest()
                ->take(5)
                ->get();
        }
    }

    return view('backend.head_departments.dashboard', compact(
        'head',
        'headCollegeName',
        'headDepartmentName',
        'headStudentsCount',
        'headTeamsCount',
        'headProjectsCount',
        'latestHeadProjects'
    ));
}

        if ($user->hasRole('supervisor')) {
            $supervisor = supervisor::where('users_id', $user->id)->first();

            $supervisorProjectsCount = 0;
            $supervisorStudentsCount = 0;
            $pendingProjectsCount = 0;
            $latestSupervisorProjects = collect();

            if ($supervisor) {
                $supervisorProjects = projects::where('supervisor_id', $supervisor->id);

                $supervisorProjectsCount = (clone $supervisorProjects)->count();

                $projectLeaderIds = (clone $supervisorProjects)->pluck('team_leader_id');

                $teamMemberIds = team::whereIn('team_leader_id', $projectLeaderIds)->pluck('students_id');

                $allStudentIds = $projectLeaderIds->merge($teamMemberIds)->unique()->filter();

                $supervisorStudentsCount = students::whereIn('id', $allStudentIds)->count();

                $pendingProjectsCount = projects::where('supervisor_id', $supervisor->id)
                    ->where(function ($q) {
                        $q->whereNull('status')->orWhere('status', 0);
                    })
                    ->count();

                $latestSupervisorProjects = projects::with('supervisor')
                    ->where('supervisor_id', $supervisor->id)
                    ->latest()
                    ->take(5)
                    ->get();
            }

            return view('backend.supervisors.dashboard', compact(
                'supervisor',
                'supervisorProjectsCount',
                'supervisorStudentsCount',
                'pendingProjectsCount',
                'latestSupervisorProjects'
            ));
        }

        if ($user->hasRole('dean')) {
            $dean = dean::where('users_id', $user->id)->first();

            $deanCollegeName = '--';
            $deanDepartmentsCount = 0;
            $deanStudentsCount = 0;
            $deanProjectsCount = 0;
            $latestDeanProjects = collect();

            if ($dean) {
                $college = colleges::find($dean->colleges_id);
                $deanCollegeName = $college->name ?? '--';

                $departmentIds = department_management::where('colleges_id', $dean->colleges_id)->pluck('id');

                $deanDepartmentsCount = department_management::where('colleges_id', $dean->colleges_id)->count();

                $deanStudentsCount = students::whereIn('department_management_id', $departmentIds)->count();

                $leaderIds = students::whereIn('department_management_id', $departmentIds)
                    ->where('team_leader', 1)
                    ->pluck('id');

                $deanProjectsCount = projects::whereIn('team_leader_id', $leaderIds)->count();

                $latestDeanProjects = projects::whereIn('team_leader_id', $leaderIds)
                    ->latest()
                    ->take(5)
                    ->get();
            }

            return view('backend.deans.dashboard', compact(
                'dean',
                'deanCollegeName',
                'deanDepartmentsCount',
                'deanStudentsCount',
                'deanProjectsCount',
                'latestDeanProjects'
            ));
        }

     if ($user->hasRole('admin')) {
    $studentsCount = students::count();
    $supervisorsCount = supervisor::count();
    $projectsCount = projects::count();
    $teamsCount = students::where('team_leader', 1)->count();

    $proposalPendingCount = project_proposal::where('status', 0)->count();
    $acceptedProposalsCount = project_proposal::where('status', 1)->count();
    $rejectedProposalsCount = project_proposal::where('status', 2)->count();
    $editProposalsCount = project_proposal::where('status', 3)->count();

    $workingProjectsCount = projects::where(function ($q) {
        $q->whereNull('status')->orWhere('status', 0);
    })->count();

    $completedProjectsCount = projects::where('status', 1)->count();

    $discussionsCount = project_discussion::count();

    $uploadedFilesCount = project_discussion::whereNotNull('file')
        ->where('file', '!=', '')
        ->count();

    $teamsWithoutProjectCount = students::where('team_leader', 1)
        ->whereNotIn('id', projects::pluck('team_leader_id'))
        ->count();

    $projectsWithoutSupervisorCount = projects::whereNull('supervisor_id')
        ->orWhere('supervisor_id', 0)
        ->count();

    $latestProposals = project_proposal::with([
        'team_leader.department.college'
    ])->latest()->take(6)->get();

    $latestProjects = projects::with([
        'team_leader',
        'supervisor'
    ])->latest()->take(6)->get();

    $latestDiscussions = project_discussion::with([
        'team_leader',
        'supervisor'
    ])->latest()->take(6)->get();

    return view('backend.dashboard.index', compact(
        'studentsCount',
        'supervisorsCount',
        'projectsCount',
        'teamsCount',
        'proposalPendingCount',
        'acceptedProposalsCount',
        'rejectedProposalsCount',
        'editProposalsCount',
        'workingProjectsCount',
        'completedProjectsCount',
        'discussionsCount',
        'uploadedFilesCount',
        'teamsWithoutProjectCount',
        'projectsWithoutSupervisorCount',
        'latestProposals',
        'latestProjects',
        'latestDiscussions'
    ));
}
        if ($user->hasRole('head_department')) {
            return view('backend.head_departments.dashboard');
        }

        abort(403, 'غير مصرح لك بالدخول');
    }
    public function refresh()
{
    return response()->json([
        'students' => students::count(),
        'supervisors' => supervisor::count(),
        'projects' => projects::count(),
    ]);
}
}