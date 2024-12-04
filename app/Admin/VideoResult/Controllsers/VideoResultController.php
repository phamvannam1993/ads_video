<?php namespace App\Admin\VideoResult\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\User;
use App\Model\M_user_type;
use App\Model\M_student_group;
use App\Model\M_user_course;
use App\Model\M_user_student_group;
use App\Model\M_user_point;
use App\Model\M_question;
use App\Model\M_course;
use App\Model\M_video;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class VideoResultController extends Controller {

    public function index(Request $request){
        $this->authorize('post_view');
        //danh sach danh muc
        $course_list = M_course::get();
        $user_type = M_user_type::where('type','student')->first();
        $sort = $request->sort;
        $sort_type = $request->sort_type;

        if($request->sort){
            $student_list = User::orderBy($sort, $sort_type);
        }else{
            $student_list = User::orderBy('created_at', 'desc');
        }

        $course_filter = '';
        $g_filter = $request->g_filter;
        $video = '';
        if($request->course_id){
            $user_course = M_user_course::where('course_id', $request->course_id)->pluck('user_id')->toArray();
            $course_filter = M_course::where('id',$request->course_id)->first();

            if($g_filter){
                $user_course = M_user_student_group::where('course_id',$request->course_id)->where('student_group_id',$g_filter)->pluck('user_id')->toArray();
            }
            $student_list = $student_list->whereIn('id',$user_course);
            $video = M_video::where('course_id', $request->course_id)->first();
            $video_id =  $video->id;

            $tong_diem = M_question::where('video_id',$video_id)->where('course_id', $request->course_id)->get()->sum('point_false');

        }
    
        if($request->search){
            $student_list = $student_list->where('title','like',"%$request->search%");
        }
        $student_list = $student_list->paginate(100);

        if($request -> export == 'on'){
            return $this->get_export($student_list, $request->course_id);
        }
 
        return view('VideoResult::index',[ 'tong_diem' => $tong_diem, 'sort' => $sort, 'sort_type' => $sort_type, 'g_filter' => $g_filter, 'course_filter' => $course_filter, 'course_list' =>$course_list,'course_id' => $request->course_id,  'search'=>$request->search, 'display'=>$request->display, 'student_list' => $student_list,'title'=>'Danh sách đăng ký']);
    }

    public function get_result(Request $request){
        $this->authorize('post_view');
        $user_id = $request->user_id;
        $course_id = $request->course_id;
        $video = M_video::where('course_id',$course_id)->first();
        $student = User::where('id',$user_id)->first();
        $question_list = M_question::where('video_id', $video->id)->paginate(50);
        
 
        return view('VideoResult::result',['user_id' => $user_id, 'video_id' => $video->id, 'question_list'=> $question_list,'course_id' => $course_id, 'student' => $student,'title'=>'Câu trả lời: '.$student->name]);
    }

    public function del_student(Request $request){
        $student_course = M_user_course::where('user_id', $request->id);
        if($request->course_id){
            $student_course = $student_course->where('course_id', $request->course_id);
        }

         $student_course = $student_course->delete();
        

        return redirect()->back()->with('alert', 'Xóa học viên thành công');
    }
    public function get_export($student_list, $course_id){

        foreach($student_list  as $key => $val){
            $stt = $key +1;
            // nhom  
            $student_group_id = '';
            $group_name = '';
            $user_student_group_DB = M_user_student_group::where('user_id',$val->id)->where('course_id', $course_id)->first();
            if($user_student_group_DB){
                $student_group_id = $user_student_group_DB->student_group_id;
                $group_DB = M_student_group::where('id', $student_group_id)->first();
                if($group_DB){
                    $group_name = $group_DB->name;
                }
            }
            //cach hoc
            $cach_hoc = ''; 
            if($val->study_type == 'cam_ket'){
                $cach_hoc = 'Cam kết';
            }
            if($val->study_type == 'tu_do'){
                $cach_hoc = 'Tự do';
            }
            // ngay 
            $date = date_create($val -> created_at);
            $date_format =  date_format($date,'d/m/Y').' - '.date_format($date,'H:i:s');
           
            $data[] = array(
                "STT" => $stt,
                "Họ tên"=>html_entity_decode($val->name),
                "Điện thoại"=>$val->tel,
                "Tài khoản"=>html_entity_decode($val->email),
                
                "Email"=>html_entity_decode($val->email_2),
                "Mã"=>html_entity_decode($val->code),
                "Nhóm"=>html_entity_decode($group_name),
                "Tỉnh"=>html_entity_decode($val->tinh_name),
                
                "Miền"=>html_entity_decode($val->mien),
                "Cách học"=>html_entity_decode($cach_hoc),
                "Ngày "=>html_entity_decode($date_format),
                "Giá giảm"=>$val->giam_gia,
                "Tổng tiền"=>$val->tong_tien,
                "Ngày"=>$val->created_at,
                "id"=>$val->id,
            );
        }
         
       return view('VideoResult::export',['student_list'=>$student_list,'data'=>$data]);
     }

    public function get_add_group(Request $request) {
        $user_id = $request->user_id;
        $course_id = $request->course_id;
        $group_id = $request->group_id;

     
         M_user_student_group::where('user_id',$user_id)->where('course_id',$course_id)->delete();
    
        $group = new M_user_student_group();
        $group -> user_id = $user_id;
        $group -> course_id = $course_id;
        $group -> student_group_id = $group_id;
        $group -> status = 'on';
    
        $group -> save();

        return  $group;
    }
   //thay doi status
   public function get_change_status($id){
        $student = User::where('id',$id)->first();

        if($student -> status == 'off'){
           User::where('id',$id)->update(['status' => 'on']);
        }
        elseif ($student -> status == 'on'){
           User::where('id',$id)->update(['status' => 'off']);
        }
        return redirect() -> back() -> with('alert','Bạn đã thay đổi thành công');
     }




}
