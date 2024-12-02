<?php namespace App\Admin\Question\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_question;
use App\Model\M_answer;
use Auth;
use DB;

class AnswerController extends Controller {


    public function post_question_button(Request $request) {
        $this->authorize('course_view');
        $question_id = $request->question_id;
        M_answer::where('question_id', $question_id)->delete();


        if($request -> answer_button){

                $answer = new M_answer;
                $answer -> name = $request -> answer_button;
                $answer -> right_answer = 'true';
                $answer -> type = 'button';
                $answer -> question_id = $question_id;
                $answer -> user_id = Auth::user()->id;
                $answer -> orderby =  0;
                $answer -> status =  'on';
                $answer -> practice_id = $request->practice_id;
                $answer -> week_id = $request->week_id;
                $answer -> book_id = $request->book_id;
                $answer-> save();

        }
        return response()->json(array('question'=> $request -> answer_choice));
    }
    public function post_question_choice(Request $request) {
        $this->authorize('course_view');
        $question_id = $request->question_id;
        M_answer::where('question_id', $question_id)->delete();


        if($request -> answer_choice){
            foreach($request -> answer_choice as $anw){
                $answer = new M_answer;
                $answer -> name = $anw['name'];
                $answer -> right_answer = $anw['right'];
                $answer -> type = $request -> question_type;
                $answer -> question_id = $question_id;
                $answer -> user_id = Auth::user()->id;
                $answer -> orderby =  0;
                $answer -> status =  'on';
                $answer ->  video_id =  $request -> video_id;
                $answer ->  course_id =  $request -> course_id;
                $answer-> save();
            }
        }
        return response()->json(array('question'=> $request -> answer_choice));

    }



}
