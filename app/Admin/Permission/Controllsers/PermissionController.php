<?php namespace App\Admin\Permission\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_Permission;

use Auth;
use DB;
use Carbon\Carbon;

class PermissionController extends Controller {

    public function index(Request $request){
        $this->authorize('permission_edit');
        $permission_list = M_permission::orderBy('created_at','desc');

        $permission_list =  $permission_list->paginate(25);
        $title = 'Quyền' ;

        return view('Permission::index',['title'=>$title,'permission_list'=>$permission_list]);
    }

    public function get_permission_new(Request $request){
        $this->authorize('permission_edit');


        $title = 'Thêm Quyền';

      return view('Permission::new',[ 'title'=>$title]);
    }

   public function post_permission_new (Request $request){
        $this->authorize('permission_edit');
        $this -> validate($request,
            [
                'name' => 'required',
                'title' => 'required',
            ],
            [
                'name.required' => 'Bạn chưa nhập tên quyền',
                'title.required' => 'Ban chưa nhập tiêu đề',
        ]);

        $permission = new M_permission;
        $permission -> title = $request -> title;
        $permission -> name = $request -> name;
        $permission -> type = 'web';
        $permission -> save();

        return redirect('admin/permission')  -> with('alert','Thêm quyền thành công');
   }



    public function get_permission_edit(Request $request,$id){
        $this->authorize('permission_edit');
        $permission = M_permission::find($id);
        $title = 'Sửa Quền';
        return view('Permission::edit',[ 'title'=>$title,'permission'=>$permission]);
    }

    public function post_permission_edit (Request $request,$id){
        $this->authorize('permission_edit');
        $permission = M_permission::find($id);
        $this -> validate($request,
            [
                'name' => 'required',
                'title' => 'required',
            ],
            [
             'name.required' => 'Bạn chưa nhập tên quyền',
             'title.required' => 'Ban chưa nhập tiêu đề',
        ]);
        $permission -> title = $request -> title;
        $permission -> name = $request -> name;
        $permission -> save();

        $permission -> save();
        return redirect('admin/permission')  -> with('alert','Thêm thành viên thành công');
    }


    public function get_permission_del($id){
        $this->authorize('permission_edit');
        $permission = M_permission::find($id);
        $permission -> delete();

        return redirect()->back() -> with('alert','Bạn xóa thành viên thành công');

    }

}
