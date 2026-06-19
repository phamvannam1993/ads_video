<?php namespace App\Admin\Cat\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_cat;
use Auth;
use DB;

class CatController extends Controller {

    public function index() {
        $this->authorize('cat_view');
        $cat_list = M_cat::orderby('created_at', 'desc')->get();

        return view('Cat::index', ['cat_list'=> $cat_list, 'title'=>'Danh mục']);
    }
    public function get_cat_new(Request $request) {
        $this->authorize('cat_edit');
        $cat_list = M_cat::orderby('created_at', 'desc')->get();
        return view('Cat::new', [ 'cat_list'=> $cat_list, 'title'=>'Thêm danh mục']);
    }

    public function post_cat_new(Request $request) {
        $this->authorize('cat_edit');
        $this ->validate($request,
            [ 'name'=> 'required',
            'url'=> 'required',
            ],
            [ 'name.required'=> 'Bạn chưa nhập danh mục',
            'url.required'=> 'Bạn chưa có URL',
            ]);

        if($request -> canon=='on') {
            $canon='on';
        }
        else {
            $canon='off';
        }

        $cat = new  M_cat;
        $cat -> name =  $request -> name;
        $cat -> des_seo = $request-> des_seo;
        $cat -> des = $request-> des;
        $cat -> key_seo = $request -> key_seo;
        $cat -> title_seo = $request -> title_seo;
        $cat -> parent_id = $request -> parent_id;
        $cat -> type = $request -> type;
        $cat -> status = 'on';
        $cat -> save();

        $cat_check= M_cat::where('url', $request -> url)->first();

        if($cat_check=='') {
            $cat_url=$request ->url;
        }
        else {
            $cat_url=$request ->url.'-'.$cat->id;
        }

        M_cat::where('id', $cat->id)->update(['url'=> $cat_url]);
        return redirect('admin/cat') ->with('alert', 'Thêm thành công');
    }

// sua
    public function get_cat_edit(Request $request, $id) {
        $this->authorize('cat_edit');
        $cat = M_cat::find($id);
        $cat_list = M_cat::orderby('created_at', 'desc')->get();
        return view('Cat::edit', [ 'cat_list'=> $cat_list,'cat'=> $cat, 'title'=>'Thêm danh mục']);
    }

    public function post_cat_edit(Request $request, $cat_id) {
        $this->authorize('cat_edit');

        $this ->validate($request,
            [ 'name'=> 'required',
            'url'=> 'required',
            ],
            [ 'name.required'=> 'Bạn chưa nhập danh mục',
            'url.required'=> 'Bạn chưa gõ URL',
        ]);

        $cat = M_cat::find($cat_id);

        $cat -> name = $request -> name;
        $cat -> parent_id = $request -> parent_id;
        $cat -> des_seo = $request-> des_seo;
        $cat -> des = $request-> des;
        $cat -> key_seo = $request -> key_seo;
        $cat -> title_seo = $request -> title_seo;
        $cat -> type = $request -> type;
        $cat -> status = 'on';
        $cat -> save();

        $cat_check= M_cat::where('url', $request -> url)->first();

        if(isset($cat_check -> url)) {

            if($cat_check -> id==$cat_id) {
                $cat_url=$request ->url;
            }

            else {
                $cat_url=$request ->url.'-'.$cat_id;
            }
        }

        else {
            $cat_url=$request ->url;
        }

        M_cat::where('id', $cat_id)->update(['url'=> $cat_url]);

        return redirect('admin/cat') ->with('alert', 'Sửa thành công');
    }
// xoa
    public function get_cat_del($id){
        $this->authorize('cat_edit');

        $cat_child = M_cat::where('parent_id',$id)->delete();
        $cat =  M_cat::where('id',$id)->first();
        if($cat -> img  != '' or $cat -> img != null){
            while(file_exists('source/cat/'.$cat->img)){
               unlink('source/cat/'.$cat->img) ;
            }
         }
         $cat->delete();

        return redirect()-> back() -> with('alert','Bạn đã xóa thành công');
    }

    //thay doi status
    public function get_change_status($id) {
        $this->authorize('cat_edit');
        $cat = M_cat::where('id', $id)->first();

        if($cat -> status != 'on') {
            M_cat::where('id', $id)->update(['status'=> 'on']);
        }
        else {
            M_cat::where('id', $id)->update(['status'=> 'off']);
        }
        return redirect() ->back() ->with('alert', 'Bạn đã thay đổi thành công');
    }

}
