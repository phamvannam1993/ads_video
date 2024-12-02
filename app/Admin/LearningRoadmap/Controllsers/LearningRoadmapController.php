<?php namespace App\Admin\LearningRoadmap\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_course;
use App\Model\M_learning_roadmap;
use App\Model\M_learning_roadmap_lesson;
use Auth;
use DB;

class LearningRoadmapController extends Controller {

    public function index(Request $request) {
        $this->authorize('course_edit');
        $course_list = M_course::orderby('id','desc');
        if(Auth::user()->user_type_id == 4){
            $course_list = $course_list->where('user_id',Auth::user()->id);
        }
        $course_list = $course_list-> get();
        $learning_roadmap_list = M_learning_roadmap::orderby('id','desc')->where('course_id', $request -> course_id);

        if(Auth::user()->user_type_id == 4){
            $learning_roadmap_list = $learning_roadmap_list->where('user_id',Auth::user()->id);
        }
        $learning_roadmap_list = $learning_roadmap_list-> get();
        $course = M_course::find($request -> course_id);

        return view('LearningRoadmap::index', ['learning_roadmap_list' =>$learning_roadmap_list, 'course' =>$course, 'course_list'=> $course_list, 'title'=>'Lộ trình học của khóa học: '.$course->name]);
    }
    public function get_learningRoadmap_new(Request $request) {
        $this->authorize('course_edit');
        $course_id = $request->course_id;
        $course = M_course::find($request->course_id);
        // khoa hoc
        $course_list = M_course::orderby('id','desc');
        if(Auth::user()->user_type_id == 4){
            $course_list = $course_list->where('user_id',Auth::user()->id);
        }
        $course_list = $course_list-> get();
        $orderby = M_learning_roadmap::get()->count();

        return view('LearningRoadmap::new', [ 'course_list'=> $course_list, 'course'=> $course, 'course_id' =>$course_id,  'orderby'  => $orderby, 'title'=>'Thêm Tuần học']);
    }

    public function post_learningRoadmap_new(Request $request) {
        $this->authorize('course_edit');
        $this ->validate($request, [ 'name'=> 'required', ], [ 'name.required'=> 'Bạn chưa nhập tên tuần', ]);


        $learningRoadmap = new  M_learning_roadmap;
        $learningRoadmap -> name =  $request -> name;
        $learningRoadmap -> des = $request-> des;
        $learningRoadmap -> course_id = $request-> course_id;
        $learningRoadmap -> user_id = $request-> user_id;
        $learningRoadmap -> orderby = $request->orderby;
        $learningRoadmap -> status = 'off';
        $learningRoadmap -> type = 'learning_roadmap';
        $learningRoadmap -> save();


        return redirect('admin/learningRoadmap?course_id='. $request-> course_id) ->with('alert', 'Thêm thành công');
    }

// sua
    public function get_learningRoadmap_edit(Request $request, $id) {
        $this->authorize('course_edit');
        $learning_roadmap = M_learning_roadmap::find($id);
        $course_id = $request->course_id;
        $course_list = M_course::orderby('id','desc');
        if(Auth::user()->user_type_id == 4){
            $course_list = $course_list->where('user_id',Auth::user()->id);
        }
        $course_list = $course_list-> get();
        $orderby = M_learning_roadmap::get()->count();

        return view('LearningRoadmap::edit', [ 'course_list'=> $course_list, 'course_id' =>$course_id,'orderby' => $orderby,  'learning_roadmap'=> $learning_roadmap, 'title'=>'Sửa tuần học']);
    }

    public function post_learningRoadmap_edit(Request $request, $id) {
        $this->authorize('course_edit');

        $this ->validate($request, [ 'name'=> 'required', ], [ 'name.required'=> 'Bạn chưa nhập tên tuần học', ]);
        $learningRoadmap = M_learning_roadmap::find($id);
        $learningRoadmap -> name =  $request -> name;
        $learningRoadmap -> des = $request-> des;
        $learningRoadmap -> course_id = $request-> course_id;
        $learningRoadmap -> user_id = $request-> user_id;
        $learningRoadmap -> orderby = $request->orderby;
        $learningRoadmap -> status = 'on';
        $learningRoadmap -> type = 'learning_roadmap';
        $learningRoadmap -> save();



        return redirect('admin/learningRoadmap?course_id='. $request-> course_id) ->with('alert', 'Sửa thành công');
    }
// xoa
    public function get_learningRoadmap_del($id){
        $this->authorize('course_edit');

        $learningRoadmap =   M_learning_roadmap::where('id',$id)->first();

        $learningRoadmap->delete();

        return redirect()-> back() -> with('alert','Bạn đã xóa thành công');
    }

    //thay doi status
    public function get_change_status($id) {
        $this->authorize('course_edit');
        $learningRoadmap = M_learning_roadmap::where('id','>','0')->update(['status' => 'off']);

        M_learning_roadmap::where('id', $id)->update(['status'=> 'on']);

        return redirect() ->back() ->with('alert', 'Bạn đã thay đổi thành công');
    }

}
