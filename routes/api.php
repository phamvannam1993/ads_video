<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::post('answer-the-button', 'Api\QuestionController@answer_the_button')->name('answer.the_button');
Route::post('save-time-view', 'Api\VideoController@save_time_view')->name('save_time_view');
Route::post('attendance', 'Api\AttendanceController@attendance')->name('attendance');

Route::get('form/like','Api\LikesController@get_like')->name('answer.post_like');
Route::get('form/user_like', 'Api\LikesController@get_user_like')->name('answer.user_like');

Route::get('form/dislike', 'Api\LikesController@get_dislike')->name('answer.dislike');
Route::get('form/user_dislike','Api\LikesController@get_user_dislike')->name('answer.user_dislike');

Route::get('form/get_star','Api\StarController@get_star')->name('get_star');
// tha time
Route::get('form/get_heart','Api\HeartController@get_heart')->name('get_heart');
Route::post('form/post_heart','Api\HeartController@post_heart')->name('post_heart');

//get time view video
Route::get('form/get_video_view','Api\VideoController@get_video_view')->name('get_video_view');

// exercise
// Route::post('exercise-answer-the-question', 'Api\ExerciseController@answer_the_question')->name('exercise.the_question');\


 
Route::post('answer-the-question', 'Api\QuestionController@answer_the_question')->name('answer.the_question');
Route::get('user-scores', 'Api\UserController@get_user_scores')->name('user_scores');
Route::get('user-profile', 'Api\UserController@get_user_profile')->name('user_profile');


 

Route::get('get_deepview', 'Api\DeepviewEditorController@get_deepview')->name('deepview');
Route::get('get_deepview_by_practice', 'Api\DeepviewEditorController@get_deepview_practice')->name('deepview_practice');

// qua tang
Route::get('get_gift', 'Api\GiftController@get_gift_list')->name('get_gift_list');
Route::get('get_user_gift', 'Api\GiftController@get_user_gift')->name('get_user_gift');
Route::post('post_user_gift', 'Api\GiftController@post_user_gift')->name('post_user_gift');

//diem so editor
//post theo cau hoi practice
Route::post('post_practice_point_editor', 'Api\PostPointController@post_practice_point_editor')->name('post_practice_point_editor');
//post theo cau hoi deepview
Route::post('post_point_editor', 'Api\PostPointController@post_point_editor')->name('post_point_editor');
//post theo paractice
Route::post('post_all_practice_point_editor', 'Api\PostPointController@post_all_practice_point_editor')->name('post_all_practice_point_editor');
//post tong diem theo practice
Route::post('post_total_practice_point_editor', 'Api\PostPointController@post_total_practice_point_editor')->name('post_total_practice_point_editor_');


Route::get('get_practice_point_editor', 'Api\GetPointController@get_practice_point_editor')->name('get_practice_point_editor');
Route::get('get_point_editor', 'Api\GetPointController@get_point_editor')->name('get_point_editor');

// bang xe hang
 
 