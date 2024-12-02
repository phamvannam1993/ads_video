<?php namespace App\Admin\User\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\User;
use App\Model\M_user_type;
use App\Model\M_app;
use App\Model\M_role;

use Auth;
use DB;
use Carbon\Carbon;

class AppRoleController extends Controller {

    public function get_app_permission(Request $request, $id){
        // $this->authorize('admin_user_view');
        $app_permission_list = M_app::get();
        $user =  User::find($id);
        $type_id =  $request->type_id;
        $title = 'Thêm quyền: '.$user->email;

      return view('User::app_add_permission',['title'=>$title,'user'=>$user,'app_permission_list'=>$app_permission_list,'type_id'=>$type_id, 'user_id' => $id]);
    }
    public function get_app_role(Request $request,$id){
        // $this->authorize('admin_user_view');
        $permission = $request->permission;
        $role = M_role::where('user_id',$id)->where('permission',$permission)->first();
        if($role){
            echo $role->permission;
        }else{
            echo 0;
        }

    }

    public function get_app_add_permission(Request $request,$id){
        // $this->authorize('admin_user_view');
        $permission = $request->permission;
        $role = M_role::where('user_id',$id)->where('permission',$permission)->first();
        if($role){
            $role->delete();
            echo 'text-dark';
        }else{
            $role = new M_role;
            $role -> user_id = $id;
            $role -> permission = $request -> permission;
            $role -> save();
            echo 'text-success';
        }

    }

}
