<?php

Route::group(['prefix'=>'admin','middleware' => ['web', 'checkAdminLogin']], function(){
    Route::group(['prefix'=>'question','namespace'=>'App\Admin\Question\Controllers'], function(){

        Route::get('','QuestionController@index');
        // Route::get('new', 'QuestionController@get_question_new');
        Route::post('new', 'QuestionController@post_question_new');
        Route::get('view', 'QuestionController@get_question_view');

        // cau tra loi
        Route::post('answer_choice', 'AnswerController@post_question_choice');
         Route::post('answer_button', 'AnswerController@post_question_button');

        Route::get('edit/{question_id}', 'QuestionController@get_question_edit');
        Route::post('edit/{question_id}', 'QuestionController@post_question_edit');
        Route::get('del/{question_id}', 'QuestionController@get_question_del');
        Route::get('status/{question_id}', 'QuestionController@get_change_status');





    });
});
