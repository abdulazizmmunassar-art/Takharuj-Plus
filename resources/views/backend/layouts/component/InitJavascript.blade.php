    <script type="text/javascript">
        var APP_URL = {!! json_encode(url('/')) !!};
            var APP_URLM= {!! json_encode(url('/')) !!}+'/uploads/chat/';
       const app_folder ="{{ env('app_folder') }}";
        const WS_URL ="{{ env('WS_URL') }}";
     var userchatimage="{{ asset('images/therapistmale.svg') }}";
       var imagedefultNotif="{{ asset('images/therapistmale.svg') }}";
   let pusherKey = '{{ config('broadcasting.connections.pusher.key') }}';
    let pusherCluster = '{{ config('broadcasting.connections.pusher.options.cluster') }}';

 const USER_ID ={{ Auth::user()->id }};
 const EnableChat =false;
 const EnableNotifcation =false;

 let isUTCTimezone  = '{{(config('app.timezone') == 'UTC') ? 1  :0 }}';
        let timeZone  = '{{config('app.timezone')}}';
    window.trans = <?php
            $lang_files = File::files(resource_path() . '/lang/' . App::getLocale());
            $trans = [];
            foreach ($lang_files as $f) {
                $filename = pathinfo($f)['filename'];
                $trans[$filename] = trans($filename);
            }
            echo json_encode($trans);
            ?>;
      window.trans.datatable={!! file_get_contents(base_path('resources/lang/'.App::getLocale().'/datatable.json')) !!};
  </script>

  @if (Auth::user())
   <script type="text/javascript">

   window.room_id=null;
   window.conversation_type='public';
   window.room_group=null;
    window.socketEnabled=false;
       var USERID = {!! json_encode(Auth::user()->id) !!};
       window.userType="{{ $userType }}";
        window.Laravel = {!! json_encode([
           'csrfToken'=> csrf_token(),
            'user' => Auth::user(),
            'notificationtype1' =>getArrayByval(Helper::getNotificationsType(),1),
            'notificationtype2' =>getArrayByval(Helper::getNotificationsType(),2),
            'vapidPublicKey' => config('webpush.vapid.public_key'),
            'pusher' => [
                'key' => config('broadcasting.connections.pusher.key'),
                'cluster' => config('broadcasting.connections.pusher.options.cluster'),
            ],
        ]) !!};



    </script>
  @endif




