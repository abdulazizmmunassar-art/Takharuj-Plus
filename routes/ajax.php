<?php
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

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





// For Language direct URL link
// Route::get('lang/{lang}', array(
//     'Middleware' => 'LocaleMiddleware',
//     'uses' => 'LanguageController@change',
// ));




//'prefix' => env('BACKEND_PATH')




   Route::prefix('ajax')->group(function () {


  Route::get('view-model-package/{id}', 'PackageController@viewModelPackage');


      Route::get('LoadAjaxArea/{id}', 'areaController@LoadAjaxArea');
    Route::get('RRR/{id}', 'areaController@RRR');
    Route::get('LoadAjaxCity/{id}', 'areaController@LoadAjaxCity');


  Route::post('/excute/Query/Target', 'HomeController@QueryTarget');

  });


Route::group(['middleware' => 'auth'], function () {

   Route::prefix('ajax')->group(function () {



  Route::get('usersdropdown/{role}', 'UserController@UsersByRoles');

 Route::group(['middleware' =>'admin'], function () {
Route::get('search-accounts/', 'WalletController@SearchInAccounts');

});


  });






});
// .. End of Backend Routes

  Route::get('degreelevel/html/{degree}',function ($degree){
    return \Helper::getDegreeLevelAsHtml($degree);
  });




  // Route::get('get-price-menutes-doctor/{id}',function ($degree){
  //   return \Helper::getDegreeLevelAsHtml($degree);
  // });











