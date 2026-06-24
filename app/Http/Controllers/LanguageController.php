<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    //
    public function swap($locale){
        // dd($locale);
      // available language in template array
      $availLocale=['en'=>'en','ar'=>'ar'];
      // check for existing language
      if(array_key_exists($locale,$availLocale)){
          session()->put('locale',$locale);
         // app()->setLocale(session()->get('locale'));
           app()->setLocale($locale);
           \Config::set('app.locale',$locale);
      }
    
      return redirect()->back();
  }

   public function index()
    {

        if (!\Session::has('locale')) {
            \Session::put('locale', Input::get('locale'));
        } else {
            \Session::put('locale', Input::get('locale'));
        }
        return redirect()->back();

    }

    public function change($lang)
    {
        \Session::put('locale', $lang);
        return redirect()->back();

    }
}
