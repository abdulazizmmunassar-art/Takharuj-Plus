<?php // Code within app\Helpers\Helper.php
namespace App\Helpers;
use Config;
use Illuminate\Support\Str;
use File;
use Storage;
use \Carbon\Carbon;
use App\Models\SettingSite;
use Intervention\Image\Facades\Image;


use App\Models\AnalyticsPage;
use App\Models\AnalyticsVisitor;
use App\Models\Country;


class Helper
{
    public static function applClasses()
    {
        // default data value
        $dataDefault = [
          'mainLayoutType' => 'vertical-menu',
          'theme' => 'light',
          'isContentSidebar'=> false,
          'pageHeader' => false,
          'bodyCustomClass' => '',
          'navbarBgColor' => 'bg-white',
          'navbarType' => 'fixed',
          'isMenuCollapsed' => false,
          'footerType' => 'static',
          'templateTitle' => '',
          'isCustomizer' => true,
          'isCardShadow' => true,
          'isScrollTop' => true,
          'defaultLanguage' => 'en',
          'direction' => env('MIX_CONTENT_DIRECTION', 'ltr'),
        ];

        //if any key missing of array from custom.php file it will be merge and set a default value from dataDefault array and store in data variable
        $data = array_merge($dataDefault, config('custom.custom'));

        // $fullURL = request()->fullurl();
        // $data = [];
        // if (App()->environment() === "production") {
        //     for ($i = 1; $i < 7; $i++) {
        //         $contains = Str::contains($fullURL, "demo-" . $i);
        //         if ($contains === true) {
        //             $data = config("demo-".$i.".custom");
        //         }
        //     }
        // }
        // $data = array_merge($dataDefault, $data);

        // all available option of materialize template
        $allOptions = [
          'mainLayoutType' => array('vertical-menu','horizontal-menu','vertical-menu-boxicons'),
          'theme' => array('light'=>'light','dark'=>'dark','semi-dark'=>'semi-dark'),
          'isContentSidebar'=> array(false,true),
          'pageHeader' => array(false,true),
          'bodyCustomClass' => '',
          'navbarBgColor' => array('bg-white','bg-primary', 'bg-success','bg-danger','bg-info','bg-warning','bg-dark'),
          'navbarType' => array('fixed'=>'fixed','static'=>'static','hidden'=>'hidden'),
          'isMenuCollapsed' => array(false,true),
          'footerType' => array('fixed'=>'fixed','static'=>'static','hidden'=>'hidden'),
          'templateTitle' => '',
          'isCustomizer' => array(true,false),
          'isCardShadow' => array(true,false),
          'isScrollTop' => array(true,false),
          'defaultLanguage'=>array('en' => 'en','ar' =>'ar'),
          'direction' => array('ltr' => 'ltr','rtl' => 'rtl'),
        ];
        // navbar body class array
        $navbarBodyClass = [
          'fixed'=>'navbar-sticky',
          'static'=>'navbar-static',
          'hidden'=>'navbar-hidden',
        ];
        $navbarClass  = [
          'fixed'=>'fixed-top',
          'static'=>'navbar-static-top',
          'hidden'=>'d-none',
        ];
        // footer class
        $footerBodyClass = [
          'fixed'=>'fixed-footer',
          'static'=>'footer-static',
          'hidden'=>'footer-hidden',
        ];
        $footerClass = [
          'fixed'=>'footer-sticky',
          'static'=>'footer-static',
          'hidden'=>'d-none',
        ];

        //if any options value empty or wrong in custom.php config file then set a default value
        foreach ($allOptions as $key => $value) {
          if (gettype($data[$key]) === gettype($dataDefault[$key])) {
            if (is_string($data[$key])) {
              if(is_array($value)){

                $result = array_search($data[$key], $value);
                if (empty($result)) {
                  $data[$key] = $dataDefault[$key];
                }
              }
            }
          } else {
            if (is_string($dataDefault[$key])) {
              $data[$key] = $dataDefault[$key];
            } elseif (is_bool($dataDefault[$key])) {
              $data[$key] = $dataDefault[$key];
            } elseif (is_null($dataDefault[$key])) {
              is_string($data[$key]) ? $data[$key] = $dataDefault[$key] : '';
            }
          }
        }

        //  above arrary override through dynamic data
        $layoutClasses = [
          'mainLayoutType' => $data['mainLayoutType'],
          'theme' => $data['theme'],
          'isContentSidebar'=> $data['isContentSidebar'],
          'pageHeader' => $data['pageHeader'],
          'bodyCustomClass' => $data['bodyCustomClass'],
          'navbarBgColor' => $data['navbarBgColor'],
          'navbarType' => $navbarBodyClass[$data['navbarType']],
          'navbarClass' => $navbarClass[$data['navbarType']],
          'isMenuCollapsed' => $data['isMenuCollapsed'],
          'footerType' => $footerBodyClass[$data['footerType']],
          'footerClass' => $footerClass[$data['footerType']],
          'templateTitle' => $data['templateTitle'],
          'isCustomizer' => $data['isCustomizer'],
          'isCardShadow' => $data['isCardShadow'],
          'isScrollTop' => $data['isScrollTop'],
          'defaultLanguage' => $data['defaultLanguage'],
          'direction' => $data['direction'],
        ];

         // set default language if session hasn't locale value the set default language
         if(!session()->has('locale')){
            app()->setLocale($layoutClasses['defaultLanguage']);
          }

        return $layoutClasses;
    }

