<?php namespace App\Admin\Post\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_post;
use App\Model\M_post_type;
use App\Model\M_post_cat;
use App\Model\M_post_tag;
use App\Model\M_cat;
use App\Model\M_tag;

use Auth;
use DB;
use Storage;

class PostNewController extends Controller {
    public function get_post_new($post_type){
        $this->authorize('post_edit');
        $cat = M_cat::orderby('created_at','desc')->get();
        $post_type = M_post_type::where('url',$post_type)->first();
        $tag_list = M_tag::where('status','on')->get();
        return view('Post::post_new',['tag_list'=>$tag_list, 'post_type'=>$post_type,'cat'=>$cat,'title' => 'Thêm mới bài viết']);
    }



    // them moi
    public function post_post_new(Request $request,$post_type_url){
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
            while(file_exists('images/post/'.$img)){
                if($i == 1){
                    $img = str_replace('.','-'.$i++.'.',$img);
                }else{
                    $a =$i-1;
                    $img = str_replace($a.'.',$i++.'.',$img);
                }
            }
            $img_file->move('images/post/',$img);
        }else{
            $img = '';
        }

        $post_type = M_post_type::where('url',$post_type_url)->first();

         $post = new M_post;
         $post -> title = $request -> title;
         $post -> title_short = $request -> title_short;
         $post -> title_seo = $request -> title_seo;
         $post -> key_seo = $request -> key_seo;
         $post -> content = $request -> content;
         $post -> des_seo = $request -> des_seo;
         $post -> des = $request -> des;
         $post -> status = $request -> status;
         $post -> user_id = $request -> user_id;
         $post -> group_id = $request -> group_id;
         $post -> img = $img;
         $post -> post_type_id = $post_type->id;
         $post -> formula = $request -> formula;
         $post -> formula_type = $request -> formula_type;
         $post -> save();

        //them danh muc
        if($request-> cat){
            foreach($request-> cat as $cat_id){
               M_post_cat::insert([
                  'post_id' => $post->id,
                  'cat_id' => $cat_id
               ]);
            }
        }
        //them tag
        if($request->tag){
            foreach($request->tag as $tag_id){
               M_post_tag::insert([
                  'post_id' => $post->id,
                  'tag_id' => $tag_id
               ]);
            }
        }

         $post_check =M_post::where('url',$request -> url)->first();
         if(isset($post_check -> url )){
            if($post_check -> id == $post->id){
              $post_url = $request -> url;
            }else{
              $post_url = $request -> url.'-'.$post->id;
           }
        }else{
          $post_url = $request -> url;
        }
        M_post::where('id',$post->id)->update(['url' => $post_url]);


       if($request-> save_list == 'on'){
           return redirect('admin/post/'.$post_type_url) -> with('alert','Lưu thành công tin tức');
        }elseif($request-> save_new == 'on'){
           return redirect('admin/post/'.$post_type_url.'/new') -> with('alert','Lưu thành công tin tức');
        }elseif($request-> save_edit == 'on'){
           return redirect('admin/post/'.$post_type_url.'/edit/'.$post->id) -> with('alert','Lưu thành công tin tức');
        }
     }

}
