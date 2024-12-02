<?php namespace App\Admin\Exercise\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_course;
use App\Model\M_exercise;
use App\Model\M_exercise_question;
use App\Model\M_exercise_page;
use App\Model\M_exercise_answer;
use App\Model\M_answer;
use App\Model\User;
use App\Model\M_user_course;
use App\Model\M_user_type;
use App\Model\M_exercise_type;
use App\Model\M_learning_roadmap_lesson;
use Carbon\Carbon;
use Auth;
use DB;

class ExerciseController extends Controller {

    public function index(Request $request) {
        $this->authorize('course_view');
        $lesson_id = $request->lesson_id;
        $course_id = $request->course_id;
        $type = $request->type;
        $course = M_course::find( $course_id);
        $user_type = M_user_type::where('type', 'teacher')->first();

        // bai tap
        $exercise_list = M_exercise::orderby('id', 'asc');
        if(Auth::user()->user_type_id == 4){
            $exercise_list = $exercise_list->where('user_id',Auth::user()->id);
        }
        if($request->lesson_id){
            $exercise_list = $exercise_list->where('lesson_id',$lesson_id);
        }
        if($request->course_id){
            $exercise_list = $exercise_list->where('course_id',$course_id);
        }
        if($request->type){
            $exercise_list = $exercise_list->where('type',$type);
        }
        $exercise_list = $exercise_list->get();

        // khoa hoc
        $course_list = M_course::orderby('id','desc');
        if(Auth::user()->user_type_id == 4){
            $course_list = $course_list->where('user_id',Auth::user()->id);
        }
        $course_list = $course_list-> get();

        $title_name = 'Bài tập';
        $exercise_type_list = M_exercise_type::get();
        $exercise_type = M_exercise_type::where('url', $type)->first();
        $title_name = $exercise_type -> name;
         // danh sach lo trinh
         $lesson_list = M_learning_roadmap_lesson::orderby('id','desc')->where('course_id', $request -> course_id)->get();

        return view('Exercise::index', ['lesson_list' => $lesson_list, 'lesson_id' =>$lesson_id,  'course_id' => $course_id, 'exercise_type' => $exercise_type, 'exercise_type_list' => $exercise_type_list, 'course' =>$course, 'type' =>$type, 'course_list' =>$course_list, 'exercise_list'=> $exercise_list,  'title'=>$title_name]);
    }

    public function get_exercise_new(Request $request) {
        $this->authorize('exercise_edit');
        // khoa hoc
        $course_list = M_course::orderby('id','desc');
        if(Auth::user()->user_type_id == 4){
        $course_list = $course_list->where('user_id',Auth::user()->id);
        }
        $course_list = $course_list-> get();
        $type = $request->type;
        $type_DB = M_exercise_type::where('url',$type)->first();
        $exercise_type_list = M_exercise_type::get();
        $course_id = $request->course_id;
        $lesson_list = M_learning_roadmap_lesson::orderby('id','desc')->where('course_id', $request -> course_id)->get();

        return view('Exercise::new', ['type_DB' => $type_DB,  'lesson_list' => $lesson_list, 'course_id' =>$course_id, 'exercise_type_list' => $exercise_type_list, 'type' => $type, 'course_list'=> $course_list, 'title'=>'Thêm']);
    }

