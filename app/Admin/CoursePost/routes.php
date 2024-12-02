<?php

Route::group(['prefix'=>'admin','middleware' => ['web', 'checkAdminLogin']], function(){
    Route::group(['prefix'=>'course-post','namespace'=>'App\Admin\CoursePost\Controllers'], function(){

        Route::get('','CoursePostController@index');
        Route::get('new', 'CoursePostNewController@get_course_post_new');
        Route::post('new', 'CoursePostNewController@post_course_post_new');

        Route::get('edit/{post_id}', 'CoursePostEditController@get_course_post_edit');
        Route::post('edit/{post_id}', 'CoursePostEditController@post_course_post_edit');

        Route::get('del/{post_id}', 'CoursePostEditController@get_course_post_del');
        Route::get('status/{post_id}', 'CoursePostEditController@get_change_status');

        Route::post('action', 'CoursePostController@post_action');

    });
});
