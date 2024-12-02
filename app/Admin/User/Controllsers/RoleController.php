<?php namespace App\Admin\User\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\User;
use App\Model\M_user_type;
use App\Model\M_permission;
use App\Model\M_role;

use Auth;
use DB;
use Carbon\Carbon;

class RoleController extends Controller {

    public function get_permission(Request $request,$id){
        // $this->authorize('admin_user_view');
        $permission_list = M_permission::get();
        $user =  User::find($id);
        $user_type =  M_user_type::find($id);
        $title = 'Thêm quyền '.$user_type->name;

      return view('User::add_permission',['title'=>$title,'user'=>$user,'permission_list'=>$permission_list,'user_type_id'=>$id,'user_type' =>$user_type]);
    }
    public function get_role(Request $request,$id){
        // $this->authorize('admin_user_view');
        $permission = $request->permission;
        $role = M_role::where('user_type_id',$id)->where('permission',$permission)->first();
        if($role){
            echo $role->permission;
        }else{
            echo 0;
        }

    }

    public function get_add_permission(Request $request,$id){
        // $this->authorize('admin_user_view');
        $permission = $request->permission;
        $role = M_role::where('user_type_id',$id)->where('permission',$permission)->first();
        if($role){
            $role->delete();
            echo 'text-dark';
        }else{
            $role = new M_role;
            $role -> user_type_id = $id;
            $role -> permission = $request -> permission;
            $role -> save();
            echo 'text-success';
        }

    }

}