    public function post_exercise_new(Request $request) {
        $this->authorize('exercise_edit');
        $this ->validate($request, [ 'name'=> 'required', ], [ 'name.required'=> 'Bạn chưa nhập tên khóa học', ]);
        $media_path = 'media/'.Auth::user()->id.'/img/exercise/';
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
        $exercise = new  M_exercise;
        $exercise -> name =  $request -> name;

        $deadline = Carbon::parse($request -> deadline .' '.$request -> deadline_time);

        $exercise -> deadline =  $deadline;
        $exercise -> des = $request-> des;
        $exercise -> lesson_id = $request-> lesson_id;
        $exercise -> type = $request->type;
        $exercise -> course_id = $request-> course_id;
        $exercise -> type = $request-> type;
        $exercise -> user_id = Auth::user()->id;
        $exercise -> img = $img;
        $exercise -> status = 'on';
        $exercise -> save();

        return redirect('admin/exercise?course_id='.$request-> course_id.'&type='.$request-> type) ->with('alert', 'Thêm thành công');
    }

// sua
    public function get_exercise_edit(Request $request, $id) {
        $this->authorize('exercise_edit');
        // khoa hoc
        $type = $request->type;
        $type_DB = M_exercise_type::where('url',$type)->first();
        $course_id = $request->course_id;
        $course_list = M_course::orderby('id','desc');
        if(Auth::user()->user_type_id == 4){
            $course_list = $course_list->where('user_id',Auth::user()->id);
        }
        $course_list = $course_list-> get();
        $exercise = M_exercise::find($id);
        $course = M_course::find($exercise->course_id);
        $exercise_type_list = M_exercise_type::get();
        $lesson_list = M_learning_roadmap_lesson::orderby('id','desc')->where('course_id', $request -> course_id)->get();

        return view('Exercise::edit',['type' => $type, 'type_DB' => $type_DB, 'course_id' => $course_id, 'lesson_list' => $lesson_list, 'exercise_type_list' => $exercise_type_list, 'exercise' => $exercise, 'course_list'=> $course_list,  'course'=> $course, 'title'=>'Sửa']);
    }

    public function post_exercise_edit(Request $request, $exercise_id) {
        $this->authorize('exercise_edit');
        $exercise = M_exercise::find($exercise_id);

        $media_path = 'media/'.$exercise->user_id.'/img/exercise/';
        $this ->validate($request, [ 'name'=> 'required', ], [ 'name.required'=> 'Bạn chưa nhập tên bài tập', ]);

        if($request -> del_img == 'del_img'){
            if($exercise -> img){
               while(file_exists( $media_path.$exercise->img)){
                  unlink( $media_path.$exercise->img);
               }
            }
            M_exercise::where('id',$exercise_id) -> update(['img'=> '']);
        }
        if($request -> hasFile('img')){
            $img_file = $request -> file('img');
            if($exercise -> img){
                while(file_exists( $media_path.$exercise->img)){
                    unlink( $media_path.$exercise->img);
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
            M_exercise::where('id',$exercise_id) -> update(['img'=>$img]);
        }
        $deadline = Carbon::parse($request -> deadline .' '.$request -> deadline_time);

        $exercise -> deadline =  $deadline;
        $exercise -> name = $request -> name;
        $exercise -> type = $request->type;
        $exercise -> des = $request-> des;
        $exercise -> lesson_id = $request-> lesson_id;
        $exercise -> type = $request-> type;
        $exercise -> course_id = $request-> course_id;
        $exercise -> status = 'on';
        $exercise -> save();

        return redirect('admin/exercise?course_id='.$request-> course_id.'&type='.$request-> type) ->with('alert', 'Sửa thành công');
    }
// xoa
    public function get_exercise_del($id){
        $this->authorize('exercise_edit');

        $course =  M_exercise::where('id',$id)->first();
        M_exercise_page::where('exercise_id',$id)->delete();
        M_exercise_question::where('exercise_id',$id)->delete();
        M_exercise_answer::where('exercise_id',$id)->delete();

        $course->delete();

        return redirect()-> back() -> with('alert','Bạn đã xóa thành công');
    }

    //thay doi status
    public function get_change_status($id) {
        $this->authorize('exercise_edit');
        $course = M_exercise::where('id', $id)->first();

        if($course -> status != 'on') {
            M_exercise::where('id', $id)->update(['status'=> 'on']);
        }
        else {
            M_exercise::where('id', $id)->update(['status'=> 'off']);
        }
        return redirect() ->back() ->with('alert', 'Bạn đã thay đổi thành công');
    }



}
