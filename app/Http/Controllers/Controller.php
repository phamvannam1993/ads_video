<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use DB, Auth;
use Closure;
use App\Model\M_menu;
use App\Model\M_menu_type;
use App\Model\M_cat;
use App\Model\M_video;
use App\Model\M_question;
use App\Model\M_answer;
use App\Model\M_video_cat;
use App\Model\M_video_live;
use App\Model\M_slide_course;
use App\Model\M_post;
use App\Model\M_post_cat;
use App\Model\M_course;
use App\Model\M_user_point;
use App\Model\M_user_type;
use App\Model\M_user_course;
use App\Model\M_comment;
use App\Model\M_tinh;
use App\Model\M_huyen;
use App\Model\M_slide;
use App\Model\M_slide_img;
use App\Model\M_learning_roadmap;
use App\Model\M_learning_roadmap_lesson;
use App\Model\M_config;
use App\Model\M_exercise;
use App\Model\M_user_student_group;
use App\Model\M_exercise_question;
use App\Model\M_course_post;
use App\Model\User;
use Carbon\Carbon;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    	function __construct(Request $request){
        $menu = M_menu::orderby('orderby','asc')->where('menu_type_id',1)->where('status','on')->get();
        view()->share('menu',$menu);
        $slide_top_c = M_config::where('name','banner')->first();
        $slide_top = M_slide_img::where('slide_id',$slide_top_c->value)->get();
        view()->share('slide_top',$slide_top);

        $slide_partner_c = M_config::where('name','partner')->first();
        $slide_partner = M_slide_img::where('slide_id',$slide_partner_c->value)->get();
        view()->share('slide_partner',$slide_partner);

        // menu khoa hoc
        $menu_khoa_hoc = M_menu::where('menu_type_id', 3)->get();
        view()->share('menu_khoa_hoc',$menu_khoa_hoc);
        // menu an pham
        $menu_an_pham = M_menu::where('menu_type_id', 4)->get();
        view()->share('menu_an_pham',$menu_an_pham);

        $menu_gioi_thieu = M_menu::where('menu_type_id', 5)->get();
        view()->share('menu_gioi_thieu',$menu_gioi_thieu);

        $menu_ho_tro = M_menu::where('menu_type_id', 6)->get();
        view()->share('menu_ho_tro',$menu_ho_tro);

        $menu_thu_vien = M_menu::where('menu_type_id', 7)->get();
        view()->share('menu_thu_vien',$menu_thu_vien);

        $menu_mxh = M_menu::where('menu_type_id', 8)->get();
        view()->share('menu_mxh',$menu_mxh);

        $menu_tin_tuc = M_menu::where('menu_type_id', 9)->get();
        view()->share('menu_tin_tuc',$menu_tin_tuc);

        $menu_lien_he = M_menu::where('menu_type_id', 10)->get();
        view()->share('menu_lien_he',$menu_lien_he);

        $config = M_config::get();
        view()->share('config',$config);
    }

    public function info_user(){
        $course_id =  38;
        $course = M_course::where('id',$course_id)->first();

        $video = M_video::where('course_id', $course_id)->first();
        $video_id =  $video->id;
        $tong_diem = M_question::where('video_id',$video_id)->where('course_id', $course_id)->get()->sum('point_true');
        $title = 'Trang chủ';
        $key = '';
        $des = 'Điền thông tin';
        $page = 'info_user';

        return view('frontend/info_user',['tong_diem' => $tong_diem, 'page' => $page, 'title'=>$title,'key'=>$key,'des'=>$des]);
    }
    public function get_home(){
        if(Auth::user()){
            if(Auth::user() -> user_type_id != '1'){
                Auth::logout();
            }
        }


        $uid = $this->gen_uuid();

        if(!Auth::user()){
            $user = new User;
            $user -> email = $uid;
            $user -> password = bcrypt('aiwow@123@');
            $user -> user_type_id = 5;
            $user -> name = '';
            $user -> tel = '';
            $user -> status = 'off';
            $user -> point_knowledge = 0;
            $user -> point_deepview = 0;

            $user -> save();

            // dang ky hoc vien
            $user_course = new M_user_course;
            $user_course -> user_id = $user->id;
            $user_course -> course_id = 38;
            $user_course -> type = 'auto_regis_course';
            $user_course -> save();


            Auth::loginUsingId($user->id, true);
        }

        $title = 'Trang chủ';
        $key = '';
        $des = 'Quảng cáo video';
        $page = 'home';
        $hide_footer = 'on';
        return view('frontend/home',['hide_footer'=>$hide_footer, 'page' => $page, 'title'=>$title,'key'=>$key,'des'=>$des]);

    }
    public function get_vq(){
        if(Auth::user()){
            if(Auth::user() -> user_type_id != '1'){
                Auth::logout();
            }
        }
        $uid = $this->gen_uuid();

        if(!Auth::user()){
            $user = new User;
            $user -> email = $uid;
            $user -> password = bcrypt('aiwow@123@');
            $user -> user_type_id = 5;
            $user -> name = '';
            $user -> tel = '';
            $user -> status = 'off';
            $user -> point_knowledge = 0;
            $user -> point_deepview = 0;

            $user -> save();

            // dang ky hoc vien
            $user_course = new M_user_course;
            $user_course -> user_id = $user->id;
            $user_course -> course_id = 38;
            $user_course -> type = 'auto_regis_course';
            $user_course -> save();


            Auth::loginUsingId($user->id, true);
        }
        $course_id =  38;
        $course = M_course::where('id',$course_id)->first();

        $video = M_video::where('course_id', $course_id)->first();
        $video_id =  $video->id;

        $time_view = M_user_course::where('video_id',$video_id)->where('user_id', Auth::user()->id)->where('type','video')->first();

        if($time_view){
            $time_view = $time_view->time;
        }else{
            $time_view = 0;
        }


        $user_course = M_user_course::where('user_id',Auth::user()->id)->where('course_id',$video->course_id)->where('video_id',$video_id)->where('type','video')->first();
        if(!$user_course){
            $user_course = new M_user_course;
            $user_course -> user_id = Auth::user()->id;
            $user_course -> course_id = $video->course_id;
            $user_course -> video_orderby = $video->orderby;
            $user_course -> time = 0;
            $user_course -> time_percent = 0;
            $user_course -> time_total = 0;
            $user_course -> video_id = $video_id;
            $user_course -> type = 'video';
            $user_course -> save();
        }

        $view =  $video -> view;
        $video -> view = $view +1;
        $video -> save();

        if($video == ''){return 'Link không tồn tại';}

        $question_list = M_question::where('video_id',$video_id)->whereIn('question_type',['essay','choice'])->orderby('id','asc')->get()->groupBy(['time_display']);
        $question_button_list = M_question::where('video_id',$video_id)->where('question_type','button')->orderby('id','asc')->get();
        $video_relate = M_video::where('course_id',$video->course_id)->where('id','!=',$video_id)->where('status','on')->get();
        $comment_list = M_comment::where('video_id',$video->id)->where('parent_id',0)->where('status','on')->orderby('id','desc')->paginate(20);
        $time_display_list = M_question::where('video_id',$video_id)->where('question_type','button')->orderby('id','asc')->get()->pluck('time_display')->toArray();
        $tong_diem = M_question::where('video_id',$video_id)->where('course_id', $course_id)->get()->sum('point_true');

        if($video->title_seo == ''){
            $title = $video->title;
        }else{
            $title = $video->title_seo;
        }
        if($video->des_seo == ''){
            $des = $video->title;
        }else{
            $des = $video->des_seo;
        }
        //key
        $key = $video->key_seo;

       return view('frontend/ads',['time_display_list' =>$time_display_list, 'tong_diem' => $tong_diem, 'time_view' =>$time_view, 'course' =>$course, 'question_list' => $question_list,'comment_list' =>$comment_list,  'question_button_list' =>$question_button_list,  'video_relate'=>$video_relate,  'title'=>$title,'key'=>$key,'des'=>$des,  'video' =>$video]);
    }

    public function gen_uuid() {
        return sprintf( '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            // 32 bits for "time_low"
            mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff ),

            // 16 bits for "time_mid"
            mt_rand( 0, 0xffff ),

            // 16 bits for "time_hi_and_version",
            // four most significant bits holds version number 4
            mt_rand( 0, 0x0fff ) | 0x4000,

            // 16 bits, 8 bits for "clk_seq_hi_res",
            // 8 bits for "clk_seq_low",
            // two most significant bits holds zero and one for variant DCE1.1
            mt_rand( 0, 0x3fff ) | 0x8000,

            // 48 bits for "node"
            mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff )
        );
    }


    public function post_regis_ads(Request $request){
        if(!Auth::user()){
            return redirect('')->width('alert','Bạn chưa đăng nhập');
        }

        $user = User::where('id',Auth::user()->id)->first();
        if($user -> status == 'off'){
            if( $user ->user_type_id == '5'){
                $user -> email = $request ->tel;
                $user -> password = bcrypt('aiwow@123@');
            }
            $user -> name = $request -> name;
            $user -> tel = $request -> tel;
            $user -> skill = $request -> skill;
            $user -> nation = $request -> nation;
            $user -> work = $request -> work;
            $user -> mien = $request -> mien;
            $user -> save();
        }

        return redirect('/info-user'.'#nhan_thuong_Modal')->with('alert', '');
    }
    public function get_regis_ads(){


        return view('frontend/regis_ads',[ 'key'=> '','des'=> '',  'title' => 'Đăng ký']);
    }
    public function get_cat($url){
        $cat = M_cat::where('url',$url)->first();
        $course_list = M_course::where('cat_id',$cat->id)->where('status','on')->orderby('id','desc')->paginate(24);
        $key = $cat->key;
        if($cat->title_seo == ''){
            $title = $cat->title;
        }else{
            $title = $cat->title_seo;
        }
        if($cat->des_seo == ''){
            $des = $cat->des;
        }else{
            $des = $cat->des_seo;
        }
        $index_meta = 'INDEX, FOLLOW';
        return view('frontend/cat',['page_type'=>'cat','cat'=>$cat, 'course_list'=>$course_list, 'index_meta'=>$index_meta,'des'=>$des,'key'=>$key,'title'=>$title]);
    }
    public function get_course($id){
        // luu video da xem
        $course = M_course::find($id);
        $video_list = M_video::where('course_id',$course->id)->where('status','on')->orderby('id','asc')->get();
        $check_user_course = '';
        if(Auth::user()){
            $check_user_course = M_user_course::where('user_id', Auth::user()->id)->where('course_id', $id)->where('type','course')->first();
        }

        $key = '';
        if($course->title_seo == ''){
            $title =$course->title;
        }else{
            $title = $course->title_seo;
        }
        if($course->des_seo == ''){
            $des = $course->des;
        }else{
            $des = $course->des_seo;
        }
        $index_meta = 'INDEX, FOLLOW';
        return view('frontend/course',['page_type'=>'course','course'=>$course, 'check_user_course' => $check_user_course,  'video_list'=>$video_list, 'index_meta'=>$index_meta,'des'=>$des,'key'=>$key,'title'=>$title]);
    }



    public function get_video($course_id, $video_id){
        $video = M_video::where('id',$video_id)->first();
        $course = M_course::find($video->course_id);
        $time_view = M_user_course::where('video_id',$video_id)->where('user_id', Auth::user()->id)->where('type','video')->first();
        if($time_view){
            $time_view = $time_view->time;
        }else{
            $time_view = 0;
        }
        if(!Auth::user()){
            $back = asset('khoa-hoc/'.$course_id.'/video/'.$video_id);
            return redirect('auth/login?back='.$back)->with('alert','Bạn vui lòng đăng nhập để xem khóa học');
        }else{

            $user_course = M_user_course::where('user_id',Auth::user()->id)->where('course_id',$video->course_id)->where('video_id',$video_id)->where('type','video')->first();
            if(!$user_course){
                $user_course = new M_user_course;
                $user_course -> user_id = Auth::user()->id;
                $user_course -> course_id = $video->course_id;
                $user_course -> video_orderby = $video->orderby;
                $user_course -> time = 0;
                $user_course -> time_percent = 0;
                $user_course -> time_total = 0;
                $user_course -> video_id = $video_id;
                $user_course -> type = 'video';
                $user_course -> save();
            }
        }
        // kiem tra dang ky hoa hoc chua
        $user_course = M_user_course::where('user_id',  Auth::user()->id)->where('course_id', $course_id)->where('video_id', 0)->first();
        if(!$user_course){
            return redirect('khoa-hoc/'.$course_id.'#noti_Modal')->with('alert_error','Bạn chưa đăng ký khóa học này');
        }

        if($video -> orderby > 1){
            // video dau tien
            $video_first = M_video::where('user_id',$video->user_id)->where('course_id',$video->course_id)->where('orderby',1)->first();
            // kiem tra video xem da hoc chua
            $user_course_check = M_user_course::where('video_id',$video_id)->where('user_id',Auth::user()->id)->where('course_id',$video->course_id)->where('video_orderby',$video->orderby)->first();
            // neu chua hoc
            if($user_course_check->time == 0){
                $video_orderby_pre = $video->orderby - 1;
                // kiem tra video truoc hoc chua
                $user_course_pre = M_user_course::where('user_id',Auth::user()->id)->where('course_id',$video->course_id)->where('video_orderby',$video_orderby_pre)->first();
                if(isset($user_course_pre->time_percent)){
                    $user_course_pre_percent = $user_course_pre->time_percent;

                    // neu thoi gian video truoc hoc nho hon 90
                    if($user_course_pre_percent <  90){
                        return redirect('khoa-hoc/'.$course_id.'/video/'.$video_first->id.'#noti_Modal')->with('alert_error','Bạn chưa học xong video trước');
                    }
                }else{
                    return redirect('khoa-hoc/'.$course_id.'/video/'.$video_first->id.'#noti_Modal')->with('alert_error','Bạn chưa học xong video trước');
                }
            }
        }

        $view =  $video -> view;
        $video -> view = $view +1;
        $video -> save();

        if($video == ''){return 'Link không tồn tại';}

        $question_list = M_question::where('video_id',$video_id)->whereIn('question_type',['essay','choice'])->orderby('id','asc')->get()->groupBy(['time_display']);
        $question_button_list = M_question::where('video_id',$video_id)->where('question_type','button')->orderby('id','asc')->get();
        $video_relate = M_video::where('course_id',$video->course_id)->where('id','!=',$video_id)->where('status','on')->get();
        $comment_list = M_comment::where('video_id',$video->id)->where('parent_id',0)->where('status','on')->orderby('id','desc')->paginate(20);
        // $point = M_user_point::where('user_id',Auth::user()->id)->where('video_id',$video->id)->where('new','true')->get();

        if($video->title_seo == ''){
            $title = $video->title;
        }else{
            $title = $video->title_seo;
        }
        if($video->des_seo == ''){
            $des = $video->title;
        }else{
            $des = $video->des_seo;
        }
        //key
        $key = $video->key_seo;

       return view('frontend/video',['time_view' =>$time_view, 'course' =>$course, 'question_list' => $question_list,'comment_list' =>$comment_list,  'question_button_list' =>$question_button_list,  'video_relate'=>$video_relate,  'title'=>$title,'key'=>$key,'des'=>$des,  'video' =>$video]);
    }





    public function get_account(Request $request){
        $type = $request -> type;
        if(!$type){
            $type = 'setting';
        }
        return view('frontend/account',[ 'type' => $type, 'title'=> 'Cài đặt tài khoản','key'=>'','des'=> '',]);
    }
    public function post_change_password(Request $request){
        $user = User::find(Auth::user()->id);
         // check sua email
         $this -> validate($request,
         [
             'password' => 'required|min:6|max:38',
            //  'password_again' => 'required|same:password',
         ],
         [

            //  'password_again.same' => 'Bạn nhập lại mật khẩu mới không giống',
            //  'password_again.required' => 'Bạn chưa nhập lại mật khẩu mới',
             'password.required' => 'Ban chưa nhập mật khẩu',
             'password.min' => 'Mật khẩu phải từ 6 đến 38 ký tự',
             'password.max' => 'Mật khẩu phải từ 6 đến 38 ký tự',
        ]);
        // $password_old = bcrypt($user -> password_old);
        // $password_user_input = bcrypt($request -> password_old);
        // if($password_old != $password_user_input){
        //     return redirect() -> back() -> with('alert','Mật khẩu cũ không đúng');
        // }

        if($request -> password != ''){
            $user -> password = bcrypt($request -> password);
        }
        $user -> save();
        return redirect() -> back() -> with('alert','Bạn cập nhật thành công');
    }
    public function post_account(Request $request){
        $this -> validate($request,
        [
            'name' => 'required|min:2|max:38',
            'img' => 'mimes:jpeg,bmp,png|max:2000',
        ],
        [

            'name.required' => 'Bạn chưa nhập họ tên',
            'name.min' => 'Họ tên quá ngắn, họ tên từ 2 - 38 ký tự',
            'name.max' => 'Họ tên quá dài, họ tên từ 2 - 38 ký tự',

            'img.mimes' => 'Ảnh phải có định dạng jpeg, bmp,png',
            'img.max' => '',
        ]);


        $user = User::find(Auth::user()->id);
        $user -> tel = $request -> tel;
        $user -> name = $request -> name;
        $user -> sex = $request -> sex;
        $user -> zoom_id = $request -> zoom_id;
        $user -> birthday = $request -> birthday;
        $user -> zalo_account = $request -> zalo_account;
        $user -> zalo_group = $request -> zalo_group;

        // image
        $media_path = 'media/'.Auth::user()->id.'/img/avatar/';
        if($request -> hasFile('img')){
            $img_file = $request -> file('img');
            if($user -> img){
                while(file_exists($media_path.$user->img)){
                    unlink($media_path.$user->img);
                }
            }

            $exten_img = $img_file -> getClientOriginalExtension();
            if($exten_img != 'webp' && $exten_img != 'jpg' && $exten_img != 'png' && $exten_img != 'jpeg' && $exten_img != 'JPEG' && $exten_img != 'PNG' && $exten_img != 'JPG') {
            return redirect()->back() -> with('alert','Lỗi, Bạn chỉ được chọn file ảnh có đuôi là .jpg, .png, .jpeg (phân biệt viết hoa và viết thường)');
            }
            $img = $img_file -> getClientOriginalName();

            $i=1;
            while(file_exists($media_path. $img)){
                if($i == 1){
                    $img = str_replace('.','-'.$i++.'.',$img);
                }else{
                    $a =$i-1;
                    $img = str_replace($a.'.',$i++.'.',$img);
                }
            }
            $img_file->move($media_path,$img);
            User::where('id',Auth::user()->id) -> update(['img'=>$img]);
        }

        $user -> save();

        return redirect() -> back() -> with('alert','Bạn cập nhật thành công');
    }

    public function post_comment(Request $request){
        $back = $request->back;
        if(!Auth::user()){
            return redirect($back.'#video_comment')->with('alert','Bạn chưa đăng nhập');
        }
        $comment = new M_comment;
        $comment -> content = $request -> content;
        $comment -> video_id = $request -> video_id;
        $comment -> course_id = $request -> course_id;
        $comment -> teacher_id = $request -> teacher_id;
        $comment -> user_id = Auth::user()->id;
        $comment -> parent_id = $request -> parent_id;
        $comment -> review = $request -> review;
        $comment -> comment_type = $request -> comment_type;
        $comment -> status = 'on';
        $comment -> save();

        return redirect($back.'#video_comment')->with('alert','Bạn đã đánh giá thành công');
    }

    public function register_course(Request $request){
        $course_id = $request -> course_id;
        if(!Auth::user()){
            return  redirect()->back()->withFragment('#noti_Modal')->with('alert_error','Bạn vui lòng đăng nhập trước khi đăng ký khóa học');
        }
        $user_course = M_user_course::where('user_id',  Auth::user()->id)->where('course_id', $course_id)->where('video_id', 0)->first();
        if(!$user_course){
            $user_course = new M_user_course;
        }
        $user_course -> user_id = Auth::user()->id;
        $user_course -> course_id = $course_id;
        $user_course -> type = 'course';
        $user_course -> save();

        return  redirect()->back()->withFragment('#noti_Modal')->with('alert','Bạn đã đăng ký khóa học thành công');
    }

    public function get_search(Request $request){
        $type = $request -> type;
        $keyword = $request -> keyword;

        if($type == 'course'){
            $course_list = M_course::where('name','like',"%$keyword%")->get();
            $title = 'khóa học';
        }else{
            $course_list = '';
            $title = '';
        }

        return view('frontend/search',[ 'course_list' =>$course_list, 'keyword' =>$keyword, 'title'=> 'Tìm kiếm '.$title.' theo từ khóa "'.$keyword.'"','key'=>'','des'=> '',]);

    }



    public function get_scores(Request $request, $course_id){
        $course_id = $request -> course_id;
        return ;


        return view('frontend/scores',['attendance_question' => $attendance_question, 'lesson' =>$lesson,  'week_of_course' =>$week_of_course, 'course'=>$course, 'title'=> 'Điểm danh: '.$course->name,'key'=>'','des'=> '',]);

    }


    public function get_huyen($tinh_id){
        $huyen_list = M_huyen::where('tinh_id',$tinh_id)->get();
        echo '<option value="">Tất cả huyện</option>';
        foreach($huyen_list as $huyen){
           echo '<option value="'.$huyen->id.'">'.$huyen->name.'</option>';
        }
    }

    public function check_user_course_func($user_id, $course_id){
        $course = M_user_course::where('user_id', $user_id)->where('course_id', $course_id)->first();
        if(!$course){
            return false;
        }
        return  true;
    }
}
