<?php
use Illuminate\Support\Facades\Broadcast;
use App\Models\User;

use Illuminate\Support\Facades\Auth;
use App\Helpers\Helper;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('Notification.Models.User.{id}', function ($user, $id) {
// return $user;
    return (int) $user->id === (int) $id;
});
Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
// return $user;
  return true;
    return (int) $user->id === (int) $id;
});



Broadcast::channel('App.Models.User.{id}', function ($user, $id) {

    return (int) $user->id === (int) $id;
});


Broadcast::channel('chat', function ($user) {
    return $user;
});


Broadcast::channel('Chat.User.{id}', function ($user,$id) {
 return $user;
    return (int) $user->id === (int) $id;
 // return $user->id === User::find($id)->id;

});

Broadcast::channel('ChatMessage.{id}', function ($user, $id) {
//  return $user;

      return $user;
  $userq=User::find($id);
    if (!empty($userq)) {
        return (int) $user->id === (int)$userq->id;
    }
   return false;
});
