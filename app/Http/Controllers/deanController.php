<?php

namespace App\Http\Controllers;

use App\DataTables\deanDataTable;
use App\Http\Requests;
use App\Http\Requests\CreatedeanRequest;
use App\Http\Requests\UpdatedeanRequest;
use App\Repositories\deanRepository;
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

class deanController extends AppBaseController
{
    /** @var UserRepository */
    private $userRepository;

    /**
     * @var RoleRepository
     */
    private $roleRepository;

    /** @var deanRepository */
    private $deanRepository;

    public function __construct(deanRepository $deanRepo, UserRepository $userRepo, RoleRepository $roleRepo)
    {
        $this->deanRepository = $deanRepo;
        $this->userRepository = $userRepo;
        $this->roleRepository = $roleRepo;
    }

    /**
     * Display a listing of the dean.
     *
     * @param deanDataTable $deanDataTable
     * @return Response
     */
    public function index(deanDataTable $deanDataTable)
    {
        return $deanDataTable->render('backend.deans.index');
    }

    /**
     * Show the form for creating a new dean.
     *
     * @return Response
     */
    public function create()
    {
        return view('backend.deans.create');
    }

    /**
     * Store a newly created dean in storage.
     *
     * @param CreatedeanRequest $request
     *
     * @return Response
     */
    public function store(CreatedeanRequest $request)
    {
        $input = $request->all();

        $input['roles'] = [3];
        $input['password'] = Hash::make($input['password']);
        $input['api_token'] = Str::random(60);
        $input['activation_token'] = Str::random(60);
        $input['verification_code'] = rand(1000, 9999);

        unset($input['change_password']);

        try {
            $user = $this->userRepository->create($input);
            $user->syncRoles([3]);

            $input['users_id'] = $user->id;
            $dean = $this->deanRepository->create($input);
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.dean')]));
                return redirect()->back()->withInput();
            }
            throw $e;
        }

        Flash::success(__('messages.saved', ['model' => trans('lang.dean')]));

        return redirect(route('dean.index'));
    }

    /**
     * Display the specified dean.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $dean = $this->deanRepository->find($id);

        if (empty($dean)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.dean')]));
            return redirect(route('dean.index'));
        }

        return view('backend.deans.show')->with('dean', $dean);
    }

    /**
     * Show the form for editing the specified dean.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $dean = $this->deanRepository->find($id);

        if (empty($dean)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.dean')]));
            return redirect(route('dean.index'));
        }

        return view('backend.deans.edit')->with('dean', $dean);
    }

    /**
     * Update the specified dean in storage.
     *
     * @param  int $id
     * @param UpdatedeanRequest $request
     *
     * @return Response
     */
    public function update($id, UpdatedeanRequest $request)
    {
        $dean = $this->deanRepository->find($id);

        if (empty($dean)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.dean')]));
            return redirect(route('dean.index'));
        }

        try {
            $input = $request->all();

            $user = User::find($dean->users_id);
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

            $dean = $this->deanRepository->update($input, $id);
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.dean')]));
                return redirect()->back()->withInput();
            }
            throw $e;
        }

        Flash::success(__('messages.updated', ['model' => trans('lang.dean')]));

        return redirect(route('dean.index'));
    }

    /**
     * Remove the specified dean from storage.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        $dean = $this->deanRepository->find($id);

        if (empty($dean)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.dean')]));
            return redirect(route('dean.index'));
        }

        try {
            $user = User::find($dean->users_id);

            $this->deanRepository->delete($id);

            if ($user) {
                $user->delete();
            }
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.foreign_entry', ['model' => trans('lang.dean')]));
                return redirect()->back();
            }
            throw $e;
        }

        Flash::success(__('messages.deleted', ['model' => trans('lang.dean')]));

        return redirect(route('dean.index'));
    }
}