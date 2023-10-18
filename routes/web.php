<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FirebaseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TranslationController;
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

Route::get('/', function () {
    return view('auth.login');
});
Route::get('/phpinfo', function () {
    return phpinfo();
});

Auth::routes();
// Event App Start
Route::middleware(['user', 'fireauth'])->group(function () {
    // Route::get('/home/customer', [HomeController::class, 'customer'])->middleware('user','fireauth');
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/casting', [HomeController::class, 'casting'])->name('casting');
    Route::get('/casting/filter', [HomeController::class, 'castingFilter'])->name('castingFilter');
    Route::get('/add/casting', [HomeController::class, 'addCasting'])->name('add.casting');
    Route::get('/availability', [HomeController::class, 'userAvailables'])->name('user.available');
    Route::get('/coupons', [HomeController::class, 'coupons'])->name('coupons');

    Route::get('/groups', [HomeController::class, 'groups'])->name('groups');
    Route::post('/create/group', [FirebaseController::class, 'createGroup']);
    Route::post('/groups/users', [FirebaseController::class, 'groupsUsers'])->name('groups.users');
    Route::post('/delete/groups/users', [FirebaseController::class, 'groupsUserDelete'])->name('groups.users.delete');


    Route::get('/data', [HomeController::class, 'data'])->name('data');
    Route::post('/fetch/bank/detail', [HomeController::class, 'bankDetail'])->name('bank-detail');
    Route::post('/data/search', [HomeController::class, 'search'])->name('data-search');

    Route::get('/get/users', [FirebaseController::class, 'getUsers']);
    Route::get('/get/groups', [FirebaseController::class, 'getGroups']);

    Route::post('/delete/group', [FirebaseController::class, 'deleteGroup']);
    Route::resource('/home/profile', App\Http\Controllers\Auth\ProfileController::class);

    Route::post('public/newevent/', [HomeController::class, 'create_events'])->name('newevent');
    Route::get('public/newevent/notify', [HomeController::class, 'sendNotificationForEvent'])->name('eventnotify');

    Route::post('public/newcoupon/', [HomeController::class, 'create_coupon']);
    Route::get('/event/edit/{id?}', [HomeController::class, 'edit_event'])->name('edit-event');
    Route::post('public/update-event/', [HomeController::class, 'update_event'])->name('update-event');
    Route::post('public/reject_user/', [HomeController::class, 'reject_user']);
    Route::post('public/accept_user/', [HomeController::class, 'accept_user']);
    Route::post('public/custom_username/', [HomeController::class, 'custom_username']);
    Route::get('/event/users/{id?}', [HomeController::class, 'user_event'])->name('users-event');
    Route::post('public/reject_user_for_event/', [HomeController::class, 'reject_user_for_event'])->name("reject-user");
    Route::post('public/accept_user_for_event/', [HomeController::class, 'accept_user_for_event'])->name("accept-user");
    Route::post('public/delete_coupon/', [HomeController::class, 'delete_coupon']);
    Route::get('public/joined_user_pdf/', [HomeController::class, 'joined_user_pdf']);
    Route::get('public/joined_paid_user_pdf/', [HomeController::class, 'joined_user_paid_pdf']);
    Route::get('public/joined_unpaid_user_pdf/', [HomeController::class, 'joined_user_unpaid_pdf']);
    Route::post('public/paidToUser/', [HomeController::class, 'paid_to_user']);
    Route::post('public/askDocuments/', [HomeController::class, 'ask_documents']);

    Route::get('public/joined_user_pdf_view/', [HomeController::class, 'joined_user_pdf_view']);
    Route::get('public/payment_user_pdf/', [HomeController::class, 'payment_users_pdf']);
    Route::get('public/paid_user_pdf/', [HomeController::class, 'paid_users_pdf']);
    Route::get('public/user_event_requests_pdf/', [HomeController::class, 'user_event_request_pdf']);
    Route::get('public/user_event_requests_images/', [HomeController::class, 'user_event_request_images']);
    Route::post('public/get_user_available/', [HomeController::class, 'get_users_available']);
    // Route::get('/public/confirm-driver/{id}', [HomeController::class, 'ConfirmDriver'])->name('confirm-driver')->middleware('user','fireauth');
    // Route::get('/public/confirm-ride/{id}', [HomeController::class, 'ConfirmRide'])->name('confirm-ride')->middleware('user','fireauth');

    // Event App End
    Route::post('/public/get_mesg/', [HomeController::class, 'ConfirmRide']);
    Route::post('/public/admin-takeit/', [HomeController::class, 'AdminTakeIt']);

    Route::post('/public/confirm-driver/', [HomeController::class, 'ConfirmDriver']);
    Route::post('/public/update-priceByCity/', [HomeController::class, 'updatePriceByCity']);
    Route::post('/public/get_filter_user/', [HomeController::class, 'getFilterUsers']);
});
Route::middleware(['fireauth'])->group(function () {
    Route::get('/email/verify', [App\Http\Controllers\Auth\ResetController::class, 'verify_email'])->name('verify');
});
// Route::group(['middleware' => 'auth:api'], function () {});

Route::post('login/{provider}/callback', 'Auth\LoginController@handleCallback');

Route::resource('/password/reset', App\Http\Controllers\Auth\ResetController::class);

Route::resource('/img', App\Http\Controllers\ImageController::class);
