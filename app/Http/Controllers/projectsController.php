<?php

namespace App\Http\Controllers;

use App\DataTables\projectsDataTable;
use App\Http\Requests\CreateprojectsRequest;
use App\Http\Requests\UpdateprojectsRequest;
use App\Repositories\projectsRepository;
use App\Http\Controllers\AppBaseController;
use App\Models\projects;
use App\Models\students;
use App\Models\supervisor;
use App\Models\team;
use App\Models\dean;
use App\Models\head_department;
use Flash;
use Response;
use Illuminate\Http\Request;

class projectsController extends AppBaseController
{
    /** @var projectsRepository */
    private $projectsRepository;

    public function __construct(projectsRepository $projectsRepo)
    {
        $this->projectsRepository = $projectsRepo;
    }

    /**
     * المشاريع المسموح بها حسب الدور
     * null = كل المشاريع
     */
    private function allowedProjectIds()
    {
        $user = auth()->user();

        if (!$user) {
            return [];
        }

        // الأدمن
        if ($user->hasRole('admin')) {
            return null;
        }

        // العميد: مشاريع طلاب كليته
        if ($user->hasRole('dean')) {
            $dean = dean::where('users_id', $user->id)->first();

            if (!$dean) {
                return [];
            }

            $leaderIds = students::where('colleges_id', $dean->colleges_id)
                ->where('team_leader', 1)
                ->pluck('id');

            return projects::whereIn('team_leader_id', $leaderIds)->pluck('id')->toArray();
        }

        // رئيس القسم: مشاريع طلاب قسمه
        if ($user->hasRole('head_department')) {
            $head = head_department::where('users_id', $user->id)->first();

            if (!$head) {
                return [];
            }

            $leaderIds = students::where('department_management_id', $head->department_management_id)
                ->where('team_leader', 1)
                ->pluck('id');

            return projects::whereIn('team_leader_id', $leaderIds)->pluck('id')->toArray();
        }

        // المشرف: مشاريعه فقط
        if ($user->hasRole('supervisor')) {
            $super = supervisor::where('users_id', $user->id)->first();

            if (!$super) {
                return [];
            }

            return projects::where('supervisor_id', $super->id)->pluck('id')->toArray();
        }

        // الطالب: مشروع فريقه فقط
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

    private function ensureProjectAccess($id): void
    {
        $allowedIds = $this->allowedProjectIds();

        if ($allowedIds === null) {
            return;
        }

        if (!in_array((int) $id, array_map('intval', $allowedIds))) {
            abort(403, 'غير مصرح لك بالوصول لهذا المشروع');
        }
    }

    private function canAccessProjectChat($project): bool
    {
        $user = auth()->user();

        if (!$user) {
            return false;
        }

        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('dean')) {
            $dean = dean::where('users_id', $user->id)->first();

            if (!$dean) {
                return false;
            }

            $leader = students::find($project->team_leader_id);

            return $leader && (int) $leader->colleges_id === (int) $dean->colleges_id;
        }

        if ($user->hasRole('head_department')) {
            $head = head_department::where('users_id', $user->id)->first();

            if (!$head) {
                return false;
            }

            $leader = students::find($project->team_leader_id);

            return $leader && (int) $leader->department_management_id === (int) $head->department_management_id;
        }

        if ($user->hasRole('supervisor')) {
            $super = supervisor::where('users_id', $user->id)->first();

            return $super && (int) $super->id === (int) $project->supervisor_id;
        }

        if ($user->hasRole('students')) {
            $student = students::where('users_id', $user->id)->first();

            if (!$student) {
                return false;
            }

            $isLeader = (int) $student->id === (int) $project->team_leader_id;

            $isMember = team::where('team_leader_id', $project->team_leader_id)
                ->where('students_id', $student->id)
                ->exists();

            return $isLeader || $isMember;
        }

        return false;
    }

