<?php

namespace App\Http\Controllers;

use App\DataTables\project_proposalDataTable;
use App\Http\Requests\Createproject_proposalRequest;
use App\Http\Requests\Updateproject_proposalRequest;
use App\Repositories\project_proposalRepository;
use App\Http\Controllers\AppBaseController;
use App\Models\project_proposal;
use App\Models\students;
use App\Models\supervisor;
use App\Models\dean;
use App\Models\head_department;
use App\Models\department_management;
use App\Models\projects;
use App\Models\team;
use Flash;
use Response;
use Illuminate\Http\Request;

class project_proposalController extends AppBaseController
{
    /** @var project_proposalRepository */
    private $projectProposalRepository;

    public function __construct(project_proposalRepository $projectProposalRepo)
{
    $this->projectProposalRepository = $projectProposalRepo;

    $this->middleware('permission:project_proposal.index')->only(['index']);
    $this->middleware('permission:project_proposal.create')->only(['create', 'store']);
    $this->middleware('permission:project_proposal.show')->only(['show']);
    $this->middleware('permission:project_proposal.edit')->only(['edit', 'update']);
    $this->middleware('permission:project_proposal.destroy')->only(['destroy']);
}

    /**
     * المقترحات المسموح بها حسب الدور
     * null = كل المقترحات
     */
    private function allowedProposalIds()
    {
        $user = auth()->user();

        if (!$user) {
            return [];
        }

        // الأدمن
        if ($user->hasRole('admin')) {
            return null;
        }

        // العميد: مقترحات طلاب كليته
        // العميد: مقترحات طلاب كليته
            if ($user->hasRole('dean')) {
            $dean = dean::where('users_id', $user->id)->first();

            if (!$dean) {
                return [];
            }

            $departmentIds = department_management::where('colleges_id', $dean->colleges_id)
                ->pluck('id');

            $leaderIds = students::whereIn('department_management_id', $departmentIds)
                ->where('team_leader', 1)
                ->pluck('id');

            return project_proposal::whereIn('team_leader_id', $leaderIds)->pluck('id')->toArray();
        }
        // رئيس القسم: مقترحات طلاب قسمه
     // رئيس القسم: مقترحات طلاب قسمه
if ($user->hasRole('head_department')) {
    $head = head_department::where('users_id', $user->id)->first();

    if (!$head) {
        return [];
    }

    $departmentId = $head->department_management_id;

    // احتياط: إذا كان الحقل فارغ أو 0 خذه من الربط العكسي
    if (!$departmentId || (int)$departmentId === 0) {
        $departmentId = department_management::where('head_department_id', $head->id)->value('id');
    }

    if (!$departmentId) {
        return [];
    }

    $leaderIds = students::where('department_management_id', $departmentId)
        ->pluck('id')
        ->toArray();

    return project_proposal::whereIn('team_leader_id', $leaderIds)
        ->pluck('id')
        ->toArray();
}


        // المشرف: المقترحات المسندة له
        if ($user->hasRole('supervisor')) {
            $super = supervisor::where('users_id', $user->id)->first();

            if (!$super) {
                return [];
            }

            return project_proposal::where('user_id', $super->id)->pluck('id')->toArray();
        }

        // الطالب: مقترحات فريقه فقط
        if ($user->hasRole('students')) {
            $student = students::where('users_id', $user->id)->first();

            if (!$student) {
                return [];
            }

            $teamLeaderId = ((int) $student->team_leader === 1)
                ? $student->id
                : $student->team_leader_id;

            if (!$teamLeaderId) {
                $teamLeaderId = team::where('students_id', $student->id)->value('team_leader_id');
            }

            if (!$teamLeaderId) {
                return [];
            }

            return project_proposal::where('team_leader_id', $teamLeaderId)->pluck('id')->toArray();
        }

        return [];
    }

    private function ensureProposalAccess($id): void
{
    $allowedIds = $this->allowedProposalIds();

    if ($allowedIds === null) {
        return;
    }

    if (!in_array((int) $id, array_map('intval', $allowedIds))) {
        abort(403, 'غير مصرح لك بالوصول لهذا المقترح');
    }
}
    /**
     * Display a listing of the project proposals.
     *
     * @param project_proposalDataTable $projectProposalDataTable
     * @return Response
     */
    public function index(project_proposalDataTable $projectProposalDataTable)
    {
        return $projectProposalDataTable->render('backend.project_proposals.index');
    }

    /**
     * Show the form for creating a new project proposal.
     *
     * @return Response
     */
    public function create()
    {
        return view('backend.project_proposals.create');
    }

