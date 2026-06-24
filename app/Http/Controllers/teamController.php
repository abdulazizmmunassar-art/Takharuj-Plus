<?php

namespace App\Http\Controllers;
use App\Models\students;
use Illuminate\Support\Facades\DB;
use App\DataTables\TeamManagementDataTable;
use App\DataTables\teamDataTable;
use App\Http\Requests\CreateteamRequest;
use App\Http\Requests\UpdateteamRequest;
use App\Repositories\teamRepository;
use Flash;
use App\Http\Controllers\AppBaseController;
use Response;
use Illuminate\Http\Request;
use App\Models\team;
use App\Models\colleges;
use App\Models\department_management;

class teamController extends AppBaseController
{
    /** @var teamRepository */
    private $teamRepository;

    public function __construct(teamRepository $teamRepo)
    {
        $this->teamRepository = $teamRepo;
    }

    public function index(teamDataTable $teamDataTable)
    {
        return $teamDataTable->render('backend.teams.index');
    }

    public function create()
{
    $colleges = [0 => 'اختر الكلية'] + colleges::orderBy('name')->pluck('name', 'id')->toArray();
    $departments = [0 => 'اختر القسم'];
    $selectedCollegeId = 0;
    $selectedDepartmentId = 0;

    return view('backend.teams.create', compact(
        'colleges',
        'departments',
        'selectedCollegeId',
        'selectedDepartmentId'
    ));
}

    public function store(CreateteamRequest $request)
    {
        $input = $request->all();

        try {
            $team = $this->teamRepository->create($input);
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.team')]));
                return redirect()->back()->withInput();
            }
        }

        Flash::success(__('messages.saved', ['model' => trans('lang.team')]));
        return redirect(route('team.management'));
    }

    public function show($id)
    {
        $team = $this->teamRepository->find($id);

        if (empty($team)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.team')]));
            return redirect(route('team.management'));
        }

        return view('backend.teams.show')->with('team', $team);
    }

            public function edit($id)
    {
        $row = team::find($id);
        $team = $row;

        if (empty($row)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.team')]));
            return redirect(route('team.management'));
        }

        $teamLeaderId = $row->team_leader_id;

        $teamRows = team::with(['team_leader.department', 'team_leader.colleges', 'students'])
            ->where('team_leader_id', $teamLeaderId)
            ->get();

        $leader = optional($teamRows->first())->team_leader;

        if (!$leader) {
            Flash::error('تعذر تحميل بيانات الفريق');
            return redirect(route('team.management'));
        }

        $selectedCollegeId = $leader->colleges_id;
        $selectedDepartmentId = $leader->department_management_id;

        $colleges = [0 => 'اختر الكلية'] + colleges::orderBy('name')->pluck('name', 'id')->toArray();

        $departments = [0 => 'اختر القسم'] + department_management::where('colleges_id', $selectedCollegeId)
            ->orderBy('name')
            ->pluck('name', 'id')
            ->toArray();

        $currentMemberIds = $teamRows->pluck('students_id')->unique()->values()->toArray();

        return view('backend.teams.edit', compact(
            'team',
            'row',
            'teamRows',
            'leader',
            'colleges',
            'departments',
            'selectedCollegeId',
            'selectedDepartmentId',
            'currentMemberIds'
        ));
    }
         public function updateGroup($id, Request $request)
    {
        $row = team::find($id);

        if (empty($row)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.team')]));
            return redirect(route('team.management'));
        }

        $request->validate([
            'team_leader_id' => 'required|exists:students,id',
            'members' => 'required|array|min:1',
            'members.*' => 'exists:students,id',
        ], [
            'team_leader_id.required' => 'قائد الفريق مطلوب',
            'members.required' => 'يجب اختيار أعضاء الفريق',
        ]);

        $teamLeaderId = (int) $request->team_leader_id;
        $members = collect($request->members)->map(fn ($id) => (int) $id)->unique()->values();

        if (!$members->contains($teamLeaderId)) {
            $members->prepend($teamLeaderId);
        }

        $leader = students::with('department')->find($teamLeaderId);

        if (!$leader || !$leader->department) {
            return redirect()->back()->withErrors(['team_leader_id' => 'قائد الفريق لا يملك قسمًا محددًا']);
        }

        $min = (int) ($leader->department->team_minimum ?? 1);
        $max = (int) ($leader->department->team_maximum ?? 1);
        $count = $members->count();

        if ($count < $min) {
            return redirect()->back()->withErrors(['members' => 'عدد أعضاء الفريق أقل من الحد الأدنى للقسم'])->withInput();
        }

        if ($count > $max) {
            return redirect()->back()->withErrors(['members' => 'عدد أعضاء الفريق تجاوز الحد الأعلى للقسم'])->withInput();
        }

        // منع تكرار استخدام طالب في فريق آخر
        $existsInOtherTeam = team::where('team_leader_id', '!=', $row->team_leader_id)
            ->where(function ($q) use ($members) {
                $q->whereIn('team_leader_id', $members)
                ->orWhereIn('students_id', $members);
            })
            ->exists();

        if ($existsInOtherTeam) {
            return redirect()->back()->withErrors(['members' => 'يوجد طالب مختار مضاف مسبقًا في فريق آخر'])->withInput();
        }

        DB::transaction(function () use ($row, $teamLeaderId, $members) {
            team::where('team_leader_id', $row->team_leader_id)->delete();

            foreach ($members as $memberId) {
                team::create([
                    'team_leader_id' => $teamLeaderId,
                    'students_id' => $memberId,
                ]);
            }
        });

        Flash::success('تم تحديث الفريق بنجاح');
        return redirect(route('team.management'));
    }

        public function update($id, UpdateteamRequest $request)
    {
        $team = $this->teamRepository->find($id);

        if (empty($team)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.team')]));
            return redirect(route('team.management'));
        }

        try {
            $team = $this->teamRepository->update($request->all(), $id);
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.team')]));
                return redirect()->back()->withInput();
            }
        }

        Flash::success(__('messages.updated', ['model' => trans('lang.team')]));
        return redirect(route('team.management'));
    }

         public function destroy($id)
    {
        $team = $this->teamRepository->find($id);

        if (empty($team)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.team')]));
            return redirect(route('team.management'));
        }

        try {
            $this->teamRepository->delete($id);
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.foreign_entry', ['model' => trans('lang.team')]));
                return redirect()->back();
            }
        }

        Flash::success(__('messages.deleted', ['model' => trans('lang.team')]));
        return redirect(route('team.management'));
    }

        public function management(TeamManagementDataTable $dataTable)
    {
        $user = auth()->user();

        if (!$user || !(
            $user->hasRole('admin') ||
            $user->hasRole('dean') ||
            $user->hasRole('head_department')
        )) {
            abort(403, 'غير مصرح لك بدخول إدارة الفرق');
        }

        $colleges = [0 => 'كل الكليات'] + \App\Models\colleges::orderBy('name')->pluck('name', 'id')->toArray();

        return $dataTable->render('backend.teams.management', compact('colleges'));
    }
}