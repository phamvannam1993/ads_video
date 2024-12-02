<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_book;
use App\Model\M_week;
use App\Model\M_practice;
use App\Model\M_question_editor;
use App\Model\M_template;
use App\Model\M_app;


class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function get_book_all(Request $request){
        $book = M_book::where('name', $request->name)->first();
        if(! $book){
            return 'Sách không tồn tại';
        }
        $book_id_string = $book->bo_sach.'.'.$book->lop.'.'.$book->name.'.'.$book->quyen;
        $week = M_week::where('book_id', $book->id)->orderBy('id','asc')->get();

        $week_data = [];
        foreach($week as $key => $week_val){
            // luyen tap
            $practice = M_practice::where('week_id', $week_val->id)->orderBy('numberPractice','asc')->get();

            $practice_data = [];
            foreach($practice as $key_p => $practice_val){
                // cau hoir
                $question = M_question_editor::where('practice_id', $practice_val->id)->orderby('id','asc')->get();
                $question_data = [];
                foreach($question as $key_q => $question_val){
                    $template = M_template::where('code',  $question_val->playable)->orderBy('id','asc')->first();
                    $template_type = $template->type;

                    // neu la so luong tuy chinh

                    if($template->answer_count == 0){
                        $answer_count = $question_val->count_answer;
                    }else{
                        $answer_count = $template->answer_count;
                    }

                    // cau tra loi
                    $answer_data = [];
                    if( $template_type == 'connect' || $template_type == 'select' || $template_type == 'sort' || $template_type == 'image'){
                        for($i=0; $i < $answer_count; $i++){
                            $k = $i+1;
                            $feild_answer_type = 'answer_'.$k.'_type';
                            $feild_answer_val = 'answer_'.$k.'_val';

                            // neu cau tra loi la anh
                            if( $question_val -> {$feild_answer_type} == 'image'){
                                if($question_val -> {$feild_answer_val}){
                                    $url_img_feild_answer_val = asset('editor/img/question/'.$question_val -> {$feild_answer_val});
                                }else{
                                    $url_img_feild_answer_val = '';
                                }
                                $question_val_answer =  $url_img_feild_answer_val;
                            }else{
                                $question_val_answer = $question_val -> {$feild_answer_val};
                            }

                            $answer_data[$i] = array(
                                "type"=>  $question_val -> {$feild_answer_type},
                                "A"=> $question_val_answer,
                            );
                        }
                    }

                    $question_data_2 = [];
                    $answer_2_data = [];
                    if($template->answer_count == 0){
                        // dang lua chon so luong chi dinh
                        $answer_connect_count = $question_val->count_answer_input;
                    }else{
                        $answer_connect_count = $template->answer_connect_count;
                    }
                    $answer_connect_data = [];
                    // noi cau
                    if($template_type == 'connect'){
                        for($i=0; $i < $answer_connect_count; $i++){
                            $k = $i+1;
                            $feild_answer_connect_type = 'answer_connect_'.$k.'_type';
                            $feild_answer_connect_val = 'answer_connect_'.$k.'_val';

                            if( $question_val -> {$feild_answer_connect_type} == 'image'){
                                // kiem tra xem co anh hay khong
                                if($question_val -> {$feild_answer_connect_val}){

                                    $url_img_feild_answer_connect_val = asset('editor/img/question/'.$question_val -> {$feild_answer_connect_val});
                                }else{
                                    $url_img_feild_answer_connect_val = '';
                                }
                                $question_val_answer_connect =  $url_img_feild_answer_connect_val;
                            }else{
                                $question_val_answer_connect = $question_val -> {$feild_answer_connect_val};
                            }


                            $answer_connect_data[$i] = array(
                                "type"=>  $question_val -> {$feild_answer_connect_type},
                                "A"=> $question_val_answer_connect,
                            );
                        }
                    }

                    if($question_val -> question_type == 'image'){
                        if($question_val -> question_val){
                            $url_question_val = asset('editor/img/question/'.$question_val -> question_val);
                        }else{
                            $url_question_val = '';
                        }
                        $question_val_question = $url_question_val;
                    }else{
                        $question_val_question = $question_val -> question_val;
                    }

                    // url background
                    if($question_val->background){
                        $url_img_question_background = asset('editor/img/question/'.$question_val->background);
                    }else{
                        $url_img_question_background = '';
                    }
                    //urldoc
                    if($question_val->reading_val){
                        $url_img_reading_val = asset('editor/img/question/'.$question_val->reading_val);
                    }else{
                        $url_img_reading_val = '';
                    }
                    //audioTitle
                    if($question_val->audio_val){
                        $url_audio_val = asset('editor/audio/question/'.$question_val->audio_val);
                    }else{
                        $url_audio_val = '';
                    }
                    //audioQustion
                    if($question_val->audio_ques_val){
                        $url_audio_ques_val = asset('editor/audio/question/'.$question_val->audio_ques_val);
                    }else{
                        $url_audio_ques_val = '';
                    }

                    //url video
                    if($question_val->video_val){
                        $url_video_s =  asset('editor/video/question/'.$question_val->video_val);
                    }else{
                        $url_video_s = '';
                    }

                    $obj_data = [];

                    if($question_val -> obj){
                        $obj_data = explode(' | ', $question_val -> obj);
                    }

                    if($question_val->right_answer_custome){
                        $right_answer = $question_val->right_answer_custome;
                    }else{
                       $right_answer = $question_val->right_answer;
                    }
                    $question_data[$key_q] = array(
                        "tem_playable_id"=> $book_id_string.'.'.$week_val->week_id.'.'.$practice_val->practice_id.'.'. $question_val->tem_playable_id,
                        "playable"=> $question_val->playable,
                        "question_id"=> $question_val->id,
                        "status"=> $question_val ->status,
                        "questiondata" => array(
                            "background" => $url_img_question_background,
                            "question" => array(
                                "type"=> $question_val -> question_type,
                                "Q"=> $question_val_question,
                            ),
                            "answers" => $answer_data,
                            "answers_array" => json_decode($question_val->answer_array),
                            "answers_2" => $answer_2_data,
                            "answer_2_array" => json_decode($question_val->answer_2_array),
                            "answer_3_array" => json_decode($question_val->answer_3_array),
                            "question_2" =>  $question_data_2,
                            "question_array" => json_decode( $question_val-> question_array),
                            "answers_connect" => $answer_connect_data,
                            "urldoc" =>  $url_img_reading_val,
                            "clicks"=>false,
                            "title"=> $question_val -> title,
                            "obj"=> json_decode($question_val -> obj),
                            "reading"=> '',
                            "number_image_cut"=> $question_val ->number_image_cut,
                            "audioTitle"=> $url_audio_val,
                            "audioQuestion"=> $url_audio_ques_val,
                            "video"=> $url_video_s,
                            "right_answer"=> json_decode($right_answer),
                            "right_answer_array"=> json_decode($question_val->right_answer_array),
                        ),


                    );
                }

                //cover_image
                if($practice_val->img){
                    $url_cover_image =  asset('editor/img/practice/'.$practice_val->img);
                }else{
                    $url_cover_image = '';
                }
                //lesson_video
                if($practice_val->lesson_video){
                    $url_lesson_video =  asset('editor/video/practice/'.$practice_val->lesson_video);
                }else{
                    $url_lesson_video = '';
                }
                //lesson_noi
                if($practice_val->lesson_noi){
                    $url_lesson_noi =  asset('editor/video/practice/'.$practice_val->lesson_noi);
                }else{
                    $url_lesson_noi = '';
                }
                //lesson_doc
                if($practice_val->lesson_doc){
                    $url_lesson_doc =  asset('editor/img/practice/'.$practice_val->lesson_doc);
                }else{
                    $url_lesson_doc = '';
                }
                //lesson_doc
                if($practice_val->lesson_doc2){
                    $url_lesson_doc2 =  asset('editor/img/practice/'.$practice_val->lesson_doc2);
                }else{
                    $url_lesson_doc2 = '';
                }

                if($practice_val-> taptrung != 'true'){
                    $taptrung = false;
                }else{
                    $taptrung = true;
                }
                $practice_data[$key_p] = array(
                    "practice_id"=> $book_id_string.'.'.$week_val->week_id.'.'.$practice_val->practice_id,
                    "cover_image"=>  $url_cover_image,
                    "name"=>  $practice_val->name,
                    "status"=> $practice_val ->status,
                    "lessons" =>  array(
                      "lesson_video"=>  $url_lesson_video,
                      "lesson_noi"=>  $url_lesson_noi,
                      "lesson_doc"=> $url_lesson_doc,
                      "lesson_doc2"=> $url_lesson_doc2,
                      "lesson_vr"=> "",
                      "taptrung"=> $taptrung,
                    ),
                    "tem_playables" => $question_data,

                );
            }

             //cover_image
            if($week_val->img){
                $url_week_img =  asset('editor/img/week/'.$week_val->img);
            }else{
                $url_week_img = '';
            }
            $week_data[$key] = array(
                "week_id"=> $book_id_string.'.'.$week_val->week_id,
                "name"=> $week_val->name,
                "cover_image"=> $url_week_img,
                "valid_day_from"=> "1",
                "numberWeek"=> $week_val->numberWeek,
                "status"=> $week_val ->status,
                "practices"=> $practice_data,

            );
        }
        //cover_image
        if($book->img){
            $url_book_img =  asset("editor/img/book/".$book->img);
        }else{
            $url_book_img = '';
        }
        $data = array(
            "book_id" => $book_id_string,
            "name" => $book->title,
            "cover_image" => $url_book_img,
            "created_date" => $book -> created_at,
            "idAppvideo" => $book -> app_id,
            "status"=> $book ->status,
            "weeks"=> $week_data
        );

        return response()->json([
            "result" => "success",
             "data" => $data
        ]);

    }
    public function get_book(Request $request){
        if($request->id){
            $book = M_book::find($request->id);
        }else{
            $book = M_book::orderby('id','desc');
            if($request->app_id){
                $book = $book -> where('app_id',$request->app_id);
            }


            $book = $book -> get();

            $book_data = [];
            foreach($book as $key => $val){
                $app = M_app::find($val->app_id);

                $book_id_string = $val->bo_sach.'.'.$val->lop.'.'.$val->name.'.'.$val->quyen;
                $book_data[$key] = array(
                    "id"=>  $val->id,
                    "title"=>  $val->title,
                    "app_id"=> $val->app_id,
                    "app_name"=> $app -> name,
                    "name"=>  $val->name,
                    "book_id" => $book_id_string,
                    "bo_sach"=>  $val->bo_sach,
                    "status"=> $val->status,
                    "quyen"=> $val->quyen,
                    "lop"=> $val->lop,
                    "cover_image" => asset("editor/img/book/".$val->img),
                    "created_date" => $val -> created_at,
                );
            }

         }


        return response()->json([
            "result" => "success",
             "data" => $book_data
        ]);

    }


}
