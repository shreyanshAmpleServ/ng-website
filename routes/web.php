<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Menu;
use App\Http\Controllers\Forms\Contact;
use App\Http\Controllers\Home;
use App\Http\Controllers\Article;
use App\Http\Controllers\SubscribeNewsletter;
use App\Http\Controllers\FAQ;
use App\Http\Controllers\Optimize;
use App\Http\Controllers\Booking; 
use App\Http\Controllers\Authentication;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;

Route::any('/test', function() { 
    
})->name("test");

/**
 * Home route.
 */
Route::get('/' ,[Home::class, 'index'])->name('home');

/**
 * Auth
 */
Route::group(['prefix' => 'register'], function() {
    Route::get('',[Authentication::class, 'register'])->name('register');
    Route::post('',[Authentication::class, 'storeRegister'])->name('store_register');
    Route::get('/success' , [Authentication::class, 'success'])->name('success_register');
});

/**
 * On boarding
 */
Route::group(['prefix' => 'on-boarding'], function() {
    Route::get('login', [Authentication::class, 'onBoarding'])->name('on_boarding_login');

    Route::get('logout', function() {
        Session::forget('on_boarding_auth_token');

        return redirect()->route('home')
            ->with('success', 'You have been logout sucessfully.');

    })->name('on_boarding_logout');

    Route::get('success', function() {
        if (empty(request('sub-domain'))) {
            return "Invalid request";
        }

        return view('pages.on-boarding.success');
    })->name('on_boarding_success');

    Route::get('', function() {
        if (! session()->has('on_boarding_auth_token')) {
            return redirect()->route("on_boarding_login")->with('name', "hello");
        }

        return view('pages.on-boarding.index');
    })->name('on_boarding');

    Route::get('test', function() {
        return view('pages.on-boarding.test');
    })->name('on_boarding_test');
});

/**
 * Login
 */
Route::post('login',[Authentication::class, 'login'])->name('login');

/**
 * SSO provider redirection
 */
Route::get('sso-provider-redirect/{provider?}',[Authentication::class, 'redirectToProvider'])->name('redirect_to_provider');

/**
 * Callback.
 */
Route::group(['prefix' => 'sso/callback'], function() {
    Route::get('google',[Authentication::class, 'googleCallback'])->name('callback_google');
});

/**
 * Contact Us form
 */
Route::group(['prefix' => 'contact'], function() {
    Route::get('',[Contact::class, 'index'])->name('contact_form');
    Route::post('',[Contact::class, 'store'])->name('store_contact_form');
});

/**
 * FAQs.
 */
Route::get('faq' ,[FAQ::class, 'index'])->name('faqs');

/**
 * Booking.
 */
Route::group(['prefix' => 'demo'], function() {
    Route::get('' , [Booking::class, 'index'])->name('booking');
    Route::post('' , [Booking::class, 'store'])->name('store_booking');
    Route::get('/success' , [Booking::class, 'success'])->name('success_booking');
});

/**
 * Optimize operations.
 */
Route::group(['prefix' => 'optimize'], function() {
    Route::get('clear-cached' , [Optimize::class, 'index']);
});

/**
 * Subscribe newsletter.
 */
Route::post('subscribe-newsletter',[SubscribeNewsletter::class, 'store'])->name('subscribe_newsletter');

/**
 * Render blog or page
 */
Route::get('{slug}',[Article::class, 'index'])->name('blog_or_page');

/**
 * Strapi: Dynamic routing and functional.
 */
Route::get('{any?}',[Menu::class, 'index'])
    ->where('any', '.*')
    ->name('menu');