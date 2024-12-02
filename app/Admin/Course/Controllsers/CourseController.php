<?php namespace App\Admin\Course\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_course;
use App\Model\M_cat;
use App\Model\M_course_cat;
use App\Model\M_video;
use App\Model\M_question;
use App\Model\M_answer;
use App\Model\User;
use App\Model\M_exercise_type;
use App\Model\M_user_type;
use App\Model\M_schedule;
use App\Model\M_learning_roadmap_lesson;
use Auth;
use DB;

class CourseController extends Controller {

    public function index(Request $request) {
        $this->authorize('course_view');
        $cat_list = M_cat::where('parent_id',7)->get();
        $course_list = M_course::orderby('created_at', 'desc');
        $user_type = M_user_type::where('type', 'teacher')->first();
        $teacher_list = User::where('user_type_id',$user_type->id)->get();
        $cat_id = $request->cat_id;
        $teacher_id = $request->teacher_id;
        if(Auth::user()->user_type_id == 4){
            $course_list = $course_list->where('user_id',Auth::user()->id);
        }
        // if($request->teach_id){
        //     $course_list = $course_list->where('user_id',$request->teacher_id);
        // }
        if($request->cat_id){
            $course_list = $course_list->where('cat_id',$request->cat_id);
        }
        $course_list = $course_list->get();
        $exercise_type_list = M_exercise_type::get();
        $lesson_list = M_learning_roadmap_lesson::orderby('id','desc')->where('course_id', $request -> course_id)->get();

        return view('Course::index', ['lesson_list' =>$lesson_list, 'exercise_type_list' => $exercise_type_list, 'cat_id' =>$cat_id,'teacher_id' =>$teacher_id,  'course_list'=> $course_list, 'teacher_list'=> $teacher_list, 'cat_list' =>$cat_list, 'title'=>'Ứng dụng / Chương trình / Khóa học']);
    }
    public function get_course_new(Request $request) {
        $this->authorize('course_edit');
        $cat_video = M_cat::where('url','video')->first();
        $cat_list = M_cat::where('parent_id',$cat_video->id)->get();
        return view('Course::new', ['cat_list'=> $cat_list, 'title'=>'Thêm Ứng dụng / Chương trình / Khóa học']);
    }

    public function post_course_new(Request $request) {
        $this->authorize('course_edit');
        $this ->validate($request, [ 'name'=> 'required', ], [ 'name.required'=> 'Bạn chưa nhập tên Ứng dụng / Chương trình / Khóa học', ]);
        $media_path = 'media/'.Auth::user()->id.'/img/course/';
        if($request -> hasFile('img')){
            $img_file = $request -> file('img');
            $exten_img = $img_file -> getClientOriginalExtension();
            if($exten_img != 'svg' && $exten_img != 'webp' && $exten_img != 'jpg' && $exten_img != 'png' && $exten_img != 'jpeg' && $exten_img != 'JPEG' && $exten_img != 'PNG' && $exten_img != 'JPG') {
            return redirect()->back() -> with('alert','Lỗi, Bạn chỉ được chọn file ảnh có đuôi là .jpg, .png, .jpeg (phân biệt viết hoa và viết thường)');
            }
            $img = $img_file -> getClientOriginalName();
            $i=1;
            while(file_exists($media_path.$img)){
                if($i == 1){
                    $img = str_replace('.','-'.$i++.'.',$img);
                }else{
                    $a =$i-1;
                    $img = str_replace($a.'.',$i++.'.',$img);
                }
            }
            $img_file->move($media_path,$img);
        }else{
            $img = '';
        }
        $course = new  M_course;
        $course -> name =  $request -> name;
        $course -> date = $request-> date;
        $course -> gift = $request-> gift;
        $course -> des = $request-> des;
        $course -> learning_method = $request-> learning_method;
        $course -> price = $request-> price;
        $course -> learning_local = $request-> learning_local;
        $course -> price_old = $request-> price_old;
        $course -> cat_id = $request-> cat_id;
        $course -> user_id = Auth::user()->id;
        $course -> img = $img;
        $course -> status = 'on';
        $course -> link_zoom = $request -> link_zoom;
        $course -> save();

        // luu lịch học

        // $schedule = new M_schedule;
        // $schedule -> course_id = $course->id;
        // $schedule -> t2 = $request->t2;
        // $schedule -> t3 = $request->t3;
        // $schedule -> t4 = $request->t4;
        // $schedule -> t5 = $request->t5;
        // $schedule -> t6 = $request->t6;
        // $schedule -> t7 = $request->t7;
        // $schedule -> cn = $request->cn;
        // $schedule -> save();

        return redirect('admin/course') ->with('alert', 'Thêm thành công');
    }

// sua
    public function get_course_edit(Request $request, $id) {
        $this->authorize('course_edit');
        $course = M_course::find($id);
        $cat_video = M_cat::where('url','video')->first();
        $cat_list = M_cat::where('parent_id',$cat_video->id)->get();
        $schedule = M_schedule::where('course_id',$id)->first();

        return view('Course::edit',['schedule' => $schedule, 'cat_list'=> $cat_list, 'course'=> $course, 'title'=>'Sửa Ứng dụng / Chương trình / Khóa học']);
    }

