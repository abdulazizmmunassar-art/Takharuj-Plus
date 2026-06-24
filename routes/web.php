
<?php

use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Google\Client as GoogleClient;
use Illuminate\Support\Facades\Http;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/clearcache', function () {
  Artisan::call('cache:clear');
  Artisan::call('config:clear');
  Artisan::call('view:clear');
  Artisan::call('route:clear');
});
Route::get('/optimizeclear', function () {
  Artisan::call('optimize:clear');
});
Route::get('/configcache', function () {
  Artisan::call('config:cache');
});

Route::get('/refresh-csrf', function () {
  return csrf_token();
});



//========================================
//Route::get('login/google', 'Auth\GoogleController@redirectToGoogle');
//Route::get('login/google/callback', 'Auth\GoogleController@handleGoogleCallback');
/*
Route::get('login/facebook', [App\Http\Controllers\Auth\LoginController::class, 'redirectToFacebook'])->name('login.facebook');
Route::get('login/facebook/callback', [App\Http\Controllers\Auth\LoginController::class, 'handleFacebookCallback']);
Route::get('login/twitter', [App\Http\Controllers\Auth\LoginController::class, 'redirectToTwitter'])->name('login.twitter');
Route::get('login/twitter/callback', [App\Http\Controllers\Auth\LoginController::class, 'handleTwitterCallback']);
Route::get('/social-login/redirect/{provider}', 'Auth\LoginController@redirectToProvider')->name('social.login');
Route::get('/social-login/{provider}/callback', 'Auth\LoginController@handleProviderCallback')->name('social.callback');
*/
//========================================


Auth::routes([
    'register' => false,
    'reset' => false,
    'verify' => false,
    'confirm' => false,
]);
Route::get('SendNotification', 'HomeController@SendNotification');
Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'role:admin']], function () {
    Route::get('/', 'DashboardController@HomePage')->name('adminHome');
});

Route::group(['prefix' => 'dean', 'middleware' => ['auth', 'role:dean']], function () {
    Route::get('/', 'DashboardController@HomePage')->name('dean.dashboard');
});

Route::group(['prefix' => 'supervisor', 'middleware' => ['auth', 'role:supervisor']], function () {
    Route::get('/', 'DashboardController@HomePage')->name('supervisor.dashboard');
});

Route::group(['prefix' => 'student', 'middleware' => ['auth', 'role:students']], function () {
    Route::get('/', 'DashboardController@HomePage')->name('student.dashboard');
});

Route::group(['prefix' => 'head-department', 'middleware' => ['auth', 'role:head_department']], function () {
    Route::get('/', 'DashboardController@HomePage')->name('head_department.dashboard');
});

//========================================


  



//========================================


// Route::POST('contact_us', 'customers_requestsController@contact_us');
Route::get('LoadAjaxdepartment_management/{id}', 'AjaxController@LoadAjaxdepartment_management');
Route::get('LoadAjaxteamStudents', 'AjaxController@LoadAjaxteamStudents');