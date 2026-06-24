<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OTPMail;
use App\Models\User;
use Illuminate\Http\Request;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Laravel\Socialite\Facades\Socialite;
// use Auth;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use Redirect;
use Hash;
use Illuminate\Support\Facades\Auth;
use Validator;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\Input;

// use App\SendCode;

class LoginController extends Controller
{
  /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

  use AuthenticatesUsers;

  /**
   * Where to redirect users after login.
   *
   * @var string
   */
  protected $redirectTo = '/';
  private $userRepository;
  private $roleRepository;

  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct(UserRepository $userRepository,  RoleRepository $roleRepository)
  {
    $this->middleware('guest')->except('logout');
    $this->userRepository = $userRepository;
    $this->roleRepository = $roleRepository;
  }


  /**
   * Login user and create token
   *
   * @param  [string] email
   * @param  [string] password
   * @param  [boolean] remember_me
   * @return [string] access_token
   * @return [string] token_type
   * @return [string] expires_at
   */
public function login(Request $request)
{
    $this->validateLogin($request);

    if ($this->hasTooManyLoginAttempts($request)) {
        $this->fireLockoutEvent($request);
        return $this->sendLockoutResponse($request);
    }

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials, $request->filled('remember'))) {
        $user = $request->user();

        $userTokens = $user->tokens;
        if (count($userTokens) > 0) {
            foreach ($userTokens as $token) {
                $token->revoke();
                $token->delete();
            }
        }

        $tokenResult = $user->createToken('Personal Access Token');
        $token = $tokenResult->token;
        $token->expires_at = Carbon::now()->addWeeks(1);

        if ($request->remember) {
            $token->expires_at = Carbon::now()->addWeeks(3);
        }

        $token->save();

        $request->session()->regenerate();
        $this->clearLoginAttempts($request);

        if ($user->hasRole('admin')) {
            return redirect('/admin');
        }

        if ($user->hasRole('dean')) {
            return redirect('/dean');
        }
        
        if ($user->hasRole('head_department')) {
            return redirect('/head-department');
        }

        if ($user->hasRole('supervisor')) {
            return redirect('/supervisor');
        }

        if ($user->hasRole('students')) {
            return redirect('/student');
        } 
        return redirect('/');
    }

    $this->incrementLoginAttempts($request);

    return $this->sendFailedLoginResponse($request);
}

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
     

  /**
   * Redirect the user to the Facebook authentication page.
   *
   * @return \Illuminate\Http\Response
   */
  public function redirectToProvider($service)
  {
    return Socialite::driver($service)->redirect();
  }

  /**
   * Obtain the user information from Facebook.
   *
   * @return \Illuminate\Http\Response
   */
  public function handleProviderCallback($service)
  {
    $userSocial = Socialite::driver($service)->user();

    $user = User::where('email', $userSocial->email)->first();
    if (!$user) {
      $user = new User;
      $user->name = $userSocial->name;
      $user->email = $userSocial->email;
      // $user->password = bcrypt(str_random());
      $user->password = bcrypt('12345678');
      $user->save();
      $defaultRoles = $this->roleRepository->findByField('default', '1');
      $defaultRoles = $defaultRoles->pluck('name')->toArray();
      $user->assignRole($defaultRoles);
    }
    // auth()->login($user, true);
    Auth::login($user);
    return redirect(route('users.profile'));
  }



  //facebook sofan

  public function redirectToFacebook()
  {
    return Socialite::driver('facebook')->redirect();
  }


  public function handleFacebookCallback()
  {
    $user = Socialite::driver('facebook')->user();

    $this->_registerOrLoginUser($user);
    return redirect()->route('adminHome');

  }

  //twitter

  public function redirectToTwitter()
  {
    return Socialite::driver('twitter')->redirect();
  }


  public function handleTwitterCallback()
  {
    $user = Socialite::driver('twitter')->user();

    $this->_registerOrLoginUser($user);
    return redirect()->route('adminHome');


    // $user->token;
  }

public function logout(Request $request)
{
    // إذا كنت تستخدم Passport أو Sanctum، تأكد من تسجيل الخروج بالشكل الصحيح
    Auth::logout(); // لنظام المصادقة التقليدي
    return redirect('/login'); // إعادة توجيه المستخدم بعد الخروج
}

}