    /**
     * Display a listing of the projects.
     *
     * @param projectsDataTable $projectsDataTable
     * @return Response
     */
    public function index(projectsDataTable $projectsDataTable)
    {
        $ids = $this->allowedProjectIds();

        if ($ids === null) {
            return $projectsDataTable->render('backend.projects.index');
        }

        return $projectsDataTable
            ->with(['project_ids_filter' => $ids])
            ->render('backend.projects.index');
    }

    /**
     * Show the form for creating a new project.
     *
     * @return Response
     */
    public function create()
    {
        return view('backend.projects.create');
    }

    /**
     * Store a newly created project in storage.
     *
     * @param CreateprojectsRequest $request
     * @return Response
     */
    public function store(CreateprojectsRequest $request)
    {
        $input = $request->all();

        try {
            $projects = $this->projectsRepository->create($input);
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.projects')]));
                return redirect()->back();
            }

            throw $e;
        }

        Flash::success(__('messages.saved', ['model' => trans('lang.projects')]));

        return redirect(route('projects.index'));
    }

    /**
     * Display the specified project.
     *
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        $this->ensureProjectAccess($id);

        $projects = $this->projectsRepository->find($id);

        if (empty($projects)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.projects')]));
            return redirect(route('projects.index'));
        }

        return view('backend.projects.show')->with('projects', $projects);
    }

    /**
     * Show the form for editing the specified project.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $this->ensureProjectAccess($id);

        $projects = $this->projectsRepository->find($id);

        if (empty($projects)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.projects')]));
            return redirect(route('projects.index'));
        }

        return view('backend.projects.edit')->with('projects', $projects);
    }

    /**
     * Update the specified project in storage.
     *
     * @param int $id
     * @param UpdateprojectsRequest $request
     * @return Response
     */
    public function update($id, UpdateprojectsRequest $request)
    {
        $this->ensureProjectAccess($id);

        $projects = $this->projectsRepository->find($id);

        if (empty($projects)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.projects')]));
            return redirect(route('projects.index'));
        }

        try {
            $projects = $this->projectsRepository->update($request->all(), $id);
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.projects')]));
                return redirect()->back();
            }

            throw $e;
        }

        Flash::success(__('messages.updated', ['model' => trans('lang.projects')]));

        return redirect(route('projects.index'));
    }

    /**
     * Remove the specified project from storage.
     *
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $this->ensureProjectAccess($id);

        $projects = $this->projectsRepository->find($id);

        if (empty($projects)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.projects')]));
            return redirect(route('projects.index'));
        }

        try {
            $this->projectsRepository->delete($id);
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.foreign_entry', ['model' => trans('lang.projects')]));
                return redirect()->back();
            }

            throw $e;
        }

        Flash::success(__('messages.deleted', ['model' => trans('lang.projects')]));

        return redirect(route('projects.index'));
    }

    /**
     * صفحة مناقشة المشروع
     * الطالب يدخل مباشرة إلى شات مشروعه
     * والبقية تظهر لهم قائمة المشاريع المسموح بها
     */
    public function discussionProjects(projectsDataTable $projectsDataTable)
    {
        $user = auth()->user();

        if (!$user) {
            abort(403, 'المستخدم غير مسجل دخول');
        }

        if ($user->hasRole('students')) {
            $student = students::where('users_id', $user->id)->first();

            if (!$student) {
                Flash::error('لا توجد بيانات طالب مرتبطة بهذا المستخدم');
                return redirect()->back();
            }

            $team_leader_id = ((int) $student->team_leader === 1)
                ? $student->id
                : $student->team_leader_id;

            if (!$team_leader_id) {
                $team_leader_id = team::where('students_id', $student->id)->value('team_leader_id');
            }

            $project = projects::where('team_leader_id', $team_leader_id)
                ->orderByDesc('id')
                ->first();

            if (!$project) {
                Flash::error('لا يوجد مشروع مرتبط بهذا الفريق');
                return redirect()->back();
            }

            return redirect()->route('projects.chat', $project->id);
        }

        $ids = $this->allowedProjectIds();

        if ($ids === null) {
            return $projectsDataTable->render('backend.projects.discussions');
        }

        return $projectsDataTable
            ->with(['project_ids_filter' => $ids])
            ->render('backend.projects.discussions');
    }
}