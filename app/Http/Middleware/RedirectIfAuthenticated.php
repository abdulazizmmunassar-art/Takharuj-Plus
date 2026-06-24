<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle($request, Closure $next, ...$guards)
    {
        if (Auth::check()) {
            $user = Auth::user();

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

        return $next($request);
    }
}