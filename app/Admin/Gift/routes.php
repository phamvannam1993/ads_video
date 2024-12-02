<?php

Route::group(['prefix'=>'admin','middleware' => ['web', 'checkAdminLogin']], function(){
    Route::group(['prefix'=>'gift','namespace'=>'App\Admin\Gift\Controllers'], function(){

        Route::get('','GiftController@index');
        Route::get('new', 'GiftNewController@get_gift_new');
        Route::post('new', 'GiftNewController@post_gift_new');

        Route::get('edit/{id}', 'GiftEditController@get_gift_edit');
        Route::post('edit/{id}', 'GiftEditController@post_gift_edit');

        Route::get('del/{id}', 'GiftEditController@get_gift_del');
        Route::get('status/{id}', 'GiftEditController@get_change_status');


    });
});
