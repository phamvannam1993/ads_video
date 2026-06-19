<?php

Route::group(['prefix'=>'admin','middleware' => ['web', 'checkAdminLogin']], function(){
    Route::group(['prefix'=>'exercise-result','namespace'=>'App\Admin\ExerciseResult\Controllers'], function(){

        Route::get('','ExerciseResultController@index');
 

    });
});
