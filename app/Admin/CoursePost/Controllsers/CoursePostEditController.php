<?php namespace App\Admin\CoursePost\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_course;
use App\Model\M_course_post;
use App\Model\M_course_post_type;
 
use Auth;
use DB;

class CoursePostEditController extends Controller {
    public function get_course_post_edit(Request $request,$id){
        $this->authorize('post_edit');
        $post = M_course_post::where('id',$id)->first();
        $course_post_type_list = M_course_post_type::get();
        $course_list = M_course::get();
        $title = 'Sửa: '.$post->title;
        $course_id = $request->course_id;
        return view('CoursePost::post_edit',['course_id'=>$course_id, 'course_list'=>$course_list, 'course_post_type_list' => $course_post_type_list, 'post'=>$post, 'title' => $title]);
     }


    public function post_course_post_edit(Request $request, $id){
         $this->authorize('post_edit');

        $this -> validate($request,
            [
                'title' => 'required',
                'url' => 'required',
                'img' => 'max:2250'
            ],
            [
                'title.required' => 'Bạn chưa nhập tiêu đề',
                'url.required' => 'Đường dẫn (URL) bắt buộc phải có',
                'img.max' => 'Kích ảnh đại diện chỉ bé hơn 2Mb'
            ]);

         $post = M_course_post::find($id);

        if($request -> del_img == 'del_img'){
            $post = M_course_post::find($id);
            if($post -> img){
               while(file_exists('images/course_post/'.$post->img)){
                  unlink('images/course_post/'.$post->img);
               }
            }
            M_course_post::where('id',$id) -> update(['img'=> '']);
        }
        if($request -> hasFile('img')){
            $img_file = $request -> file('img');
            if($post -> img){
                while(file_exists('images/course_post/'.$post->img)){
                    unlink('images/course_post/'.$post->img);
                }
            }

            $exten_img = $img_file -> getClientOriginalExtension();
            if($exten_img != 'webp' && $exten_img != 'jpg' && $exten_img != 'png' && $exten_img != 'jpeg' && $exten_img != 'JPEG' && $exten_img != 'PNG' && $exten_img != 'JPG') {
            return redirect()->back() -> with('alert','Lỗi, Bạn chỉ được chọn file ảnh có đuôi là .jpg, .png, .jpeg (phân biệt viết hoa và viết thường)');
            }
            $img = $img_file -> getClientOriginalName();

            $i=1;
            while(file_exists('images/course_post/'.$img)){
                if($i == 1){
                    $img = str_replace('.','-'.$i++.'.',$img);
                }else{
                    $a =$i-1;
                    $img = str_replace($a.'.',$i++.'.',$img);
                }
            }
            $img_file->move('images/course_post/',$img);
            M_course_post::where('id',$id) -> update(['img'=>$img]);
        }

         $post -> title = $request -> title;
        $post -> title_seo = $request -> title_seo;
        $post -> key_seo = $request -> key_seo;
        $post -> content = $request -> content;
        $post -> des_seo = $request -> des_seo;
        $post -> des = $request -> des;
        $post -> course_id = $request -> course_id;
        $post -> status = $request -> status;
        $post -> user_id = Auth::user() -> user_id;

        $post -> type = $request -> type;
        $post -> save();

        $post_check = M_course_post::where('url',$request -> url)->first();
        if(isset($post_check -> url )){
           if($post_check -> id == $id){
              $post_url = $request -> url;
           }else{
              $post_url = $request -> url.'-'.$id;
           }
        }else{
           $post_url = $request -> url;
        }
        M_course_post::where('id',$id)->update(['url' => $post_url]);

         

        if($request-> save_list == 'on'){
           return redirect('admin/course-post/?course_id='.$request -> course_id) -> with('alert','Lưu thành công');
        }elseif($request-> save_new == 'on'){
           return redirect('admin/course-post/new?course_id='.$request -> course_id) -> with('alert','Lưu thành công');
        }elseif($request-> save_edit == 'on'){
           return redirect('admin/course-post/edit/'.$id.'?course_id='.$request -> course_id) -> with('alert','Lưu thành công');
        }

    }

     public function get_course_post_del($id){
        $this->authorize('post_edit');
        $post = M_course_post::where('id',$id)->first();

         //   xoa anh
         if($post -> img  != '' or $post -> img != null){
            while(file_exists('images/course_post/'.$post -> img)){
               unlink('images/course_post/'.$post -> img) ;
            }
         }
        M_course_post::where('id',$id) -> delete();
        return redirect()-> back() -> with('alert','Bạn đã xóa thành công');
     }

     public function get_change_status($id){
        $this->authorize('post_edit');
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
