<?php

namespace App\Http\Controllers;

use App\DataTables\head_departmentDataTable;
use App\Http\Requests;
use App\Http\Requests\Createhead_departmentRequest;
use App\Http\Requests\Updatehead_departmentRequest;
use App\Repositories\head_departmentRepository;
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
use App\Models\colleges;
use App\Models\department_management;

class head_departmentController extends AppBaseController
{
    /** @var UserRepository */
    private $userRepository;

    /**
     * @var RoleRepository
     */
    private $roleRepository;

    /** @var head_departmentRepository */
    private $headDepartmentRepository;

    public function __construct(head_departmentRepository $headDepartmentRepo, UserRepository $userRepo, RoleRepository $roleRepo)
    {
        $this->headDepartmentRepository = $headDepartmentRepo;
        $this->userRepository = $userRepo;
        $this->roleRepository = $roleRepo;
    }

    /**
     * Display a listing of the head_department.
     *
     * @param head_departmentDataTable $headDepartmentDataTable
     * @return Response
     */
    public function index(head_departmentDataTable $headDepartmentDataTable)
    {
        return $headDepartmentDataTable->render('backend.head_departments.index');
    }

    /**
     * Show the form for creating a new head_department.
     *
     * @return Response
     */
    public function create()
    {
        $colleges = colleges::pluck('name', 'id');
        $departments = department_management::pluck('name', 'id');

        return view('backend.head_departments.create', compact('colleges', 'departments'));
    }

    /**
     * Store a newly created head_department in storage.
     *
     * @param Createhead_departmentRequest $request
     *
     * @return Response
     */
    public function store(Createhead_departmentRequest $request)
    {
        $input = $request->all();

        $input['roles'] = ['head_department'];
        $input['password'] = Hash::make($input['password']);
        $input['api_token'] = Str::random(60);
        $input['activation_token'] = Str::random(60);
        $input['verification_code'] = rand(1000, 9999);

        unset($input['change_password']);

        try {
            $user = $this->userRepository->create($input);
            $user->syncRoles(['head_department']);

            $input['users_id'] = $user->id;
            $headDepartment = $this->headDepartmentRepository->create($input);
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.duplicate_entry', ['model' => 'رئيس القسم']));
                return redirect()->back()->withInput();
            }

            throw $e;
        }

        Flash::success(__('messages.saved', ['model' => 'رئيس القسم']));

        return redirect(route('head_department.index'));
    }

    /**
     * Display the specified head_department.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $headDepartment = $this->headDepartmentRepository->find($id);

        if (empty($headDepartment)) {
            Flash::error(__('messages.not_found', ['model' => 'رئيس القسم']));
            return redirect(route('head_department.index'));
        }

        return view('backend.head_departments.show')->with('headDepartment', $headDepartment);
    }

    /**
     * Show the form for editing the specified head_department.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $headDepartment = $this->headDepartmentRepository->find($id);

        if (empty($headDepartment)) {
            Flash::error(__('messages.not_found', ['model' => 'رئيس القسم']));
            return redirect(route('head_department.index'));
        }

        $colleges = colleges::pluck('name', 'id');
        $departments = department_management::pluck('name', 'id');

        return view('backend.head_departments.edit', compact('headDepartment', 'colleges', 'departments'));
    }

    /**
     * Update the specified head_department in storage.
     *
     * @param int $id
     * @param Updatehead_departmentRequest $request
     *
     * @return Response
     */
    public function update($id, Updatehead_departmentRequest $request)
    {
        $headDepartment = $this->headDepartmentRepository->find($id);

        if (empty($headDepartment)) {
            Flash::error(__('messages.not_found', ['model' => 'رئيس القسم']));
            return redirect(route('head_department.index'));
        }

        try {
            $input = $request->all();

            $user = User::find($headDepartment->users_id);
            if ($user) {
                $userData = [
                    'name'  => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                ];

                if ($request->filled('password')) {
                    $userData['password'] = Hash::make($request->password);
                }

                $user->update($userData);
            }

            $headDepartment = $this->headDepartmentRepository->update($input, $id);
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.duplicate_entry', ['model' => 'رئيس القسم']));
                return redirect()->back()->withInput();
            }

            throw $e;
        }

        Flash::success(__('messages.updated', ['model' => 'رئيس القسم']));

        return redirect(route('head_department.index'));
    }

    /**
     * Remove the specified head_department from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        $headDepartment = $this->headDepartmentRepository->find($id);

        if (empty($headDepartment)) {
            Flash::error(__('messages.not_found', ['model' => 'رئيس القسم']));
            return redirect(route('head_department.index'));
        }

        try {
            $user = User::find($headDepartment->users_id);

            $this->headDepartmentRepository->delete($id);

            if ($user) {
                $user->delete();
            }
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.foreign_entry', ['model' => 'رئيس القسم']));
                return redirect()->back();
            }

            throw $e;
        }

        Flash::success(__('messages.deleted', ['model' => 'رئيس القسم']));

        return redirect(route('head_department.index'));
    }
}