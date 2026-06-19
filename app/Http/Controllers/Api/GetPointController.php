<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_user_point_practice_editor;
use App\Model\M_user_point_editor;



class GetPointController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

 
    public function get_practice_point_editor(Request $request){
        $app_id = $request -> app_id;
        if(!$app_id){
            return 'app_id null';
        }
        $user_id = $request -> user_id;
       
        $book_id = $request -> book_id;
        $week_id = $request -> week_id;
        $practice_id = $request -> practice_id;
        $order = $request -> order; // asc desc 
        if(!$order){
            $order = 'desc';
        }

        $point = M_user_point_practice_editor::orderby('point', $order);
        if($user_id){
            $point = $point->where('user_id',$user_id);
        }
        if($app_id){
            $point = $point->where('app_id',$app_id);
        }
        if($book_id){
            $point = $point->where('book_id',$book_id);
        }
        if($week_id){
            $point = $point->where('week_id',$week_id);
        }
        if($practice_id){
            $point = $point->where('practice_id',$practice_id);
        }
        
        $point = $point->get();

        
        $question_data = array();
        foreach($point as $key => $val){
             $question_data[$key]['user_id'] = $val->user_id;
             $question_data[$key]['question_id'] = $val->question_id;
             $question_data[$key]['name'] = $val->name;
             $question_data[$key]['image'] = $val->image;
             $question_data[$key]['point'] = $val->point;
             $question_data[$key]['created_at'] = $val->created_at;
             $question_data[$key]['updated_at'] = $val->updated_at;
        }

        $data = array(
            'app_id' => $app_id,
            'book_id' => $book_id,
            'week_id' => $week_id,
            'practice_id' => $practice_id,
            'question_data' => $question_data
        );

        return response()->json($data);
    }
    public function get_point_editor(Request $request){

        $app_id = $request -> app_id;
        if(!$app_id){
            return 'app_id null';
        }
        $user_id = $request -> user_id;
       
        $book_id = $request -> book_id;
        $week_id = $request -> week_id;
        $practice_id = $request -> practice_id;
        $order = $request -> order; // asc desc 
        $colum = $request -> colum;
        if(!$order){
            $order = 'desc';
        }
        if(!$colum){
            $colum = 'point_deepview';
        }

        $point = M_user_point_editor::orderby($colum, $order);
        if($user_id){
            $point = $point->where('user_id',$user_id);
        }
        if($app_id){
            $point = $point->where('app_id',$app_id);
        }
        if($book_id){
            $point = $point->where('book_id',$book_id);
        }
        if($week_id){
            $point = $point->where('week_id',$week_id);
        }
        if($practice_id){
            $point = $point->where('practice_id',$practice_id);
        }
        
        $point = $point->get();

      


        $question_data = array();
        foreach($point as $key => $val){
            $question_data[$key]['user_id'] = $val->user_id;
            $question_data[$key]['question_id'] = $val->question_id;
            $question_data[$key]['answer_id'] = $val->answer_id;
            $question_data[$key]['answer'] = $val->answer;
            $question_data[$key]['right_answer'] = $val->right_answer;
            $question_data[$key]['name'] = $val->name;
            $question_data[$key]['image'] = $val->image;
            $question_data[$key]['point_deepview'] = $val->point_deepview;
            $question_data[$key]['point_knowledge'] = $val->point_knowledge;
            $question_data[$key]['created_at'] = $val->created_at;
            $question_data[$key]['update_at'] = $val->update_at;
        }

 
        $data = array(
            'app_id' => $app_id,
            'book_id' => $book_id,
            'week_id' => $week_id,
            'practice_id' => $practice_id,
            'question_data' => $question_data
        );

        return response()->json($data);
    }
   
}
