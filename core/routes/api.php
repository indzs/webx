<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::namespace('Api')->name('api.')->group(function(){

    Route::controller('SiteController')->group(function () {
        Route::get('general-setting','generalSetting');
        Route::get('language/all', 'language')->name('lang.all');
        Route::get('change/{lang?}', 'changeLanguage')->name('lang');
        // navbar
        Route::get('navbar', 'navbarItem')->name('navbar');
        //floating buttons
        Route::get('floating/button', 'floatingButton')->name('floating.button');
        //drawer item
        Route::get('drawer', 'drawerItem')->name('drawer.item');
        // ads
        Route::get('ads', 'ads')->name('ads');

        Route::get('social-media', 'socialMedia')->name('social');

        Route::get('obs-content', 'obsContent')->name('on.board.screen');

        Route::post('get/device/token', 'getDeviceToken')->name('get.device.token');
        Route::get('language/{code}', 'translate');
    });
});
