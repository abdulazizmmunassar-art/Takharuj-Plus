<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Role;
use Notification;
use DB;
use Illuminate\Database\Eloquent\SoftDeletes;

use Auth;
use \App\Models\Message;
use Carbon\Carbon;
use Helper;



class User extends Authenticatable implements MustVerifyEmail
{
  use Notifiable, HasApiTokens, HasRoles;


  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  public $fillable = [

    'name',
    'email',
    'photo',
    'state',
    'reliability',
    'phone',
    'address',
    'about_me',
    'verification_code',
     'status',
    'password',
    'api_token',
    'device_token',
    'mobile_verified',
    'email_verified',
    'firebase_id',
    'activation_token',
    'email_verified_at',
    'google_id',
    'provider_id',
    'isVerified',
     'is_subscribed',
    'socket_id',
    'online',
  ];

  /**
   * The attributes that should be casted to native types.
   *
   * @var array
   */
  protected $casts = [

    'name' => 'string',
    'email' => 'string',
    'photo' => 'string',
    'phone' => 'string',
    'address' => 'string',
    'about_me' => 'string',
     'status' => 'boolean',
    'password' => 'string',
    'api_token' => 'string',
    'device_token' => 'string',
    'firebase_id' => 'string',
    'mobile_active' => 'string',
    'remember_token' => 'string',
    'activation_token' => 'string',
    'email_verified_at' => 'datetime',
    'phone_verified_at' => 'datetime',
    'is_subscribed' => 'boolean',
  ];

  /**
   * Validation rules
   *
   * @var array
   */
  public static $rules = [

    // 'phone' => 'required|string|max:255|min:6|unique:users',
    // 'email' => 'required|string|email|unique:users',

    // 'password' => 'required',
  ];

  /**
   * New Attributes
   *
   * @var array
   */
  protected $appends = [

    'user_type',

  ];

  /**
   * The attributes that should be hidden for arrays.
   *
   * @var array
   */
  protected $hidden = [
    'password', 'remember_token', 'created_at', 'updated_at', 'activation_token'

  ];



    /**
     * Specifies the user's FCM token
     *
     * @return string
     */
    public function routeNotificationForFcm($notification)
    {
        return $this->device_token;
    }


    /**
     * Specifies the user's OneSignal token
     *
     * @return string
     */
 public function routeNotificationForOneSignal($notification)
    {

         return $this->firebase_id;
    }
  /**
     * Route notifications for the mail channel.
     *
     * @param  \Illuminate\Notifications\Notification  $notification
     * @return array|string
     */
    public function routeNotificationForMail($notification)
    {
        // Return email address only...
        return $this->email;

        // Return email address and name...
        return [$this->email => $this->name];
    }



  /**
   * Route notifications for the mail channel.
   *
   * @param  \Illuminate\Notifications\Notification  $notification
   * @return array|string
   */
 public function receivesBroadcastNotificationsOn()
{
     return [
        'App.Models.User.'.$this->id,
        'ChatMessage.'.$this->id
    ];
}

  /**
   * Profile with cart details
   */
  public function scopeProfile($query, $id)
  {
    //'id,name,email,photo,mobile,api_token'

    $profile = $query->select('id', 'name', 'email', 'photo', 'phone', 'api_token')->where('id', $id)->first();
    return $profile;
  }
  /**
   * Add Media to api results
   * @return bool
   */
  public function getPhotoAttribute()
  {
    if (!empty($this->photo)) {
      //$photo=FilterImage($this->photo);
      $photo=FilterImagePath($this->photo);
        if (\File::exists($photo)) {
           return FilterImage($this->photo);
        }

     }
     return static_asset('images/avatar.png');
}




  public function getMyRole()
  {

    $myrole = null;
    if ($this->roles && isset($this->roles[0])) {
      $myrole = $this->roles[0];
    }
    if (!empty($myrole)) {
      return $myrole->name;
    }
    return null;
  }
  public function getUserTypeAttribute()
  {


    return $this->getMyRole();
  }

   public function scopeisAdmin($query)
    {
        return $query->whereHas("roles",function($q){
                $q->whereIn("name",['admin','subadmin','users','chating']);
            });
    }


    public function messages_between_query($user)
    {
        return \App\Models\Message::where(['from_user_id' => $this->id, 'to_user_id' => $user->id])->where('room_id',0)
            ->orWhere(function ($q) use ($user) {
                $q->where('from_user_id', $user->id);
                $q->where('to_user_id', $this->id);
            })
            ->orderBy('id', 'ASC');
    }

  public function messages_between(User $user)
    {
        return \App\Models\Message::where(['from_user_id' => $this->id, 'to_user_id' => $user->id])->where('room_id',0)
            ->orWhere(function ($q) use ($user) {
                $q->where('from_user_id', $user->id);
                $q->where('to_user_id', $this->id);
            })
            ->orderBy('id', 'ASC')->get();
    }

    public function markMessagesSeen(User $user,$room_id=0)
    {
        DB::table('messages')->where('to_user_id',$this->id)->where('from_user_id',$user->id)->where('room_id',$room_id)->where('seen',0)->update(['seen' =>1]);
    }

    public function messages()
    {
        return $this->hasMany(\App\Models\Message::class, 'from_user_id','id');
    }

    public function messagesUnSeenRoom()
    {
        return $this->hasMany(\App\Models\Message::class, 'from_user_id','id')->whereNULL('room_id')->where('seen',0);
    }





  }
