<?php namespace App\Admin\Question\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_question;
use App\Model\M_answer;
use Auth;
use DB;

class QuestionController extends Controller {

    public function index() {
        $this->authorize('course_view');
        $question_list = M_question::orderby('created_at', 'desc')->get();

        return view('Question::index', ['question_list'=> $question_list, 'title'=>'Câu hỏi']);
    }
    public function get_question_new(Request $request) {
        $this->authorize('course_view');
        $question_list = M_question::orderby('created_at', 'desc')->get();

        return view('Question::new', [ 'question_list'=> $question_list, 'title'=>'Thêm câu hỏi']);
    }
    public function get_question_view(Request $request) {
        $this->authorize('course_view');
        $question = M_question::find($request->question_id);

        return response()->json(array('question'=> $question));
    }

    public function post_question_new(Request $request) {
        $this->authorize('course_view');
        $this ->validate($request,
            [ 'question'=> 'required',
            ],
            [ 'question.required'=> 'Bạn chưa nhập câu hỏi',
        ]);


        $question = new  M_question;
        $question -> name =  $request -> question;
        $question -> question_type =  $request -> question_type;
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

        $question -> type =  $type;
        $question -> answer_des =  $request -> answer_des;
        $question -> point_true =  $request -> point_true;
        $question -> point_false =  $request -> point_false;
        $question -> status =  'on';
        $question -> orderby =  0;
        $question -> course_id =  $request -> course_id;
        $question -> video_id =  $request -> video_id;
        $question -> practice_id = $request->practice_id;
        $question -> week_id = $request->week_id;
        $question -> book_id = $request->book_id;
        $question -> time_display =  $request -> time_display;
        $question -> title_for_app =  $request -> title_for_app;
        $question -> answer_incorrect =  $request -> answer_incorrect;
        $question -> watch_form_second =  $request -> watch_form_second;
        $question -> user_id = Auth::user()->id;
        $question -> save();


        return response()->json(array('question_id'=> $question->id));

     }


    public function post_question_edit(Request $request, $question_id) {
        $this->authorize('course_view');

        $this ->validate($request,
            [ 'question'=> 'required',
            ],
            [ 'question.required'=> 'Bạn chưa nhập câu hỏi',
        ]);

       $question = M_question::find($question_id);
        $question -> name =  $request -> question;
        $question -> answer_des =  $request -> answer_des;
        $question -> point_false =  $request -> point_false;
        $question -> point_true =  $request -> point_true;
        $question -> question_type =  $request -> question_type;
        $question -> time_display =  $request -> time_display;
        $question -> title_for_app =  $request -> title_for_app;
        $question -> answer_incorrect =  $request -> answer_incorrect;
        $question -> watch_form_second =  $request -> watch_form_second;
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
        $question -> type =  $type;

        $question -> save();
        return response()->json(array('question'=> $question));

    }
// xoa
    public function get_question_del($id){
        $this->authorize('course_view');

        M_answer::where('question_id',$id)->delete();
        M_question::where('id',$id)->delete();

        return true;
    }

    //thay doi status
    public function get_change_status($id) {
        $this->authorize('course_view');
        $question = M_question::where('id', $id)->first();

        if($question -> status != 'on') {
            M_question::where('id', $id)->update(['status'=> 'on']);
        }
        else {
            M_question::where('id', $id)->update(['status'=> 'off']);
        }
        return redirect() ->back() ->with('alert', 'Bạn đã thay đổi thành công');
    }

}
