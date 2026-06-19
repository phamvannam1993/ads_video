<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_user_point_practice_editor; // luyen tap practice
use App\Model\M_user_point_total_practice_editor; // tong diem luyen tap theo practice
use App\Model\M_user_point_editor; //deepview
use App\Model\M_user_point_total; //tong diem ca deepview va practice



class PostPointController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     *
     */

    public function plus_total($point_data, $type){
        $user_id = $point_data->user_id;
        $app_id = $point_data->app_id;
        $book_id = $point_data->book_id;
        $week_id = $point_data->week_id;
        $practice_id = $point_data->practice_id;
        $time = $point_data->time;
        $name = $point_data->name;
        $image = $point_data->image;

        $user_point_total = M_user_point_total::where('user_id', $user_id)->where('app_id', $app_id)->where('book_id',$book_id)->where('week_id',$week_id)->where('practice_id',$practice_id)->first();
        $point_total = 0;
        $point_current = $point_data->point;
        $point_practice = 0;
        $point_deepview = 0;

        if($type == 'practice'){
            $point_deepview_data = M_user_point_editor::where('user_id', $user_id)->where('app_id', $app_id)->where('book_id',$book_id)->where('week_id',$week_id)->where('practice_id',$practice_id)->first();;
            if($point_deepview_data){
                $point_deepview = $point_deepview_data->point;
            }else{
                $point_deepview = 0;
            }
            $point_practice = $point_current;
            $point_total = $point_current + $point_deepview;

            // cong time
            $time_practice =  $time;
            $time_deepview =  $point_deepview_data->time;
            $total_time = $time_practice+$time_deepview;
        }
        if($type == 'deepview'){
            $point_practice_data = M_user_point_total_practice_editor::where('user_id', $user_id)->where('app_id', $app_id)->where('book_id',$book_id)->where('week_id',$week_id)->where('practice_id',$practice_id)->first();;
            if($point_practice_data){
               $point_practice = $point_practice_data->point;
            }else{
                $point_practice = 0;
            }
            $point_deepview = $point_current;
            $point_total = $point_current + $point_practice;

            // cong time
            $time_deepview =  $time;
            $time_practice =  $point_practice_data->time;
            $total_time = $time_practice+$time_deepview;
        }


        if($user_point_total){
            $old_point = $user_point_total->point;
            $new_point = $point_total - $old_point;
            if($new_point >= 0){
                $user_point_total -> point = $point_total;
            }

        }else{
            $user_point_total = new M_user_point_total;
            $user_point_total -> user_id = $user_id;
            $user_point_total -> app_id = $app_id;
            $user_point_total -> book_id = $book_id;
            $user_point_total -> week_id = $week_id;
            $user_point_total -> practice_id = $practice_id;


            $user_point_total -> point = $point_total;

        }
        $user_point_total -> name = $name;
        $user_point_total -> image = $image;
        $user_point_total -> time = $total_time;
        $user_point_total -> time_practice = $time_practice;
        $user_point_total -> time_deepview = $time_deepview;
        $user_point_total -> point_deepview = $point_deepview;
        $user_point_total -> point_practice = $point_practice;
        $user_point_total -> save();
        return true;
    }

