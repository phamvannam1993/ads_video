<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_question;
use App\Model\M_answer;
use App\Model\M_user_point;
use App\Model\User;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function answer_the_button(Request $request) {
        $user_id = $request->user_id;
        $video_id = $request->video_id;
        $question_id = $request->question_id;
        $answer = $request->answer;
        $app_id = $request->app_id;
        $user = User::find($user_id);

        if($request -> app == 'on'){
            $user =  User::where('user_id_app', $user_id) ->first();
            if(!$user){
                $user = new User;
                $user -> user_id_app = $user_id;
                $user -> password = bcrypt('cst123@123');
                $user -> user_type_id = 6;
                $user -> status = 'on';
                $user -> save();
            }

        }

        $question = M_question::find($question_id);
        $result_b = 'false';
        $mess = '';
        $mess_title = '';
        $answer_id = 0;
        $answer_value = '';
        $result =  array(
            "result_b" => $result_b,
            "mess_title" => '',
            "mess" => $mess,
            "answer_des" => '',
            "answer_id" => '',
            "answer_value" => '',
            "answer_of_user" => $answer,
            "point_deepview" => $user->point_deepview
        );
        if( $question){


            // luu cau tra loi
             $check_user = M_user_point::where('user_id',$user_id)->where('video_id',$video_id)->where('question_id', $question_id)->where('right_anwser','true')->first();
            // kiem tra xem user  da tra loi cau hoi ha chua 
            if($check_user){
                M_user_point::where('user_id',$user_id)->where('video_id',$video_id)->where('question_id', $question_id)->select('new')->update(['new'=>'false']);
            }
            $right_answer = $question->time_display;

            if($answer > $right_answer and $answer < $right_answer+5){
                $result_b = 'true';
            }else{
                $result_b = 'false';
            }

            $point_db = new M_user_point;
            $point_db  -> user_id = $user_id;
            $point_db  -> video_id = $video_id;
            $point_db  -> question_id = $question_id;
            $point_db  -> user_id = $user_id;
            $point_db  -> answer_id = $answer_id;
            $point_db  -> app_id = $app_id;
            $point_db  -> answer =  $request->answer;
            $point_db  -> right_anwser = $result_b;

            $point_question = 0;

            $point_deepview = $user->point_deepview;

            //neu user chua tra loi 
            if(!$check_user){
                if($result_b == 'true'){
                    $point_question  = $question -> point_true;
                    // cong diem
                    $new_point_deepview = $point_deepview + $point_question;
                    $user -> point_deepview =  $new_point_deepview;
                }else{
                    $point_question  = $question -> point_false;
                    $new_point_deepview = $point_deepview- $point_question;
                    if($new_point_deepview < 0){
                        $new_point_deepview = 0;
                    }
                    $user -> point_deepview = $new_point_deepview;
                }
            }else{
                // neu user tra loi roi bi sai
                if($check_user -> right_anwser == 'false'){
                    if($result_b == 'true'){
                        $point_question  = $question -> point_true;
                        // cong diem
                        $new_point_deepview = $point_deepview + $point_question;
                        $user -> point_deepview =  $new_point_deepview;
                    }
                }
            }

            if(!$check_user or $check_user->right_anwser == 'false'){
                $user-> save();
                $point_db -> point_deepview = $point_question;
                $point_db ->save();
            }

            if($result_b == 'true'){
                $mess_title = '<span class="text-success">Bạn đã chọn từ khóa đúng</span>';
                $mess = '<span class="text-success">Chúc mừng bạn được cộng '.$point_question.' điểm. <br /> Hãy tiếp tục tập trung để chọn đúng từ khóa</span>';
            }else{
                $mess_title = '<span class="text-danger">Bạn đã chọn từ khóa sai</span>';
                $mess = '<span class="text-danger">Bạn bị trừ '.$point_question.' điểm. <br /> Hãy tập trung để chọn đúng từ khóa và nhận được điểm thưởng</span>';
            }

            $result['result_b'] = $result_b;
            $result['mess_title'] =  $mess_title;
            $result['mess'] =  $mess;
            $result['answer_des'] =  $question->answer_des;
            $result['answer_id'] =  $answer_id;
            $result['answer_value'] =  $answer_value;
            $result['point_deepview'] = $user->point_deepview;

        }
        return response()->json($result);
    }
    public function answer_the_question(Request $request) {
        $user_id = $request->user_id;
        $video_id = $request->video_id;
        $question_id = $request->question_id;
        $answer = $request->answer;
        $app_id = $request->app_id;
        $user = User::find($user_id);


        if($request -> app == 'on'){
            $user =  User::where('user_id_app', $user_id) ->first();
            if(!$user){
                $user = new User;
                $user -> user_id_app = $user_id;
                $user -> password = bcrypt('cst123@123');
                $user -> user_type_id = 6;
                $user -> status = 'on';
                $user -> save();
            }

        }

        $question = M_question::find($question_id);
        if(!$question){
            return 'question_id: khong tim thay cau hoi ';
        }
        $result_b = 'false';
        $mess = '';
        $answer_id = 0;
        $answer_value = '';
        $result =  array(
            "result_b" => $result_b,
            "mess" => $mess,
            "answer_des" => '',
            "answer_id" => '',
            "answer_value" => '',
            "answer_of_user" => $answer,
            "point_knowledge" => $user->point_knowledge
        );
        if( $question){
            // trac nghiem
            if($question->question_type == 'choice'){
                $answer_result = M_answer::find($answer);

                if($answer_result){
                    $result_b  = $answer_result -> right_answer;
                    $answer_id = $answer;
                    $answer_name = $answer_result->name;
                }

            }
            // tu luan
            else if($question->question_type == 'essay'){
                $answer_result = M_answer::where('name',$answer)->where('question_id',$question_id)->where('right_answer','true')->first();

                if($answer_result){
                    $answer_id = $answer_result->id;
                    $answer_name = $answer_result->name;
                    $result_b  = $answer_result -> right_answer;
                }
            }

            // luu cau tra loi
            $check_user = M_user_point::where('user_id',$user_id)->where('video_id',$video_id)->where('question_id', $question_id)->where('right_anwser','true')->first();
            if($check_user){
                M_user_point::where('user_id',$user_id)->where('video_id',$video_id)->where('question_id', $question_id)->select('new')->update(['new'=>'false']);
            }
             

                $point_db = new M_user_point;
                $point_db  -> user_id = $user_id;
                $point_db  -> video_id = $video_id;
                $point_db  -> question_id = $question_id;
                $point_db  -> user_id = $user_id;
                $point_db  -> answer_id = $answer_id;
                $point_db  -> answer =  $request->answer;
                $point_db  -> right_anwser = $result_b;
                $point_db  -> app_id = $app_id;
                $point_question = 0;

                $point_knowledge = $user->point_knowledge;

                if($result_b == 'true'){
                    $point_question  = $question -> point_true;
                    // cong diem
                    $new_point_knowledge = $point_knowledge + $point_question;
                    $user -> point_knowledge =  $new_point_knowledge;
                }else{
                    $point_question  = $question -> point_false;
                    $new_point_knowledge = $point_knowledge - $point_question;
                    if($new_point_knowledge < 0){
                        $new_point_knowledge = 0;
                    }
                    $user -> point_knowledge =$new_point_knowledge;
                }

                // kiem tra kieu kien de luu  

            if(!$check_user or $check_user->right_anwser == 'false'){
                $user-> save();

                $point_db -> point_knowledge = $point_question;
                $point_db ->save();
            }

            if($result_b == 'true'){
                $mess = 'Chúc mừng bạn đã trả lời đúng! <br /> Bạn được cộng '.$point_question.' điểm <br /> Hãy tiếp tục phát huy nhé!';
            }else{
                $mess = 'Bạn đã trả lời sai - Bạn bị trừ '.$point_question.' điểm tập trung <br /> Hãy làm lại để nhận điểm thưởng <br /> và học tiếp nhé !';
            }

            $result['result_b'] = $result_b;
            $result['mess'] =  $mess;
            $result['answer_des'] =  $question->answer_des;
            $result['answer_id'] =  $answer_id;
            $result['answer_value'] =  $answer_value;
            $result['point_knowledge'] = $user->point_knowledge;

        }
        return response()->json($result);
    }


}
