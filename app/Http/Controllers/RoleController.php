<?php

namespace App\Http\Controllers;

use App\DataTables\RoleDataTable;
use App\Http\Requests;
use App\Http\Requests\CreateRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Repositories\RoleRepository;
use Flash;
use App\Http\Controllers\Controller;
use Response;
use App\Models\encodings;
use App\Models\User;
use App\Events\eventhistory;
use Spatie\Permission\Contracts\Role;

class RoleController extends Controller
{
    /** @var  RoleRepository */
    private $roleRepository;

    public function __construct(RoleRepository $roleRepo)
    {

        $this->roleRepository = $roleRepo;
    }

    /**
     * Display a listing of the Role.
     *
     * @param RoleDataTable $roleDataTable
     * @return Response
     */
    public function index(RoleDataTable $roleDataTable)
    {
        return $roleDataTable->render(backend_dot().'settings.roles.index');
    }

    /**
     * Show the form for creating a new Role.
     *
     * @return Response
     */
    public function create()
    {
        // $defaultRoles = $this->roleRepository->findByField('default', '1');
        $stsupplier=\DB::table('roles')->where('default', '=','1')->get()->toArray();
        $screenstatus='create';
        if(empty($stsupplier)){

            $defaultid=null;
}else{
    $defaultid=$stsupplier[0]->id;
}
// dd($defaultid);
return view(backend_dot().'settings.roles.create')->with("screenstatus", $screenstatus) ->with("defaultid",$defaultid );


        // return view(backend_dot().'settings.roles.create');
    }

    /**
     * Store a newly created Role in storage.
     *
     * @param CreateRoleRequest $request
     *
     * @return Response
     */
    public function store(CreateRoleRequest $request)
    {
        if(env('APP_DEMO',false)) {
            Flash::warning('This is only demo app you can\'t change this section ');
            return redirect(route('roles.index'));
        }
        /////  عملية الحفظ  /////
 $id=  \DB::table('roles')->max('id');
 event(new eventhistory('5',($id+1),'1'));
 ///////////
        $input = $request->all();

        $role = $this->roleRepository->create($input);

        Flash::success('Role saved successfully.');

        return redirect(route('roles.index'));
    }

    /**
     * Display the specified Role.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $role = $this->roleRepository->find($id);

        if (empty($role)) {
            Flash::error('Role not found');

            return redirect(route('roles.index'));
        }

        return view(backend_dot().'settings.roles.show')->with('role', $role);
    }
    public function dashbord2()
    {


        return view(backend_dot().'dashbord2');
    }
    public function show_history($id)
    {
        // dd($id);
        $rr=\DB::table('history')->where('id_table', '=', 5)->where('row_number', '=', $id)->get();
        //$ddsd=getDateColumn($rr, 'Date');
        foreach($rr as $key => $id)
        {

        $insert_data[] = array(
            'id_table'  =>\Helper::allTables($rr[$key]->id_table,'one'),
            'process_number'   =>\Helper::allProcess($rr[$key]->process_number,'one'),
               'Date'    =>  $rr[$key]->Date,

              'id_user'   =>  User::where('id', $rr[$key]->id_user)->first()!=null?User::where('id', $rr[$key]->id_user)->first()->name_ar:'',
            'note'   =>  $rr[$key]->note
            );

        }
        if(!empty($insert_data))
        {     //dd($id);
            return view('backend.settings.roles.show_history')->with('user', $insert_data);
        }
        Flash::error(__('lang.no_operations'));

            return redirect(route('roles.index'));


    }
    /**
     * Show the form for editing the specified Role.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $role = $this->roleRepository->find($id);

        if (empty($role)) {
            Flash::error('Role not found');

            return redirect(route('roles.index'));
        }
        $stsupplier=\DB::table('roles')->where('default', '=','1')->get()->toArray();
        $screenstatus='edit';
        if(empty($stsupplier)){

            $defaultid=null;
}else{
    $defaultid=$stsupplier[0]->id;
}
        return view(backend_dot().'settings.roles.edit')->with('role', $role)
        ->with("screenstatus", $screenstatus) ->with("defaultid",$defaultid )
        ;
    }

    /**
     * Update the specified Role in storage.
     *
     * @param  int              $id
     * @param UpdateRoleRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateRoleRequest $request)
    {
        if(env('APP_DEMO',false)) {
            Flash::warning('This is only demo app you can\'t change this section ');
            return redirect(route('roles.index'));
        }
         /////  عملية التعديل  /////
event(new eventhistory('5',$id,'2'));
///////////
        $role = $this->roleRepository->find($id);

        if (empty($role)) {
            Flash::error('Role not found');

            return redirect(route('roles.index'));
        }

        $role = $this->roleRepository->update($request->all(), $id);

        Flash::success('Role updated successfully.');

        return redirect(route('roles.index'));
    }

    /**
     * Remove the specified Role from storage.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        $role = $this->roleRepository->find($id);

        if (empty($role)) {
            Flash::error('Role not found');

            return redirect(route('roles.index'));
        }
/////  عملية الحذف  /////
event(new eventhistory('5',$id,'3'));
///////////
        $this->roleRepository->delete($id);

        Flash::success('Role deleted successfully.');

        return redirect(route('roles.index'));
    }
}