// posst diem practice editor
    public function post_total_practice_point_editor(Request $request){
        $user_id = $request -> user_id;
        $app_id = $request -> app_id;
        $book_id = $request -> book_id;
        $week_id = $request -> week_id;
        $practice_id = $request -> practice_id;
        $time = $request -> time;
        $image =  $request ->image;
        $name =  $request ->name;
        $point =  $request ->start_count;

        $user_point_practice_editor = M_user_point_total_practice_editor::where('user_id', $user_id)->where('app_id', $app_id)->where('book_id',$book_id)->where('week_id',$week_id)->where('practice_id',$practice_id)->first();
        if($user_point_practice_editor){
            $old_point = $user_point_practice_editor->point;
            $new_point = $point - $old_point;
            if($new_point >= 0){
                $user_point_practice_editor -> point = $point;
            }

        }else{
            $user_point_practice_editor = new M_user_point_total_practice_editor;
            $user_point_practice_editor -> user_id = $user_id;
            $user_point_practice_editor -> app_id = $app_id;
            $user_point_practice_editor -> book_id = $book_id;
            $user_point_practice_editor -> week_id = $week_id;
            $user_point_practice_editor -> practice_id = $practice_id;

            $user_point_practice_editor -> point = $point;

        }
        $user_point_practice_editor -> name = $name;
        $user_point_practice_editor -> image = $image;
        $user_point_practice_editor -> time = $time;
        $user_point_practice_editor -> save();
        $this -> plus_total($user_point_practice_editor, 'practice');
        // cong vao tong diem



        return response()->json(true);
    }


    public function post_all_practice_point_editor(Request $request){
        $user_id = $request -> user_id;
        $app_id = $request -> app_id;
        $book_id = $request -> book_id;
        $week_id = $request -> week_id;
        $practice_id = $request -> practice_id;
        $point_data = $request -> point_data;
        $image =  $request ->image;
        $name =  $request ->name;

        if(!$point_data || $point_data  == ''){
            return 'point_data null';
        }

        foreach($point_data as $point_val){
            $question_id = $point_val['question_id'];
            $answer = $point_val['answer'];
            $point = $point_val['star_count'];

            $pcnl = $point_val['pcnl'];

            if(isset($point_val['tem_playable_id'])){
                $tem_playable_id = $point_val['tem_playable_id'];
            }else{
                $tem_playable_id = '';
            }
            if(isset($point_val['answer_times'])){
                $answer_times = $point_val['answer_times'];
            }else{
                $answer_times = '';
            }

            if(isset($point_val['playable'])){
                $playable = $point_val['playable'];
            }else{
                $playable = '';
            }

            if(isset($point_val['screen_shot'])){
                $screen_shot = $point_val['screen_shot'];
            }else{
                $screen_shot = '';
            }

            if(isset($point_val['time'])){
                $time = $point_val['time'];
            }else{
                $time = '';
            }





            $user_point_practice_editor = M_user_point_practice_editor::where('user_id', $user_id)->where('app_id', $app_id)->where('book_id',$book_id)->where('week_id',$week_id)->where('practice_id',$practice_id)->where('question_id',$question_id)->first();
            if($user_point_practice_editor){
                $user_point_practice_editor -> new = 'off';
                $old_point = $user_point_practice_editor->point;
                $new_point = $point - $old_point;
                if($new_point > 0){
                    $user_point_practice_editor -> point = $point;
                }

            }else{

                $user_point_practice_editor = new M_user_point_practice_editor;
                $user_point_practice_editor -> user_id = $user_id;
                $user_point_practice_editor -> app_id = $app_id;
                $user_point_practice_editor -> book_id = $book_id;
                $user_point_practice_editor -> week_id = $week_id;
                $user_point_practice_editor -> practice_id = $practice_id;
                $user_point_practice_editor -> question_id = $question_id;
                $user_point_practice_editor -> new = 'on';
                $user_point_practice_editor -> point = $point;
            }

            $user_point_practice_editor -> tem_playable_id = $tem_playable_id;
            $user_point_practice_editor -> answer_times = $answer_times;
            $user_point_practice_editor -> playable = $playable;
            $user_point_practice_editor -> screen_shot = $screen_shot;
            $user_point_practice_editor -> time = $time;
             $user_point_practice_editor -> answer = $answer;
            $user_point_practice_editor -> pcnl = $pcnl;
            $user_point_practice_editor -> name = $name;
            $user_point_practice_editor -> image = $image;
            $user_point_practice_editor -> save();
        }

        return response()->json(true);
    }
    public function post_practice_point_editor(Request $request){
        $user_id = $request -> user_id;
        $app_id = $request -> app_id;
        $book_id = $request -> book_id;
        $week_id = $request -> week_id;
        $practice_id = $request -> practice_id;
        $question_id = $request -> question_id;
        $answer = $request -> answer;
        $point = $request -> point;

        if(isset($point_val['tem_playable_id'])){
            $tem_playable_id = $point_val['tem_playable_id'];
        }else{
            $tem_playable_id = '';
        }
        if(isset($point_val['answer_times'])){
            $answer_times = $point_val['answer_times'];
        }else{
            $answer_times = '';
        }

        if(isset($point_val['playable'])){
            $playable = $point_val['playable'];
        }else{
            $playable = '';
        }

        if(isset($point_val['screen_shot'])){
            $screen_shot = $point_val['screen_shot'];
        }else{
            $screen_shot = '';
        }

        if(isset($point_val['time'])){
            $time = $point_val['time'];
        }else{
            $time = '';
        }

        $user_point_practice_editor = M_user_point_practice_editor::where('user_id', $user_id)->where('app_id', $app_id)->where('book_id',$book_id)->where('week_id',$week_id)->where('practice_id',$practice_id)->where('question_id',$question_id)->first();

        if($user_point_practice_editor){
            $user_point_practice_editor -> new = 'off';
            $user_point_practice_editor -> answer = $request -> answer;
            $old_point = $user_point_practice_editor->point;
            $new_point = $point - $old_point;
            if($new_point > 0){
                $user_point_practice_editor -> point = $new_point;
            }

        }else{

            $user_point_practice_editor = new M_user_point_practice_editor;
            $user_point_practice_editor -> user_id = $request -> user_id;
            $user_point_practice_editor -> app_id = $request -> app_id;
            $user_point_practice_editor -> book_id = $request -> book_id;
            $user_point_practice_editor -> week_id = $request -> week_id;
            $user_point_practice_editor -> practice_id = $request -> practice_id;
            $user_point_practice_editor -> question_id = $request -> question_id;
            $user_point_practice_editor -> new = 'on';
            $user_point_practice_editor -> answer = $request -> answer;
            $user_point_practice_editor -> point = $request -> point;

        }



        $user_point_practice_editor -> tem_playable_id = $tem_playable_id;
        $user_point_practice_editor -> answer_times = $answer_times;
        $user_point_practice_editor -> playable = $playable;
        $user_point_practice_editor -> screen_shot = $screen_shot;
        $user_point_practice_editor -> time = $time;
        $user_point_practice_editor -> answer = $answer;
        $user_point_practice_editor -> name = $request -> name;
        $user_point_practice_editor -> image = $request -> image;
        $user_point_practice_editor -> save();

        return response()->json($user_point_practice_editor);
    }

    // posst diem deepview editor
    public function post_point_editor(Request $request){
        $user_id = $request -> user_id;
        $app_id = $request -> app_id;
        $book_id = $request -> book_id;
        $week_id = $request -> week_id;
        $practice_id = $request -> practice_id;
        $question_id = $request -> question_id;
        $answer_id = $request -> answer_id;
        $answer = $request -> answer;
        $right_answer = $request -> right_answer;
        $point = $request -> point;

        $user_point_editor = M_user_point_editor::where('user_id', $user_id)->where('app_id', $app_id)->where('book_id',$book_id)->where('week_id',$week_id)->where('practice_id',$practice_id)->where('question_id',$question_id)->first();

        if($user_point_editor){
            $user_point_editor -> new = 'off';
            $user_point_editor -> answer = $request -> answer;


            $old_point = $user_point_editor->point;
            $new_point = $point - $old_point;
            if($new_point > 0){
                $user_point_editor -> point = $point;
            }

        }else{

            $user_point_editor = new M_user_point_editor;
            $user_point_editor -> user_id = $request -> user_id;
            $user_point_editor -> app_id = $request -> app_id;
            $user_point_editor -> book_id = $request -> book_id;
            $user_point_editor -> week_id = $request -> week_id;
            $user_point_editor -> practice_id = $request -> practice_id;
            $user_point_editor -> question_id = $request -> question_id;
            $user_point_editor -> answer_id = $request -> answer_id;
            $user_point_editor -> new = 'on';
            $user_point_editor -> answer = $request -> answer;
            $user_point_editor -> point = $request -> point;


        }
        $user_point_editor -> right_answer = $request -> right_answer;
        $user_point_editor -> name = $request -> name;
        $user_point_editor -> name_video = $request -> name_video;
        $user_point_editor -> image = $request -> image;
        $user_point_editor -> time = $request -> time;
        $user_point_editor -> point_deepview = $request -> point_deepview;
        $user_point_editor -> point_knowledge = $request -> point_knowledge;
        $user_point_editor -> save();

        $this -> plus_total($user_point_editor, 'deepview');

        return response()->json($user_point_editor);
    }

}
