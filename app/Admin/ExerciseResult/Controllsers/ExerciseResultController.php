<?php namespace App\Admin\ExerciseResult\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Model\M_user_course;
use App\Model\M_course;
use App\Model\M_learning_roadmap_lesson;
use App\Model\M_exercise;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class ExerciseResultController extends Controller {

    public function index(Request $request){
        $this->authorize('course_view');
        $course_id = $request -> course_id;
        $course = M_course::find($course_id);
        $course_list = M_course::get();
        $lesson_list =  M_learning_roadmap_lesson::where('course_id', $request -> course_id)->orderby('orderby','asc')->get();

        $user_course_list = M_user_course::where('video_id', 0)->where('type','course');
        if($course_id){
            $user_course_list = $user_course_list-> where('course_id',$course_id);
        }
        $course_name = '';
        if($course){
            $course_name = $course->name;
        } 
        $user_course_list = $user_course_list->get();
        $exercise_list = M_exercise::where('course_id', $request -> course_id)->where('type','exercise')->orderby('id','asc')->get();

        return view('ExerciseResult::index',['exercise_list' => $exercise_list, 'lesson_list' => $lesson_list, 'course_id' => $course_id, 'user_course_list' => $user_course_list, 'course_list' => $course_list, 'course'=>$course, 'title'=> 'Bảng kết quả bài tập: '.$course_name]);

    }

 

}