       static function Settings($var)
    {


        $Setting = SettingSite::find(1);

       $title = "site_title_" . trans('lang.boxCode');
      $site_desc_var = "site_desc_" . trans('lang.boxCode');
        $site_keywords_var = "site_keywords_" . trans('lang.boxCode');
        $address = "address_" . trans('lang.boxCode');
        $workstime = "workstime_" . trans('lang.boxCode');
        $style_logo = "style_logo_" . trans('lang.boxCode');
        $style_logo_w= "style_logo_w_" . trans('lang.boxCode');
        $WebsiteSettings = SettingSite::find(1);
          switch ($var) {
            case 'title':
              return $Setting->$title;
              break;
               case 'app_name':
              return $Setting->$title;
              break;
           case 'description':
              return $Setting->$site_desc_var;
              break;
            case 'keywords':
              return $Setting->$site_keywords_var;
              break;

           case 'address':
              return $Setting->$address;
          break;
          case 'workstime':
              return $Setting->$workstime;
          break;
          case 'app_logo':
              return FilterImage($Setting->$style_logo);
          break;
          case 'app_logo_w':
              return FilterImage($Setting->$style_logo_w);
          break;

            default:
             return $Setting->$var;
              break;
          }


        return $Setting->$var;


    }
    static function GeneralSiteSettings($var)
    {

        $Setting = SettingSite::find(1);
          return $Setting->$var;


        // $PageTitle = ""; // will show default site Title
        // $PageDescription = $WebsiteSettings->$site_desc_var;
        // $PageKeywords = $WebsiteSettings->$site_keywords_var;

    }
///  section Analytics




