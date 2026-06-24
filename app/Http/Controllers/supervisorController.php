<?php

namespace App\Http\Controllers;

use App\DataTables\supervisorDataTable;
use App\Http\Requests;
use App\Http\Requests\CreatesupervisorRequest;
use App\Http\Requests\UpdatesupervisorRequest;
use App\Repositories\supervisorRepository;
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


class supervisorController extends AppBaseController
{

            /** @var  UserRepository */
    private $userRepository;
    /**
     * @var RoleRepository
     */
    private $roleRepository;
    /** @var  supervisorRepository */
    private $supervisorRepository;

    public function __construct(supervisorRepository $supervisorRepo,UserRepository $userRepo, RoleRepository $roleRepo)
    {
        $this->supervisorRepository = $supervisorRepo;
        $this->userRepository = $userRepo;
        $this->roleRepository = $roleRepo;
    }

    /**
     * Display a listing of the  supervisor.
     *
     * @param supervisorDataTable $supervisorDataTable
     * @return Response
     */
    public function index(supervisorDataTable $supervisorDataTable)
    {
        return $supervisorDataTable->render('backend.supervisors.index');
    }

    /**
     * Show the form for creating a new supervisor.
     *
     * @return Response
     */
    public function create()
    {
        return view('backend.supervisors.create');
    }

    /**
     * Store a newly created supervisor in storage.
     *
     * @param CreatesupervisorRequest $request
     *
     * @return Response
     */
    public function store(CreatesupervisorRequest $request)
    {
        $input = $request->all();
             
        $input['roles'] = [5];
        $input['password'] = Hash::make($input['password']);
        $input['api_token'] = Str::random(60);
        $input['activation_token'] = Str::random(60);
        $input['verification_code'] =  random(4,123456789);

        unset($input['change_password']);
        // unset($input['group']);
        // unset($input['create_wallet']);
       
    try{
               $user = $this->userRepository->create($input);
            $user->syncRoles([5]);

            $input['users_id'] = $user->id;
        $supervisor = $this->supervisorRepository->create($input);
 } catch (\Exception $e) { // It's actually a QueryException but this works too
               if ($e->getCode() == 23000) {
                 Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.supervisor') ]));
                  return redirect()->back();
                   // Deal with duplicate key error
               }
            }
        Flash::success(__('messages.saved', ['model' => trans('lang.supervisor')]));

        return redirect(route('supervisor.index'));
    }
    
    /**
     * Display the specified supervisor.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $supervisor = $this->supervisorRepository->find($id);

        if (empty($supervisor)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.supervisor')]));

            return redirect(route('supervisor.index'));
        }

        return view('backend.supervisors.show')->with('supervisor', $supervisor);
    }

    /**
     * Show the form for editing the specified supervisor.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $supervisor = $this->supervisorRepository->find($id);

        if (empty($supervisor)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.supervisor')]));

            return redirect(route('supervisor.index'));
        }

        return view('backend.supervisors.edit')->with('supervisor', $supervisor);
    }

    /**
     * Update the specified supervisor in storage.
     *
     * @param  int              $id
     * @param UpdatesupervisorRequest $request
     *
     * @return Response
     */
    public function update($id, UpdatesupervisorRequest $request)
    {
        $supervisor = $this->supervisorRepository->find($id);

        if (empty($supervisor)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.supervisor')]));

            return redirect(route('supervisor.index'));
        }

        try {



        $supervisor = $this->supervisorRepository->update($request->all(), $id);
 } catch (\Exception $e) { // It's actually a QueryException but this works too
               if ($e->getCode() == 23000) {
                 Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.supervisor')]));
                  return redirect()->back();
                   // Deal with duplicate key error
               }
            }
        Flash::success(__('messages.updated', ['model' => trans('lang.supervisor')]));

        return redirect(route('supervisor.index'));
    }

    /**
     * Remove the specified supervisor from storage.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        $supervisor = $this->supervisorRepository->find($id);

        if (empty($supervisor)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.supervisor')]));

            return redirect(route('supervisor.index'));
        }
    try {


        $this->supervisorRepository->delete($id);

         } catch (\Exception $e) { // It's actually a QueryException but this works too
               if ($e->getCode() == 23000) {
                 Flash::error(__('messages.foreign_entry', ['model' => trans('lang.supervisor')]));
                  return redirect()->back();
                   // Deal with duplicate key error
               }
            }

        Flash::success(__('messages.deleted', ['model' => trans('lang.supervisor')]));

        return redirect(route('supervisor.index'));
    }
}
