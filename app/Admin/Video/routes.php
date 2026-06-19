<?php

Route::group(['prefix'=>'admin','middleware' => ['web', 'checkAdminLogin']], function(){
    Route::group(['prefix'=>'video','namespace'=>'App\Admin\Video\Controllers'], function(){

        Route::get('','VideoController@index');
        Route::get('new', 'VideoNewController@get_post_new');
        Route::post('new', 'VideoNewController@post_post_new');

        Route::get('edit/{post_id}', 'VideoEditController@get_post_edit');
        Route::post('edit/{post_id}', 'VideoEditController@post_post_edit');

        Route::get('del/{post_id}', 'VideoEditController@get_post_del');
        Route::get('status/{post_id}', 'VideoEditController@get_change_status');

        Route::post('action', 'VideoController@post_action');

    });
});
