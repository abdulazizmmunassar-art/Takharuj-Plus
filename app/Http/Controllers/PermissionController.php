<?php

namespace App\Http\Controllers;

use App\DataTables\PermissionDataTable;
use App\Http\Requests;
use App\Models\RoleHasPermissions;
use App\Models\Page;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Http\Requests\CreatePermissionRequest;
use App\Http\Requests\UpdatePermissionRequest;
use App\Repositories\PermissionRepository;
// use Flash;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Response;
// use Validator;
use Illuminate\Support\Str;
use Laracasts\Flash\Flash;
use Yajra\Datatables\Datatables;

class PermissionController extends Controller
{
  /** @var  PermissionRepository */
  private $permissionRepository;

  public function __construct(PermissionRepository $permissionRepo)
  {

    $this->permissionRepository = $permissionRepo;
  }

  /**
   * Display a listing of the Permission.
   *
   * @param PermissionDataTable $permissionDataTable
   * @return Response
   */
  public function index(PermissionDataTable $permissionDataTable)
  {
    return $permissionDataTable->render(backend_dot() . 'settings.permissions.index');
  }

  public function refreshPermissions(Request $request)
  {
    //        dd('ff');
    //  Artisan::call('db:seed',['--class'=> 'DemoPermissionsPermissionsTableSeeder']);
    redirect()->back();
    //Flash::success('Permission refreshed successfully.');

    //return redirect(route('permissions.index'));
  }

  public function givePermissionToRole(Request $request)
  {
    if (env('APP_DEMO', false)) {
      Flash::warning('This is only demo app you can\'t change this section ');
    } else {
      $input = $request->all();
      $this->permissionRepository->givePermissionToRole($input);
    }
  }

  public function revokePermissionToRole(Request $request)
  {
    if (env('APP_DEMO', false)) {
      Flash::warning('This is only demo app you can\'t change this section ');
    } else {
      $input = $request->all();
      $this->permissionRepository->revokePermissionToRole($input);
    }
  }

  public function roleHasPermission(Request $request)
  {
    $input = $request->all();
    //dd($input);
    $result = $this->permissionRepository->roleHasPermission($input);
    return json_encode($result);
  }


  /**
   * Show the form for creating a new Permission.
   *
   * @return Response
   */
  public function create()
  {
    return view(backend_dot() . 'settings.permissions.create');
  }

  /**
   * Store a newly created Permission in storage.
   *
   * @param CreatePermissionRequest $request
   *
   * @return Response
   */
  public function store(CreatePermissionRequest $request)
  {

    $input = $request->all();

    $AllPrivliage = false;
    $name = $input['name'];
    // $title_ar=$input['title_ar'];
    // $title_en=$input['title_en'];
    $title_ar = $input['title'];
    $title_en = $input['title'];


    if ($input['AllPrivliage']) {
      $AllPrivliage = true;
    }
    unset($input['AllPrivliage']);
    $PartsOFPermission = explode('.', $name);

    if (isset($PartsOFPermission[1])) {
      $input['permission_name'] = $PartsOFPermission[1];
    } else {
      $input['permission_name'] = $PartsOFPermission[0];
    }





    $RouteList = GetRouteLIstResurce();
    if ($AllPrivliage) {
      if (count($RouteList) > 0) {
        foreach ($RouteList as $key => $route) {
          $input['name'] = $name . '.' . $route;
          $input['title_ar'] = __('crud.' . $route) . '.' . $title_ar;
          $input['title_en'] = __('crud.' . $route) . '.' . $title_en;
          $input['permission_name'] = $route;
          if (empty($input['description'])) {
            $input['description'] = __('crud.' . $route) . '.' . $title_ar;
          }



          $permission = $this->permissionRepository->create($input);
        }
      } else {


        $permission = $this->permissionRepository->create($input);
      }
    } else {
      $permission = $this->permissionRepository->create($input);
    }



    // $permission = $this->permissionRepository->create($input);

    Flash::success('Permission saved successfully.');

    return redirect(route('permissions.index'));
  }

