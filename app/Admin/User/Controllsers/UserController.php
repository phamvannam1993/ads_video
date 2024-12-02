<?php namespace App\Admin\User\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\User;
use App\Model\M_tinh;
use App\Model\M_user_type;
use App\Model\M_user_course;
use App\Model\M_course;

use Auth;
use DB;
use Carbon\Carbon;

class UserController extends Controller {

    public function index(Request $request){
        $this->authorize('user_view');
        $user_list = User::orderBy('created_at','desc');
        if($request->type_id){
            $type_id = $request->type_id;
            $user_list =  $user_list -> where('user_type_id',$type_id);
            $user_type = M_user_type::find($type_id);
            $user_type_name = $user_type->name;
        }else{
            $user_type_name = '';
            $type_id = '';
        }
        $user_type_list = M_user_type::get();

        $user_list =  $user_list->paginate(25);
        $title = 'Thành viên '.$user_type_name;

      return view('User::index',['type_id'=>$type_id,'title'=>$title,'user_list'=>$user_list,'user_type_name'=>$user_type_name,'user_type_list'=>$user_type_list]);
    }
    public function get_user_add_course(Request $request, $id){
        $this->authorize('user_edit');
        $course_list = M_course::get();
        $user = User::find($id);
        $back = $request->back;
        $user_course = M_user_course::where('user_id', $id)->get();
        if(!$back){
            $back = 'admin/user?type_id=5';
        }
        $title = 'Thêm khóa học:'. $user->name;

      return view('User::user_add_course',['user_course' => $user_course, 'back' => $back, 'course_list'=>$course_list, 'user' => $user, 'title'=>$title]);
    }

   public function post_user_add_course(Request $request, $id){
        $user = User::find($id);
        $course_id_list = $request -> course_id;
         if(!$request -> course_id){
            return redirect()->back()->with('alert_error','Bạn phải chọn 1 khóa học ');
        }
        foreach($course_id_list as $course_id){
            $user_course = M_user_course::where('user_id', $id)->where('course_id', $course_id)->where('video_id', 0)->first();
            if(!$user_course){
                $user_course = new M_user_course;
            }
            $user_course -> user_id = $id;
            $user_course -> course_id = $course_id;
            $user_course -> type = 'course';
            $user_course -> save();
        }

        return redirect()->back()->with('alert','Bạn đã thêm học viên thành công');
   }
    public function get_user_new(Request $request){
        $this->authorize('user_edit');
        $type_id = $request->type_id;
        $user_type_list = M_user_type::get();

        $title = 'Thêm Thành viên ';

      return view('User::user_new',['type_id'=>$type_id, 'title'=>$title, 'user_type_list'=>$user_type_list]);
    }

   public function post_user_new (Request $request){
        $this->authorize('user_edit');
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

        $birthday  = Carbon::parse($request -> birthday);


        $user = new User;
        $user -> email = $request -> email;
        $user -> password = bcrypt($request -> password);
        $user -> user_type_id = $request -> user_type_id;
        $user -> name = $request -> name;
        $user -> tel = $request -> tel;
        $user -> status = $request -> status;
        $user -> code = $request -> code;
        $user -> sex = $request -> sex;
        $user -> birthday = $birthday;

        if($request -> hasFile('img')){
            $img_file = $request -> file('img');
            $exten_img = $img_file -> getClientOriginalExtension();
            if($exten_img != 'jpg' && $exten_img != 'png' && $exten_img != 'jpeg' && $exten_img != 'JPEG' && $exten_img != 'PNG' && $exten_img != 'JPG') {
            return redirect()->back() -> with('alert','Lỗi, Bạn chỉ được chọn file ảnh có đuôi là .jpg, .png, .jpeg (phân biệt viết hoa và viết thường)');
            }
            $img = $img_file -> getClientOriginalName();
            $folder = str_replace([':','.','/'],'_',$web->sub.$web->name);
            $i=1;
            while(file_exists('images/user/'.$img)){
            if($i == 1){
                $img = str_replace('.','-'.$i++.'.',$img);
            }else{
                $a =$i-1;
                $img = str_replace($a.'.',$i++.'.',$img);
            }
            }
            $img_file->move('images/user/',$img);

        }else{
            $img = '';
        }
        $user -> img = $img;
        $user -> save();

        return redirect('admin/user?type_id='.$user->user_type_id)  -> with('alert','Thêm thành viên thành công');
   }

