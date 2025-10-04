<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Http\Request;

Route::get('/', function () {
    return redirect('/dashboard');
    // return view('welcome');
});

Route::group(['namespace' => 'Dashboard\Auth', 'middleware' => 'set_locale'], function () {

    // admin login routes
    Route::get('admin/login', 'AdminAuthController@showLoginForm')->name('admin.login-form');
    Route::post('admin/login', 'AdminAuthController@login')->name('admin.login');
    Route::post('admin/logout', 'AdminAuthController@logout')->name('admin.logout');
});


Route::get('/user/login/form', function () {

    $user  = \App\Models\User::where('id', 12)->first();

    auth()->login($user);
    return view('auth.userLogin');
});

Route::post('/user/login', function (Request $request) {

    return redirect('/chat');

    // $credentials = $request->validate([
    //         'email'   => 'required|email|exists:users',
    //         'password' => 'required'
    //     ]);
    //     if (Auth::guard('web')->attempt($credentials)) {

    //         $request->session()->regenerate();
    //         return response(['url' => redirect()->intended('/dashboard')->getTargetUrl()]);
    //     } else {

    //         throw \Illuminate\Validation\ValidationException::withMessages([
    //             "password" => __("The password is incorrect"),
    //         ]);
    //     }

})->name('user.login');


 



Route::middleware('auth:sanctum')->group(function () {
    Broadcast::routes();
});
