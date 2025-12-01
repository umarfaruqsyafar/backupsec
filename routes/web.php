<?php

use Illuminate\Support\Facades\Route;
use App\Services\PushNotificationService;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/send-notification', function (PushNotificationService $pushNotificationService) {
    $interests = ['hello']; // Interest yang akan menerima notifikasi
    $title = 'Hello from Laravel';
    $body = 'This is a test notification from Laravel backend.';
 
    $pushNotificationService->sendNotification($interests, $title, $body);

    return response()->json(['message' => 'Notification sent']);
});


