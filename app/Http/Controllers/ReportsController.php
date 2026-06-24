<?php

namespace App\Http\Controllers;

use App\DataTables\ProposalsReportDataTable;
use App\DataTables\ProjectsReportDataTable;
use App\DataTables\StudentsReportDataTable;
use App\DataTables\TeamsReportDataTable;
use App\DataTables\JoinRequestsReportDataTable;
use App\DataTables\PreviousProjectsReportDataTable;
use App\DataTables\ProjectFollowupReportDataTable;
use App\DataTables\DepartmentsReportDataTable;
use App\DataTables\CollegesReportDataTable;
use App\DataTables\SupervisorsReportDataTable;
use App\Models\colleges;
use App\Models\department_management;
use App\Models\students;
use App\Models\supervisor;
use App\Models\projects;
use App\Models\project_proposal;
use App\Models\dean;
use App\Models\head_department;
use App\Models\team;

class ReportsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function currentDean()
    {
        return dean::where('users_id', auth()->id())->first();
    }

    private function currentHeadDepartment()
    {
        return head_department::where('users_id', auth()->id())->first();
    }

    private function currentSupervisor()
    {
        return supervisor::where('users_id', auth()->id())->first();
    }

    private function allowedCollegeIds()
    {
        $user = auth()->user();

        if (!$user) {
            return [];
        }

        if ($user->hasRole('admin')) {
            return null;
        }

        if ($user->hasRole('dean')) {
            $dean = $this->currentDean();
            return $dean ? [$dean->colleges_id] : [];
        }

        if ($user->hasRole('head_department')) {
            $head = $this->currentHeadDepartment();

            if (!$head) {
                return [];
            }

            $department = department_management::find($head->department_management_id);

            return $department ? [$department->colleges_id] : [];
        }

        if ($user->hasRole('supervisor')) {
            $super = $this->currentSupervisor();

            if (!$super) {
                return [];
            }

            $projectLeaderIds = projects::where('supervisor_id', $super->id)->pluck('team_leader_id');

            return students::whereIn('id', $projectLeaderIds)
                ->pluck('colleges_id')
                ->filter()
                ->unique()
                ->values()
                ->toArray();
        }

        if ($user->hasRole('students')) {
            $student = students::where('users_id', $user->id)->first();
            return $student && $student->colleges_id ? [$student->colleges_id] : [];
        }

        return [];
    }

    private function allowedDepartmentIds()
    {
        $user = auth()->user();

        if (!$user) {
            return [];
        }

        if ($user->hasRole('admin')) {
            return null;
        }

        if ($user->hasRole('dean')) {
            $dean = $this->currentDean();

            if (!$dean) {
                return [];
            }

            return department_management::where('colleges_id', $dean->colleges_id)
                ->pluck('id')
                ->toArray();
        }

        if ($user->hasRole('head_department')) {
            $head = $this->currentHeadDepartment();
            return $head ? [$head->department_management_id] : [];
        }

        if ($user->hasRole('supervisor')) {
            $super = $this->currentSupervisor();

            if (!$super) {
                return [];
            }

            $projectLeaderIds = projects::where('supervisor_id', $super->id)->pluck('team_leader_id');

            return students::whereIn('id', $projectLeaderIds)
                ->pluck('department_management_id')
                ->filter()
                ->unique()
                ->values()
                ->toArray();
        }

        if ($user->hasRole('students')) {
            $student = students::where('users_id', $user->id)->first();
            return $student && $student->department_management_id ? [$student->department_management_id] : [];
        }

        return [];
    }

    private function allowedStudentIds()
    {
        $user = auth()->user();

        if (!$user) {
            return [];
        }

        if ($user->hasRole('admin')) {
            return null;
        }

        if ($user->hasRole('dean')) {
            $departmentIds = $this->allowedDepartmentIds();
            return empty($departmentIds)
                ? []
                : students::whereIn('department_management_id', $departmentIds)->pluck('id')->toArray();
        }

        if ($user->hasRole('head_department')) {
            $head = $this->currentHeadDepartment();

            if (!$head) {
                return [];
            }

            return students::where('department_management_id', $head->department_management_id)
                ->pluck('id')
                ->toArray();
        }

        if ($user->hasRole('supervisor')) {
            $super = $this->currentSupervisor();

            if (!$super) {
                return [];
            }

            $leaderIds = projects::where('supervisor_id', $super->id)->pluck('team_leader_id');
            $teamMemberIds = team::whereIn('team_leader_id', $leaderIds)->pluck('students_id');

            return $leaderIds->merge($teamMemberIds)->unique()->filter()->values()->toArray();
        }

        if ($user->hasRole('students')) {
            return students::where('users_id', $user->id)->pluck('id')->toArray();
        }

        return [];
    }

    private function allowedLeaderIds()
    {
        $ids = $this->allowedStudentIds();

        if ($ids === null) {
            return students::where('team_leader', 1)->pluck('id')->toArray();
        }

        if (empty($ids)) {
            return [];
        }

        return students::whereIn('id', $ids)
            ->where('team_leader', 1)
            ->pluck('id')
            ->toArray();
    }

    private function allowedProjectIds()
    {
        $user = auth()->user();

        if (!$user) {
            return [];
        }

        if ($user->hasRole('admin')) {
            return null;
        }

        if ($user->hasRole('dean')) {
            $leaderIds = $this->allowedLeaderIds();
            return empty($leaderIds) ? [] : projects::whereIn('team_leader_id', $leaderIds)->pluck('id')->toArray();
        }

        if ($user->hasRole('head_department')) {
            $leaderIds = $this->allowedLeaderIds();
            return empty($leaderIds) ? [] : projects::whereIn('team_leader_id', $leaderIds)->pluck('id')->toArray();
        }

        if ($user->hasRole('supervisor')) {
            $super = $this->currentSupervisor();
            return $super ? projects::where('supervisor_id', $super->id)->pluck('id')->toArray() : [];
        }

        if ($user->hasRole('students')) {
            $student = students::where('users_id', $user->id)->first();

            if (!$student) {
                return [];
            }

            $leaderId = ((int) $student->team_leader === 1)
                ? $student->id
                : $student->team_leader_id;

            if (!$leaderId) {
                $leaderId = team::where('students_id', $student->id)->value('team_leader_id');
            }

            if (!$leaderId) {
                return [];
            }

            return projects::where('team_leader_id', $leaderId)->pluck('id')->toArray();
        }

        return [];
    }

    private function allowedProposalIds()
    {
        $user = auth()->user();

        if (!$user) {
            return [];
        }

        if ($user->hasRole('admin')) {
            return null;
        }

        if ($user->hasRole('dean') || $user->hasRole('head_department')) {
            $leaderIds = $this->allowedLeaderIds();
            return empty($leaderIds) ? [] : project_proposal::whereIn('team_leader_id', $leaderIds)->pluck('id')->toArray();
        }

        if ($user->hasRole('supervisor')) {
            $super = $this->currentSupervisor();
            return $super ? project_proposal::where('user_id', $super->id)->pluck('id')->toArray() : [];
        }

        if ($user->hasRole('students')) {
            $student = students::where('users_id', $user->id)->first();

            if (!$student) {
                return [];
            }

            $leaderId = ((int) $student->team_leader === 1)
                ? $student->id
                : $student->team_leader_id;

            if (!$leaderId) {
                $leaderId = team::where('students_id', $student->id)->value('team_leader_id');
            }

            if (!$leaderId) {
                return [];
            }

            return project_proposal::where('team_leader_id', $leaderId)->pluck('id')->toArray();
        }

        return [];
    }

    private function visibleColleges()
    {
        $ids = $this->allowedCollegeIds();

        if ($ids === null) {
            return colleges::orderBy('name')->get();
        }

        if (empty($ids)) {
            return collect();
        }

        return colleges::whereIn('id', $ids)->orderBy('name')->get();
    }

    private function visibleDepartments()
    {
        $ids = $this->allowedDepartmentIds();

        if ($ids === null) {
            return department_management::orderBy('name')->get();
        }

        if (empty($ids)) {
            return collect();
        }

        return department_management::whereIn('id', $ids)->orderBy('name')->get();
    }

    private function visibleStudents()
    {
        $ids = $this->allowedStudentIds();

        if ($ids === null) {
            return students::orderBy('name')->get();
        }

        if (empty($ids)) {
            return collect();
        }

        return students::whereIn('id', $ids)->orderBy('name')->get();
    }

    private function visibleLeaders()
    {
        $ids = $this->allowedLeaderIds();

        if (empty($ids)) {
            return collect();
        }

        return students::whereIn('id', $ids)->orderBy('name')->get();
    }

    private function visibleSupervisors()
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return supervisor::orderBy('name')->get();
        }

        if ($user->hasRole('supervisor')) {
            $super = $this->currentSupervisor();
            return $super ? collect([$super]) : collect();
        }

        $projectIds = $this->allowedProjectIds();

        if ($projectIds === null) {
            return supervisor::orderBy('name')->get();
        }

        if (empty($projectIds)) {
            return collect();
        }

        $supervisorIds = projects::whereIn('id', $projectIds)
            ->pluck('supervisor_id')
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        if (empty($supervisorIds)) {
            return collect();
        }

        return supervisor::whereIn('id', $supervisorIds)->orderBy('name')->get();
    }

    public function index()
    {
        $collegeIds = $this->allowedCollegeIds();
        $departmentIds = $this->allowedDepartmentIds();
        $studentIds = $this->allowedStudentIds();
        $projectIds = $this->allowedProjectIds();
        $proposalIds = $this->allowedProposalIds();

        $collegesCount = $collegeIds === null ? colleges::count() : colleges::whereIn('id', $collegeIds)->count();
        $departmentsCount = $departmentIds === null ? department_management::count() : department_management::whereIn('id', $departmentIds)->count();
        $studentsCount = $studentIds === null ? students::count() : students::whereIn('id', $studentIds)->count();

        if (auth()->user()->hasRole('admin')) {
            $supervisorsCount = supervisor::count();
        } else {
            $supervisorsCount = $this->visibleSupervisors()->count();
        }

        $projectsCount = $projectIds === null ? projects::count() : projects::whereIn('id', $projectIds)->count();
        $proposalsCount = $proposalIds === null ? project_proposal::count() : project_proposal::whereIn('id', $proposalIds)->count();

        $proposalBase = $proposalIds === null
            ? project_proposal::query()
            : project_proposal::whereIn('id', $proposalIds);

        $proposalStats = [
            'pending'  => (clone $proposalBase)->where('status', 0)->count(),
            'accepted' => (clone $proposalBase)->where('status', 1)->count(),
            'rejected' => (clone $proposalBase)->where('status', 2)->count(),
            'edit'     => (clone $proposalBase)->where('status', 3)->count(),
        ];

        $projectsByCollege = [];
        $visibleColleges = $this->visibleColleges();

        foreach ($visibleColleges as $college) {
            $projectsByCollege[$college->name] = 0;
        }

        $projectsBase = $projectIds === null
            ? projects::all()
            : projects::whereIn('id', $projectIds)->get();

        foreach ($projectsBase as $project) {
            $student = students::find($project->team_leader_id);

            if ($student) {
                $department = department_management::find($student->department_management_id);

                if ($department) {
                    $college = colleges::find($department->colleges_id);

                    if ($college && array_key_exists($college->name, $projectsByCollege)) {
                        $projectsByCollege[$college->name] = ($projectsByCollege[$college->name] ?? 0) + 1;
                    }
                }
            }
        }

        $maxCollegeProjects = !empty($projectsByCollege) ? max($projectsByCollege) : 0;

        return view('backend.reports.dashboard', compact(
            'collegesCount',
            'departmentsCount',
            'studentsCount',
            'supervisorsCount',
            'projectsCount',
            'proposalsCount',
            'proposalStats',
            'projectsByCollege',
            'maxCollegeProjects'
        ));
    }

    public function colleges(CollegesReportDataTable $dataTable)
    {
        $ids = $this->allowedCollegeIds();

        if ($ids !== null) {
            $dataTable->with(['college_ids_filter' => $ids]);
        }

        return $dataTable->render('backend.reports.colleges');
    }

    public function departments(DepartmentsReportDataTable $dataTable)
    {
        $ids = $this->allowedDepartmentIds();

        if ($ids !== null) {
            $dataTable->with(['department_ids_filter' => $ids]);
        }

        $colleges = $this->visibleColleges();

        return $dataTable->render('backend.reports.departments', compact('colleges'));
    }

    public function students(StudentsReportDataTable $dataTable)
    {
        $studentIds = $this->allowedStudentIds();
        $collegeIds = $this->allowedCollegeIds();
        $departmentIds = $this->allowedDepartmentIds();

        if ($studentIds !== null) {
            $dataTable->with(['student_ids_filter' => $studentIds]);
        }

        $colleges = $this->visibleColleges();
        $departments = $this->visibleDepartments();

        return $dataTable->render('backend.reports.students', compact(
            'colleges',
            'departments'
        ));
    }

    public function supervisors(SupervisorsReportDataTable $dataTable)
    {
        $visibleSupervisors = $this->visibleSupervisors();
        $supervisorIds = $visibleSupervisors->pluck('id')->toArray();

        if (!auth()->user()->hasRole('admin')) {
            $dataTable->with(['supervisor_ids_filter' => $supervisorIds]);
        }

        $colleges = $this->visibleColleges();

        return $dataTable->render('backend.reports.supervisors', compact('colleges'));
    }

    public function projects(ProjectsReportDataTable $dataTable)
    {
        $projectIds = $this->allowedProjectIds();

        if ($projectIds !== null) {
            $dataTable->with(['project_ids_filter' => $projectIds]);
        }

        $colleges = $this->visibleColleges();
        $departments = $this->visibleDepartments();
        $supervisors = $this->visibleSupervisors();

        return $dataTable->render('backend.reports.projects', compact(
            'colleges',
            'departments',
            'supervisors'
        ));
    }

  public function proposals(ProposalsReportDataTable $dataTable)
{
    $colleges = $this->visibleColleges();
    $departments = $this->visibleDepartments();
    $students = $this->visibleStudents();

    return $dataTable->render('backend.reports.proposals', compact(
        'colleges',
        'departments',
        'students'
    ));
}

    public function teams(TeamsReportDataTable $dataTable)
    {
        $leaderIds = $this->allowedLeaderIds();

        if (!auth()->user()->hasRole('admin')) {
            $dataTable->with(['leader_ids_filter' => $leaderIds]);
        }

        $colleges = $this->visibleColleges();
        $departments = $this->visibleDepartments();

        return $dataTable->render('backend.reports.teams', compact(
            'colleges',
            'departments'
            
        ));
    }
    public function proposalShow($id)
{
    $proposal = \App\Models\project_proposal::with([
        'team_leader',
        'supervisor'
    ])->findOrFail($id);

    $teamMembers = collect();

    if ($proposal->team_leader_id) {
        $teamMembers = \App\Models\students::where('id', $proposal->team_leader_id)
            ->orWhereIn('id', \App\Models\team::where('team_leader_id', $proposal->team_leader_id)->pluck('students_id'))
            ->get();
    }

    // حماية حسب الدور
    $user = auth()->user();

    if ($user->hasRole('dean')) {
        $dean = \App\Models\dean::where('users_id', $user->id)->first();

        if (!$dean) {
            abort(403);
        }

        $departmentIds = \App\Models\department_management::where('colleges_id', $dean->colleges_id)->pluck('id');

        $allowedLeaderIds = \App\Models\students::whereIn('department_management_id', $departmentIds)
            ->where('team_leader', 1)
            ->pluck('id');

        if (!$allowedLeaderIds->contains($proposal->team_leader_id)) {
            abort(403);
        }
    }

    if ($user->hasRole('head_department')) {
        $head = \App\Models\head_department::where('users_id', $user->id)->first();

        if (!$head) {
            abort(403);
        }

        $allowedLeaderIds = \App\Models\students::where('department_management_id', $head->department_management_id)
            ->where('team_leader', 1)
            ->pluck('id');

        if (!$allowedLeaderIds->contains($proposal->team_leader_id)) {
            abort(403);
        }
    }

    if ($user->hasRole('supervisor')) {
        $super = \App\Models\supervisor::where('users_id', $user->id)->first();

        if (!$super || (int)$proposal->user_id !== (int)$super->id) {
            abort(403);
        }
    }

    if ($user->hasRole('students')) {
        $student = \App\Models\students::where('users_id', $user->id)->first();

        if (!$student) {
            abort(403);
        }

        $leaderId = ((int)$student->team_leader === 1)
            ? $student->id
            : ($student->team_leader_id ?: \App\Models\team::where('students_id', $student->id)->value('team_leader_id'));

        if ((int)$proposal->team_leader_id !== (int)$leaderId) {
            abort(403);
        }
    }

    return view('backend.reports.proposal_show', compact('proposal', 'teamMembers'));
}

    public function joinRequests(JoinRequestsReportDataTable $dataTable)
    {
        $studentIds = $this->allowedStudentIds();
        $leaderIds = $this->allowedLeaderIds();

        if (!auth()->user()->hasRole('admin')) {
            $dataTable->with([
                'student_ids_filter' => $studentIds,
                'leader_ids_filter'  => $leaderIds,
            ]);
        }

        $colleges = $this->visibleColleges();
        $departments = $this->visibleDepartments();
        $students = $this->visibleStudents();
        $leaders = $this->visibleLeaders();

        return $dataTable->render('backend.reports.join_requests', compact(
            'colleges',
            'departments',
            'students',
            'leaders'
        ));
    }

    public function previousProjects(PreviousProjectsReportDataTable $dataTable)
    {
        return $dataTable->render('backend.reports.previous_projects');
    }

    public function projectFollowup(ProjectFollowupReportDataTable $dataTable)
    {
        $projectIds = $this->allowedProjectIds();

        if ($projectIds !== null) {
            $dataTable->with(['project_ids_filter' => $projectIds]);
        }

        $colleges = $this->visibleColleges();
        $departments = $this->visibleDepartments();
        $supervisors = $this->visibleSupervisors();

        return $dataTable->render('backend.reports.project_followup', compact(
            'colleges',
            'departments',
            'supervisors'
        ));
    }
}