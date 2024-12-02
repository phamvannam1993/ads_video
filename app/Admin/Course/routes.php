<?php

Route::group(['prefix'=>'admin','middleware' => ['web', 'checkAdminLogin']], function(){
    Route::group(['prefix'=>'course','namespace'=>'App\Admin\Course\Controllers'], function(){

        Route::get('','CourseController@index');
        Route::get('new', 'CourseController@get_course_new');
        Route::post('new', 'CourseController@post_course_new');
        // video
        Route::get('video', 'VideoController@index');
        Route::post('video/new', 'VideoController@post_video');
        Route::post('video/edit', 'VideoController@post_video');
        Route::get('video/del', 'VideoController@get_video_del');

        //cau hoi
        Route::get('video/question/', 'QuestionController@index');

        Route::get('edit/{course_id}', 'CourseController@get_course_edit');
        Route::post('edit/{course_id}', 'CourseController@post_course_edit');
        Route::get('del/{course_id}', 'CourseController@get_course_del');
        Route::get('status/{course_id}', 'CourseController@get_change_status');
        Route::get('copy/{post_id}', 'CourseController@get_copy');

    }); 
});