    // Visitors Data
    static function SaveVisitorInfo($PageTitle)
    {
        function getBrowser()
        {
            // check if IE 8 - 11+
            preg_match('/Trident\/(.*)/', $_SERVER['HTTP_USER_AGENT'], $matches);
            if ($matches) {
                $version = intval($matches[1]) + 4;     // Trident 4 for IE8, 5 for IE9, etc
                return 'Internet Explorer ' . ($version < 11 ? $version : $version);
            }

            preg_match('/MSIE (.*)/', $_SERVER['HTTP_USER_AGENT'], $matches);
            if ($matches) {
                return 'Internet Explorer ' . intval($matches[1]);
            }

            // check if Firefox, Opera, Chrome, Safari
            foreach (array('Firefox', 'OPR', 'Chrome', 'Safari') as $browser) {
                preg_match('/' . $browser . '/', $_SERVER['HTTP_USER_AGENT'], $matches);
                if ($matches) {
                    return str_replace('OPR', 'Opera',
                        $browser);   // we don't care about the version, because this is a modern browser that updates itself unlike IE
                }
            }
        }


        function getOS()
        {

            $user_agent = $_SERVER['HTTP_USER_AGENT'];

            $os_platform = "unknown";

            $os_array = array(
                '/windows nt 6.3/i' => 'Windows 8.1',
                '/windows nt 6.2/i' => 'Windows 8',
                '/windows nt 6.1/i' => 'Windows 7',
                '/windows nt 6.0/i' => 'Windows Vista',
                '/windows nt 5.2/i' => 'Windows Server 2003/XP x64',
                '/windows nt 5.1/i' => 'Windows XP',
                '/windows xp/i' => 'Windows XP',
                '/windows nt 5.0/i' => 'Windows 2000',
                '/windows me/i' => 'Windows ME',
                '/win98/i' => 'Windows 98',
                '/win95/i' => 'Windows 95',
                '/win16/i' => 'Windows 3.11',
                '/macintosh|mac os x/i' => 'Mac OS X',
                '/mac_powerpc/i' => 'Mac OS 9',
                '/linux/i' => 'Linux',
                '/ubuntu/i' => 'Ubuntu',
                '/iphone/i' => 'iPhone',
                '/ipod/i' => 'iPod',
                '/ipad/i' => 'iPad',
                '/android/i' => 'Android',
                '/blackberry/i' => 'BlackBerry',
                '/webos/i' => 'Mobile'
            );

            foreach ($os_array as $regex => $value) {

                if (preg_match($regex, $user_agent)) {
                    $os_platform = $value;
                }

            }

            return $os_platform;

        }


        $visitor_ip = $_SERVER['REMOTE_ADDR'];
        $current_page_full_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
        $page_load_time = round((microtime(true) - LARAVEL_START), 8);

        // Check is it already saved today to visitors?
        $SavedVisitor = AnalyticsVisitor::where('ip', '=', $visitor_ip)->where('date', '=', date('Y-m-d'))->first();
        if (count((array)$SavedVisitor) == 0) {
            // New to analyticsVisitors
            try {
                $visitor_ip_details = json_decode(@file_get_contents("http://ipinfo.io/{$visitor_ip}/json"));

                $visitor_city = @$visitor_ip_details->city;
                if ($visitor_city == "") {
                    $visitor_city = "unknown";
                }
                $visitor_region = @$visitor_ip_details->region;
                if ($visitor_region == "") {
                    $visitor_region = "unknown";
                }
                $visitor_country_code = @$visitor_ip_details->country;
                if ($visitor_country_code == "") {
                    $visitor_country_code = "unknown";
                    $visitor_country = "unknown";
                } else {
                    $v_country = Country::where('code', '=', $visitor_country_code)->first();
                    $visitor_country = $v_country->title_en;
                }

                $visitor_address = "$visitor_region, $visitor_city, $visitor_country";

                $visitor_loc = explode(',', @$visitor_ip_details->loc);
                $visitor_loc_0 = @$visitor_loc[0];
                if ($visitor_loc_0 == "") {
                    $visitor_loc_0 = "unknown";
                }
                $visitor_loc_1 = @$visitor_loc[1];
                if ($visitor_loc_1 == "") {
                    $visitor_loc_1 = "unknown";
                }

                $visitor_org = @$visitor_ip_details->org;
                if ($visitor_org == "") {
                    $visitor_org = "unknown";
                }
                $visitor_hostname = @$visitor_ip_details->hostname;
                if ($visitor_hostname == "") {
                    $visitor_hostname = "No Hostname";
                }


            } catch (Exception $e) {
                $visitor_city = "unknown";
                $visitor_region = "unknown";
                $visitor_country_code = "unknown";
                $visitor_country = "unknown";
                $visitor_loc_0 = "unknown";
                $visitor_loc_1 = "unknown";
                $visitor_org = "unknown";
                $visitor_hostname = "No Hostname";
            }

            $visitor_referrer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : "unknown";
            $visitor_browser = getBrowser();
            $visitor_os = getOS();
            $visitor_screen_res = "unknown";

            // Start saving to database
            $Visitor = new AnalyticsVisitor;
            $Visitor->ip = $visitor_ip;
            $Visitor->city = $visitor_city;
            $Visitor->country_code = $visitor_country_code;
            $Visitor->country = $visitor_country;
            $Visitor->region = $visitor_region;
            $Visitor->full_address = $visitor_address;
            $Visitor->location_cor1 = $visitor_loc_0;
            $Visitor->location_cor2 = $visitor_loc_1;
            $Visitor->os = $visitor_os;
            $Visitor->browser = $visitor_browser;
            $Visitor->resolution = $visitor_screen_res;
            $Visitor->referrer = $visitor_referrer;
            $Visitor->hostname = $visitor_hostname;
            $Visitor->org = $visitor_org;
            $Visitor->date = date('Y-m-d');
            $Visitor->time = date('H:i:s');
            $Visitor->save();

            // Start saving page info to database
            $VisitedPage = new AnalyticsPage;
            $VisitedPage->visitor_id = $Visitor->id;
            $VisitedPage->ip = $visitor_ip;
            $VisitedPage->title = $PageTitle;
            $VisitedPage->name = "unknown";
            $VisitedPage->query = $current_page_full_link;
            $VisitedPage->load_time = $page_load_time;
            $VisitedPage->date = date('Y-m-d');
            $VisitedPage->time = date('H:i:s');
            $VisitedPage->save();


        } else {
            // Already Saved to analyticsVisitors
            // Check if page saved
            $Savedpage = AnalyticsPage::where('visitor_id', '=', $SavedVisitor->id)->where('ip', '=',
                $visitor_ip)->where('date', '=', date('Y-m-d'))->where('query', '=', $current_page_full_link)->first();
            if (count((array)$Savedpage) == 0) {
                $VisitedPage = new AnalyticsPage;
                $VisitedPage->visitor_id = $SavedVisitor->id;
                $VisitedPage->ip = $visitor_ip;
                $VisitedPage->title = $PageTitle;
                $VisitedPage->name = "unknown";
                $VisitedPage->query = $current_page_full_link;
                $VisitedPage->load_time = $page_load_time;
                $VisitedPage->date = date('Y-m-d');
                $VisitedPage->time = date('H:i:s');
                $VisitedPage->save();
            }

        }

    }


    // Videos Check Functions

    static function Get_youtube_video_id($url)
    {
        if (preg_match('/youtu\.be/i', $url) || preg_match('/youtube\.com\/watch/i', $url)) {
            $pattern = '/^.*((youtu.be\/)|(v\/)|(\/u\/\w\/)|(embed\/)|(watch\?))\??v?=?([^#\&\?]*).*/';
            preg_match($pattern, $url, $matches);
            if (count((array)$matches) && strlen($matches[7]) == 11) {
                return $matches[7];
            }
        }

        return '';
    }

    static function Get_vimeo_video_id($url)
    {
        if (preg_match('/vimeo\.com/i', $url)) {
            $pattern = '/\/\/(www\.)?vimeo.com\/(\d+)($|\/)/';
            preg_match($pattern, $url, $matches);
            if (count((array)$matches)) {
                return $matches[2];
            }
        }

        return '';
    }


