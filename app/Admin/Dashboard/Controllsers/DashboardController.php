<?php
namespace App\Admin\Dashboard\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Auth;

class DashboardController extends Controller{

    public function index(Request $request){
        if(Auth::user()->user_type_id !=' 1'){
            return redirect('');
        }
        return view('Dashboard::dashboard',[ 'title'=>'Hệ thống quản lý giáo dục']);
    }

}
