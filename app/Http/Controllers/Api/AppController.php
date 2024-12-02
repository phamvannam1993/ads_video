<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_video;
use App\Model\M_course;
use App\Model\M_question;
use App\Model\M_answer;
use App\Model\M_user_course;

class AppController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function get_app_list(Request $request){
        $course = M_course::where('cat_id',20)->get();
        return response()->json($course);
    }
    public function get_video_list(Request $request){
        $video_list =  M_video::orderby('orderby', 'asc');
        $course = M_course::find($request -> course_id);
        if($request -> course_id){
            $video_list = $video_list->where('course_id', $request -> course_id);
        }
        $video_list = $video_list->get();

        $post = [];
        foreach($video_list as $key => $video){

            // cau hoi
            $question_data = [];
            $question_list = M_question::where('video_id', $video->id)->orderby('time_display','asc')->get()->groupBy('time_display');
            $i= -1;
            foreach($question_list as $key_time => $question_time){
                $i++;
                $question_data[$i]['timeStop'] = $key_time;
                $question_list = [];
                foreach($question_time as $key_q => $question){


                    // cau tra loi
                    $answer_list_data = [];
                    $answer_with_id_data = [];
                    $right_answer = '';
                    $id_right_answer = '';
                    $answer_list = M_answer::where('question_id', $question->id)->get();
                    foreach($answer_list as $key_a => $answer){
                        $answer_list_data[$key_a] = $answer->name;
                        $answer_with_id_data[$key_a][$answer->id] = $answer->name;
                        if($answer -> right_answer == 'true'){
                            $right_answer = $answer->name;
                            $id_right_answer = $answer->id;
                        }
                    }



                    $question_list  [$key_q]['id'] = $question->id;
                    $question_list  [$key_q]['time_display'] = $question->time_display;
                    $question_list  [$key_q]['point_false'] = $question->point_false;
                    $question_list  [$key_q]['point_true'] = $question->point_true;
                    $question_list  [$key_q]['answer_des'] = $question->answer_des;
                    $question_list  [$key_q]['title'] = $question->title_for_app;
                    $question_list  [$key_q]['name'] = $question->name;
                    $question_list  [$key_q]['answer'] = $answer_list_data;
                    $question_list  [$key_q]['right_answer'] = $right_answer;
                    $question_list  [$key_q]['answer_with_id'] = $answer_with_id_data;
                    $question_list  [$key_q]['id_right_answer'] = $id_right_answer;
                    $question_list  [$key_q]['question_type'] =  $question->question_type;
                }

                $question_data[$i]['questionList'] = $question_list ;
             }

            $post[$key]['idVideo'] = $video->id;
            $post[$key]['namevideo'] = $video->title;
            $post[$key]['nameFileVideo'] = $video->name_video;
            $post[$key]['urlvideo'] = asset('media/'.$video->user_id.'/video/course/'.$video->name_video);
            $post[$key]['img'] = asset('media/'.$video->user_id.'/img/video/'.$video->img);
            $post[$key]['data'] = $question_data;
        }

        $data = [
            "NameApp" => $request -> course_id,
            "title" => $course -> title,
            "status" => "on",
            "post" => $post
        ];
        return response()->json($data);
    }



}
