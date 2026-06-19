<?php namespace App\Admin\Exercise\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_course;
use App\Model\M_exercise;
use App\Model\M_exercise_page;
use App\Model\M_exercise_answer;
use App\Model\M_exercise_question;
use Auth;

class AnswerController extends Controller {

    public function post_question_choice(Request $request) {
        $this->authorize('course_view');
        $question_id = $request->question_id;
        M_exercise_answer::where('question_id', $question_id)->delete();


        if($request -> answer_choice){
             foreach($request -> answer_choice as $anw){
                $answer = new M_exercise_answer;
                $answer -> name = $anw['name'];
                $answer -> right_answer = $anw['right'];
                $answer -> type = $request -> question_type;
                $answer -> question_id = $question_id;
                $answer -> user_id = Auth::user()->id;
                $answer -> orderby =  0;
                $answer -> status =  'on';
                $answer ->  page_id =  $request -> page_id;
                $answer ->  course_id =  $request -> course_id;
                $answer-> save();
            }
        }
        return response()->json(array('question'=> $request -> answer_choice));

    }
}
