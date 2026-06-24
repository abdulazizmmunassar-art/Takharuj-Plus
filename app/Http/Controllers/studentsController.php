<?php

namespace App\Http\Controllers;

use App\DataTables\studentsDataTable;
use App\Http\Requests;
use App\Http\Requests\CreatestudentsRequest;
use App\Http\Requests\UpdatestudentsRequest;
use App\Repositories\studentsRepository;
use Flash;
use App\Http\Controllers\AppBaseController;
use Response;
use Illuminate\Http\Request;

use App\Events\UserRoleChangedEvent;
use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Prettus\Validator\Exceptions\ValidatorException;
use Illuminate\Support\Str;
use App\Models\User;

use App\Models\students;
use App\Models\dean;
use App\Models\supervisor;
use App\Models\projects;
use App\Models\team;
use App\Models\head_department;

class studentsController extends AppBaseController
{
    /** @var UserRepository */
    private $userRepository;

    /** @var RoleRepository */
    private $roleRepository;

    /** @var studentsRepository */
    private $studentsRepository;

    public function __construct(studentsRepository $studentsRepo, UserRepository $userRepo, RoleRepository $roleRepo)
    {
        $this->studentsRepository = $studentsRepo;
        $this->userRepository = $userRepo;
        $this->roleRepository = $roleRepo;
    }

    /**
     * الطلاب المسموح بهم حسب الدور
     */
    private function allowedStudentIds()
    {
        $user = auth()->user();

        if (!$user) {
            return [];
        }

        // الأدمن: لا فلترة
        if ($user->hasRole('admin')) {
            return null;
        }

        // العميد: كل طلاب الكلية
        if ($user->hasRole('dean')) {
            $dean = dean::where('users_id', $user->id)->first();

            if (!$dean) {
                return [];
            }

            return students::where('colleges_id', $dean->colleges_id)->pluck('id')->toArray();
        }

        // رئيس القسم: طلاب القسم
        if ($user->hasRole('head_department')) {
            $head = head_department::where('users_id', $user->id)->first();

            if (!$head) {
                return [];
            }

            return students::where('department_management_id', $head->department_management_id)->pluck('id')->toArray();
        }

        // المشرف: الطلاب المرتبطون بمشاريعه
        if ($user->hasRole('supervisor')) {
            $supervisor = supervisor::where('users_id', $user->id)->first();

            if (!$supervisor) {
                return [];
            }

            $leaderIds = projects::where('supervisor_id', $supervisor->id)->pluck('team_leader_id');
            $teamStudentIds = team::whereIn('team_leader_id', $leaderIds)->pluck('students_id');

            return $leaderIds->merge($teamStudentIds)->unique()->filter()->values()->toArray();
        }

        // الطالب: نفسه فقط
        if ($user->hasRole('students')) {
            return students::where('users_id', $user->id)->pluck('id')->toArray();
        }

        return [];
    }

    /**
     * Display a listing of the students.
     *
     * @param studentsDataTable $studentsDataTable
     * @return Response
     */
    public function index(studentsDataTable $studentsDataTable)
    {
        $ids = $this->allowedStudentIds();

        // null معناها الأدمن = كل الطلاب
        if ($ids === null) {
            return $studentsDataTable->render('backend.students.index');
        }

        return $studentsDataTable
            ->with(['student_ids_filter' => $ids])
            ->render('backend.students.index');
    }

    /**
     * Show the form for creating a new students.
     *
     * @return Response
     */
    public function create()
    {
        return view('backend.students.create');
    }

    /**
     * Store a newly created students in storage.
     *
     * @param CreatestudentsRequest $request
     *
     * @return Response
     */
    public function store(CreatestudentsRequest $request)
    {
        $input = $request->all();

        $input['roles'] = [9];
        $input['password'] = Hash::make($input['password']);
        $input['api_token'] = Str::random(60);
        $input['activation_token'] = Str::random(60);
        $input['verification_code'] = random(4, 123456789);

        unset($input['change_password']);

        try {
            $user = $this->userRepository->create($input);
            $user->syncRoles([9]);

            $input['users_id'] = $user->id;
            $students = $this->studentsRepository->create($input);

            if ($input['team_leader'] == 1) {
                \DB::insert('insert into team (team_leader_id,students_id) values(?,?)', [$students->id, $students->id]);

                \DB::table('students')
                    ->where('id', $students->id)
                    ->update([
                        'team_leader_id' => $students->id
                    ]);
            }
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.students')]));
                return redirect()->back();
            }
        }

        Flash::success(__('messages.saved', ['model' => trans('lang.students')]));

        return redirect(route('students.index'));
    }

    /**
     * Display the specified students.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $allowedIds = $this->allowedStudentIds();

        if (is_array($allowedIds) && !in_array((int) $id, array_map('intval', $allowedIds))) {
            abort(403, 'غير مصرح لك بعرض هذا الطالب');
        }

        $students = $this->studentsRepository->find($id);

        if (empty($students)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.students')]));
            return redirect(route('students.index'));
        }

        return view('backend.students.show')->with('students', $students);
    }

    /**
     * Show the form for editing the specified students.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $allowedIds = $this->allowedStudentIds();

        if (is_array($allowedIds) && !in_array((int) $id, array_map('intval', $allowedIds))) {
            abort(403, 'غير مصرح لك بتعديل هذا الطالب');
        }

        $students = $this->studentsRepository->find($id);

        if (empty($students)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.students')]));
            return redirect(route('students.index'));
        }

        return view('backend.students.edit')->with('students', $students);
    }

    /**
     * Update the specified students in storage.
     *
     * @param int $id
     * @param UpdatestudentsRequest $request
     *
     * @return Response
     */
    public function update($id, UpdatestudentsRequest $request)
    {
        $allowedIds = $this->allowedStudentIds();

        if (is_array($allowedIds) && !in_array((int) $id, array_map('intval', $allowedIds))) {
            abort(403, 'غير مصرح لك بتحديث هذا الطالب');
        }

        $students = $this->studentsRepository->find($id);

        if (empty($students)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.students')]));
            return redirect(route('students.index'));
        }

        try {
            $students = $this->studentsRepository->update($request->all(), $id);

            if ($students->team_leader == 1) {
                \DB::insert('insert into team (team_leader_id,students_id) values(?,?)', [$students->id, $students->id]);

                \DB::table('students')
                    ->where('id', $students->id)
                    ->update([
                        'team_leader_id' => $students->id
                    ]);
            }
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.students')]));
                return redirect()->back();
            }
        }

        Flash::success(__('messages.updated', ['model' => trans('lang.students')]));

        return redirect(route('students.index'));
    }

    /**
     * Remove the specified students from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        $allowedIds = $this->allowedStudentIds();

        if (is_array($allowedIds) && !in_array((int) $id, array_map('intval', $allowedIds))) {
            abort(403, 'غير مصرح لك بحذف هذا الطالب');
        }

        $students = $this->studentsRepository->find($id);

        if (empty($students)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.students')]));
            return redirect(route('students.index'));
        }

        try {
            $this->studentsRepository->delete($id);
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.foreign_entry', ['model' => trans('lang.students')]));
                return redirect()->back();
            }
        }

        Flash::success(__('messages.deleted', ['model' => trans('lang.students')]));

        return redirect(route('students.index'));
    }
}