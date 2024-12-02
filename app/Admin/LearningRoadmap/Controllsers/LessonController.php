<?php namespace App\Admin\LearningRoadmap\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_course;
use App\Model\M_learning_roadmap;
use App\Model\M_learning_roadmap_lesson;
use Auth;
use DB;
use Carbon\Carbon;
class LessonController extends Controller {

    public function index(Request $request) {
        $this->authorize('course_edit');
        $learning_roadmap_id = $request->learning_roadmap_id;
        $course_id =  $request-> course_id;
        $lesson_list = M_learning_roadmap_lesson::orderby('id','asc')->where('course_id', $request -> course_id);
        if(Auth::user()->user_type_id == 4){
            $lesson_list = $lesson_list->where('user_id',Auth::user()->id);
        }

        if($request->learning_roadmap_id){
            $lesson_list = $lesson_list->where('learning_roadmap_id',$request->learning_roadmap_id);
        }
        $lesson_list = $lesson_list-> get();
        $learning_roadmap = M_learning_roadmap::find($request->learning_roadmap_id);
        $learning_roadmap_name = '';
        $course = M_course::where('id',$request->course_id)->first();
        $learning_roadmap_list = M_learning_roadmap::orderby('id','desc')->where('course_id', $request -> course_id)->get();

        $title = '';
        if($learning_roadmap_id){
            $learning_roadmap_name = $learning_roadmap->name;
        }else{
            $learning_roadmap_name = $course->name;
        }
        $title = 'Bài học của: '.$learning_roadmap_name;

        return view('LearningRoadmap::lesson/index', ['learning_roadmap_list' => $learning_roadmap_list, 'learning_roadmap_id' => $learning_roadmap_id, 'course_id' => $course_id, 'lesson_list' =>$lesson_list, 'title'=> $title]);
    }
    public function get_lesson_new(Request $request) {
        $this->authorize('course_edit');
        $learning_roadmap_id = $request->learning_roadmap_id;
        $course_id =  $request-> course_id;
        $course = M_course::find($request->course_id);
        // danh sach tuan hoc
        $learning_roadmap_list = M_learning_roadmap::orderby('id','desc')->where('course_id', $request -> course_id);
        if(Auth::user()->user_type_id == 4){
            $learning_roadmap_list = $learning_roadmap_list->where('user_id',Auth::user()->id);
        }
        $learning_roadmap_list = $learning_roadmap_list-> get();
        $learning_roadmap = M_learning_roadmap::find($learning_roadmap_id);

        $orderby = M_learning_roadmap_lesson::get()->count();

        $title = '';
        if($learning_roadmap_id){
            $learning_roadmap_name = $learning_roadmap->name;
        }else{
            $learning_roadmap_name = $course->name;
        }
        $title = 'Bài học của: '.$learning_roadmap_name;

        return view('LearningRoadmap::lesson/new', [ 'learning_roadmap_list'=> $learning_roadmap_list, 'learning_roadmap_id' => $learning_roadmap_id, 'course' => $course, 'course_id' => $course_id, 'orderby'  => $orderby, 'title'=> $title]);
    }