    // Social Share links
    static function SocialShare($social, $title)
    {
        $shareLink = "";
        $URL = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

        switch ($social) {
            case "facebook":
                $shareLink = "https://www.facebook.com/sharer/sharer.php?u=" . urlencode($URL);
                break;
            case "twitter":
                $shareLink = "https://twitter.com/intent/tweet?text=$title&url=" . urlencode($URL);
                break;
            case "google":
                $shareLink = "https://plus.google.com/share?url=" . urlencode($URL);
                break;
            case "linkedin":
                $shareLink = "http://www.linkedin.com/shareArticle?mini=true&url=" . urlencode($URL) . "&title=$title";
                break;
            case "tumblr":
                $shareLink = "http://www.tumblr.com/share/link?url=" . urlencode($URL);
                break;
        }

        Return $shareLink;
    }


    static function GetIcon($path, $file)
    {
        $ext = strrchr($file, ".");
        $ext = strtolower($ext);
        $icon = "<i class=\"fa fa-file-o\"></i>";
        if ($ext == ".pdf") {
            $icon = "<i class=\"fa fa-file-pdf-o\" style='color: red;font-size: 20px'></i>";
        }
        if ($ext == '.png' or $ext == '.jpg' or $ext == '.jpeg' or $ext == '.gif') {
            $icon = "<img src='$path/$file' style='width: auto;height: 20px' title=''>";
        }
        if ($ext == ".xls" or $ext == '.xlsx') {
            $icon = "<i class=\"fa fa-file-excel-o\" style='color: green;font-size: 20px'></i>";
        }
        if ($ext == ".ppt" or $ext == '.pptx' or $ext == '.pptm') {
            $icon = "<i class=\"fa fa-file-powerpoint-o\" style='color: #1066E7;font-size: 20px'></i>";
        }
        if ($ext == ".doc" or $ext == '.docx') {
            $icon = "<i class=\"fa fa-file-word-o\" style='color: #0EA8DD;font-size: 20px'></i>";
        }
        if ($ext == ".zip" or $ext == '.rar') {
            $icon = "<i class=\"fa fa-file-zip-o\" style='color: #C8841D;font-size: 20px'></i>";
        }
        if ($ext == ".txt" or $ext == '.rtf') {
            $icon = "<i class=\"fa fa-file-text-o\" style='color: #7573AA;font-size: 20px'></i>";
        }
        if ($ext == ".mp3" or $ext == '.wav') {
            $icon = "<i class=\"fa fa-file-audio-o\" style='color: #8EA657;font-size: 20px'></i>";
        }
        if ($ext == ".mp4" or $ext == '.avi') {
            $icon = "<i class=\"fa fa-file-video-o\" style='color: #D30789;font-size: 20px'></i>";
        }
        return $icon;

    }
   public static function getNotificationsType($key = "",$callbac='all')
    {



        $list = array(


            'App\Notifications\SubscribePackage'    =>2,
            'App\Notifications\InvoiceProcessing'    =>1,
            'App\Notifications\PushNotification'    =>1,

             'App\Notifications\HelloNotification'    =>1,
             //=====================
            'App\Notifications\NewOrder'    =>1,
            'App\Notifications\OrderProcessing'    =>1,
            'App\Notifications\OneSignalNotifcation'    =>1,
            'App\Notifications\PasswordResetRequest'    =>1,
            'App\Notifications\PasswordResetSuccess'    =>1,
            'App\Notifications\SignupActivated'    =>1,

        );
        if (!empty($key) && array_key_exists($key, $list)) {
            return $list[$key];
        } else {
            if ($callbac!='all') {
               return $key;
            }

        }
        return $list;
    }

///================= End Section Analytics


    static function defaultCurrency($var=null)
    {

           $currency = \App\Models\Currency::find(setting()->get('system_default_currency'));
            if (empty($currency)) {
               $currency = \App\Models\Currency::find(2);
            }

             if (!empty($var)) {
              return $currency->$var;
            }

      return $currency;
    }
 static function getTax($var=null)
    {


 return setting()->get('default_tax');
$now =\Carbon\Carbon::now();
$enabled_tax=(boolean)setting()->get('enabled_tax');
  if ($enabled_tax) {
 $now=Carbon::now()->format('Y-m-d');
        $Tax = Tax::whereDate('avail_from','<=',$now)->whereDate('expire_date','>=',$now)->where('status',1)->first();
        if (!empty($Tax)) {
            if (!empty($var)) {
              return $Tax->$var;
            }
           return $Tax;
        }
         // return $Setting->$var;
      }
   return 0;

 }
  static function getAmountTax($amount,$Tax=null)
    {

         if ($Tax==null) {
            $Tax=setting()->get('default_tax');
         }
        return round( (($amount * $Tax) / 100 ), 2);
    return floatval($amount);
    }
   static function getTotalAmountWithTax($Amount,$AmountTax)
    {

         $Total=round($Amount + $AmountTax);
           $currency = \App\Models\Currency::find(setting()->get('system_default_currency'));
        if($currency){
             if ($currency->code=='SAR') {
              // return floatval($Total)*100;
             }

          //  return (floatval($amount) / floatval($currency->exchange_rate)) * \App\Models\Currency::where('code', 'SAR')->first()->exchange_rate;
        }
    return floatval($Total);


//        $Tax=5;
// $TaxResult=round( (($priceSesion * $Tax) / 100 ), 2);
// $TotalValueTahniaAfterTax = round($TaxResult + $priceSesion);
// $ValueTahniaByMoyeser=$TotalValueTahniaAfterTax*100;


// $TaxResultUSD=round( (($priceSesion * $Tax) / 100 ), 2);
// $TotalSession= round($TaxResultUSD + $priceSesion);


    }



