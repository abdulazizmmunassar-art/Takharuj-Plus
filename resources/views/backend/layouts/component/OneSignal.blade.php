 <script src="https://cdn.onesignal.com/sdks/OneSignalSDK.js" async=""></script>
<script>
       let webNotificationRoute = '{{ url('firebase/user/'.auth()->user()->id) }}/';
        let currentUserId = '{{ Auth::id() }}';
        let isSubscribedBefore ="{{ Auth::user()->is_subscribed ? true : false }}";
         let oneSignalAppId = '{{ config('onesignal.app_id') }}';
 window.OneSignal = window.OneSignal || [];
 OneSignal.push(function() {
     OneSignal.init({
      appId: oneSignalAppId,
      notifyButton: {
        enable: true,
      },
    });

      OneSignal.getUserId(function(userId) {

          saveFireBase_id(userId);
    console.log("OneSignal User ID:", userId);
  });



 OneSignal.on('notificationDisplay', function(event) {
    console.warn('OneSignal notification displayed:', event);
  });

   OneSignal.on('notificationDismiss', function(event) {
    console.warn('OneSignal notification dismissed:', event);
  });

  OneSignal.push(["addListenerForNotificationOpened", function(data) {
    console.log("Received NotificationOpened:");
    console.log(data);
}]);


  });

</script>

@push('scripts')
<script>


       function saveFireBase_id(firebase_id) {
            $.ajax({
               method: 'get',
                type: "get",
                 data: {'firebase_id': firebase_id, 'is_subscribed':'true'},
                url: webNotificationRoute,
                success: function (data) {
                   console.log(data);
                },
                error: function (err) {
                    console.log(err);
                }
            });
        }
  </script>
@endpush