  /**
   * Display the specified Permission.
   *
   * @param  int $id
   *
   * @return Response
   */
  public function show($id)
  {
    $permission = $this->permissionRepository->find($id);

    if (empty($permission)) {
      Flash::error('Permission not found');

      return redirect(route('permissions.index'));
    }

    return view(backend_dot() . 'settings.permissions.show')->with('permission', $permission);
  }

  /**
   * Show the form for editing the specified Permission.
   *
   * @param  int $id
   *
   * @return Response
   */
  public function edit($id)
  {
    $permission = $this->permissionRepository->find($id);

    if (empty($permission)) {
      Flash::error('Permission not found');

      return redirect(route('permissions.index'));
    }

    return view(backend_dot() . 'settings.permissions.edit')->with('permission', $permission);
  }

  /**
   * Update the specified Permission in storage.
   *
   * @param  int              $id
   * @param UpdatePermissionRequest $request
   *
   * @return Response
   */
  public function update($id, UpdatePermissionRequest $request)
  {
    if (env('APP_DEMO', false)) {
      Flash::warning('This is only demo app you can\'t change this section ');
      return redirect(route('permissions.index'));
    }
    $permission = $this->permissionRepository->find($id);

    if (empty($permission)) {
      Flash::error('Permission not found');

      return redirect(route('permissions.index'));
    }

    $permission = $this->permissionRepository->update($request->all(), $id);

    Flash::success('Permission updated successfully.');

    return redirect(route('permissions.index'));
  }

  /**
   * Remove the specified Permission from storage.
   *
   * @param  int $id
   *
   * @return Response
   */
  public function destroy($id)
  {
    if (env('APP_DEMO', false)) {
      Flash::warning('This is only demo app you can\'t change this section ');
      return redirect(route('permissions.index'));
    }
    $permission = $this->permissionRepository->find($id);

    if (empty($permission)) {
      Flash::error('Permission not found');

      return redirect(route('permissions.index'));
    }

    $this->permissionRepository->delete($id);

    Flash::success('Permission deleted successfully.');

    return redirect(route('permissions.index'));
  }

  /**
   * Show the form for creating a new Permission.
   *
   * @return Response
   */
  public function PermissionsPage()
  {



    return view(backend_dot() . 'permissions.index');
  }
  /**
   * Show the form for creating a new Permission.
   *
   * @return Response
   */
  public function PermissionsPageCreate()
  {
    return view(backend_dot() . 'permissions.create');
  }
  /**
   * Show the form for creating a new Permission.
   *
   * @return Response
   */
  public function PermissionsPageEdit($id)
  {

    $permission = $this->permissionRepository->find($id);

    if (empty($permission)) {
      Flash::error('Permission not found');

      return redirect(route('permissions.index'));
    }

    return view(backend_dot() . 'permissions.edit')->with('permission', $permission);
  }
  public function getPermissionsDataTable()
  {


    $routlist = GetRouteLIstResurce();

    $data = $this->permissionRepository->with('page')->with('roles')
      ->where(function ($q) {

        if (isset($_GET['page_id']) && $_GET['page_id'] != '' && $_GET['page_id'] != 0) {
          $page_id = $_GET['page_id'];
          $q->where('page_id', $page_id);
        }
      })
      ->whereHas('roles', function ($query) {
        $query->where(function ($q) {

          if (isset($_GET['role_id']) && $_GET['role_id'] != '' && $_GET['role_id'] != 0) {
            $role_id = $_GET['role_id'];
            $q->where('role_id', $role_id);
          }
        });
      })->where(function ($q) {
        if (isset($_GET['permission_name']) && $_GET['permission_name'] != '') {
          $permission_name = $_GET['permission_name'];
          // $q->where('permission_name','destroy');
          $q->where('permission_name', $permission_name);
        }
      })->get();

    return Datatables::of($data)

      ->addIndexColumn()
      //     ->editColumn('status',
      // function ($row ) {
      //   if ($row->status=='active') {
      //  return  "<span class='badge badge-success w-100'>".$row->status."</span> ";
      //   }else{
      //      "<span class='badge badge-danger w-100'>".$row->status."</span> ";
      //   }

      //  })
      // ->editColumn('currencies', function ($table) {
      //      return getArrayColumn($table->currencies,'name');
      //  })
      ->editColumn('name', function ($row) {

        if ($row->page) {
          // return $row->page->title_ar;
          return app()->getLocale() == 'ar' ? $row->page->title_ar : $row->page->title_en;
        }
      })
      ->editColumn('roles', function ($row) {

        if ($row->roles) {

          return getArrayColumn($row->roles, ('title_' . app()->getLocale()));
        }
      })
      ->editColumn('permission_name', function ($row) {
        if (\Lang::has('crud.' . $row->permission_name)) {
          return trans('crud.' . $row->permission_name);
        }
        if ((app()->getLocale() == 'ar' ? !empty($row->title_ar) : !empty($row->title_en))) {
          return (app()->getLocale() == 'ar' ? $row->title_ar : $row->title_en);
        }
        // if (!empty($row->title)) {
        //              return $row->title;
        //  }
        return $row->permission_name;
      })

      ->escapeColumns([])
      ->make(true);


  }
  public function swithPrivligeRole(Request $request)
  {
    $input = $request->all();

    $validator = Validator::make($request->all(), [
      'role_id' => 'required|integer|exists:roles,id',
      'page_id' => 'required|array',
      'oper' => 'required|string|in:add,delete'
    ]);
    if ($validator->fails()) {
      $messages =  $validator->errors()->all();
      $json['status'] = false;
      $json['msg'] = $messages[0];
      return $json;
    }

    $pageidlist = array_values($input['page_id']);
    $role_id = $input['role_id'];
    $oper = $input['oper'];
    $response['status'] = true;
    $response['msg'] = trans('lang.successfully');
    if ($oper == 'add') {
      $response =  $this->storeAjax($request);
    } elseif ($oper == 'delete') {
      $response =  $this->RemovePermissionAjax($request);
    }

    return $response;
  }

