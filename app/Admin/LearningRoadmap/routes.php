<?php

Route::group(['prefix'=>'admin','middleware' => ['web', 'checkAdminLogin']], function(){
    Route::group(['prefix'=>'learningRoadmap','namespace'=>'App\Admin\LearningRoadmap\Controllers'], function(){

        Route::get('','LearningRoadmapController@index');
        Route::get('new', 'LearningRoadmapController@get_learningRoadmap_new');
        Route::post('new', 'LearningRoadmapController@post_learningRoadmap_new');
        Route::get('edit/{id}', 'LearningRoadmapController@get_learningRoadmap_edit');
        Route::post('edit/{id}', 'LearningRoadmapController@post_learningRoadmap_edit');
        Route::get('del/{id}', 'LearningRoadmapController@get_learningRoadmap_del');
        Route::get('status/{id}', 'LearningRoadmapController@get_change_status');

        // bai hoc 
        Route::get('/lesson','LessonController@index');
        Route::get('/lesson/new', 'LessonController@get_lesson_new');
        Route::post('/lesson/new', 'LessonController@post_lesson_new');
        Route::get('/lesson/edit/{id}', 'LessonController@get_lesson_edit');
        Route::post('/lesson/edit/{id}', 'LessonController@post_lesson_edit');
        Route::get('/lesson/del/{id}', 'LessonController@get_lesson_del');
        Route::get('/lesson/status/{id}', 'LessonController@get_change_status');
    });
});
