<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_book;
use App\Model\M_week;
use App\Model\M_practice;
use App\Model\M_question;
use App\Model\M_answer;
use App\Model\M_user_course;

class DeepviewEditorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function get_deepview(Request $request){
        $book_name = $request->book_name;  
        $book =  M_book::where('name',$book_name)->first();
        if(!$book){
            return 'Tên sách không tồn tại';
        }
        $week_id = $request->week_id;  // tuan1
        $week = M_week::where('week_id',$week_id)->where('book_id',$book->id)->first();   
        if(!$week){
            return 'Tuần không tồn tại';
        }

            $practice_list =  M_practice::where('book_id',$book->id)->where('week_id',$week->id);
            if($request->practice_id){
                $practice_by_week = $practice_list->where('practice_id', $request->practice_id);
            }
            $practice_list = $practice_list->orderby('numberPractice', 'asc')->get();
           
 

                $post = [];
                foreach($practice_list as $key => $practice){

                    // cau hoi
                    $question_data = [];
                    $question_list = M_question::where('practice_id', $practice->id)->orderby('time_display','asc')->get()->groupBy('time_display');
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

                    $post[$key]['idVideo'] = $practice->id;
                    $post[$key]['namevideo'] = $practice->title;
                    $post[$key]['nameFileVideo'] = $practice->lesson_video;
                    $post[$key]['urlvideo'] = asset('editor/video/practice/'.$practice->lesson_video);
                    $post[$key]['lesson_doc'] = asset('editor/img/practice/'.$practice->lesson_doc);
                    $post[$key]['lesson_doc2'] = asset('editor/img/practice/'.$practice->lesson_doc2);
                    $post[$key]['data'] = $question_data;
                    $post[$key]['practice_id'] = $practice->id;
                }

                $data = [
                    "NameApp" => $request -> course_id,
                    "book_name" => $book_name,
                    "book_title" => $book->title,
                    "bo_sach" => $book->bo_sach,
                    "quyen" => $book->quyen,
                    "lop" => $book->lop,
                    "week_id" => $week_id,
                    "status" => "on",
                    "post" => $post
                ];
                return response()->json($data);
    }
    public function get_deepview_practice(Request $request){
        $book_name = $request->book_name;  
        $book =  M_book::where('name',$book_name)->first();
        if(!$book){
            return 'Tên sách không tồn tại';
        }
        $week_id = $request->week_id;  // tuan1
        $week = M_week::where('week_id',$week_id)->where('book_id',$book->id)->first();   
        if(!$week){
            return 'Tuần không tồn tại';
        }

            $practice =  M_practice::where('book_id',$book->id)->where('week_id',$week->id)->where('practice_id', $request->practice_id)->orderby('numberPractice', 'asc')->first();
           
 

                $post = [];
               

                    // cau hoi
                    $question_data = [];
                    $question_list = M_question::where('practice_id', $practice->id)->orderby('time_display','asc')->get()->groupBy('time_display');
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

                    $post['idVideo'] = $practice->id;
                    $post['namevideo'] = $practice->title;
                    $post['nameFileVideo'] = $practice->lesson_video;
                    $post['urlvideo'] = asset('editor/video/practice/'.$practice->lesson_video);
                    $post['lesson_doc'] = asset('editor/img/practice/'.$practice->lesson_doc);
                    $post['lesson_doc2'] = asset('editor/img/practice/'.$practice->lesson_doc2);
                    $post['data'] = $question_data;
                    $post['practice_id'] = $practice->id;
               

                $data = [
                    "NameApp" => $request -> course_id,
                    "book_name" => $book_name,
                    "book_title" => $book->title,
                    "bo_sach" => $book->bo_sach,
                    "quyen" => $book->quyen,
                    "lop" => $book->lop,
                    "week_id" => $week_id,
                    "status" => "on",
                    "post" => $post
                ];
                return response()->json($data);
    }



}
