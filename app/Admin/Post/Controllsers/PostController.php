<?php namespace App\Admin\Post\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_post;
use App\Model\M_post_cat;
use App\Model\M_post_type;
use App\Model\M_cat;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class PostController extends Controller {

    public function index(Request $request,$post_type){
        $this->authorize('post_view');
        //danh sach danh muc
        $cat_list = M_cat::get();
        $post_type = M_post_type::where('url',$post_type)->first();

        if(isset($request->display)){
            if($request->cat == 'all'){
               $post =  M_post::where('post_type_id',$post_type->id)->orderBy('id','desc');
            }else{
               $post_cat = M_post_cat::where('cat_id',$request->cat)->pluck('post_id')->toArray();
               $post = M_post::wherein('id',$post_cat);
            }
            if($request->search){
               $post = $post->where('title','like',"%$request->search%");
            }
            $post = $post->paginate($request->display);
        }else{
            $post =  M_post::where('post_type_id',$post_type->id)->orderBy('id','desc')->paginate(50);
        }

        return view('Post::index',['post_type'=>$post_type,'search'=>$request->search,'cat'=>$request->cat,'display'=>$request->display,'cat_list'=>$cat_list,'post' => $post,'title'=>'Danh sách bài viết']);

     }



    public function post_action(Request $request,$post_type){
      $this->authorize('post_edit');

      if($request-> action == 'del'){
         M_post::wherein('id',$request->check)->delete();
      }elseif($request-> action == 'status'){
         foreach($request->check as $id){
            $status_post = M_post::find($id);
            if($status_post->status == 'on'){
               M_post::where('id',$id)->update(['status'=>'off']);
            }else{
               M_post::where('id',$id)->update(['status'=>'on']);
            }

         }
      }

      return redirect()->back()->with('alert','Bạn đã xóa thành công');
    }

     //thay doi status
     public function get_change_status($post_type,$id){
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
