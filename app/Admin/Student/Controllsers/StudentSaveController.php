<?php namespace App\Admin\Student\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\User;
use App\Model\M_course_save;
use App\Model\M_user_course;
use App\Model\M_course;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class StudentSaveController extends Controller {

    public function index(Request $request){
        $this->authorize('post_view');
        $course_list = M_course::get();
        $student_list = M_course_save::orderby('created_at','desc');
     
        if($request->course_id){
            $student_list = $student_list->where('course_id',$request->course_id);
        }
    
        if($request->search){
            $student_list = $student_list->where('title','like',"%$request->search%");
        }
        $student_list = $student_list->paginate(100);

    
 
        return view('Student::bao_luu',['course_id' => $request->course_id, 'course_list' => $course_list, 'search'=>$request->search, 'student_list' => $student_list,'title'=>'Danh sách học viên bảo lưu']);

    }
    public function change_status(Request $request){
        $id = $request->id;
        $course_save = M_course_save::where('id', $id)->first();
        if($course_save -> status != 'on'){
            $status = 'on';
        } 

         M_user_course::where('user_id', $request->id)->where('course_id', $request->course_id)->delete();
    
 
        $course_save -> status = $status;
        $course_save -> save();

        return redirect()->back()->with('alert','Thay đổi thành công');

    }

    

}
