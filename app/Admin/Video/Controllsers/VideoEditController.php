<?php namespace App\Admin\Video\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_question;
use App\Model\M_answer;
use App\Model\M_video;
use App\Model\M_video_cat;
use App\Model\M_video_tag;
use App\Model\M_cat;
use App\Model\M_tag;
use App\Model\M_slide_img;
use Auth;
use DB;

class VideoEditController extends Controller {
    public function get_post_edit(Request $request,$id){
        $this->authorize('post_edit');
        $video = M_video::where('id',$id)->first();
        $cat_list = M_cat::orderby('created_at','desc')->where('type','video')->get();
        $tag_list = M_tag::where('status','on')->get();
        $title = 'Thêm mới video';
        $question_list = M_question::where('status','on')->get();

        return view('Video::video_edit',[ 'tag_list'=>$tag_list, 'tag_list'=>$tag_list, 'cat_list'=>$cat_list,'question_list'=>$question_list, 'video'=>$video,'title' => $title]);
     }


    public function post_post_edit(Request $request,$id){
         $this->authorize('post_edit');
        $this -> validate($request,
            [
                'title' => 'required',
                'img' => 'max:2250'
            ],
            [
                'title.required' => 'Bạn chưa nhập tiêu đề',
                'img.max' => 'Kích ảnh đại diện chỉ bé hơn 2Mb'
            ]);

        $video = M_video::find($id);

        if($request -> del_img == 'del_img'){
            $video = M_video::find($id);
            if($video -> img){
               while(file_exists('images/video/'.Auth::user()->id.$video->img)){
                  unlink('images/video/'.Auth::user()->id.$video->img);
               }
            }
            M_video::where('id',$id) -> update(['img'=> '']);
        }
        if($request -> hasFile('img')){
            $img_file = $request -> file('img');
            if($video -> img){
                while(file_exists('images/video/'.Auth::user()->id.$video->img)){
                    unlink('images/video/'.Auth::user()->id.$video->img);
                }
            }

            $exten_img = $img_file -> getClientOriginalExtension();
            if($exten_img != 'webp' && $exten_img != 'jpg' && $exten_img != 'png' && $exten_img != 'jpeg' && $exten_img != 'JPEG' && $exten_img != 'PNG' && $exten_img != 'JPG') {
            return redirect()->back() -> with('alert','Lỗi, Bạn chỉ được chọn file ảnh có đuôi là .jpg, .png, .jpeg (phân biệt viết hoa và viết thường)');
            }
            $img = $img_file -> getClientOriginalName();

            $i=1;
            while(file_exists('images/video/'.Auth::user()->id.$img)){
                if($i == 1){
                    $img = str_replace('.','-'.$i++.'.',$img);
                }else{
                    $a =$i-1;
                    $img = str_replace($a.'.',$i++.'.',$img);
                }
            }
            $img_file->move('images/video/'.Auth::user()->id,$img);
            M_video::where('id',$id) -> update(['img'=>$img]);
        }

        // video
        if($request -> hasFile('video_upload')){
            $name_video_file = $request -> file('video_upload');
            if($video -> url_video){
                while(file_exists('video/'.$video->name_video)){
                    unlink('video/'.Auth::user()->id.$video->name_video);
                }
            }

            $exten_name_video = $name_video_file -> getClientOriginalExtension();
            if($exten_name_video != 'mp4' && $exten_name_video != 'MP4') {
            return redirect()->back() -> with('alert','Lỗi, Bạn chỉ được chọn file video MP4');
            }
            $name_video = $name_video_file -> getClientOriginalName();

            $i=1;
            while(file_exists('video/'.Auth::user()->id.$name_video)){
                if($i == 1){
                    $name_video = str_replace('.','-'.$i++.'.',$name_video);
                }else{
                    $a =$i-1;
                    $name_video = str_replace($a.'.',$i++.'.',$name_video);
                }
            }
            $name_video_file->move('video/'.Auth::user()->id, $name_video);
            M_video::where('id',$id) -> update(['name_video'=>$name_video]);
        }


        $video -> title = $request -> title;
        $video -> total_point = $request -> total_point;
        $video -> url_video = $request -> url_video;
        $video -> id_youtube = $request -> id_youtube;
        $video -> title_seo = $request -> title_seo;
        $video -> key_seo = $request -> key_seo;
        $video -> content = $request -> content;
        $video -> des_seo = $request -> des_seo;
        $video -> des = $request -> des;
        $video -> source = $request -> source;
        $video -> status = $request -> status;
        $video -> user_id = Auth::user() -> user_id;

        $video -> save();


        //them danh muc
        if($request-> cat){
            //xoa ban hien tai
            M_video_cat::where('video_id',$id)->delete();
            foreach($request-> cat as $cat_id){
                M_video_cat::insert([
                'video_id' => $id,
                'cat_id' => $cat_id
                ]);
            }
        }else{
            M_video_cat::where('video_id',$id)->delete();
        }
        //them tag
        if($request-> tag){
            $tag_list = $request->tag;
            //xoa ban hien tai
            // M_video_tag::where('video_id',$id)->delete();
            // foreach($tag_list as $tag_id){
            //     M_video_tag::insert([
            //         'video_id' => $id,
            //         'tag_id' => $tag_id
            //     ]);
            // }
        }else{
            M_video_tag::where('video_id',$id)->delete();
        }

        if($request-> save_list == 'on'){
           return redirect('admin/video/') -> with('alert','Lưu thành công');
        }elseif($request-> save_new == 'on'){
           return redirect('admin/video/new') -> with('alert','Lưu thành công');
        }elseif($request-> save_edit == 'on'){
           return redirect('admin/video/edit/'.$id) -> with('alert','Lưu thành công');
        }

    }

     public function get_post_del($id){
        $this->authorize('post_edit');
        $video = M_video::where('id',$id)->first();

         //   xoa anh
         if($video -> img  != '' or $video -> img != null){
            while(file_exists('images/video/'.Auth::user()->id.$video -> img)){
               unlink('images/video/'.Auth::user()->id.$video -> img) ;
            }
         }
        M_video::where('id',$id) -> delete();
        return redirect()-> back() -> with('alert','Bạn đã xóa thành công');
     }

     public function get_change_status($id){
        $this->authorize('post_edit');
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
