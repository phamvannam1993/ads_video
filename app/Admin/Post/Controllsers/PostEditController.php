<?php namespace App\Admin\Post\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_post;
use App\Model\M_post_cat;
use App\Model\M_post_type;
use App\Model\M_post_tag;
use App\Model\M_cat;
use App\Model\M_tag;
use App\Model\M_gift_code;
use App\Model\M_slide_img;
use App\Model\M_file;
use Auth;
use DB;

class PostEditController extends Controller {
    public function get_post_edit(Request $request,$post_type_url,$id){
        $this->authorize('post_edit');
        $post = M_post::where('id',$id)->first();
        $cat = M_cat::orderby('created_at','desc')->get();
        $post_type = M_post_type::where('url',$post_type_url)->first();
        $tag_list = M_tag::where('status','on')->get();
         $title = 'Sửa: '.$post->title;

        return view('Post::post_edit',['tag_list'=>$tag_list,  'post_type'=>$post_type,'post'=>$post,'cat' => $cat,'title' => $title]);
     }


    public function post_post_edit(Request $request,$post_type_url,$id){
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

        $post_type = M_post_type::where('url',$post_type_url)->first();
        $post = M_post::find($id);

        if($request -> del_img == 'del_img'){
            $post = M_post::find($id);
            if($post -> img){
               while(file_exists('images/post/'.$post->img)){
                  unlink('images/post/'.$post->img);
               }
            }
            M_post::where('id',$id) -> update(['img'=> '']);
        }
        if($request -> hasFile('img')){
            $img_file = $request -> file('img');
            if($post -> img){
                while(file_exists('images/post/'.$post->img)){
                    unlink('images/post/'.$post->img);
                }
            }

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
            M_post::where('id',$id) -> update(['img'=>$img]);
        }


        $post -> title = $request -> title;
        $post -> title_short = $request -> title_short;
        $post -> title_seo = $request -> title_seo;
        $post -> key_seo = $request -> key_seo;
        $post -> content = $request -> content;
        $post -> des_seo = $request -> des_seo;
        $post -> des = $request -> des;
        $post -> vari = json_encode($request -> vari);
        $post -> resu = json_encode($request -> resu);
        $post -> formula_des = $request -> formula_des;
        $post -> formula_display = $request -> formula_display;
        $post -> unit = $request -> unit;
        $post -> unit_val = $request -> unit_val;
        $post -> formula = $request -> formula;
        $post -> status = $request -> status;
        $post -> user_id = Auth::user() -> user_id;
        $post -> post_type_id = $post_type->id;
        $post -> group_id = $request -> group_id;
        $post -> formula_type = $request -> formula_type;
        $post -> result_type = $request -> result_type;
        $post -> save();

        $post_check = M_post::where('url',$request -> url)->first();
        if(isset($post_check -> url )){
           if($post_check -> id == $id){
              $post_url = $request -> url;
           }else{
              $post_url = $request -> url.'-'.$id;
           }
        }else{
           $post_url = $request -> url;
        }
        M_post::where('id',$id)->update(['url' => $post_url]);

        //them danh muc
        if($request-> cat){
            //xoa ban hien tai
            M_post_cat::where('post_id',$id)->delete();
            foreach($request-> cat as $cat_id){
                M_post_cat::insert([
                'post_id' => $id,
                'cat_id' => $cat_id
                ]);
            }
        }else{
            M_post_cat::where('post_id',$id)->delete();
        }
        //them tag
        if($request-> tag){
            //xoa ban hien tai
            M_post_tag::where('post_id',$id)->delete();
            foreach($request-> tag as $tag_id){
                M_post_tag::insert([
                'post_id' => $id,
                'tag_id' => $tag_id
                ]);
            }
        }else{
            M_post_tag::where('post_id',$id)->delete();
        }

        if($request-> save_list == 'on'){
           return redirect('admin/post/'.$post_type_url) -> with('alert','Lưu thành công tin tức');
        }elseif($request-> save_new == 'on'){
           return redirect('admin/post/'.$post_type_url.'/new') -> with('alert','Lưu thành công tin tức');
        }elseif($request-> save_edit == 'on'){
           return redirect('admin/post/'.$post_type_url.'/edit/'.$id) -> with('alert','Lưu thành công tin tức');
        }

    }

     public function get_post_del($post_type,$id){
        $this->authorize('post_edit');
        $post = M_post::where('id',$id)->first();

         //   xoa anh
         if($post -> img  != '' or $post -> img != null){
            while(file_exists('images/post/'.$post -> img)){
               unlink('images/post/'.$post -> img) ;
            }
         }
        M_post::where('id',$id) -> delete();
        return redirect()-> back() -> with('alert','Bạn đã xóa thành công');
     }

     public function get_change_status($post_type,$id){
        $this->authorize('post_edit');
        $post = M_post::where('id',$id)->first();

        if($post -> status == 'off'){
           M_post::where('id',$id)->update(['status' => 'on']);
        }
        elseif ($post -> status == 'on'){
           M_post::where('id',$id)->update(['status' => 'off']);
        }
        return redirect() -> back() -> with('alert','Bạn đã thay đổi thành công');
     }
}
