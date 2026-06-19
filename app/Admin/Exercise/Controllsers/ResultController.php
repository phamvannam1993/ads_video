<?php namespace App\Admin\Exercise\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_course;
use App\Model\M_exercise;
use App\Model\M_exercise_question;
use App\Model\M_exercise_page;
use App\Model\M_exercise_answer;
use App\Model\M_exercise_type;
use App\Model\M_answer;
use App\Model\User;
use App\Model\M_user_course;
use App\Model\M_user_type;

use Auth;
use DB;

class ResultController extends Controller {

    public function get_result(Request $request, $exercise_id) {
        $this->authorize('exercise_view');
        $type = $request->type;
        $course_id = $request->course_id;
        $exercise =  M_exercise::where('id', $exercise_id)->first();
        $course = M_course::where('id', $exercise->course_id)->first();
        if(!$course){
            return 'Khóa học đã bị xóa';
        }
        $user_course_list = M_user_course::where('course_id', $course->id)->where('video_id',0)->where('type','course')->paginate(100);
        $question_id_list = M_exercise_question::where('exercise_id',$exercise_id)->select('id')->get()->pluck('id')->toArray();
   
        $exercise_type = M_exercise_type::where('url', $type)->first();
        $title = 'Kết quả: '.$exercise_type->name;
        return view('Exercise::result',['type' => $type, 'course_id' => $course_id, 'question_id_list' =>$question_id_list, 'student_list' => $user_course_list,  'exercise'=>$exercise, 'course'=> $course, 'title'=> $title]);
    }

    public function get_result_view(Request $request, $exercise_id) {
        $this->authorize('exercise_view');
        $user_id = $request -> user_id;
        $user = User::find($request -> user_id);
        $exercise =  M_exercise::where('id', $exercise_id)->first();
        $course = M_course::where('id', $exercise->course_id)->first();

        $question_list = M_exercise_question::where('exercise_id',$exercise_id)->get();

        return view('Exercise::result_view',['question_list' =>$question_list, 'user_id' =>$user_id, 'exercise'=>$exercise, 'course'=> $course, 'title'=>'Xem câu trả lời: '.$user->name]);
    }

}
