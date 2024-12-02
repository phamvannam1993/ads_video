<?php

Route::group(['prefix'=>'admin','middleware' => ['web', 'checkAdminLogin']], function(){
    Route::group(['prefix'=>'tag','namespace'=>'App\Admin\Tag\Controllers'], function(){

        Route::get('','TagController@index');
        Route::get('new', 'TagController@get_tag_new');
        Route::post('new', 'TagController@post_tag_new');
        Route::get('edit/{tag_id}', 'TagController@get_tag_edit');
        Route::post('edit/{tag_id}', 'TagController@post_tag_edit');
        Route::get('del/{tag_id}', 'TagController@get_tag_del');
        Route::get('status/{tag_id}', 'TagController@get_change_status');
    });
});
