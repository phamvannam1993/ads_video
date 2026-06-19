<?php

Route::group(['prefix'=>'admin','middleware' => ['web', 'checkAdminLogin']], function(){
   Route::group(['prefix'=>'permission','namespace'=>'App\Admin\Permission\Controllers'], function(){
        Route::get('', 'PermissionController@index');
        Route::get('new', 'PermissionController@get_Permission_new');
        Route::post('new', 'PermissionController@post_Permission_new');
        Route::get('edit/{id}', 'PermissionController@get_Permission_edit');
        Route::post('edit/{id}', 'PermissionController@post_Permission_edit');
        Route::get('status/{id}', 'PermissionController@get_change_status');
        Route::get('del/{id}', 'PermissionController@get_Permission_del');

   });
});