    public function post_course_edit(Request $request, $course_id) {
        $this->authorize('course_edit');
        $media_path = 'media/'.Auth::user()->id.'/img/course/';
        $this ->validate($request, [ 'name'=> 'required', ], [ 'name.required'=> 'Bạn chưa nhập tên Ứng dụng / Chương trình / Khóa học', ]);
        $course = M_course::find($course_id);
        if($request -> del_img == 'del_img'){
            if($course -> img){
               while(file_exists( $media_path.$course->img)){
                  unlink( $media_path.$course->img);
               }
            }
            M_course::where('id',$course_id) -> update(['img'=> '']);
        }
        if($request -> hasFile('img')){
            $img_file = $request -> file('img');
            if($course -> img){
                while(file_exists( $media_path.$course->img)){
                    unlink( $media_path.$course->img);
                }
            }

            $exten_img = $img_file -> getClientOriginalExtension();
            if($exten_img != 'svg' && $exten_img != 'webp' && $exten_img != 'jpg' && $exten_img != 'png' && $exten_img != 'jpeg' && $exten_img != 'JPEG' && $exten_img != 'PNG' && $exten_img != 'JPG') {
            return redirect()->back() -> with('alert','Lỗi, Bạn chỉ được chọn file ảnh có đuôi là .jpg, .png, .jpeg (phân biệt viết hoa và viết thường)');
            }
            $img = $img_file -> getClientOriginalName();

            $i=1;
            while(file_exists( $media_path.$img)){
                if($i == 1){
                    $img = str_replace('.','-'.$i++.'.',$img);
                }else{
                    $a =$i-1;
                    $img = str_replace($a.'.',$i++.'.',$img);
                }
            }
            $img_file->move( $media_path,$img);
            M_course::where('id',$course_id) -> update(['img'=>$img]);
        }

        $course -> name = $request -> name;
        $course -> link_zoom = $request -> link_zoom;
        $course -> des = $request-> des;
        $course -> date = $request-> date;
        $course -> gift = $request-> gift;
        $course -> learning_local = $request-> learning_local;
        $course -> price = $request-> price;
        $course -> learning_method = $request-> learning_method;
        $course -> price_old = $request-> price_old;
        $course -> cat_id = $request-> cat_id;
        $course -> status = 'on';
        $course -> save();

        // $schedule =  M_schedule::where('course_id',$course->id)->first();
        // if(!$schedule){
        //     $schedule = new M_schedule;
        // }
        // $schedule -> course_id = $course->id;
        // $schedule -> t2 = $request->t2;
        // $schedule -> t3 = $request->t3;
        // $schedule -> t4 = $request->t4;
        // $schedule -> t5 = $request->t5;
        // $schedule -> t6 = $request->t6;
        // $schedule -> t7 = $request->t7;
        // $schedule -> cn = $request->cn;
        // $schedule -> save();

        return redirect('admin/course') ->with('alert', 'Sửa thành công');
    }
// xoa
    public function get_course_del($id){
        $this->authorize('course_edit');

        $course =  M_course::where('id',$id)->first();
        M_video::where('course_id',$id)->delete();
        M_question::where('course_id',$id)->delete();
        M_answer::where('course_id',$id)->delete();

        $course->delete();

        return redirect()-> back() -> with('alert','Bạn đã xóa thành công');
    }

    //thay doi status
    public function get_change_status($id) {
        $this->authorize('course_edit');
        $course = M_course::where('id', $id)->first();

        if($course -> status != 'on') {
            M_course::where('id', $id)->update(['status'=> 'on']);
        }
        else {
            M_course::where('id', $id)->update(['status'=> 'off']);
        }
        return redirect() ->back() ->with('alert', 'Bạn đã thay đổi thành công');
    }

    public function get_copy($id) {
        $this->authorize('course_edit');
        $course = M_course::where('id', $id)->first();
        $newCourse = $course->replicate();
        $newCourse -> img = '';
    
        // save post.
        $newCourse->save();
       
       
        return redirect() ->back() ->with('alert', 'Bạn đã sao chép thành công');
    }

}
