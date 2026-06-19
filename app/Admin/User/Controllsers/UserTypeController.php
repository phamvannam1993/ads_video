<?php namespace App\Admin\User\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\User;
use App\Model\M_user_type;

use Auth;
use DB;
use Carbon\Carbon;

class UserTypeController extends Controller {

    public function get_user_type(Request $request){
        $this->authorize('user_view');
       
        $user_type_list = M_user_type::get();

         $title = 'Loại thành viên ';

      return view('User::user_type',[ 'title'=>$title,'user_type_list'=>$user_type_list]);
    }
   

}
