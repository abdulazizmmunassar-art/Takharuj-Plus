<?php

namespace App\Http\Controllers;

//use App\Repositories\CurrencyRepository;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;
use Flash;
use App\Models\SettingSite;
use Helper;
use Auth;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class AppSettingController extends Controller
{

    /** @var  UserRepository */
    private $userRepository;

    /**
     * @var RoleRepository
     */
    private $roleRepository;


    private $uploadRepository;
   // private $currencyRepository;
    private $id = 1;
        private $uploadPath = "uploads/settings/";
    /*public function __construct(UserRepository $userRepo, RoleRepository $roleRepo, CurrencyRepository $currencyRepository)
    {

        $this->userRepository = $userRepo;
        $this->roleRepository = $roleRepo;
        $this->currencyRepository = $currencyRepository;


    }*/

    public function update(Request $request)
    {
        if(!env('APP_DEMO',false)){
            $input = $request->except(['_method', '_token']);
            if (Str::endsWith(url()->previous(), "app/globals")) {
                if (empty($input['app_logo'])) {
                    unset($input['app_logo']);
                }
                if (empty($input['custom_field_models'])) {
                    setting()->forget('custom_field_models');
                }
                if (!isset($input['blocked_ips'])) {
                    unset($input['blocked_ips']);
                    setting()->forget('blocked_ips');
                }
            }
            $input = array_map(function ($value) { return is_null($value)? false : $value; }, $input);

            setting($input)->save();
            Flash::success(trans('lang.app_setting_global').' updated successfully.');
            Artisan::call("config:clear");
        }else{
            Flash::warning('This is only demo app you can\'t change this section ');
        }

        return redirect()->back();
    }

    public function syncTranslation(Request $request)
    {
        if(!env('APP_DEMO',false)) {
            Artisan::call('langman:sync');
        }else{
            Flash::warning('This is only demo app you can\'t change this section ');
        }
        return redirect()->back();
    }

    public function checkForUpdates(Request $request)
    {
        if (!env('APP_DEMO', false)) {
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
            Artisan::call('cache:forget', ['key' => 'spatie.permission.cache']);
            Artisan::call('view:clear');
            Artisan::call('route:clear');
            $executedMigrations = $this->getExecutedMigrations();
            $newMigrations = $this->getMigrations(config('installer.currentVersion', 'v100'));

            $containsUpdate = !empty($newMigrations) && count(array_intersect($newMigrations, $executedMigrations->toArray())) == count($newMigrations);
            if (!$containsUpdate) {
                 return redirect()->back();
               // return redirect(url('update/' . config('installer.currentVersion', 'v100')));
            }
        }
        Flash::warning(__('lang.app_setting_already_updated'));
        return redirect()->back();

    }

    public function clearCache(Request $request)
    {
        if (!env('APP_DEMO', false)) {
            Artisan::call('cache:forget', ['key' => 'spatie.permission.cache']);
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('view:clear');
            Artisan::call('route:clear');
            Flash::success(__('lang.app_setting_cache_is_cleared'));
        } else {
            Flash::warning('This is only demo app you can\'t change this section ');
        }
        return redirect()->back();
    }




    public function index($type = null, $tab = null)
    {


        if (empty($type)) {
            Flash::error(trans('lang.app_setting_global').'not found');
            return redirect()->back();
        }
        // $executedMigrations = $this->getExecutedMigrations();
        // $newMigrations = $this->getMigrations(config('installer.currentVersion', 'v100'));
        $containsUpdate=[];
        // $containsUpdate = !empty($newMigrations) && count(array_intersect($newMigrations, $executedMigrations->toArray())) == count($newMigrations);

        $langFiles = [];
        $languages =[];


        foreach (timezone_abbreviations_list() as $abbr => $timezone) {
            foreach ($timezone as $val) {
                if (isset($val['timezone_id'])) {
                    $group = preg_split('/\//', $val['timezone_id'])[0];
                    $timezones[$group][$val['timezone_id']] = $val['timezone_id'];
                }
            }
        }
        // $upload = $this->uploadRepository->findByField('uuid', setting('app_logo'))->first();
        $upload =[];
//
       // $currencies = $this->currencyRepository->all()->pluck('name','symbol');

        $customFieldModels =[];

        return view(backend_dot().'settings.' . $type . '.' . $tab . '', compact(['languages', 'type', 'tab', 'langFiles', 'timezones', 'customFieldModels', 'currencies', 'mobileLanguages', 'containsUpdate','api_credentials']));
    }

    public function initFirebase()
    {
        return response()->view('vendor.notifications.sw_firebase')->header('Content-Type', 'application/javascript');
    }


// ==========================================================================

   public function edit()
    {


        $id = $this->getId();
        $Setting = SettingSite::find($id);
        if (count((array)$Setting) > 0) {
            return view("backend.setup_configurations.settings", compact("Setting"));

        } else {
            return redirect()->route('adminHome');
        }
    }

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id = 1 for default settings
     * @return \Illuminate\Http\Response
     */
    public function updateSiteInfo(Request $request)
    {
        //
        $id = $this->getId();
        $Setting = SettingSite::find($id);
        if (count((array)$Setting) > 0) {

               setting(['app_name'=>$request->site_title_ar])->save();
            $Setting->site_title_ar = $request->site_title_ar;
            $Setting->site_title_en = $request->site_title_en;
            $Setting->site_desc_ar = $request->site_desc_ar;
            $Setting->site_desc_en = $request->site_desc_en;
            $Setting->site_keywords_ar = $request->site_keywords_ar;
            $Setting->site_keywords_en = $request->site_keywords_en;
            $Setting->site_webmails = $request->site_webmails;
            $Setting->notify_messages_status = $request->notify_messages_status;
            $Setting->notify_comments_status = $request->notify_comments_status;
            $Setting->notify_orders_status = $request->notify_orders_status;
            $Setting->site_url = $request->site_url;
            $Setting->updated_by = Auth::user()->id;
            $Setting->save();

              Flash::success(trans('lang.saveDone'));
            return redirect()->route('settings.site')
                ->with('doneMessage', trans('lang.saveDone'))
                ->with('infoTab', 'active');
        } else {
            return redirect()->route('adminHome');
        }
    }

    public function updateSiteStatus(Request $request)
    {
        //
        $id = $this->getId();
        $Setting = SettingSite::find($id);
        if (count((array)$Setting) > 0) {

            $Setting->site_status = $request->site_status;
            $Setting->close_msg = $request->close_msg;

            $Setting->save();

              Flash::success(trans('lang.saveDone'));
                  return redirect()->route('settings.site')
                ->with('doneMessage', trans('lang.saveDone'))
                ->with('statusTab', 'active');

        } else {
            return redirect()->route('adminHome');
        }
    }

    public function updateSiteStyle(Request $request)
    {
        //
        $id = $this->getId();
        $Setting = SettingSite::find($id);
        if (count((array)$Setting) > 0) {

            // $this->validate($request, [
            //     'style_logo_en' => 'mimes:png,jpeg,jpg,gif|max:3000',
            //     'style_logo_ar' => 'mimes:png,jpeg,jpg,gif|max:3000',
            //     'style_fav' => 'mimes:png,jpeg,jpg,gif|max:3000',
            //     'style_apple' => 'mimes:png,jpeg,jpg,gif|max:3000',
            //     'style_bg_image' => 'mimes:png,jpeg,jpg,gif|max:5000',
            //     'style_footer_bg' => 'mimes:png,jpeg,jpg,gif|max:5000'
            // ]);
            // Start of Upload Files
            // $formFileName = "style_logo_en";
            // $fileFinalName = "";
            // if ($request->$formFileName != "") {
            //     // Delete a style_logo_en photo
            //     if ($Setting->style_logo_en != "") {
            //         File::delete($this->getUploadPath() . $Setting->style_logo_en);
            //     }

            //     $fileFinalName = time() . rand(1111,
            //             9999) . '.' . $request->file($formFileName)->getClientOriginalExtension();
            //     $path = $this->getUploadPath();
            //     $request->file($formFileName)->move($path, $fileFinalName);
            // }
            // $formFileNameAr = "style_logo_ar";
            // $fileFinalNameAr = "";
            // if ($request->$formFileNameAr != "") {
            //     // Delete a style_logo_ar photo
            //     if ($Setting->style_logo_ar != "") {
            //         File::delete($this->getUploadPath() . $Setting->style_logo_ar);
            //     }

            //     $fileFinalNameAr = time() . rand(1111,
            //             9999) . '.' . $request->file($formFileNameAr)->getClientOriginalExtension();
            //     $path = $this->getUploadPath();
            //     $request->file($formFileNameAr)->move($path, $fileFinalNameAr);
            // }

            // $formFileName2 = "style_fav";
            // $fileFinalName2 = "";
            // if ($request->$formFileName2 != "") {
            //     // Delete a style_fav photo
            //     if ($Setting->style_fav != "") {
            //         File::delete($this->getUploadPath() . $Setting->style_fav);
            //     }

            //     $fileFinalName2 = time() . rand(1111,
            //             9999) . '.' . $request->file($formFileName2)->getClientOriginalExtension();
            //     $path = $this->getUploadPath();
            //     $request->file($formFileName2)->move($path, $fileFinalName2);
            // }


            // $formFileName3 = "style_apple";
            // $fileFinalName3 = "";
            // if ($request->$formFileName3 != "") {
            //     // Delete a style_apple photo
            //     if ($Setting->style_apple != "") {
            //         File::delete($this->getUploadPath() . $Setting->style_apple);
            //     }

            //     $fileFinalName3 = time() . rand(1111,
            //             9999) . '.' . $request->file($formFileName3)->getClientOriginalExtension();
            //     $path = $this->getUploadPath();
            //     $request->file($formFileName3)->move($path, $fileFinalName3);
            // }


            // $formFileName4 = "style_bg_image";
            // $fileFinalName4 = "";
            // if ($request->$formFileName4 != "") {
            //     // Delete a style_bg_image photo
            //     if ($Setting->style_bg_image != "") {
            //         File::delete($this->getUploadPath() . $Setting->style_bg_image);
            //     }

            //     $fileFinalName4 = time() . rand(1111,
            //             9999) . '.' . $request->file($formFileName4)->getClientOriginalExtension();
            //     $path = $this->getUploadPath();
            //     $request->file($formFileName4)->move($path, $fileFinalName4);
            // }


            // $formFileName5 = "style_footer_bg";
            // $fileFinalName5 = "";
            // if ($request->$formFileName5 != "") {
            //     // Delete a style_footer_bg photo
            //     if ($Setting->style_footer_bg != "") {
            //         File::delete($this->getUploadPath() . $Setting->style_footer_bg);
            //     }

            //     $fileFinalName5 = time() . rand(1111,
            //             9999) . '.' . $request->file($formFileName5)->getClientOriginalExtension();
            //     $path = $this->getUploadPath();
            //     $request->file($formFileName5)->move($path, $fileFinalName5);
            // }

            // End of Upload Files

            // if ($fileFinalName != "") {
            //     $Setting->style_logo_en = $fileFinalName;
            // }

            // if ($fileFinalNameAr != "") {
            //     $Setting->style_logo_ar = $fileFinalNameAr;
            // }
            // if ($fileFinalName2 != "") {
            //     $Setting->style_fav = $fileFinalName2;
            // }
            // if ($fileFinalName3 != "") {
            //     $Setting->style_apple = $fileFinalName3;
            // }


              $style_logo_ar=FilterImage($request->style_logo_ar);
                setting(['app_logo'=>$style_logo_ar])->save();

                $style_logo_w_ar=FilterImage($request->style_logo_w_ar);
                setting(['app_logo_w'=>$style_logo_w_ar])->save();

            $Setting->style_logo_en =  FilterImage($request->style_logo_en);
            $Setting->style_logo_ar =  FilterImage($request->style_logo_ar);
             $Setting->style_logo_w_en =  FilterImage($request->style_logo_w_en);
            $Setting->style_logo_w_ar =  FilterImage($request->style_logo_w_ar);
            $Setting->style_fav =  FilterImage($request->style_fav);
            $Setting->style_apple =  FilterImage($request->style_apple);
            $Setting->style_color1 = $request->style_color1;
            $Setting->style_color2 = $request->style_color2;
            $Setting->style_type = $request->style_type;
            $Setting->style_bg_type = $request->style_bg_type;
            $Setting->style_bg_pattern = $request->style_bg_pattern;
            $Setting->style_bg_color = $request->style_bg_color;
            // if ($fileFinalName4 != "") {
            //     $Setting->style_bg_image = $fileFinalName4;
            // }
             $Setting->style_bg_image =  FilterImage($request->style_bg_image);
            $Setting->style_subscribe = $request->style_subscribe;
            $Setting->style_footer = $request->style_footer;
            // if ($request->photo_delete == 1) {
            //     // Delete style_footer_bg
            //     if ($Setting->style_footer_bg != "") {
            //         File::delete($this->getUploadPath() . $Setting->style_footer_bg);
            //     }

            //     $Setting->style_footer_bg = "";
            // }

            // if ($fileFinalName5 != "") {
            //     $Setting->style_footer_bg = $fileFinalName5;
            // }
             $Setting->style_footer_bg =  FilterImage($request->style_footer_bg);
            $Setting->style_preload = $request->style_preload;
            $Setting->updated_by = Auth::user()->id;
            $Setting->save();
                Flash::success(trans('lang.saveDone'));
                    return redirect()->route('settings.site')
                ->with('doneMessage', trans('lang.saveDone'))
                ->with('styleTab', 'active');
        } else {
            return redirect()->route('adminHome');
        }
    }

    // update tab of site status

    public function getUploadPath()
    {
        return $this->uploadPath;
    }


    // update tab of Style Settings

    public function setUploadPath($uploadPath)
    {
        $this->uploadPath = Config::get('app.APP_URL') . $uploadPath;
    }

    // update tab of social links

    public function updateSocialLinks(Request $request)
    {
        //
        $id = $this->getId();
        $Setting = SettingSite::find($id);
        if (count((array)$Setting) > 0) {

            $Setting->facebook = $request->facebook;
            $Setting->twitter = $request->twitter;
            $Setting->googleplus = $request->googleplus;
            $Setting->linkedin = $request->linkedin;
            $Setting->youtube = $request->youtube;
            $Setting->instagram = $request->instagram;
            $Setting->pinterest = $request->pinterest;
            $Setting->tumblr = $request->tumblr;
            $Setting->flickr = $request->flickr;
            $Setting->whatsapp = $request->whatsapp;
            $Setting->updated_by = Auth::user()->id;
            $Setting->save();
              Flash::success(trans('lang.saveDone'));
          return redirect()->route('settings.site')
                ->with('doneMessage', trans('lang.saveDone'))
                ->with('socialTab', 'active');

        } else {
            return redirect()->route('adminHome');
        }
    }

    // update tab of contacts
    public function updateContacts(Request $request)
    {
        //
        $id = $this->getId();
        $Setting = SettingSite::find($id);
        if (count((array)$Setting) > 0) {

            $Setting->address_ar = $request->address_ar;
            $Setting->address_en = $request->address_en;
            $Setting->phone = $request->phone;
            $Setting->fax = $request->fax;
            $Setting->mobile = $request->mobile;
            $Setting->email = $request->email;
            $Setting->workstime_ar = $request->workstime_ar;
            $Setting->workstime_en = $request->workstime_en;
            $Setting->updated_by = Auth::user()->id;
            $Setting->save();

              Flash::success(trans('lang.saveDone'));
           return redirect()->route('settings.site')
                ->with('doneMessage', trans('lang.saveDone'))
                ->with('contactsTab', 'active');

        } else {
            return redirect()->route('adminHome');
        }
    }

}
