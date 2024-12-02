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

//api cho app
Route::get('app-video-list', 'Api\AppController@get_video_list')->name('app.video_list');
Route::get('app-list', 'Api\AppController@get_app_list')->name('app.app_list');
Route::post('answer-the-question', 'Api\QuestionController@answer_the_question')->name('answer.the_question');
Route::get('user-scores', 'Api\UserController@get_user_scores')->name('user_scores');
Route::get('user-profile', 'Api\UserController@get_user_profile')->name('user_profile');

//api editor
Route::get('get_app_editor', 'Api\AppEditorController@get_app_editor')->name('get_app_editor');
Route::middleware('cors')->get('get_app_editor_by_book', 'Api\AppEditorController@get_app_editor_by_book')->name('get_app_editor_by_book');

//xac thuc
Route::middleware('cors','auth:api')->get('get_app_editor_by_book_auth', 'Api\AppEditorController@get_app_editor_by_book')->name('get_app_editor_by_book_auth');
Route::get('get_book', 'Api\BookController@get_book')->name('get_book');
Route::get('get_book_all', 'Api\BookController@get_book_all')->name('get_book_all');

// co xac thuc
Route::middleware('auth:api')->get('get_book_all_auth', 'Api\BookController@get_book_all')->name('get_book_all_auth');

// http://localhost/video/public/api/get_book_all?name=khosachnb

Route::get('get_week', 'Api\WeekController@get_week')->name('get_week');
Route::get('get_practice', 'Api\PracticeController@get_practice')->name('get_practice');
Route::get('get_question_editor', 'Api\QuestionEditorController@get_question_editor')->name('get_question_editor');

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
Route::get('rank_user_practice_app', 'Api\RankUserController@rank_user_practice_app')->name('rank_user_practice_app');
Route::get('rank_user_deepview_app', 'Api\RankUserController@rank_user_deepview_app')->name('rank_user_deepview_app');
Route::get('rank_user_app', 'Api\RankUserController@rank_user_app')->name('rank_user_app');
Route::get('rank_user_app_total_practice', 'Api\RankUserController@rank_user_app_total_practice')->name('rank_user_app_total_practice');
//bang xe hang ton tapp
Route::get('rank_user_total_app', 'Api\RankUserController@rank_user_total_app')->name('rank_user_total_app');

//image base64
Route::middleware('cors')->get('image_base64', 'Api\ImageController@image_base64')->name('image_base64');
Route::get('image_view', 'Api\ImageController@image_view')->name('image_view');