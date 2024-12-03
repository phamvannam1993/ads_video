<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Hash;
use Auth;
use Mail;
use App\Model\User;
use Validator;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';


    public function get_login(Request $request){
        $title = 'Đăng nhập';

        return view('login',[ 'title'=>$title]);
    }


    public function post_login(LoginRequest $request) {
        $login = [
            'email' => $request-> email,
            'password' => $request-> password,
            'status' => 'on',
        ];

        if (Auth::attempt($login)) {
            if(Auth::user()->user_type_id == 1){
                return redirect('admin/dashboard');
            } 
            
            return redirect('');


        } else {
            return redirect()->back()->with('alert', 'Email hoặc Password không chính xác');
        }
    }

    public function get_logout(){
        Auth::logout();
        return redirect('');
    }

}
