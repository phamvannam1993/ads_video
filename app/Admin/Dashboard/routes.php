<?php

Route::group(['prefix'=>'admin/','middleware' => ['web', 'checkAdminLogin']], function(){
       $namespace = 'App\Admin\Dashboard\Controllers';
   Route::group(['module'=>'Dashboard', 'namespace' => $namespace,],function() {
           Route::get('dashboard','DashboardController@index');
           Route::post('user_send','DashboardController@user_send');
       }
   );
});