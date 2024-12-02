<?php namespace App\Admin\Video\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_video;
use App\Model\M_video_cat;
use App\Model\M_cat;
use App\Model\M_course;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class VideoController extends Controller {

    public function index(Request $request){
        $this->authorize('course_view');
        //danh sach danh muc
        $cat_list = M_cat::get();
        $course_list = M_course::orderby('id','desc');
        if(Auth::user()->user_type_id == 4){
            $course_list = $course_list->where('user_id',Auth::user()->id);
         }
         $course_list = $course_list-> get();
       

        $video_list = M_video::orderby('id','desc');
        if(Auth::user()->user_type_id == 4){
            $video_list = $video_list->where('user_id',Auth::user()->id);
        }

        if($request->course_id ){
             $video_list = $video_list->where('course_id',$request->course_id);
        }
        if($request->search){
            $video_list = $video_list->where('title','like',"%$request->search%");
        }
        $video_list = $video_list->paginate(20);


        return view('Video::index',['course_list' =>$course_list,  'search'=>$request->search, 'display'=>$request->display,'cat_list'=>$cat_list,'video_list' => $video_list,'title'=>'Danh sách video']);

     }



    public function post_action(Request $request){
        $this->authorize('course_view');

      if($request-> action == 'del'){
         M_video::wherein('id',$request->check)->delete();
      }elseif($request-> action == 'status'){
         foreach($request->check as $id){
            $status_post = M_video::find($id);
            if($status_post->status == 'on'){
               M_video::where('id',$id)->update(['status'=>'off']);
            }else{
               M_video::where('id',$id)->update(['status'=>'on']);
            }

         }
      }

      return redirect()->back()->with('alert','Bạn đã xóa thành công');
    }

     //thay doi status
     public function get_change_status($id){
        $video = M_video::where('id',$id)->first();

        if($video -> status == 'off'){
           M_video::where('id',$id)->update(['status' => 'on']);
        }
        elseif ($video -> status == 'on'){
           M_video::where('id',$id)->update(['status' => 'off']);
        }
        return redirect() -> back() -> with('alert','Bạn đã thay đổi thành công');
     }




}
