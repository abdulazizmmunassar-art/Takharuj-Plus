<?php

namespace App\Http\Controllers;

use App\DataTables\UserDataTable;
use App\Events\UserRoleChangedEvent;
use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;
use Flash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Prettus\Validator\Exceptions\ValidatorException;
use App\Http\Controllers\AppBaseController;
use Illuminate\Support\Str;
use App\Models\User;

// use Google\Client as GoogleClient;
// use Illuminate\Support\Facades\Http;

use Google\Client;
// use Google\Service\Firebase;

class UserController extends AppBaseController
{
    /** @var  UserRepository */
    private $userRepository;
    /**
     * @var RoleRepository
     */
    private $roleRepository;



    public function __construct(UserRepository $userRepo, RoleRepository $roleRepo)
    {

        $this->userRepository = $userRepo;
        $this->roleRepository = $roleRepo;

    }

    /**
     * Display a listing of the User.
     *
     * @param UserDataTable $userDataTable
     * @return Response
     */
    public function index(UserDataTable $userDataTable)
    {
        return $userDataTable->render('backend.settings.users.index');
    }

    /**
     * Display a user profile.
     *
     * @param
     * @return Response
     */
    public function profile()
    {
        $user = $this->userRepository->find(auth()->id()); unset($user->password);

        $role = $this->roleRepository->pluck('name', 'name');
        $rolesSelected = $user->getRoleNames()->toArray();
        //dd($customFieldsValues);

        return view('backend.settings.users.profile', compact(['user', 'role', 'rolesSelected']));
    }

    /**
     * Show the form for creating a new User.
     *
     * @return Response
     */
    public function create()
    {
        $role = $this->roleRepository->pluck('name', 'name');

        $rolesSelected = [];


        return view('backend.settings.users.create')
            ->with("role", $role)
            ->with("rolesSelected", $rolesSelected);
    }

   
    
    /**
     * Store a newly created User in storage.
     *
     * @param CreateUserRequest $request
     *
     * @return Response
     */
    public function store(Request $request)
    {


        $input = $request->all();
// dd($input);
    //  $group=$input['group'];
    //  $create_wallet=$input['create_wallet'];
  
        $input['roles'] = isset($input['roles']) ? $input['roles'] : [];
        $input['password'] = Hash::make($input['password']);
        $input['api_token'] = Str::random(60);
        $input['activation_token'] = Str::random(60);
        $input['verification_code'] =  random(4,123456789);

        unset($input['change_password']);
        // unset($input['group']);
        // unset($input['create_wallet']);

        try {
            $user = $this->userRepository->create($input);
            $user->syncRoles($input['roles']);



        } catch (ValidatorException $e) {
            Flash::error($e->getMessage());
        }

        Flash::success('saved successfully.');

        return redirect(route('users.index'));
    }

    /**
     * Display the specified User.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $user = $this->userRepository->find($id);

        if (empty($user)) {
            Flash::error('User not found');

            return redirect(route('users.index'));
        }
   $role = $this->roleRepository->pluck('name', 'name');
        $rolesSelected = $user->getRoleNames()->toArray();
        return view('backend.settings.users.profile')->with('user', $user)
             ->with("role", $role)
            ->with("rolesSelected", $rolesSelected);
    }

    public function loginAsUser(Request $request, $id)
    {
        $user = $this->userRepository->find($id);
        if (empty($user)) {
            Flash::error('User not found');
            return redirect(route('users.index'));
        }
        auth()->login($user, true);
        if (auth()->id() !== $user->id) {
            Flash::error('User not found');
        }
        return redirect(route('users.profile'));
    }

    /**
     * Show the form for editing the specified User.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $user = $this->userRepository->find($id);
       // unset($user->password);
        $html = false;
        $role = $this->roleRepository->pluck('name', 'name');
        $rolesSelected = $user->getRoleNames()->toArray();

        if (empty($user)) {
            Flash::error('User not found');

            return redirect(route('users.index'));
        }
        return view('backend.settings.users.edit')
            ->with('user', $user)->with("role", $role)
            ->with("rolesSelected", $rolesSelected);
    }

    /**
     * Update the specified User in storage.
     *
     * @param int $id
     * @param UpdateUserRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateUserRequest $request)
    {


        $user = $this->userRepository->find($id);

        if (empty($user)) {
            Flash::error('User not found');
            return redirect(route('users.index'));
        }


        $input = $request->all();
            unset($input['group']);
        unset($input['create_wallet']);
        $input['roles'] = isset($input['roles']) ? $input['roles'] : [];
        if (isset($input['change_password'])) {
            if ($input['change_password']) {
                   if (empty($input['password'])) {
                  unset($input['password']);
                  } else {
                      $input['password'] = Hash::make($input['password']);
                  }

            }else{
              unset($input['password']);
            }

        }
         unset($input['change_password']);

        try {

          //dd($input);

          //$user = $this->userRepository->where('id',$id)->update($input);
            $user = $this->userRepository->update($input, $id);
            if (empty($user)) {
                Flash::error('User not found');
                return redirect(route('users.index'));
            }
            if (isset($input['avatar']) && $input['avatar']) {
                // $cacheUpload = $this->uploadRepository->getByUuid($input['avatar']);
                // $mediaItem = $cacheUpload->getMedia('avatar')->first();
                // $mediaItem->copy($user, 'avatar');
            }
          $user->syncRoles($input['roles']);

           // event(new UserRoleChangedEvent($user));
        } catch (ValidatorException $e) {
            Flash::error($e->getMessage());
        }


        Flash::success('User updated successfully.');

        return redirect()->back();

    }

    /**
     * Remove the specified User from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy($id)
    {

        $user = $this->userRepository->find($id);

        if (empty($user)) {
            Flash::error('User not found');

            return redirect(route('users.index'));
        }

   \DB::table('clients')->where('user_id', $id)->delete();
        $this->userRepository->delete($id);

        Flash::success('User deleted successfully.');

        return redirect(route('users.index'));
    }


                /**
     * Remove Media of Extraglasses
     * @param Request $request
     */
    public function UsersByRoles($role)
    {

         $content="";
           if ($role=='' || $role==null) {
            $users =$this->userRepository->where('status','accepted')->get();
           }else{
             $roles=array($role);
           if ($role=='employee') {
             $roles=array('admin','manager');
           }elseif ($role=='agent') {
             $roles=array('agent','superAgent');
           }

$users =$this->userRepository->where('status','accepted')
    ->whereHas("roles", function($q){
       $q->whereIn("name",$roles);

     })->get();

           }





        if (count($users)>0) {


           foreach ($users as $key=> $row) {
            $content.='
            <option value="'.$row->id.'">'.$row->name.'</option>';

         }



        }else{
            //  $content='
            // <option value="0">not exist</option>';
        }



        return  $content;
    }

