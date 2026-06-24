<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {

   // dd(auth()->user());
    //    auth()->user()->assignRole('admin');
        if (Auth::check() &&  auth()->user()->hasRole(['admin','dean','students','supervisor','head_department','Default'])) {
            return $next($request);
        }
        else{
            if (Auth::check()) {
              abort(403);
             }

         return redirect('/login');
        }
    }
}