    // updatesPageConfig function override all configuration of custom.php file as page requirements.
    public static function updatePageConfig($pageConfigs)
    {
        $demo = 'custom';
        $custom = 'custom';
        // $fullURL = request()->fullurl();
        // if(App()->environment() === 'production'){
        //     for ($i=1; $i < 7; $i++) {
        //         $contains = Str::contains($fullURL, 'demo-'.$i);
        //         if($contains === true){
        //             $demo = 'demo-'.$i;
        //         }
        //     }
        // }
        if (isset($pageConfigs)) {
            if (count($pageConfigs) > 0) {
                foreach ($pageConfigs as $config => $val) {
                    Config::set($demo . '.' . $custom . '.' . $config, $val);
                }
            }
        }
    }



   public static function ConvertArrayToHtmlSelect($list,$elem = "")
    {


      $listcontent='<option value=""></option>';
       foreach ($list as $key => $value) {
            if ($key==$elem) {
             $listcontent.='<option value="'.$key.'" selected>'.$value.'</option>';
            }else{
               $listcontent.='<option value="'.$key.'">'.$value.'</option>';
            }

       }

        return $listcontent;

    }
      public static function getDegreeLevelAsHtml($degree = "")
    {

        $DegreeLevel=Helper::getDegreeLevel();
      $DegreeLevelcontent='<option value=""></option>';
       foreach ($DegreeLevel as $key => $value) {
            if ($key==$degree) {
             $DegreeLevelcontent.='<option value="'.$key.'" selected>'.$value.'</option>';
            }else{
               $DegreeLevelcontent.='<option value="'.$key.'">'.$value.'</option>';
            }

       }

        return $DegreeLevelcontent;

    }
      public static function getUnserializeData($data)
    {
        if (!empty($data)) {
            $fixed_data = preg_replace_callback(
                '!s:(\d+):"(.*?)";!',
                function ($match) {
                    return ($match[1] == strlen($match[2])) ? $match[0] : 's:' . strlen($match[2]) . ':"' . $match[2] . '";';
                },
                $data
            );
            return unserialize($fixed_data);
        } else {
            return '';
        }
    }
  public static function prePareserializeData($input,$fieldname)
    {
        $outputfieldname=null;
         if (isset($input[$fieldname])) {

        $fieldnameData = !empty($input[$fieldname]) ? $input[$fieldname] : array();
            if (!empty($fieldnameData)) {
                foreach ($fieldnameData as $key => $ItemData) {
                    $memberships[$key]['title'] = $ItemData['title'];
                }
                $outputfieldname = serialize($memberships);
            }

       }
    return $outputfieldname;
    }




  public function ChangeUrl($lang)
   {



      $segments= \Request::segments();
         $facultyNameSegment= \Request::segment(1);
           $lang_code=trans('lang.boxCode');
           if (in_array($lang_code,$segments)) {
                unset($segments[0]);

              //dd($segments);
           }
       $fullPagePath=implode('/', $segments);
       if ($fullPagePath=='') {
         $fullPagePath='home';
       }
//dd($fullPagePath);
       return $lang.'/'.$fullPagePath;

   }
     public static function GetUrlMenuOnly()
   {
         $fullPagePath =Request::url();
          // $BaseUrl="";
          // if ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on")) {
          //     $BaseUrl= "https://". @$_SERVER['HTTP_HOST'];

          // }else{


          //  }
 $BaseUrl=$_SERVER['HTTP_HOST'];
      $url1= preg_replace("/.*\/iutt\//","",$fullPagePath);
      $url2= preg_replace("/.*\/$BaseUrl\//","",$url1);
      $url3=str_replace('/ar','',$url2);
      $url4=str_replace('/en','',$url3);

      return $url4;
   }

