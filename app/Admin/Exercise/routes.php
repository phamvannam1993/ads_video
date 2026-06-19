<?php

Route::group(['prefix'=>'admin','middleware' => ['web', 'checkAdminLogin']], function(){
    Route::group(['prefix'=>'exercise','namespace'=>'App\Admin\Exercise\Controllers'], function(){

        Route::get('','ExerciseController@index');
        Route::get('new', 'ExerciseController@get_exercise_new');
        Route::post('new', 'ExerciseController@post_exercise_new');


        // page
        Route::get('page', 'PageController@index');
        Route::post('page/new', 'PageController@post_page');
        Route::post('page/edit', 'PageController@post_page');
        Route::get('page/del', 'PageController@get_page_del');

        //cau hoi
        Route::get('page/question/', 'QuestionController@index');
        Route::post('page/question/new', 'QuestionController@post_question_new');
        Route::get('page/question/view', 'QuestionController@get_question_view');
        Route::post('page/question/edit/{id}', 'QuestionController@post_question_edit');
        Route::get('page/question/del/{id}', 'QuestionController@get_question_del');


        //tra loi
        Route::post('page/question/answer_choice', 'AnswerController@post_question_choice');

        Route::get('edit/{exercise_id}', 'ExerciseController@get_exercise_edit');
        Route::post('edit/{exercise_id}', 'ExerciseController@post_exercise_edit');
        Route::get('del/{exercise_id}', 'ExerciseController@get_exercise_del');
        Route::get('status/{exercise_id}', 'ExerciseController@get_change_status');

        //ket qua
        Route::get('/result/{exercise_id}','ResultController@get_result');
        Route::get('/result/{exercise_id}/view','ResultController@get_result_view');

    });
});
