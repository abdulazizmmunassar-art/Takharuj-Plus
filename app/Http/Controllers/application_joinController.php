<?php

namespace App\Http\Controllers;

use App\DataTables\application_joinDataTable;
use App\Http\Requests\Createapplication_joinRequest;
use App\Http\Requests\Updateapplication_joinRequest;
use App\Repositories\application_joinRepository;
use App\Http\Controllers\AppBaseController;
use App\Models\application_join;
use App\Models\students;
use App\Models\team;
use App\Models\department_management;
use Flash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Response;

class application_joinController extends AppBaseController
{
    /** @var application_joinRepository */
    private $applicationJoinRepository;

    public function __construct(application_joinRepository $applicationJoinRepo)
    {
        $this->applicationJoinRepository = $applicationJoinRepo;
    }

    /**
     * Display a listing of the application_join.
     *
     * @param application_joinDataTable $applicationJoinDataTable
     * @return Response
     */
    public function index(application_joinDataTable $applicationJoinDataTable)
    {
        return $applicationJoinDataTable->render('backend.application_joins.index');
    }

    /**
     * Show the form for creating a new application_join.
     *
     * @return Response
     */
    public function create()
    {
        return view('backend.application_joins.create');
    }

    /**
     * Store a newly created application_join in storage.
     *
     * @param Createapplication_joinRequest $request
     * @return Response
     */
    public function store(Createapplication_joinRequest $request)
    {
        $input = $request->all();

        $leaderStudent = students::where('users_id', auth()->id())->first();

        if (!$leaderStudent) {
            Flash::error('عفوا، لم يتم العثور على بيانات الطالب الحالي');
            return redirect()->back();
        }

        // تأكد أن المستخدم الحالي قائد فريق
        if ((int) $leaderStudent->team_leader !== 1) {
            Flash::error('فقط قائد الفريق يمكنه إرسال الدعوات');
            return redirect()->back();
        }

        // تأكد أن الطالب المراد دعوته موجود
        $targetStudent = students::find($input['students_id'] ?? null);
        if (!$targetStudent) {
            Flash::error('الطالب المراد دعوته غير موجود');
            return redirect()->back();
        }

        // منع دعوة طالب محدد كقائد فريق
        if ((int) $targetStudent->team_leader === 1) {
            Flash::error('لا يمكن دعوة طالب محدد كقائد فريق');
            return redirect()->back();
        }

        // منع القائد من دعوة نفسه
        if ((int) $targetStudent->id === (int) $leaderStudent->id) {
            Flash::error('لا يمكن لقائد الفريق دعوة نفسه');
            return redirect()->back();
        }

        // تأكد أن القائد لديه فريق فعلي
        $leaderTeamExists = team::where('team_leader_id', $leaderStudent->id)->exists();
        if (!$leaderTeamExists) {
            Flash::error('يجب إنشاء الفريق أولاً قبل إرسال الدعوات');
            return redirect()->back();
        }

        // تأكد أن الطالب ليس منضمًا بالفعل إلى فريق
        $alreadyInTeam = team::where('students_id', $targetStudent->id)->exists();
        if ($alreadyInTeam) {
            Flash::error('هذا الطالب منضم بالفعل إلى فريق');
            return redirect()->back();
        }

        // منع تكرار الدعوة لنفس الطالب من نفس القائد إذا كانت ما زالت معلقة
        $existingInvitation = application_join::where('team_leader_id', $leaderStudent->id)
            ->where('students_id', $targetStudent->id)
            ->where('status', 0)
            ->exists();

        if ($existingInvitation) {
            Flash::error('تم إرسال دعوة مسبقًا لهذا الطالب');
            return redirect(route('application_join.index'));
        }

        $input['team_leader_id'] = $leaderStudent->id;
        $input['students_details'] = '';
        $input['status'] = 0; // 0 = pending

        try {
            $this->applicationJoinRepository->create($input);
        } catch (\Exception $e) {
            if ((int) $e->getCode() === 23000) {
                Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.application_join')]));
                return redirect()->back();
            }

            Flash::error('حدث خطأ أثناء حفظ الدعوة');
            return redirect()->back();
        }

        Flash::success(__('messages.saved', ['model' => trans('lang.application_join')]));
        return redirect(route('application_join.index'));
    }