 /**
     * Store Temporary images
     *
     * @param mixed  $temp_path  Temporary Path.
     * @param object $file       file.
     * @param string $type       type
     * @param array  $image_size Image Size.
     * @param string $img_type   Image type.
     *
     * @return json response
     */
    public static function uploadTempImage($temp_path, $file, $type = "", $image_size = array(), $img_type = '')
    {
        $json = array();
        if (!empty($file)) {
            // create directory if not exist.
            if (!file_exists($temp_path)) {
                File::makeDirectory($temp_path, 0755, true, true);
            }
            $file_original_name = $file->getClientOriginalName();
            $parts = explode('.', $file_original_name);
            $extension = end($parts);
            $extension = $file->getClientOriginalExtension();
            if ($img_type == 'multiple_types') {
                Storage::disk('local_public')->putFileAs(
                    $type . '/temp/',
                    $file,
                    $file_original_name
                );
                $json['message'] = trans('lang.img_uploaded');
                $json['type'] = 'success';
                return $json;
            }
            if ($extension === "jpg" || $extension === "png" || $extension === 'gif') {
                if (!empty($image_size)) {
                    foreach ($image_size as $key => $size) {
                        $small_img = Image::make($file);
                        $small_img->fit(
                            $size['width'],
                            $size['height'],
                            function ($constraint) {
                                $constraint->upsize();
                            }
                        );
                        $small_img->save($temp_path . $key . '-' . $file_original_name);
                    }
                }
                // save original image size
                $img = Image::make($file);
                $img->save($temp_path . '/' . $file_original_name);
                $json['message'] = trans('lang.img_uploaded');
                $json['type'] = 'success';
                return $json;
            } elseif ($extension === 'ico') {
                Storage::disk('local_public')->putFileAs(
                    $type . '/temp/',
                    $file,
                    $file_original_name
                );
                $json['message'] = trans('lang.img_uploaded');
                $json['type'] = 'success';
                return $json;
            } else {
                $json['message'] = trans('lang.img_jpg_png');
                $json['type'] = 'error';
                return $json;
            }
        } else {
            $json['message'] = trans('lang.image not found');
            $json['type'] = 'error';
            return $json;
        }
    }

     /**
     * Store Temporary images
     *
     * @param mixed  $temp_path  Temporary Path.
     * @param object $file       file.
     * @param string $type       type
     * @param array  $image_size Image Size.
     * @param string $img_type   Image type.
     *
     * @return json response
     */
  public static function uploadTempImageOriginal($temp_path, $file, $type = "", $image_size = array(), $img_type = '')
    {
        $json = array();
        if (!empty($file)) {
            // create directory if not exist.
            if (!file_exists($temp_path)) {
                File::makeDirectory($temp_path, 0755, true, true);
            }
            $file_original_name = $file->getClientOriginalName();
            $parts = explode('.', $file_original_name);
            $extension = end($parts);
            $extension = $file->getClientOriginalExtension();
            if ($img_type == 'multiple_types') {
                Storage::disk('local_public')->putFileAs(
                    $type . '/temp/',
                    $file,
                    $file_original_name
                );
                $json['message'] = trans('lang.img_uploaded');
                $json['type'] = 'success';
                return $json;
            }
            if ($extension === "jpg" || $extension === "png" || $extension === 'gif') {
                // if (!empty($image_size)) {
                //     foreach ($image_size as $key => $size) {
                //         $small_img = Image::make($file);
                //         $small_img->fit(
                //             $size['width'],
                //             $size['height'],
                //             function ($constraint) {
                //                 $constraint->upsize();
                //             }
                //         );
                //         $small_img->save($temp_path . $key . '-' . $file_original_name);
                //     }
                // }
                // save original image size
                $img = Image::make($file);
                $img->save($temp_path . '/' . $file_original_name);
                $json['message'] = trans('lang.img_uploaded');
                $json['type'] = 'success';
                return $json;
            } elseif ($extension === 'ico') {
                Storage::disk('local_public')->putFileAs(
                    $type . '/temp/',
                    $file,
                    $file_original_name
                );
                $json['message'] = trans('lang.img_uploaded');
                $json['type'] = 'success';
                return $json;
            } else {
                $json['message'] = trans('lang.img_jpg_png');
                $json['type'] = 'error';
                return $json;
            }
        } else {
            $json['message'] = trans('lang.image not found');
            $json['type'] = 'error';
            return $json;
        }
    }
    /**
     * Get Image Sizes Define your images sizes here
     *
     * @return string
     */
    public static function getImageSizes($type = '')
    {
        $image_sizes = array(
            'category' => array(
                'small' => array(
                    'width' => 50,
                    'height' => 50,
                ),
            ),
            'profile_gallery' => array(
                'small' => array(
                    'width' => 235,
                    'height' => 167,
                ),
            ),
            'location' => array(
                'extra-small' => array(
                    'width' => 18,
                    'height' => 11,
                ),
            ),
            'speciality' => array(
                'extra-small' => array(
                    'width' => 40,
                    'height' => 40,
                ),
                'small' => array(
                    'width' => 65,
                    'height' => 45,
                ),
            ),
            'banner_icon_img' => array(
                'small' => array(
                    'width' => 14,
                    'height' => 14,
                ),
            ),
            'banner_img' => array(
                'small' => array(
                    'width' => 200,
                    'height' => 250,
                ),
            ),
            'c_info_img' => array(
                'small' => array(
                    'width' => 45,
                    'height' => 40,
                ),
            ),
            'mobile_app' => array(
                'small' => array(
                    'width' => 110,
                    'height' => 36,
                ),
            ),
            'profile_banner' => array(
                'small' => array(
                    'width' => 270,
                    'height' => 150,
                ),
            ),
            'profile_img' => array(
                'small' => array(
                    'width' => 100,
                    'height' => 100,
                ),
                'extra-small' => array(
                    'width' => 48,
                    'height' => 48,
                ),
                'medium' => array(
                    'width' => 255,
                    'height' => 255,
                ),
                'saved_items' => array(
                    'width' => 217,
                    'height' => 217,
                ),
            ),
         'photo' => array(
                'small' => array(
                    'width' => 100,
                    'height' => 100,
                ),
                'extra-small' => array(
                    'width' => 48,
                    'height' => 48,
                ),
                'medium' => array(
                    'width' => 255,
                    'height' => 255,
                ),
                'saved_items' => array(
                    'width' => 217,
                    'height' => 217,
                ),
            ),
            'articles' => array(
                'list' => array(
                    'width' => 271,
                    'height' => 194,
                ),
                'listing' => array(
                    'width' => 308,
                    'height' => 220,
                ),
                'blog-single' => array(
                    'width' => 825,
                    'height' => 360,
                ),
                'extra-small' => array(
                    'width' => 40,
                    'height' => 40,
                ),
                'featured' => array(
                    'width' => 350,
                    'height' => 250,
                ),
            ),
        );
        if (!empty($type) && array_key_exists($type, $image_sizes)) {
            return $image_sizes[$type];
        } else {
            return '';
        }
    }

