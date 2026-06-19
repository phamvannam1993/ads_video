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

class VideoController extends Controller {

    public function index(Request $request) {
        $this->authorize('course_view');
        $lesson_id = $request->lesson_id;
        $video_id = $request->video_id;
        $course_id = $request->course_id;
        $course = M_course::find($course_id);
        $course_list = M_course::get();
        if(Auth::user()->user_type_id == 4){
            $course_list = M_course::where('user_id',Auth::user()->id)->get();
        }
        $video = M_video::find($video_id);

        $video_list = M_video::orderby('orderby', 'asc')->where('course_id',$course_id);
        if($lesson_id){
            $video_list =  $video_list->where('lesson_id',$lesson_id);
        }
        if(Auth::user()->user_type_id == 4){
            $video_list =  $video_list->where('user_id',Auth::user()->id);
        }
        $video_list =  $video_list->get();
        $video_list_count =  $video_list->count();
        $question_list = M_question::where('status','on')->where('video_id',$video_id)->get();

        // danh sach lo trinh
        $lesson_list = M_learning_roadmap_lesson::orderby('id','desc')->where('course_id', $request -> course_id)->get();

        return view('Course::video/video', ['lesson_id' =>$lesson_id, 'lesson_list' => $lesson_list, 'video_list_count' =>$video_list_count, 'question_list'=>$question_list, 'course' =>$course,'course_id' =>$course_id, 'video_id' =>$video_id,  'video' =>$video, 'video_list'=> $video_list, 'course_list'=> $course_list, 'title'=>'Video']);
    }
    public function post_video(Request $request) {
        $this->authorize('course_edit');
        $this -> validate($request,
            [
                'title' => 'required',
                'img' => 'max:2250'
            ],
            [
                'title.required' => 'Bạn chưa nhập tiêu đề',
                'img.max' => 'Kích ảnh đại diện chỉ bé hơn 2Mb'
            ]);
            $id = $request -> video_id;
            $course_id = $request -> course_id;
            if($id){
                $video = M_video::find($id);
            }else{
                $video = new M_video;
            }

            $video -> title = $request -> title;
            // $video -> total_point = $request -> total_point;
            $video -> url_video = $request -> url_video;
            $video -> des = $request -> des;
            $video -> lesson_id = $request -> lesson_id;
            $video -> source = $request -> source;
            $video -> status = $request -> status;
            $video -> user_id = Auth::user() -> id;
            $video -> course_id =  $request -> course_id;
            $video -> orderby =  $request -> orderby;
            $video -> save();

            $media_path = 'media/'.Auth::user()->id.'/img/video/';
            if($request -> del_img == 'del_img'){
                $video = M_video::find($id);
                if($video -> img){
                   while(file_exists($media_path.$video->img)){
                      unlink($media_path.$video->img);
                   }
                }
                M_video::where('id',$id) -> update(['img'=> '']);
            }

            if($request -> hasFile('img')){
                $img_file = $request -> file('img');
                if($video -> img){
                    while(file_exists($media_path.$video->img)){
                        unlink($media_path.$video->img);
                    }
                }

                $exten_img = $img_file -> getClientOriginalExtension();
                if($exten_img != 'webp' && $exten_img != 'jpg' && $exten_img != 'png' && $exten_img != 'jpeg' && $exten_img != 'JPEG' && $exten_img != 'PNG' && $exten_img != 'JPG') {
                return redirect()->back() -> with('alert','Lỗi, Bạn chỉ được chọn file ảnh có đuôi là .jpg, .png, .jpeg (phân biệt viết hoa và viết thường)');
                }
                $img = $img_file -> getClientOriginalName();

                $i=1;
                while(file_exists($media_path. $img)){
                    if($i == 1){
                        $img = str_replace('.','-'.$i++.'.',$img);
                    }else{
                        $a =$i-1;
                        $img = str_replace($a.'.',$i++.'.',$img);
                    }
                }
                $img_file->move($media_path,$img);
                M_video::where('id',$video->id) -> update(['img'=>$img]);
            }

            // video
            $media_path_video = 'media/'.Auth::user()->id.'/video/course/';
            if($request -> hasFile('video_upload')){
                $name_video_file = $request -> file('video_upload');
                if($video -> name_video){
                    while(file_exists($media_path_video.$video->name_video)){
                        unlink($media_path_video.$video->name_video);
                    }
                }

                $exten_name_video = $name_video_file -> getClientOriginalExtension();
                if($exten_name_video != 'mp4' && $exten_name_video != 'MP4') {
                return redirect()->back() -> with('alert','Lỗi, Bạn chỉ được chọn file video MP4');
                }
                $name_video = $name_video_file -> getClientOriginalName();

                $i=1;
                while(file_exists($media_path_video.$name_video)){
                    if($i == 1){
                        $name_video = str_replace('.','-'.$i++.'.',$name_video);
                    }else{
                        $a =$i-1;
                        $name_video = str_replace($a.'.',$i++.'.',$name_video);
                    }
                }
                $name_video_file->move($media_path_video, $name_video);
                M_video::where('id',$video->id) -> update(['name_video'=>$name_video]);
            }



            $video -> save();


            //them tag
            if($request -> tag){
                $tag_list = explode(',',$request -> tag);
                $tag_list = array_unique($tag_list); // bo value trung
                $tag_list = preg_replace('/\s+/', ' ',$tag_list); // go bo trung lap khoang trong
                $tag_list = array_filter($tag_list); // bo value trong

                foreach($tag_list as $val){
                    if($val != ' '){
                        $tag = trim($val);
                        // check tag
                       $tag_new = M_tag::where('name',$tag)->first();
                        if($tag_new == ''){
                            $tag_new = new M_tag;
                            $tag_new -> name = $tag;
                            $tag_new -> url = change_title_to_url($tag);
                            $tag_new -> save();
                        }
                        $video_tag = new M_video_tag;
                        $video_tag -> video_id = $video->id;
                        $video_tag -> tag_id = $tag_new->id;
                        $video_tag -> save();
                    }

                }
            }

            return redirect('admin/course/video/?course_id='.$course_id.'&video_id='.$video->id) -> with('alert','Lưu thành công');

    }
    public function get_new_video(Request $request) {
        $this->authorize('course_view');
        $course_id = $request->course_id;
        $course = M_course::find($course_id);
        $course_list = M_course::get();
        $video_list = M_video::orderby('created_at', 'desc')->where('course_id',$course_id)->get();
        $video =  [
            'title' => '',
            'des' => '',
         ];
        $video = json_decode(json_encode($video));
        // danh sach lo trinh
        $lesson_list = M_learning_roadmap_lesson::orderby('id','desc')->where('course_id', $request -> course_id)->get();

        return view('Course::video/new_video', ['lesson_list' => $lesson_list, 'video' =>$video, 'course' =>$course,'course_id' =>$course_id, 'video_list'=> $video_list, 'course_list'=> $course_list, 'title'=>'Thêm Video: '.$course->name]);
    }
    public function get_video_seo(Request $request) {
        $this->authorize('course_view');

        $video = M_video::where('id',$id)->first();

        //   xoa anh
        $media_path = 'media/'.Auth::user()->id.'/img/video/';
        if($video -> img  != '' or $video -> img != null){
            while(file_exists($media_path.$video -> img)){
                unlink($media_path.$video -> img) ;
            }
        }
        // xoa video
        $media_path_video = 'media/'.Auth::user()->id.'/video/course/';
        if($video -> name_video){
            while(file_exists($media_path_video.$video->name_video)){
                unlink($media_path_video.$video->name_video);
            }
        }
        M_video::where('id',$id) -> delete();
        return redirect()-> back() -> with('alert','Bạn đã xóa thành công');
        // danh sach lo trinh
        $lesson_list = M_learning_roadmap_lesson::orderby('id','desc')->where('course_id', $request -> course_id)->get();

        return view('Course::video/new_video', ['lesson_list' => $lesson_list, 'video' =>$video, 'course' =>$course,'course_id' =>$course_id, 'video_list'=> $video_list, 'course_list'=> $course_list, 'title'=>'Thêm Video: '.$course->name]);
    }

    public function get_video_del(Request $request){

        $this->authorize('course_view');
        $id = $request -> video_id;
        $course_id = $request -> course_id;
        M_answer::where('video_id',$id)->delete();
        M_question::where('video_id',$id)->delete();
        M_video::where('id',$id)->delete();

        $video_first = M_video::first();
        if($video_first){
            $url = asset('admin/course/video?course_id='.$course_id.'&video_id='.$video_first->id);
        }else{
            $url = asset('admin/course/video?course_id='.$course_id);
        }
        return redirect($url)->with('alert','Bạn đã xóa thành công');
    }


}