    /**
     * Display the specified application_join.
     *
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        $applicationJoin = $this->applicationJoinRepository->find($id);

        if (empty($applicationJoin)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.application_join')]));
            return redirect(route('application_join.index'));
        }

        return view('backend.application_joins.show')->with('applicationJoin', $applicationJoin);
    }

    /**
     * Show the form for editing the specified application_join.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $applicationJoin = $this->applicationJoinRepository->find($id);

        if (empty($applicationJoin)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.application_join')]));
            return redirect(route('application_join.index'));
        }

        return view('backend.application_joins.edit')->with('applicationJoin', $applicationJoin);
    }

    /**
     * Update the specified application_join in storage.
     *
     * @param int $id
     * @param Updateapplication_joinRequest $request
     * @return Response
     */
    public function update($id, Updateapplication_joinRequest $request)
    {
        $applicationJoin = $this->applicationJoinRepository->find($id);

        if (empty($applicationJoin)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.application_join')]));
            return redirect(route('application_join.index'));
        }

        $currentStudent = students::where('users_id', auth()->id())->first();

        if (!$currentStudent) {
            Flash::error('عفوا، لم يتم العثور على بيانات الطالب الحالي');
            return redirect()->back();
        }

        // فقط الطالب المدعو نفسه يحق له قبول أو رفض الدعوة
        if ((int) $applicationJoin->students_id !== (int) $currentStudent->id) {
            abort(403, 'غير مصرح لك بتنفيذ هذا الإجراء');
        }

        $newStatus = (int) $request->input('status');

        DB::beginTransaction();

        try {
            // قبول الدعوة
            if ($newStatus === 1) {
                $department = department_management::find($currentStudent->department_management_id);

                if (!$department) {
                    DB::rollBack();
                    Flash::error('لم يتم العثور على بيانات القسم');
                    return redirect(route('application_join.index'));
                }

                // منع قبول الدعوة إذا كان الطالب أصبح قائد فريق
                if ((int) $currentStudent->team_leader === 1) {
                    DB::rollBack();
                    Flash::error('لا يمكن لقائد فريق الانضمام إلى فريق آخر');
                    return redirect(route('application_join.index'));
                }

                // تأكد أن الطالب ليس منضمًا بالفعل إلى فريق
                $alreadyInTeam = team::where('students_id', $applicationJoin->students_id)->exists();
                if ($alreadyInTeam) {
                    DB::rollBack();
                    Flash::error('الطالب منضم بالفعل إلى فريق آخر');
                    return redirect(route('application_join.index'));
                }

                // احسب عدد أعضاء الفريق الحالي
                $teamCount = team::where('team_leader_id', $applicationJoin->team_leader_id)->count();

                if ($teamCount >= $department->team_maximum) {
                    DB::rollBack();
                    Flash::error('عفوا تم استكمال عدد الفريق، لا يمكن الانضمام لهذا الفريق');
                    return redirect(route('application_join.index'));
                }

                // أضف الطالب إلى الفريق
                team::create([
                    'team_leader_id' => $applicationJoin->team_leader_id,
                    'students_id'    => $applicationJoin->students_id,
                ]);

                // ارفض أي دعوات أخرى معلقة لهذا الطالب من قادة آخرين
                DB::table('application_join')
                    ->where('students_id', $applicationJoin->students_id)
                    ->where('team_leader_id', '!=', $applicationJoin->team_leader_id)
                    ->where('status', 0)
                    ->update([
                        'status' => 2, // 2 = rejected/cancelled
                        'students_details' => 'تم الانضمام إلى فريق آخر',
                    ]);

                // حدّث بيانات الطالب بأنه أصبح تابعًا لهذا القائد
                DB::table('students')
                    ->where('id', $applicationJoin->students_id)
                    ->update([
                        'team_leader_id' => $applicationJoin->team_leader_id,
                    ]);
            }

            // تحديث حالة الدعوة نفسها (قبول أو رفض)
            $updateData = $request->all();

            // لو كانت مرفوضة ولم يوجد سبب، نضع نصًا افتراضيًا
            if ($newStatus === 2 && empty($updateData['students_details'])) {
                $updateData['students_details'] = 'تم رفض الدعوة';
            }

            $this->applicationJoinRepository->update($updateData, $id);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            if ((int) $e->getCode() === 23000) {
                Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.application_join')]));
                return redirect()->back();
            }

            Flash::error('حدث خطأ أثناء تحديث الدعوة');
            return redirect()->back();
        }

        Flash::success(__('messages.updated', ['model' => trans('lang.application_join')]));
        return redirect(route('application_join.index'));
    }

    /**
     * Remove the specified application_join from storage.
     *
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $applicationJoin = $this->applicationJoinRepository->find($id);

        if (empty($applicationJoin)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.application_join')]));
            return redirect(route('application_join.index'));
        }

        try {
            $this->applicationJoinRepository->delete($id);
        } catch (\Exception $e) {
            if ((int) $e->getCode() === 23000) {
                Flash::error(__('messages.foreign_entry', ['model' => trans('lang.application_join')]));
                return redirect()->back();
            }

            Flash::error('حدث خطأ أثناء حذف الدعوة');
            return redirect()->back();
        }

        Flash::success(__('messages.deleted', ['model' => trans('lang.application_join')]));
        return redirect(route('application_join.index'));
    }
}