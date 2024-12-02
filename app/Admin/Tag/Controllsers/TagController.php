<?php namespace App\Admin\Tag\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_tag;
use Auth;
use DB;

class TagController extends Controller {

    public function index() {
        $this->authorize('tag_view');
        $tag_list = M_tag::orderby('created_at', 'desc')->get();

        return view('Tag::index', ['tag_list'=> $tag_list, 'title'=>'Tag']);
    }
    public function get_tag_new(Request $request) {
        $this->authorize('tag_edit');
        $tag_list = M_tag::orderby('created_at', 'desc')->get();
        return view('Tag::new', [ 'tag_list'=> $tag_list, 'title'=>'Thêm Tag']);
    }

    public function post_tag_new(Request $request) {
        $this->authorize('tag_edit');
        $this ->validate($request,
            [ 'name'=> 'required',
            'url'=> 'required',
            ],
            [ 'name.required'=> 'Bạn chưa nhập Tag',
            'url.required'=> 'Bạn chưa có URL',
            ]);

        if($request -> canon=='on') {
            $canon='on';
        }
        else {
            $canon='off';
        }

        $tag = new  M_tag;
        $tag -> name =  $request -> name;
        $tag -> des_seo = $request-> des_seo;
        $tag -> des = $request-> des;
        $tag -> key_seo = $request -> key_seo;
        $tag -> title_seo = $request -> title_seo;
        $tag -> parent_id = $request -> parent_id;
        $tag -> type = $request -> type;
        $tag -> status = 'on';
        $tag -> save();

        $tag_check= M_tag::where('url', $request -> url)->first();

        if($tag_check=='') {
            $tag_url=$request ->url;
        }
        else {
            $tag_url=$request ->url.'-'.$tag->id;
        }

        M_tag::where('id', $tag->id)->update(['url'=> $tag_url]);
        return redirect('admin/tag') ->with('alert', 'Thêm thành công');
    }

// sua
    public function get_tag_edit(Request $request, $id) {
        $this->authorize('tag_edit');
        $tag = M_tag::find($id);
        $tag_list = M_tag::orderby('created_at', 'desc')->get();
        return view('Tag::edit', [ 'tag_list'=> $tag_list,'tag'=> $tag, 'title'=>'Thêm Tag']);
    }

    public function post_tag_edit(Request $request, $tag_id) {
        $this->authorize('tag_edit');

        $this ->validate($request,
            [ 'name'=> 'required',
            'url'=> 'required',
            ],
            [ 'name.required'=> 'Bạn chưa nhập Tag',
            'url.required'=> 'Bạn chưa gõ URL',
        ]);

        $tag = M_tag::find($tag_id);

        $tag -> name = $request -> name;
        $tag -> parent_id = $request -> parent_id;
        $tag -> des_seo = $request-> des_seo;
        $tag -> des = $request-> des;
        $tag -> key_seo = $request -> key_seo;
        $tag -> title_seo = $request -> title_seo;
        $tag -> type = $request -> type;
        $tag -> status = 'on';
        $tag -> save();

        $tag_check= M_tag::where('url', $request -> url)->first();

        if(isset($tag_check -> url)) {

            if($tag_check -> id==$tag_id) {
                $tag_url=$request ->url;
            }

            else {
                $tag_url=$request ->url.'-'.$tag_id;
            }
        }

        else {
            $tag_url=$request ->url;
        }

        M_tag::where('id', $tag_id)->update(['url'=> $tag_url]);

        return redirect('admin/tag') ->with('alert', 'Sửa thành công');
    }
// xoa
    public function get_tag_del($id){
        $this->authorize('tag_edit');

        $tag_child = M_tag::where('parent_id',$id)->delete();
        $tag =  M_tag::where('id',$id)->first();
        if($tag -> img  != '' or $tag -> img != null){
            while(file_exists('source/tag/'.$tag->img)){
               unlink('source/tag/'.$tag->img) ;
            }
         }
         $tag->delete();

        return redirect()-> back() -> with('alert','Bạn đã xóa thành công');
    }

    //thay doi status
    public function get_change_status($id) {
        $this->authorize('tag_edit');
        $tag = M_tag::where('id', $id)->first();

        if($tag -> status != 'on') {
            M_tag::where('id', $id)->update(['status'=> 'on']);
        }
        else {
            M_tag::where('id', $id)->update(['status'=> 'off']);
        }
        return redirect() ->back() ->with('alert', 'Bạn đã thay đổi thành công');
    }

}
