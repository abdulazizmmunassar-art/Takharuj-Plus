<?php

namespace App\Http\Middleware;

use Closure;
use Session;
use App;
use Config;

class LocaleMiddleware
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
      // available language in template array
      $availLocale=['en'=>'en','ar'=>'ar'];

      // Locale is enabled and allowed to be change
      if (Session::has('locale')) {
        $locale=Session::get('locale');
        }
        else{

          $locale=Config('app.DEFAULT_LANGUAGE');
        }
        App::setLocale($locale);
$request->session()->put('locale',$locale);


      return $next($request);

       // App::setLocale(Session::has('locale') ? Session::get('locale') : Config::get('app.locale'));
       //  return $next($request);
    }
}
