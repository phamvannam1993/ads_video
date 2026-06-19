<?php namespace App\Admin\Course\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_course;
use App\Model\M_video_tag;
use App\Model\M_video;
use App\Model\M_tag;
use App\Model\M_question;
use App\Model\M_answer;
use App\Model\M_learning_roadmap_lesson;
use Auth;
use DB;

class QuestionController extends Controller {

    public function index(Request $request) {
        $this->authorize('course_view');
        $video_id = $request->video_id;
        $course_id = $request->course_id;
        $question_id = $request->question_id;
        $answer_id = $request->answer_id;
        $practice_id = $request->practice_id;
        $week_id = $request->week_id;
        $book_id = $request->book_id;

        $course = M_course::find($course_id);
        $course_list = M_course::get();
        if(Auth::user()->user_type_id == 4){
            $course_list = M_course::where('user_id',Auth::user()->id)->get();
        }

        $video = M_video::find($video_id);
        $video_list = M_video::orderby('created_at', 'desc')->where('course_id',$course_id);
        if(Auth::user()->user_type_id == 4){
            $video_list =  $video_list->where('user_id',Auth::user()->id);
        }
        $video_list =  $video_list->get();


        $question_list = M_question::where('status','on')->where('video_id',$video_id);
        if(Auth::user()->user_type_id == 4){
            $question_list = $question_list->where('user_id',Auth::user()->id);
        }
        $question_list = $question_list->get();

        $question = M_question::find($question_id);
        $answer_list = M_answer::where('status','on')->where('question_id',$question_id)->get();
        $lesson_list = M_learning_roadmap_lesson::orderby('id','desc')->where('course_id', $request -> course_id)->get();

        return view('Course::video/video', ['lesson_list' =>$lesson_list, 'question_list'=>$question_list,'question'=>$question, 'answer_list'=>$answer_list,  'course' =>$course,'course_id' =>$course_id, 'video_id' =>$video_id,  'video' =>$video, 'video_list'=> $video_list, 'course_list'=> $course_list, 'title'=>'Video']);
    }
   


}
