<?php

use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/',['as'=>'home','uses'=>'Controller@get_home']);
Route::get('/vq',['as'=>'home','uses'=>'Controller@get_vq']);

Route::get('/regis-ads',['as'=>'get_regis_ads','uses'=>'Controller@get_regis_ads']);
Route::post('/regis-ads',['as'=>'post_regis_ads','uses'=>'Controller@post_regis_ads']);
Route::get('/info-user',['as'=>'info_user','uses'=>'Controller@info_user']);

// gui cau tra loi text
Route::post('form/exercise_reply',['as'=>'exercise_reply','uses'=>'ExerciseController@post_exercise_reply']);
// gui cau tra loi file
Route::post('form/exercise_reply_file',['as'=>'post_exercise_reply_file','uses'=>'ExerciseController@post_exercise_reply_file']);
//get ket qua vua tra loi
Route::get('form/exercise_user_reply',['as'=>'get_exercise_user_reply','uses'=>'ExerciseController@exercise_user_reply']);

//comment
Route::post('form/comment',['as'=>'comment','uses'=>'Controller@post_comment']);


//seach
Route::get('search',['as'=>'search','uses'=>'Controller@get_search']);
Route::get('danh-muc/{url}',['as'=>'cat','uses'=>'Controller@get_cat']);
// khoa hoc
Route::get('khoa-hoc/{id}',['as'=>'course','uses'=>'Controller@get_course']);
Route::get('khoa-hoc/{course_id}/video/{video_id}',['as'=>'video','uses'=>'Controller@get_video']);


Route::get('/tai-khoan',['as'=>'get_account','uses'=>'Controller@get_account']);
Route::post('/tai-khoan',['as'=>'post_account','uses'=>'Controller@post_account']);
Route::post('/tai-khoan/change-password',['as'=>'change_password','uses'=>'Controller@post_change_password']);

// dang nhap
Route::get('auth/login',['as'=>'getlogin','uses'=>'Auth\LoginController@get_login']);
Route::post('auth/login',['as'=>'postlogin','uses'=>'Auth\LoginController@post_login']);
Route::get('auth/register',['as'=>'getregister','uses'=>'Auth\RegisterController@get_register']);
Route::post('auth/register',['as'=>'postregister','uses'=>'Auth\RegisterController@post_register']);
Route::get('auth/logout',['as'=>'getlogout','uses'=>'Auth\LoginController@get_logout']);


Route::get('app/local/huyen/{tinh_id}','Controller@get_huyen');
