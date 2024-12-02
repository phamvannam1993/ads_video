<?php namespace App\Admin\CoursePost\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_course_post;
use App\Model\M_course;
use App\Model\M_course_post_type;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class CoursePostController extends Controller {

    public function index(Request $request){
        $this->authorize('post_view');
        $post_list = M_course_post::orderBy('created_at', 'desc');
        $course_list = M_course::get();
        $course_post_type_list = M_course_post_type::get();
        if($request->course_id){
            $post_list = $post_list->where('course_id', $request->course_id);
        }
        if($request->type){
            $post_list = $post_list->where('type', $request->type);
        }
        if($request->search){
             $post_list = $post_list->where('title','like',"%$request->search%");
        }
        $post_list = $post_list->paginate($request->display);

        return view('CoursePost::index',['course_list'=>$course_list,'course_post_type_list' => $course_post_type_list, 'search'=>$request->search,'type'=> $request->type, 'course_id'=> $request->course_id, 'post_list' => $post_list,'title'=>'Danh sách bài viết']);

     }



    public function post_action(Request $request){
      $this->authorize('post_edit');

      if($request-> action == 'del'){
         M_course_post::wherein('id',$request->check)->delete();
      }elseif($request-> action == 'status'){
         foreach($request->check as $id){
            $status_post = M_course_post::find($id);
            if($status_post->status == 'on'){
               M_course_post::where('id',$id)->update(['status'=>'off']);
            }else{
               M_course_post::where('id',$id)->update(['status'=>'on']);
            }

         }
      }

      return redirect()->back()->with('alert','Bạn đã xóa thành công');
    }

     //thay doi status
     public function get_change_status($id){
        $post = M_course_post::where('id',$id)->first();

        if($post -> status == 'off'){
           M_course_post::where('id',$id)->update(['status' => 'on']);
        }
        elseif ($post -> status == 'on'){
           M_course_post::where('id',$id)->update(['status' => 'off']);
        }
        return redirect() -> back() -> with('alert','Bạn đã thay đổi thành công');
     }




}