    public function get_user_edit(Request $request,$id){
        $this->authorize('user_edit');
        $user = User::find($id);
        $user_type_list = M_user_type::get();
        $type_id = $request->type_id;
        $title = 'Sửa Thành viên ';
        $tinh_list = M_tinh::get();
        $back = $request->back;
        if(!$back){
            $back = 'admin/user?type_id='.$type_id;
        }

      return view('User::user_edit',['tinh_list' => $tinh_list, 'back' =>$back, 'type_id'=>$type_id, 'title'=>$title,'user'=>$user, 'user_type_list'=>$user_type_list]);
    }

    public function post_user_edit (Request $request,$id){
        $this->authorize('user_edit');

      //sua thong tin co ban
        $user = User::find($id);
         // check sua email
            $this -> validate($request,
            [
               'email' => 'required|unique:users,email,'.$user->id,
            'name' => 'required|min:2|max:38',
            ],
            [
               'email.required' => 'Bạn chưa nhập email thành viên',
               'email.unique' => 'Email thành viên đã tồn tại',



               'name.required' => 'Bạn chưa nhập họ tên',
               'name.min' => 'Họ tên quá ngắn, họ tên từ 2 - 38 ký tự',
               'name.max' => 'Họ tên quá dài, họ tên từ 2 - 38 ký tự',
            ]);
         // checkbox neu sua mat khau
        if($request -> changepass == 'on'){
            if($request -> password != ''){
               $user -> password = bcrypt($request -> password);
            }
        }
        $user -> email = $request -> email;
        $user -> remember_token = $request -> _token;
        $user -> name = $request -> name;
        $user -> tel = $request -> tel;
        $user -> status = $request -> status;
        $user -> code = $request -> code;

        $user -> tel_zalo = $request->tel_zalo;
        $user -> name_zalo = $request->name_zalo;
        $user -> sex = $request->sex;
        $birthday  = Carbon::parse($request -> birthday);
        $user -> birthday = $birthday;
        $user -> tinh_id = $request->tinh_id;
        $tinh_name = '';
        $tinh = M_tinh::where('id', $request->tinh_id)->first();
        if($tinh){
            $tinh_name = $tinh->name;
        }
        $user -> tinh_name = $tinh_name;
        $user -> mien = $request->mien;
        $user -> nation = $request->nation;
        $user -> work = $request->work;
        $user -> skill = (string)$request->skill;
        $user -> wage = $request->wage;
      $user -> study_type = $request->study_type;
        $user -> sex = $request->sex;
        $user -> old_ranger = $request->old_ranger;
        $user -> marital_status = $request->marital_status;
        $user -> course_source = $request->course_source;
        $user -> course_list = json_encode($request->course_list);

         //sua anh
        if($user-> img){
            while(file_exists('images/user/'.$user->img)){
                unlink('images/user/'.$user->img);
            }
        }
        $img = '';

        if($request -> hasFile('img')){
            while(file_exists('images/user/'.$user->img)){
                unlink('images/user/'.$user->img);
            }

            $img_file = $request -> file('img');
            $exten_img = $img_file -> getClientOriginalExtension();
            if($exten_img != 'jpg' && $exten_img != 'png' && $exten_img != 'jpeg' && $exten_img != 'JPEG' && $exten_img != 'PNG' && $exten_img != 'JPG') {
            return redirect()->back() -> with('alert','Lỗi, Bạn chỉ được chọn file ảnh có đuôi là .jpg, .png, .jpeg (phân biệt viết hoa và viết thường)');
            }
            $img = $img_file -> getClientOriginalName();

            $i=1;
            while(file_exists('images/user/'.$img)){
                if($i == 1){
                    $img = str_replace('.','-'.$i++.'.',$img);
                }else{
                    $a =$i-1;
                    $img = str_replace($a.'.',$i++.'.',$img);
                }
            }
            $img_file->move('images/user',$img);
        }



      $user -> save();
      return redirect('admin/user?type_id='.$user->user_type_id)  -> with('alert','Thêm thành viên thành công');
    }
    //thay doi status
    public function get_change_status($id){
        $this->authorize('user_edit');
        $user = User::find($id);
        if($id != '1'){
            if($user -> status != 'on'){
                $user -> status = 'on';
                $user -> save();
                return redirect()-> back() -> with('alert','Bạn đã thay đổi thành công');
            }
            else{
                $user -> status = 'off';
                $user -> save();
                return redirect()-> back() -> with('alert','Bạn đã thay đổi thành công');
            }
        }else{
            return redirect()-> back() -> with('alert_error','Bạn không được quyền thay đổi trạng thái của root này');
        }
    }

    public function get_user_del($id){
        $this->authorize('user_edit');
      $user = User::find($id);

      if($user -> avatar){
            while(file_exists("images/user/".$user -> avatar)){
               unlink("images/user/".$user -> avatar);
            }
         }
      $user -> delete();

         return redirect()->back() -> with('alert','Bạn xóa thành viên thành công');

    }

}