  public function RemovePermissionAjax(Request $request)
  {
    $input = $request->all();
    $successfully = "init";
    $validator = Validator::make($request->all(), [
      'role_id' => 'required|integer|exists:roles,id',
      'page_id' => 'required|array',
      'oper' => 'required|string|in:delete'
    ]);
    if ($validator->fails()) {
      $messages =  $validator->errors()->all();
      // $titlePage = "الاستعلام عن الرصيد ";
      // flash()->overlay($messages[0],$titlePage);
      //   Flash::error($messages[0]);
      //  return redirect()->back();
      $json['status'] = false;
      $json['msg'] = $messages[0];
      return $json;
    }

    $pageidlist = array_values($input['page_id']);
    $role_id = $input['role_id'];
    $oper = $input['oper'];
    $RouteList = array();
    if (isset($input['permission_name'])) {
      $RouteList = array_values($input['permission_name']);
    }

    $role = Role::find($role_id);
    if (!empty($role)) {
      $successfully = "role exist";

      $data = $this->permissionRepository->whereIn('page_id', $pageidlist)
        ->where(function ($q) use ($RouteList) {

          if (!empty($RouteList)) {


            $routs = implode(',', $RouteList);
            // $q->where('permission_name','destroy');
            $q->whereIn('permission_name', $RouteList);
          }
        })->get();

      // dd($data);
      if (!empty($data)) {
        $successfully = "data";
        //  print_r($data);
        // return $data;
        foreach ($data as $key => $row) {

          if ($role->roleHasPermissionssionTo($row->name)) {

            $role->revokePermissionTo($row->name);
          }
        }
      }
    }
    $json['status'] = true;
    $json['msg'] = $successfully;
    return $json;
  }
  public function storeAjax(Request $request)
  {

    $input = $request->all();

    $validator = Validator::make($request->all(), [
      'role_id' => 'required|integer|exists:roles,id',
      'page_id' => 'required|array',
      'permission_name' => 'required|array',
      'oper' => 'required|string|in:add'
    ]);
    if ($validator->fails()) {
      $messages =  $validator->errors()->all();
      // $titlePage = "الاستعلام عن الرصيد ";
      // flash()->overlay($messages[0],$titlePage);
      //   Flash::error($messages[0]);
      //  return redirect()->back();
      $json['status'] = false;
      $json['msg'] = $messages[0];
      return $json;
    }

    $pageidlist = array_values($input['page_id']);
    $role_id = $input['role_id'];
    $oper = $input['oper'];
    $RouteList = array();
    if (isset($input['permission_name'])) {
      $RouteList = array_values($input['permission_name']);
    }
    //dd($RouteList);
    $successfully = "init";
    $role = Role::find($role_id);
    if (!empty($role)) {
      $successfully = "role";

      $data = $this->permissionRepository->whereIn('page_id', $pageidlist)->first();

      if (!empty($data) && count((array)$data) > 0) {

        $successfully = "data";
        //  print_r($data);
        // return $data;

        $data = $this->permissionRepository->whereIn('page_id', $pageidlist)
          ->where(function ($q) use ($RouteList) {

            if (!empty($RouteList)) {
              $routs = implode(',', $RouteList);
              // $q->where('permission_name','destroy');
              $q->whereIn('permission_name', $RouteList);
            }
          })->get();

        // if (!empty($RouteList)) {
        foreach ($data as $key => $row) {
          // foreach ($RouteList as $key => $route) {

          if (!$role->hasPermissionTo($row->name)) {
            // $successfully.="inner".$row->name;
            $role->givePermissionTo($row->name);
          }
          // }

        }
        // }
      } else {

        //$successfully.="Page";
        $Pages = Page::whereIn('id', $pageidlist)->get();
        if (!empty($Pages)) {
          if (!empty($RouteList)) {
            foreach ($Pages as $key => $page) {

              if ($page->type) {
                foreach ($RouteList as $key => $route) {
                  $inputIns['name'] = $page->name . '.' . $route;
                  $inputIns['name_ar'] = __('crud.' . $route) . '.' . $page->title_ar;
                  $inputIns['name_en'] = __('crud.' . $route) . '.' . $page->title_en;

                  $nameroute = $page->name . '.' . $route;
                  $permissionexist = $this->permissionRepository->where('name', $nameroute)->count();
                  if ($permissionexist == 0) {

                    $inputIns['page_id'] = $page->id;
                    $inputIns['permission_name'] = $route;
                    $inputIns['description'] = __('crud.' . $route) . '.' . $page->title_ar;
                    $permission = $this->permissionRepository->create($inputIns);
                    $role->givePermissionTo($nameroute);
                  }
                }
              } else {
                $inputIns['name'] = $page->name;
                $inputIns['name_ar'] = $page->title_ar;
                $inputIns['name_en'] = $page->title_en;

                $nameroute = $page->name;
                $permissionexist = $this->permissionRepository->where('name', $nameroute)->count();
                if ($permissionexist == 0) {
                  $inputIns['page_id'] = $page->id;
                  $inputIns['permission_name'] = $nameroute;
                  $inputIns['description'] = $page->title_ar;
                  $permission = $this->permissionRepository->create($inputIns);
                  $role->givePermissionTo($nameroute);
                }
              }
            }
          }
        }
      }
    }



    $json['status'] = true;
    $json['msg'] = $successfully;
    return $json;
  }

  public function deletePermissionsNoexist()
  {
    $model_has_roles = \DB::table('model_has_roles')->get();
     foreach ($model_has_roles as $key => $value) {
      $user = \DB::table('users')->find($value->model_id);
      if (empty($user)) {
        //  $value->delete();
        \DB::table('model_has_roles')->where('model_id', $value->model_id)->delete();
      }
    }

    $role_has_permissions = \DB::table('role_has_permissions')->get();
    foreach ($role_has_permissions as $key => $value) {
      $permissions = \DB::table('permissions')->find($value->permission_id);
      if (empty($permissions)) {
        //  $value->delete();
        \DB::table('role_has_permissions')->where('permission_id', $value->permission_id)->delete();
      }
    }
  }
}
