<?php

Route::group(['prefix'=>'admin','middleware' => ['web', 'checkAdminLogin']], function(){
    Route::group(['prefix'=>'config','namespace'=>'App\Admin\Config\Controllers'], function(){

        Route::get('','ConfigController@index');
        Route::post('','ConfigController@post_save');


    });
});