       /**
     * Get public path
     *
     * @return \Illuminate\Http\Response
     */
    public static function publicPath()
    {
        $path = public_path();
        if (isset($_SERVER["SERVER_NAME"]) && $_SERVER["SERVER_NAME"] != '127.0.0.1') {
            $path = getcwd();
        }
        return $path;
    }

    /**
     * Get storage public disk
     *
     * @return \Illuminate\Http\Response
     */
    public static function getPublicStorageDisk()
    {
        $disk = 'local_public';
        if (isset($_SERVER["SERVER_NAME"]) && $_SERVER["SERVER_NAME"] != '127.0.0.1') {
            $disk = 'live_public';
        }
        return $disk;
    }

    /**
     * Get image
     *
     * @param string $path    image path
     * @param string $image   image
     * @param string $size    size
     * @param string $default default image
     *
     * @access public
     *
     * @return string
     */
    public static function getImage($path, $image, $size = '', $default = '')
    {
        $image_output = '';
        if (!empty($path) && !empty($image)) {
            $file = $path . '/' . $size . $image;
            if (file_exists($file)) {
                if (!empty($size)) {
                    $image_output = $path . '/' . $size . $image;
                } else {
                    $image_output = $path . '/' . $image;
                }
            } else {
                $image_output = 'images/' . $default;
            }
        } else {
            $image_output = 'images/' . $default;
        }
        return html_entity_decode(clean($image_output));
    }

    /**
     * Generate random code
     *
     * @param integer $limit Limit of numbers
     *
     * @access public
     *
     * @return array
     */
    public static function generateRandomCode($limit)
    {
        if (!empty($limit) && is_numeric($limit)) {
            return substr(base_convert(sha1(uniqid(mt_rand())), 16, 36), 0, $limit);
        }
    }


       /**
     * Format file name
     *
     * @param string $file_name filename
     *
     * @return \Illuminate\Http\Response
     */
    public static function formateFileName($file_name)
    {
        if (!empty($file_name)) {
            $file =  strstr($file_name, '-');
            if ($file == true) {
                return substr($file, 1);
            } else {
                return $file_name;
            }
        } else {
            return '';
        }
    }

    /**
     * Format file size
     *
     * @param integer $bytes bytes
     *
     * @return \Illuminate\Http\Response
     */
    public static function formateFileSize($bytes)
    {
        if (!empty($bytes)) {
            $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
            for ($i = 0; $bytes > 1024; $i++) {
                $bytes /= 1024;
            }
            return round($bytes, 2) . ' ' . $units[$i];
        } else {
            return '';
        }
    }
     /*
     * @return \Illuminate\Http\Response
     */
    public static function getImageDetail($file, $type, $path = '')
    {
        if (!empty($file) && !empty($path)) {
            if ($type === 'size') {
                if (file_exists(self::publicPath() . '/' . $path . '/' . $file)) {
                    return self::formateFileSize(File::size(self::publicPath() . '/' . $path . '/' . $file));
                } else {
                    return 0;
                }
            } elseif ($type === 'name') {
                return self::formateFileName($file);
            } else {
                return '';
            }
        } else {
            return '';
        }
    }


  public static function getUrlDashboard()
    {
  
      $url='admin';
      if (auth()->user()->hasRole(['client'])) {
         $url='client';
      }elseif (auth()->user()->hasRole(['doctor','consultant'])) {
         $url='doctor';
      }

      return $url;

    }

    public static function getFormatDateMonth($date)
    {


      // $ar = \Carbon\CarbonImmutable::now()->locale('ar');
      // $ar = \Carbon\CarbonImmutable::->diffForHumans();
//\Carbon\Carbon::setLocale('fr');
//->now()->format('l j F Y H:i:s');
     // setlocale(LC_TIME, 'Arabic');
    // $date = Carbon::createFromLocaleFormat('Y-m-d', 'ar',$date,'Asia/Aden');
$date =\Carbon\Carbon::parse($date);
//var_dump(\Carbon\Language::all()['ar']);
     //  return  \Carbon\Carbon::now()->locale('ar')->translateTimeStringTo('F Y + 3 jours', 'nl');;;
       return trans('date.'.$date->format('M')).' '.$date->format('Y');;
      //return $date->diffForHumans();;

    }

public static function getUuid($value='')
  {
    //return (string) Str::uuid();

return (string) Str::orderedUuid();


  }

