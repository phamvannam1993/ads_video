<?php

Route::group(['prefix'=>'admin','middleware' => ['web', 'checkAdminLogin']], function(){
    Route::group(['prefix'=>'video_result','namespace'=>'App\Admin\VideoResult\Controllers'], function(){

        Route::get('','VideoResultController@index');
        Route::get('result','VideoResultController@get_result');
        Route::get('add_group','VideoResultController@get_add_group');
        Route::get('del','VideoResultController@del_student');

        // Route::get('block/{post_id}', 'VideoResultEditController@get_change_status');
        Route::get('import', 'ImportController@get_import');
        Route::post('post_upload_excel', 'ImportController@post_upload_excel');
        Route::get('read_excel', 'ImportController@read_excel');
        Route::get('export', 'ExportController@get_export');
 
    });
});
