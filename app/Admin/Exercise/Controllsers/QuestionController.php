<?php namespace App\Admin\Exercise\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_course;
use App\Model\M_exercise;
use App\Model\M_exercise_page;
use App\Model\M_exercise_answer;
use App\Model\M_exercise_question;
use Auth;
use DB;

class QuestionController extends Controller {

    public function index(Request $request) {
         $this->authorize('exercise_edit');
        $page_id = $request->page_id;
        $course_id = $request->course_id;
        $question_id = $request->question_id;
        $answer_id = $request->answer_id;
        $exercise_id = $request->exercise_id;
        $exercise = M_exercise::find($exercise_id);
        $course = M_course::find($course_id);
        $course_list = M_course::get();
        if(Auth::user()->user_type_id == 4){
            $course_list = M_course::where('user_id',Auth::user()->id)->get();
        }

        $page = M_exercise_page::find($page_id);
        $page_list = M_exercise_page::orderby('created_at', 'desc')->where('course_id',$course_id)->where('exercise_id',$exercise_id);
        if(Auth::user()->user_type_id == 4){
            $page_list =  $page_list->where('user_id',Auth::user()->id);
        }
        $page_list =  $page_list->get();


        $question_list = M_exercise_question::where('status','on')->where('page_id',$page_id);
        if(Auth::user()->user_type_id == 4){
            $question_list = $question_list->where('user_id',Auth::user()->id);
        }
        $question_list = $question_list->get();

        $question = M_exercise_question::find($question_id);
        $answer_list =M_exercise_answer::where('status','on')->where('question_id',$question_id)->get();
        $type = $request->type;

        return view('Exercise::page/question', ['type' => $type, 'question_list'=>$question_list,'question'=>$question, 'exercise_id' => $exercise_id, 'exercise' => $exercise, 'answer_list'=>$answer_list,  'course' =>$course,'course_id' =>$course_id, 'page_id' =>$page_id,  'page' =>$page, 'page_list'=> $page_list, 'course_list'=> $course_list, 'title'=>'Danh sách câu hỏi']);
    }

    public function post_question_new(Request $request) {
         $this->authorize('exercise_edit');
        $this ->validate($request,
            [ 'question'=> 'required',
            ],
            [ 'question.required'=> 'Bạn chưa nhập câu hỏi',
        ]);


        $question = new  M_exercise_question;
        $question -> name =  $request -> question;
        $question -> type =  $request -> question_type;
        $type = null;
        if($request -> question_type == 'choice'){
            $type = 'Trắc nghiệm';
        }
        if($request -> question_type == 'essay'){
            $type = 'Tự luận';
        }
        if($request -> question_type == 'img'){
            $type = 'Hình ảnh';
        }
        if($request -> question_type == 'video'){
            $type = 'Video';
        }
        if($request -> question_type == 'file'){
            $type = 'Tài liệu';
        }

        $question -> type =  $type;
        $question -> des =  $request -> answer_des;
        $question -> point_true =  $request -> point_true;
        $question -> exercise_id =  $request -> exercise_id;
        $question -> question_type =  $request -> question_type;
        $question -> question_des =  $request -> question_des;
        $question -> status =  'on';
        $question -> orderby =  0;
        $question -> course_id =  $request -> course_id;
        $question -> page_id =  $request -> page_id;
        $question -> user_id = Auth::user()->id;
        $question -> save();


        return response()->json(array('question_id'=> $question->id));

    }

    public function get_question_view(Request $request) {
         $this->authorize('exercise_edit');
        $question = M_exercise_question::find($request->question_id);

        return response()->json(array('question'=> $question));
    }

    public function post_question_edit(Request $request, $question_id) {
        $this->authorize('exercise_edit');

        $this ->validate($request,
            [ 'question'=> 'required',
            ],
            [ 'question.required'=> 'Bạn chưa nhập câu hỏi',
        ]);

        $question = M_exercise_question::find($question_id);
        $question -> name =  $request -> question;
        $question -> des =  $request -> answer_des;
        $question -> point_true =  $request -> point_true;
        $question -> question_type =  $request -> question_type;
        $question -> question_des =  $request -> question_des;
        $type = null;
        if($request -> question_type == 'choice'){
            $type = 'Trắc nghiệm';
        }
        if($request -> question_type == 'essay'){
            $type = 'Tự luận';
        }
        if($request -> question_type == 'button'){
            $type = 'Nút bấm';
        }
        if($request -> question_type == 'img'){
            $type = 'Hình ảnh';
        }
        if($request -> question_type == 'video'){
            $type = 'Video';
        }
        if($request -> question_type == 'file'){
            $type = 'Tài liệu';
        }
        $question -> type =  $type;

        $question -> save();
        return response()->json(array('question_id'=> $question->id));

    }

    public function get_question_del($id){
        $this->authorize('exercise_edit');

        M_exercise_answer::where('question_id',$id)->delete();
        M_exercise_question::where('id',$id)->delete();

        return true;
    }
}
