<?php

Route::group(['prefix'=>'admin','middleware' => ['web', 'checkAdminLogin']], function(){
   Route::group(['prefix'=>'user','namespace'=>'App\Admin\User\Controllers'], function(){
        Route::get('', 'UserController@index');
        Route::get('user_type', 'UserTypeController@get_user_type');
       
        Route::get('new', 'UserController@get_user_new');
        Route::post('new', 'UserController@post_user_new');
        Route::get('edit/{id}', 'UserController@get_user_edit');
        Route::post('edit/{id}', 'UserController@post_user_edit');
        Route::get('add_course/{id}', 'UserController@get_user_add_course');
        Route::post('add_course/{id}', 'UserController@post_user_add_course');
        Route::get('status/{id}', 'UserController@get_change_status');
        Route::get('del/{id}', 'UserController@get_user_del');

      // phan quyen cho app 
        Route::get('app_permission/{user_id}', 'AppRoleController@get_app_permission');
        Route::get('app_add_permission/{user_id}', 'AppRoleController@get_app_add_permission');
        Route::get('app_get_role/{user_id}', 'AppRoleController@get_app_role');

      // phan quyen 
        Route::get('permission/{type_id}', 'RoleController@get_permission');
        Route::get('add_permission/{type_id}', 'RoleController@get_add_permission');
        Route::get('get_role/{type_id}', 'RoleController@get_role');
   });
});