    /**
     * Store a newly created project proposal in storage.
     *
     * @param Createproject_proposalRequest $request
     * @return Response
     */
   public function store(Createproject_proposalRequest $request)
{
    $input = $request->all();

    $student = students::where('users_id', auth()->user()->id)->first();

    if (!$student) {
        Flash::error('لا توجد بيانات طالب مرتبطة بهذا المستخدم');
        return redirect()->back();
    }

    $teamLeaderId = ((int) $student->team_leader === 1)
        ? $student->id
        : $student->team_leader_id;

    if (!$teamLeaderId) {
        $teamLeaderId = team::where('students_id', $student->id)->value('team_leader_id');
    }

    if (!$teamLeaderId) {
        Flash::error('لا يوجد فريق مرتبط بهذا الطالب');
        return redirect()->back();
    }

    // منع رفع مقترح جديد إذا كان هناك مقترح قيد المراجعة
    $hasPendingProposal = \App\Models\project_proposal::where('team_leader_id', $teamLeaderId)
        ->where('status', 0)
        ->exists();

    if ($hasPendingProposal) {
        Flash::error('لا يمكنك رفع مقترح جديد لأن لديك مقترحًا لا يزال قيد المراجعة.');
        return redirect()->back()->withInput();
    }

    $leaderStudent = students::find($teamLeaderId);

    if (!$leaderStudent) {
        Flash::error('تعذر تحديد قائد الفريق');
        return redirect()->back();
    }

    $input['team_leader_id'] = $leaderStudent->id;

    $department = department_management::where('id', $leaderStudent->department_management_id)->first();

    if (!$department) {
        Flash::error('القسم غير موجود');
        return redirect()->back();
    }

    $input['user_id'] = $department->supervisor_id;

    $request->validate([
    'file' => 'nullable|file|mimes:pdf,doc,docx|max:20480',
], [
    'file.mimes' => 'نوع الملف غير مسموح. يسمح فقط بملفات PDF أو Word.',
    'file.max' => 'حجم الملف يجب ألا يتجاوز 20 ميجابايت.',
]);
    // حفظ الملف
    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $destinationPath = public_path('files');
        $originalFileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $fileName = $originalFileName . '_' . time() . '.' . $extension;

        $file->move($destinationPath, $fileName);
        $input['file'] = $fileName;
    }

    try {
        $projectProposal = $this->projectProposalRepository->create($input);
    } catch (\Exception $e) {
        if ($e->getCode() == 23000) {
            Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.project_proposal')]));
            return redirect()->back();
        }

        throw $e;
    }

    Flash::success(__('messages.saved', ['model' => trans('lang.project_proposal')]));

    return redirect(route('project_proposal.index'));
}

    /**
     * Display the specified project proposal.
     *
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        $this->ensureProposalAccess($id);

        $projectProposal = $this->projectProposalRepository->find($id);

        if (empty($projectProposal)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.project_proposal')]));
            return redirect(route('project_proposal.index'));
        }

        return view('backend.project_proposals.show')->with('projectProposal', $projectProposal);
    }

    /**
     * Show the form for editing the specified project proposal.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $this->ensureProposalAccess($id);

        $projectProposal = $this->projectProposalRepository->find($id);

        if (empty($projectProposal)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.project_proposal')]));
            return redirect(route('project_proposal.index'));
        }

        return view('backend.project_proposals.edit')->with('projectProposal', $projectProposal);
    }

    /**
     * Update the specified project proposal in storage.
     *
     * @param int $id
     * @param Updateproject_proposalRequest $request
     * @return Response
     */
    public function update($id, Updateproject_proposalRequest $request)
    {
        $this->ensureProposalAccess($id);

        $projectProposal = $this->projectProposalRepository->find($id);

        if (empty($projectProposal)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.project_proposal')]));
            return redirect(route('project_proposal.index'));
        }

        try {
            if ((int) $request->input('status') === 2) {
                $projectProposal = $this->projectProposalRepository->update($request->all(), $id);
            }

            if ((int) $request->input('status') === 1) {
                \DB::insert(
                    'insert into projects (team_leader_id,title,details,file,supervisor_id,status) values(?,?,?,?,?,?)',
                    [
                        $projectProposal->team_leader_id,
                        $projectProposal->title,
                        $projectProposal->details,
                        $projectProposal->file,
                        $request->input('supervisors_id'),
                        0
                    ]
                );

                $projectProposal = $this->projectProposalRepository->update($request->all(), $id);
            }

            if ((int) $request->input('status') !== 1 && (int) $request->input('status') !== 2) {
                $projectProposal = $this->projectProposalRepository->update($request->all(), $id);
            }
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.project_proposal')]));
                return redirect()->back();
            }

            throw $e;
        }

        Flash::success(__('messages.updated', ['model' => trans('lang.project_proposal')]));

        return redirect(route('project_proposal.index'));
    }

    /**
     * Remove the specified project proposal from storage.
     *
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $this->ensureProposalAccess($id);

        $projectProposal = $this->projectProposalRepository->find($id);

        if (empty($projectProposal)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.project_proposal')]));
            return redirect(route('project_proposal.index'));
        }

        try {
            $this->projectProposalRepository->delete($id);
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.foreign_entry', ['model' => trans('lang.project_proposal')]));
                return redirect()->back();
            }

            throw $e;
        }

        Flash::success(__('messages.deleted', ['model' => trans('lang.project_proposal')]));

        return redirect(route('project_proposal.index'));
    }
}