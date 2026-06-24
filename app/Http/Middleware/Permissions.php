<?php namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Auth;
class Permissions
{
    private $exceptNames = [

    ];

    private $exceptControllers = [
        'LoginController',
        'ForgotPasswordController',
        'ResetPasswordController',
        'VerificationController',
      //  'PasswordResetController',
       
       // 'AnalyticsController',



    ];

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {


        $permission = $request->route()->getName();

     $listrouteaut=['admin','students'];
           if (Auth::check()) {
                 if ($permission!='logout' &&  $permission!=null) {


              if (auth()->user()->hasRole(['admin','students','users','support','Default'])) {
                 if (request()->is('support*')  || request()->is('students*')) {
                    
                  return redirect('/admin');
                  }
              }elseif (auth()->user()->hasRole(['support','usersSuppliers','sup3'])) {
                 if (request()->is('admin*') || request()->is('students*')) {
                 // $permission!='agentHome'
                 
                  return redirect('/admin');
                  }
              }
               elseif ($permission=='FrontHome') {
                    //  return $next($request);
             }

            }


           // return $next($request);
        }



        if (Auth::check() && $this->match($request->route()) && auth()->user()->canNot($permission) &&  $permission!=null && $this->matchUrl($request)) {

            throw new UnauthorizedException(403, trans('auth.permission') . ' <b>' . $permission . '</b>');
        }

        return $next($request);
    }

 private function isFront($request)
    {
         if (request()->is('admin*') && request()->is('students*') && request()->is('support*')) {
           return true;
         }
       return false;
    }

 private function matchUrl($request)
    {
         if (request()->is('admin*') && request()->is('students*') && request()->is('support*')) {
           return true;
         }
       return false;
    }
    private function match(\Illuminate\Routing\Route $route)
    {



        if ($route->getName() == '' || $route->getName() === null) {
            return false;
        } else {
            if (empty($route->controller)) {
              return false;
            }
            if (in_array(class_basename($route->getController()), $this->exceptControllers)) {
                return false;
            }
        if (!empty($this->exceptNames)) {


            foreach ($this->exceptNames as $except) {

                if (Str::is($except, $route->getName())) {
                    return false;
                }
            }
          }



        }
        return true;
    }

}
