<?php

namespace App\Http\Controllers\FrontEnd;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;


use Session;
use Auth;
use Hash;
use Helper;
use Flash;
use App\Models\User;
use Cookie;
use Carbon\Carbon;
use App\Models\EmailTemplate;
use Illuminate\Support\Facades\Mail;
use App\Mail\GeneralEmailMailable;
use App\Mail\AdminEmailMailable;
use App\Mail\DoctorEmailMailable;
use Illuminate\Support\Facades\Log;

// use Geocoder\Laravel\Facades\Geocoder;
// use Google\Maps\Client as GoogleMapsClient;
use Geocoder\Laravel\Facades\Geocoder;

// use Google\Maps\Client;
class FontEndController extends Controller
{


  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  // public function getMosqueData($location)
   public function getMosqueData()
    {
        // // ترجمة العنوان إلى إحداثيات جغرافية
        // $geocoderResult = Geocoder::geocode($location);
        // $coordinates = $geocoderResult->first()->getCoordinates();

        // // استخدام إحداثيات جوجل للحصول على بيانات المساجد
        // $googleMapsClient = new GoogleMapsClient([
        //     'key' => config('services.google_maps.key'),
        // ]);
        // $places = $googleMapsClient->places()
        //     ->nearbySearch([
        //         'location' => $coordinates,
        //         'radius' => 5000, // نصف قطر البحث بالأمتار
        //         'type' => 'mosque',
        //     ])
        //     ->getResults();

        // // إرجاع بيانات المساجد
        // return response()->json($places);


        // $apiKey = "AIzaSyAwSI9FlG34KBSScCmpF6140Wcy7J3B9b0";
        // $client = new Client(['key' => $apiKey]);

        // // Manually set the latitude and longitude for the location
        // // $latitude = "";
        // // $longitude = "";
        $location = "15.4585572,44.2313114";

        // $radius =  5000; // Default radius is 5 km

        // $response = $client->places()
        //     ->nearbysearch()
        //     ->location($location)
        //     ->radius($radius)
        //     ->type('mosque')
        //     ->execute();

        // $mosques = $response->getResults();
        // return response()->json($mosques);
        $address = Geocoder::geocode($location)->get()->first();
        $coordinates = $address->getCoordinates();

        $mosqueData = Geocoder::using('google_maps')
            ->reverse($coordinates->getLatitude(), $coordinates->getLongitude())
            ->get();

        return $mosqueData;
        return "ii";
    }
  public function index()
  {


    // return "aaa";

    return view('frontend.index');
  }

  public function privacy()
  {
    return view('frontend.privacy');
  }

  
  public function certifications()
  {
    return view('frontend.certifications');
  }
  public function companies()
  {
    return view('frontend.companies');
  }

  public function menu()
  {
    return view('frontend.menu');
  }

  
     public function showMenu()
  {
    $path = public_path().'/files/menu.pdf';

    if (!file_exists($path)) {
      return "No file";
    }

    return response()->file($path);
    // return view('frontend.showMenu');
  }

  
  public function employment()
  {
    return view('frontend.employment');
  }

  
  public function application()
  {
    return view('frontend.application');
  }


  public function newsDetiles($id)
  {

    return view('frontend.newsDetiles',compact('id'));
  }


  public function businessDetiles($id)
  {

    return view('frontend.businessDetiles',compact('id'));
  }

  public function about_us()
  {
    return view('frontend.about_us');
  }

  public function all_our_business()
  {
    return view('frontend.all_our_business');
  }


  public function our_business_details($id)
  {

    return view('frontend.our_business_details',compact('id'));
  }

  public function contact_us()
  {

    return view('frontend.contact_us');
  }

  public function faq()
  {

    return view('frontend.faq');
  }

  public function all_services()
  {

    return view('frontend.all_services');
  }

  public function contactUsPage(Request $request)
    {
         return view('frontend.contact');
    }

 public function submitContactUS(Request $request)
    {
          $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required'
        ]);

  $site_webmails="altomeym@gmail.com";
  $site_title="التواصل معنا ";
    $from_email = env("MAIL_FROM_ADDRESS");
        $from_email_id = env("MAIL_FROM_NAME");
        $from_email_id = \Helper::Settings('app_name');
        $site_webmails = \Helper::Settings('site_webmails');

                Mail::send('emails.webmail', [
                    'title' =>$request->subject,
                    'details' => $request->message,
                ], function ($message) use ($request, $site_webmails, $site_title) {
                    $message->from($request->email,$request->name);
                    $message->to($site_webmails);
                    $message->replyTo($request->email, $site_title);
                    $message->subject($request->subject);

                });


      $email_params = array();

               $template_data=null;
                $email_params['title']  =$request->subject;
                $email_params['details']  =$request->message;
                $email_params['name']  =$request->name;
                $email_params['email'] = $request->email;
                Mail::to($site_webmails)
                    ->send(
                        new GeneralEmailMailable(
                            'contactus',
                            $template_data,
                            $email_params
                        )
                    );




        //return redirect()->back()->withErrors('Current password is incorrect');
           // flash(trans('lang.youMessageSent'))->success();
             Flash::success(trans('lang.youMessageSent'));

            return redirect()->back();

    }

}
