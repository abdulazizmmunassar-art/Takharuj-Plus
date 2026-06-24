<?php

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



 Route::group(['prefix' =>'chat'], function () {


Route::post('/message/store/{user}', 'MessageController@store');
Route::post('/message/file/store/{user}', 'MessageController@UploadMediaChat');
Route::post('/chatuser/markMessagesSeen/{user}','ChatController@markMessagesSeen'); // make the income messages seen
Route::post('/chatuser/markMessagesSeenRoom/{user}/{room_id}/{room_group}','ChatController@markRoomMessagesSeen'); // make the income messages seen
Route::post('/chatuser/update/socket_id/{user}','ChatController@UpdateSocketId'); // make the income messages seen
Route::get('/chatuser/unseenMessagesCount/{user}','ChatController@unseenMessagesCount'); // get the number of unseen messages
Route::get('/chatuser/messages_between/{user}', 'ChatController@messages_between'); // get Messages between auth and user
Route::get('/chatuser/room/messages_between/{user}/{room_group}/{room_id}', 'ChatController@getMessagesRoomBetween'); // get Messages between auth and user
Route::get('/chatuser', 'ChatController@index'); // get Messages between auth and user
Route::get('/room/users/{id}/{room_group}', 'ChatController@getUserRoom'); // get Messages between auth and user
Route::get('/chatuser/{user}', 'ChatController@show'); // get Messages between auth and user
Route::get('/chatWith/{id}', 'ChatController@getChatWith'); // get Messages between auth and user
//Route::resource('chatuser','ChatController');


});
Route::get('/notificationsend', 'NotificationStaticController@sendNotification');





Route::get('get-notifications/{type}/type','NotificationStaticController@index');
Route::patch('notifications/{id}/read','NotificationStaticController@markAsRead')->name('notificationsRead');
Route::post('notifications/{type}/mark-all-read','NotificationStaticController@markAllRead');
Route::post('notifications/{id}/dismiss','NotificationStaticController@dismiss');

// Push Subscriptions
Route::post('subscriptions','PushSubscriptionController@update');
Route::post('subscriptions/delete','PushSubscriptionController@destroy');









