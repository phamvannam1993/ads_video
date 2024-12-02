<?php namespace App\Admin\CoursePost\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_course;
use App\Model\M_course_post;
use App\Model\M_course_post_type;

use Auth;
use DB;
use Storage;

class CoursePostNewController extends Controller {
    public function get_course_post_new(Request $request){
        $this->authorize('post_edit');
        $course_list = M_course::get();
        $course_post_type_list = M_course_post_type::get();
        $course_id = $request->course_id;

        return view('CoursePost::post_new',['course_id'=>$course_id, 'course_list'=>$course_list,'course_post_type_list' => $course_post_type_list,  'title' => 'Thêm mới bài viết']);
    }



    // them moi
    public function post_course_post_new(Request $request){
        $this->authorize('post_edit');

        $this -> validate($request,
           [
              'title' => 'required',
              'url' => 'required',
              'img' => 'max:5250'
           ],
           [
              'title.required' => 'Bạn chưa nhập tiêu đề',
              'url.required' => 'Đường dẫn (URL) bắt buộc phải có',
              'img.max' => 'Kích ảnh đại diện chỉ bé hơn 5Mb'
           ]);


        if($request -> hasFile('img')){
            $img_file = $request -> file('img');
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
        }else{
            $img = '';
        }


         $post = new M_course_post;
         $post -> title = $request -> title;
         $post -> title_seo = $request -> title_seo;
         $post -> key_seo = $request -> key_seo;
         $post -> content = $request -> content;
         $post -> des_seo = $request -> des_seo;
         $post -> course_id = $request -> course_id;
         $post -> des = $request -> des;
         $post -> status = $request -> status;
         $post -> user_id = $request -> user_id;
         $post -> img = $img;
         $post -> type = $request -> type;
         $post -> save();
  

         $post_check = M_course_post::where('url',$request -> url)->first();
         if(isset($post_check -> url )){
            if($post_check -> id == $post->id){
              $post_url = $request -> url;
            }else{
              $post_url = $request -> url.'-'.$post->id;
           }
        }else{
          $post_url = $request -> url;
        }
        M_course_post::where('id',$post->id)->update(['url' => $post_url]);


       if($request-> save_list == 'on'){
           return redirect('admin/course-post?course_id='.$request -> course_id) -> with('alert','Lưu thành công');
        }elseif($request-> save_new == 'on'){
           return redirect('admin/course-post/new?course_id='.$request -> course_id) -> with('alert','Lưu thành công');
        }elseif($request-> save_edit == 'on'){
           return redirect('admin/course-post/edit/'.$post->id.'?course_id='.$request -> course_id) -> with('alert','Lưu thành công');
        }
     }

}
