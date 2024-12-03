<?php

Route::group(['prefix'=>'admin','middleware' => ['web', 'checkAdminLogin']], function(){
    Route::group(['prefix'=>'student','namespace'=>'App\Admin\Student\Controllers'], function(){

        Route::get('','StudentController@index');
        Route::get('add_group','StudentController@get_add_group');
        Route::get('del','StudentController@del_student');

        // Route::get('block/{post_id}', 'StudentEditController@get_change_status');
        Route::get('import', 'ImportController@get_import');
        Route::post('post_upload_excel', 'ImportController@post_upload_excel');
        Route::get('read_excel', 'ImportController@read_excel');
        Route::get('export', 'ExportController@get_export');

        // bao luu 
        Route::get('bao_luu','StudentSaveController@index');
        Route::get('bao_luu/status','StudentSaveController@change_status');
    });
});