  public static  function v4() {
    $data = openssl_random_pseudo_bytes(16, $secure);
    if (false === $data) { return false; }
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40); // set version to 0100
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80); // set bits 6-7 to 10
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

// https://tools.ietf.org/html/rfc4122#section-4.3
  public static   function v5($name) {
    $hash = sha1($name, false);
    return sprintf(
        '%s-%s-5%s-%s-%s',
        substr($hash,  0,  8),
        substr($hash,  8,  4),
        substr($hash, 17,  3),
        substr($hash, 24,  4),
        substr($hash, 32, 12)
    );
}

            /**
     * Get doctors array
     *
     * @param string $key key
     *
     * @access public
     *
     * @return array()
     */
    public static function getPackagePriod($key = "",$callbac="all")
    {
        $list = array(
          'yearly' => trans('lang.yearly'),
          'six_month' => trans('lang.six_month'),
           'monthly' => trans('lang.monthly')

        );
        if (!empty($key) && array_key_exists($key, $list)) {
            return $list[$key];
        }
       if ($callbac!='all') {

              return $key;
            }

   return $list;

    }
   public static function allTables($key = "",$callbac='all')
    {



        $list = array(


                 '1'=>trans('lang.t_users'),
                '2'=>trans('lang.t_stock'),
                '3'=>trans('lang.t_brand'),
                '4'=>trans('lang.t_countries'),
                '5'=>trans('lang.t_roles')

        );
        if (!empty($key) && array_key_exists($key, $list)) {
            return $list[$key];
        } else {
            if ($callbac!='all') {
               return $key;
            }

        }
        return $list;
    }
    public static function deliverylocationType($key = "",$callbac='all')
    {



        $list = array(

                 'to'=>"تسليم الى مقر المشتري",
                'from'=>"    استلام من مقر التاجر",

        );
        if (!empty($key) && array_key_exists($key, $list)) {
            return $list[$key];
        } else {
            if ($callbac!='all') {
               return $key;
            }

        }
        return $list;
    }
   public static function getStatusDropdown($key = "",$callbac='all')
    {



        $list = array(

                 'pending'=>__('lang.pending'),
                 'accepted'=>__('lang.accepted'),
                 'shipped'=>__('lang.shipped'),
                 'complated'=>__('lang.complated'),
                 'canceled'=>__('lang.canceled'),
               //  'failed'=>__('lang.failed'),

        );
        if (!empty($key) && array_key_exists($key, $list)) {
            return $list[$key];
        } else {
            if ($callbac!='all') {
               return $key;
            }

        }
        return $list;
    }
  public static function getPaymentMethodSupplireType($key = "",$callbac='all')
    {



        $list = array(

                 'cash'=>"الدفع عند الاستلام",
                'bank'=>" التحويل البنكي",
                'debit'=>"اجل",

        );
        if (!empty($key) && array_key_exists($key, $list)) {
            return $list[$key];
        } else {
            if ($callbac!='all') {
               return $key;
            }

        }
        return $list;
    }

  public static function allProcess($key = "",$callbac='all')
    {



        $list = array(

                 '1'=>trans('lang.Add'),
                '2'=>trans('lang.Edit'),
                '3'=>trans('lang.delete'),
                '4'=>trans('lang.recovery')

        );
        if (!empty($key) && array_key_exists($key, $list)) {
            return $list[$key];
        } else {
            if ($callbac!='all') {
               return $key;
            }

        }
        return $list;
    }
     public static function deliveryLocationPaymentmethod($key = "",$callbac='all')
    {



        $list = array(

                  'op1'=>'استلام من مقر التاجر',
                'op2'=>'تسليم الى مقر المشتري',
                'op3'=>'الدفع عند الاستلام',
                'op4'=>'اّجل',
                'op5'=>'الدفع عن طريق التحويل البنكي'

        );
        if (!empty($key) && array_key_exists($key, $list)) {
            return $list[$key];
        } else {
            if ($callbac!='all') {
               return $key;
            }

        }
        return $list;
    }
    public static function accounTtype($key = "",$callbac='all')
    {



        $list = array(
                 '0'=>'الحساب الافتراضي',
                '1'=>'حساب تاجر',

        );
        if (!empty($key) && array_key_exists($key, $list)) {
            return $list[$key];
        } else {
            if ($callbac!='all') {
               return $key;
            }

        }
        return $list;
    }

 public static function getTransAttribute($trans)
  {
     if (\Lang::has('lang.'.$trans)) {

             return trans('lang.'.$trans);

     }elseif (\Lang::has('auth.'.$trans)) {
            return trans('auth.'.$trans);
     }elseif (\Lang::has('date.'.$trans)) {
            return trans('date.'.$trans);

    }elseif (\Lang::has('messages.'.$trans)) {
            return trans('messages.'.$trans);
   }elseif (\Lang::has('validation.'.$trans)) {
            return trans('validation.'.$trans);
    }
   return $trans;

  }



}


