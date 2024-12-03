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

class RegisterController extends Controller
{
    public function get_register(Request $request){


        $title = 'Đăng ký thành viên';
        return view('register',[ 'title'=>$title]);
    }

   public function post_register(Request $request){
         $this -> validate($request,
            [
                'email' => 'required|unique:users,email',
                'password' => 'required|min:6|max:38',
                'name' => 'required|min:2|max:38',
                'password_again' => 'required|same:password',
                'img' => 'mimes:jpeg,bmp,png|max:2000',
            ],
            [
                'email.required' => 'Bạn chưa nhập email thành viên',
                'email.unique' => 'Tên thành viên đã tồn tại',
                'email.email' => 'Bạn phải nhập đúng định dạng email ví dụ: info@webux.vn',

                'password.required' => 'Ban chưa nhập mật khẩu',
                'password.min' => 'Mật khẩu phải từ 6 đến 38 ký tự',
                'password.max' => 'Mật khẩu phải từ 6 đến 38 ký tự',

                'name.required' => 'Bạn chưa nhập họ tên',
                'name.min' => 'Họ tên quá ngắn, họ tên từ 2 - 38 ký tự',
                'name.max' => 'Họ tên quá dài, họ tên từ 2 - 38 ký tự',

                'password_again.required' => 'Ban chưa nhập lại mật khẩu',
                'password_again.same' => 'Mật khẩu nhập lại chưa khớp',
                'img.mimes' => 'Ảnh phải có định dạng jpeg, bmp,png',
                'img.max' => '',
        ]);

        if($request -> user_type_id == 4 or $request -> user_type_id  == 5) {
            $user = new User;
            $user -> email = $request -> email;
            $user -> password = bcrypt($request -> password);
            $user -> user_type_id = $request -> user_type_id;
            $user -> name = $request -> name;
            $user -> tel = $request -> tel;
            $user -> status = 'on';
            $user -> point_knowledge = 1000;
            $user -> point_deepview = 1000;

            $user -> save();

            return redirect('auth/login')  -> with('alert','Bạn đã đăng ký thành công');


        }else{
            return redirect('#registerModal')->with('alert','Thông tin đăng ký không đúng');
        }



   }

}
