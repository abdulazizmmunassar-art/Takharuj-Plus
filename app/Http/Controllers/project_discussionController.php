<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\DataTables\project_discussionDataTable;
use App\Http\Requests\Createproject_discussionRequest;
use App\Http\Requests\Updateproject_discussionRequest;
use App\Repositories\project_discussionRepository;
use Flash;
use App\Http\Controllers\AppBaseController;
use Response;

class project_discussionController extends AppBaseController
{
    /** @var project_discussionRepository */
    private $projectDiscussionRepository;

    public function __construct(project_discussionRepository $projectDiscussionRepo)
    {
        $this->projectDiscussionRepository = $projectDiscussionRepo;
    }

    public function index(project_discussionDataTable $projectDiscussionDataTable)
    {
        return $projectDiscussionDataTable->render('backend.project_discussions.index');
    }
    public function create()
    {
        return view('backend.project_discussions.create');
    }

 public function store(Request $request)
{
    $input = $request->all();

    $student = \App\Models\students::where('users_id', auth()->id())->first();

    if (!$student) {
        Flash::error('لا توجد بيانات طالب مرتبطة بهذا المستخدم');
        return redirect()->back();
    }

    // تحديد قائد الفريق
    $teamLeaderId = ((int) $student->team_leader === 1)
        ? $student->id
        : $student->team_leader_id;

    if (!$teamLeaderId) {
        $teamLeaderId = \App\Models\team::where('students_id', $student->id)
            ->value('team_leader_id');
    }

    if (!$teamLeaderId) {
        Flash::error('لا يوجد فريق مرتبط بهذا الطالب');
        return redirect()->back();
    }

    // جلب المشروع المرتبط بالفريق
    $project = \App\Models\projects::where('team_leader_id', $teamLeaderId)
        ->latest('id')
        ->first();

    if (!$project) {
        Flash::error('لا يوجد مشروع مرتبط بقائد الفريق');
        return redirect()->back();
    }

    if (empty($project->supervisor_id)) {
        Flash::error('المشروع غير مرتبط بمشرف');
        return redirect()->back();
    }

    // 👇 أهم سطور التعديل
    $input['team_leader_id'] = $teamLeaderId;
    $input['project_id'] = $project->id; // 🔥 الربط بالمشروع
    $input['supervisor_id'] = $project->supervisor_id; // 🔥 المشرف من المشروع
    $request->validate([
        'file' => 'nullable|file|mimes:pdf,doc,docx|max:20480',
    ], [
        'file.mimes' => 'نوع الملف غير مسموح. يسمح فقط بملفات PDF أو Word.',
        'file.max' => 'حجم الملف يجب ألا يتجاوز 20 ميجابايت.',
    ]);
    // رفع الملف
    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $destinationPath = public_path('files');

        $originalFileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();

        $fileName = $originalFileName . '_' . time() . '.' . $extension;

        $file->move($destinationPath, $fileName);

        $input['file'] = $fileName;
    }

    \App\Models\project_discussion::create($input);

    Flash::success('تمت إضافة مناقشة المشروع بنجاح');

    return redirect(route('project_discussion.index'));
}

   public function show($id)
{
    $projectDiscussion = $this->projectDiscussionRepository->find($id);

    if (empty($projectDiscussion)) {
        Flash::error(__('messages.not_found', ['model' => trans('lang.project_discussion')]));
        return redirect(route('project_discussion.index'));
    }

    $allDiscussions = \App\Models\project_discussion::where('team_leader_id', $projectDiscussion->team_leader_id)
        ->orderByDesc('created_at')
        ->get();

    return view('backend.project_discussions.show')
        ->with('projectDiscussion', $projectDiscussion)
        ->with('allDiscussions', $allDiscussions);
}
      public function edit($id)
    {
        $projectDiscussion = $this->projectDiscussionRepository->find($id);

        if (empty($projectDiscussion)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.project_discussion')]));
            return redirect(route('project_discussion.index'));
        }

        return view('backend.project_discussions.edit')->with('projectDiscussion', $projectDiscussion);
    }
       /* public function edit($id)
{
    dd([
        'current_id' => (int) $id,
        'allowed_ids' => $this->allowedProposalIds(),
    ]);

    $this->ensureProposalAccess($id);

    $projectProposal = $this->projectProposalRepository->find($id);

    if (empty($projectProposal)) {
        Flash::error(__('messages.not_found', ['model' => trans('lang.project_proposal')]));
        return redirect(route('project_proposal.index'));
    }

    return view('backend.project_proposals.edit')->with('projectProposal', $projectProposal);
}*/

   public function update($id, Updateproject_discussionRequest $request)
{
    $projectDiscussion = \App\Models\project_discussion::find($id);

    if (empty($projectDiscussion)) {
        Flash::error(__('messages.not_found', ['model' => trans('lang.project_discussion')]));
        return redirect(route('project_discussion.index'));
    }

    // تحديث الحالة فقط
    if ($request->has('status')) {
        $projectDiscussion->status = $request->status;
    }

    if ($request->has('supervisor_details')) {
        $projectDiscussion->supervisor_details = $request->supervisor_details;
    }

    $projectDiscussion->save();

    Flash::success(__('messages.updated', ['model' => trans('lang.project_discussion')]));

    return redirect(route('project_discussion.index'));
}

    public function destroy($id)
    {
        $projectDiscussion = $this->projectDiscussionRepository->find($id);

        if (empty($projectDiscussion)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.project_discussion')]));
            return redirect(route('project_discussion.index'));
        }

        $this->projectDiscussionRepository->delete($id);

        Flash::success(__('messages.deleted', ['model' => trans('lang.project_discussion')]));

        return redirect(route('project_discussion.index'));
    }
}