       public function SearchInAccounts()
    {




  $data=[];
   $data =new User();

  if (isset($_GET['q']) && $_GET['q']!='') {
    $search=$_GET['q'];
                    $data->where('name', 'LIKE',"%$search%")->orWhere('phone', 'LIKE',"%$search%")->orWhere('email', 'LIKE', "%$search%");
                }



          $dataCount=$data->count();
             $data=$data->orderBy('created_at','asc')->get();




       return response()->json([
              'total_count' =>$dataCount,
              'incomplete_results' =>false,
              'status' =>true,
              'message' => 'Successfully created user!',
              'items' => $data,
          ], 201);
    //return  $output;

    }


    public function UserChat($id)
    {

         $data =User::where('id','!=',$id)->get(['id','name','socket_id','online','photo','updated_at']);

          return  $data;


    }

  
    public function sendNotification2()
    {
        
       $token="c7GohE83SJWF5bSdgGu3KG:APA91bGL76SZoQtXsUnSP1fqlx0ujp6bOg9dIViIZuQaQO3gad0N58DAraGqKKEPiSOu94-O5oys8AhtTktPQ1sD1vs67SnvbnKtYgwYCQrOp29Iw99Rp0E";
        // $token="cxcnyIgKTmGVbLefyM9Id2:APA91bFYpnz_zJLAqtgUn956Qwa0iUQCj8VRaWXALaNpewxpi3Z2XlNOhlxCJ6nS9EswZuwjf_1oc5g6Rj2ojG8PUB0a6fRBtEj5DZq7f6fw5JsW0TQVeNE";
        $title="تم";
         $body= "تم التوصيل بنجاح";

        //  $pathToJson = __DIR__ . '/public/json/file.json'; // Path to your service account json file
         $pathToJson = 'file:///C:/xampp81/htdocs/qouthar/public/json/file.json'; // Path to your service account json file
        //  $pathToJson = __DIR__ . '/public/json/file.json'; // Path to your service account json file

    // Initialize Google Client
    $client = new Client();
    $client->setAuthConfig($pathToJson);
    $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

    // Obtain an access token
    $accessToken = $client->fetchAccessTokenWithAssertion();

    // Prepare the notification
    $notification = [
        'message' => [
            'token' => $token,
            'notification' => [
                'title' => $title,
                'body' => $body,
            ],
        ],
    ];

    // Set the request headers
    $headers = [
        'Authorization: Bearer ' . $accessToken['access_token'],
        'Content-Type: application/json',
    ];

    // Send the notification
    $url = 'https://fcm.googleapis.com/v1/projects/qouthar-aa91e/messages:send'; // Replace with your project ID
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($notification));

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
    }
    
    public function testnotification()
    {
        $fcm = "DEVICE_FCM_TOKEN";

  $title = "اشعار جديد";
  $description = "تيست تيست تيست";

//    $credentialsFilePath = "json/file.json";  // local
  $credentialsFilePath = Http::get(asset('json/file.json')); // in server
  $client = new GoogleClient();
  $client->setAuthConfig($credentialsFilePath);
  $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
  $client->refreshTokenWithAssertion();
  $token = $client->getAccessToken();

  $access_token = $token['access_token'];

  $headers = [
    "Authorization: Bearer $access_token",
    'Content-Type: application/json'
];

$data = [
    "message" => [
        "token" => $fcm,
        "notification" => [
            "title" => $title,
            "body" => $description,
        ],
    ]
];
$payload = json_encode($data);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/project_id/messages:send');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_VERBOSE, true); // Enable verbose output for debugging
$response = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    return response()->json([
        'message' => 'Curl Error: ' . $err
    ], 500);
} else {
    return response()->json([
        'message' => 'Notification has been sent',
        'response' => json_decode($response, true)
    ]);
}
return "hh";
}

}