    public function post_lesson_new(Request $request) {
        $this->authorize('course_edit');
        $this ->validate($request, [ 'name'=> 'required', ], [ 'name.required'=> 'Bạn chưa nhập tên tuần', ]);

        // thoi gian diem danh 
        $attendance_ds = Carbon::parse($request -> attendance_ds .' '.$request -> attendance_ts);
        $attendance_de = Carbon::parse($request -> attendance_de .' '.$request -> attendance_te);
        // thoi gian lam bai tap
        $exercise_ds = Carbon::parse($request -> exercise_ds .' '.$request -> exercise_ts);
        $exercise_de = Carbon::parse($request -> exercise_de .' '.$request -> exercise_te);
        // thoi gian diem danh 
        $de_nhi_than_ds = Carbon::parse($request -> de_nhi_than_ds .' '.$request -> de_nhi_than_ts);
        $de_nhi_than_de = Carbon::parse($request -> de_nhi_than_de .' '.$request -> de_nhi_than_te);


        $lesson = new  M_learning_roadmap_lesson;
        $lesson -> name =  $request -> name;
        $lesson -> attendance_ds = $attendance_ds;
        $lesson -> attendance_de = $attendance_de;
        $lesson -> exercise_ds = $exercise_ds;
        $lesson -> exercise_de = $exercise_de;
        $lesson -> de_nhi_than_ds = $de_nhi_than_ds;
        $lesson -> de_nhi_than_de = $de_nhi_than_de;
        $lesson -> des = $request-> des;
        $lesson -> course_id = $request-> course_id;
        $lesson -> user_id = $request-> user_id;
        $lesson -> orderby = $request-> orderby;
        $lesson -> learning_roadmap_id = $request-> learning_roadmap_id;
        $lesson -> date = $request-> date;
        $lesson -> time = $request-> time;
        $lesson -> status = 'off';
        $lesson -> type = 'learning_roadmap';
        $lesson -> save();


        return redirect('admin/learningRoadmap/lesson?learning_roadmap_id='. $request-> learning_roadmap_id.'&course_id='. $request-> course_id) ->with('alert', 'Thêm thành công');
    }

// sua
    public function get_lesson_edit(Request $request, $id) {
        $this->authorize('course_edit');
        $learning_roadmap_id = $request->learning_roadmap_id;
        $course_id =  $request-> course_id;
        $course = M_course::find($request->course_id);
        $learning_roadmap = M_learning_roadmap::find($learning_roadmap_id);
        $lesson = M_learning_roadmap_lesson::find($id);
        // danh sach tuan hoc
        $learning_roadmap_list = M_learning_roadmap::orderby('id','desc')->where('course_id', $request -> course_id);
        if(Auth::user()->user_type_id == 4){
            $learning_roadmap_list = $learning_roadmap_list->where('user_id',Auth::user()->id);
        }
        $learning_roadmap_list = $learning_roadmap_list-> get();
        $title = '';
        if($learning_roadmap_id){
            $learning_roadmap_name = $learning_roadmap->name;
        }else{
            $learning_roadmap_name = $course->name;
        }
        $title = 'Bài học của: '.$learning_roadmap_name;

        return view('LearningRoadmap::lesson/edit', [ 'learning_roadmap_list'=> $learning_roadmap_list, 'learning_roadmap_id' => $learning_roadmap_id, 'course_id' => $course_id,  'lesson'=> $lesson, 'title'=> $title]);
    }

    public function post_lesson_edit(Request $request, $id) {
        $this->authorize('course_edit');

        $this ->validate($request, [ 'name'=> 'required', ], [ 'name.required'=> 'Bạn chưa nhập tên tuần học', ]);
         // thoi gian diem danh 
         $attendance_ds = Carbon::parse($request -> attendance_ds .' '.$request -> attendance_ts);
         $attendance_de = Carbon::parse($request -> attendance_de .' '.$request -> attendance_te);
         // thoi gian lam bai tap
         $exercise_ds = Carbon::parse($request -> exercise_ds .' '.$request -> exercise_ts);
         $exercise_de = Carbon::parse($request -> exercise_de .' '.$request -> exercise_te);
         // thoi gian diem danh 
         $de_nhi_than_ds = Carbon::parse($request -> de_nhi_than_ds .' '.$request -> de_nhi_than_ts);
         $de_nhi_than_de = Carbon::parse($request -> de_nhi_than_de .' '.$request -> de_nhi_than_te);
 
         
        $lesson = M_learning_roadmap_lesson::find($id);
        $lesson -> name =  $request -> name;
        $lesson -> attendance_ds = $attendance_ds;
        $lesson -> attendance_de = $attendance_de;
        $lesson -> exercise_ds = $exercise_ds;
        $lesson -> exercise_de = $exercise_de;
        $lesson -> de_nhi_than_ds = $de_nhi_than_ds;
        $lesson -> de_nhi_than_de = $de_nhi_than_de;
        $lesson -> des = $request-> des;
        $lesson -> course_id = $request-> course_id;
        $lesson -> learning_roadmap_id = $request-> learning_roadmap_id;
        $lesson -> date = $request-> date;
        $lesson -> orderby = $request-> orderby;
        $lesson -> time = $request-> time;
        $lesson -> status = 'on';
        $lesson -> type = 'learning_roadmap';
        $lesson -> save();

        return redirect('admin/learningRoadmap/lesson?learning_roadmap_id='. $request->learning_roadmap_id.'&course_id='. $request-> course_id) ->with('alert', 'Sửa thành công');
    }
// xoa
    public function get_lesson_del($id){
        $this->authorize('course_edit');

        $lesson =   M_learning_roadmap_lesson::where('id',$id)->first();

        $lesson->delete();

        return redirect()-> back() -> with('alert','Bạn đã xóa thành công');
    }

    //thay doi status
    public function get_change_status($id) {
        $this->authorize('course_edit');
        $lesson = M_learning_roadmap_lesson::where('id','>','0')->update(['status' => 'off']);

        M_learning_roadmap_lesson::where('id', $id)->update(['status'=> 'on']);
        return redirect() ->back() ->with('alert', 'Bạn đã thay đổi thành công');
    }

}
