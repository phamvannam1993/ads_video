<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use DB, Auth;
use App\Model\User;
use App\Model\M_menu;
use App\Model\M_menu_type;
use App\Model\M_exercise;
use App\Model\M_exercise_question;
use App\Model\M_exercise_page;
use App\Model\M_exercise_result;
use App\Model\M_exercise_answer;
use App\Model\M_slide;
use App\Model\M_slide_img;
use App\Model\M_config;
use App\Model\M_course;
use App\Model\M_course_save;

class ExerciseController extends BaseController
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

    public function get_exercise(Request $request, $course_id){
        $course = M_course::find($course_id);
        $type = $request->type;
        if(!$type){
             return redirect('khoa-hoc/'.$course_id.'/exercise?type=exercise');
        }
        $exercise_list = M_exercise::where('course_id',$course_id)->where('type',$type)->get();
        $title_name = '';

        if($type == 'exercise'){
            $title_name = 'Bài tập ngày';
        }

        if($type == 'challenge'){
            $title_name = 'Thử thách tuần';
        }

        if($type == 'support'){
            $title_name = 'Hỗ trợ';
        }

        $title = $title_name.' khóa học: '.$course->name;

        $des = '';
        $key = '';
        $index_meta = 'INDEX, FOLLOW';


        return view('frontend/exercise',['exercise_list' => $exercise_list, 'type' =>$type,  'course'=>$course, 'index_meta'=>$index_meta,'title'=>$title,'key'=>$key,'des'=>$des]);
    }

    public function get_exercise_detail(Request $request, $course_id, $exercise_id){
        $course = M_course::find($course_id);
        $page_order = $request->page_order;
        $exercise = M_exercise::where('id', $exercise_id)->first();

        $page = M_exercise_page::where('course_id',$course_id)->where('exercise_id',$exercise_id )->where('orderby',$page_order)->first();
        if(!$page){
            return redirect()->back()->withFragment('#noti_Modal')->with('alert_error', 'Câu hỏi đang được cập nhật câu hỏi');
        }
        if(!$page){
            $page = M_exercise_page::where('course_id',$course_id)->where('exercise_id',$exercise_id )->first();
        }
        $page_list = M_exercise_page::where('course_id',$course_id)->where('exercise_id',$exercise_id )->get();
        $question_list = M_exercise_question::where('course_id',$course_id)->where('exercise_id', $exercise_id)->where('page_id',$page->id)->get();

        $title = 'Bài tập '.$course->name;
        $des = '';
        $key = '';
        $index_meta = 'INDEX, FOLLOW';


        return view('frontend/exerciseDetail',['exercise' => $exercise, 'question_list' => $question_list, 'page_list' => $page_list, 'page' =>$page, 'course'=>$course, 'index_meta'=>$index_meta,'title'=>$title,'key'=>$key,'des'=>$des]);
    }

    public function post_exercise_reply(Request $request){
        $question_id = $request->question_id;
        if(!$question_id){
            return response()->json('Không tìm thấy id câu hỏi');
        }
        $question = M_exercise_question::find($question_id);

        $course_id = $question->course_id;
        $page_id = $question->page_id;
        $exercise_id = $question->exercise_id;
        $exercise = M_exercise::where('id', $exercise_id) -> first();
        $value = $request -> value;
        $right_answer_id = '';
        $right_answer = 'false';
        $right_answer_db = M_exercise_answer::where('question_id', $question_id) -> where('right_answer','true') -> get();
        // kiem tra cau dung
        foreach($right_answer_db as $answer_check){
            if($value == $answer_check->id){
                $right_answer = 'true';
                break;
            }
        }

        $right_answer_id_db = $right_answer_db->pluck('id')->toArray();
        if($right_answer_id_db){
            $right_answer_id = json_encode($right_answer_id_db);
        }

        $result = M_exercise_result::where('question_id', $question_id)->first();
        if(!$result){
            $result = new M_exercise_result;
        }
        $result -> course_id = $course_id;
        $result -> exercise_id = $exercise_id;
        $result -> question_id = $question_id;
        $result -> lesson_id = $exercise->lesson_id;
        $result -> page_id = $page_id;
        $result ->  user_id = Auth::user()->id;
        $result -> question_type = $question -> question_type;
        $result -> type = $exercise->type;
        $result -> status = 'on';
        $result -> right_answer_id = $right_answer_id;
        $result -> right_answer = $right_answer;
        $result -> result = $value;

        $result -> save();

        //bao luu
        if($exercise->type == 'bao_luu') {
            $this->bao_luu(Auth::user()->id, $exercise_id, $course_id);
        }

        return response()->json($result);

    }
    public function bao_luu($user_id, $exercise_id, $course_id ){

        $user = User::where('id', $user_id)->first();

        $course_save = M_course_save::where('course_id', $course_id)->where('user_id', $user_id)->where('exercise_id', $exercise_id)->first();
        if(!$course_save){
            $course_save = new M_course_save;
        
            $course_save -> user_id = $user_id;
            $course_save -> course_id = $course_id;
            $course_save -> exercise_id = $exercise_id;
            $course_save -> status = 'off';
            $course_save -> name = $user->name;
            $course_save -> email_2 = $user->email_2;
            $course_save -> email = $user->email;
            $course_save -> tel = $user->tel;
            $course_save -> code = $user->code;
            $course_save -> save();
        }
    }

    public function post_exercise_reply_file(Request $request){
        $question_id = $request->question_id;
        if(!$question_id){
            return response()->json('Không tìm thấy id câu hỏi');
        }
        $question = M_exercise_question::find($question_id);
        $course_id = $question->course_id;
        $page_id = $question->page_id;
        $exercise_id = $question->exercise_id;
        $exercise = M_exercise::find( $exercise_id);
        $right_answer = '';
        $right_answer_id = M_exercise_answer::where('question_id', $question_id) -> where('right_answer','true') -> get()->pluck('id')->toArray();
        if($right_answer){
            $right_answer = json_encode($right_answer_id);
        }

        $result = M_exercise_result::where('question_id',$question_id)->first();
        if(!$result){
            $result = new M_exercise_result;
        }
        $result -> course_id = $course_id;
        $result -> exercise_id = $exercise_id;
        $result -> question_id = $question_id;
        $result -> page_id = $page_id;
        $result -> user_id =  Auth::user()->id;
        $result -> question_type = $question -> question_type;
        $result -> type = $exercise->type;
        $result -> status = 'on';
        $result -> right_answer = $right_answer;


         $media_path = 'media/'.Auth::user()->id.'/'.$question -> question_type.'/exercise_reply/';
         $size = '';
        if($request -> hasFile('file')){
            if($result -> result){
                while(file_exists($media_path.$result->result)){
                    unlink($media_path.$result->result);
                }
            }

            $img_file = $request -> file('file');
            $exten_img = $img_file -> getClientOriginalExtension();
            $size = $img_file->getSize();

            if($exten_img != 'webp' && $exten_img != 'jpg' && $exten_img != 'png' && $exten_img != 'jpeg' && $exten_img != 'doc' && $exten_img != 'docx' && $exten_img != 'ppt' && $exten_img != 'pptx' && $exten_img != 'pdf' && $exten_img != 'exl' && $exten_img != 'exls' && $exten_img != 'mp4' && $exten_img != 'MP4' && $exten_img != 'mov' ) {
            return redirect()->back() -> with('alert','Lỗi, Bạn chỉ được tải được file ảnh, pdf và video map4)');
            }
            $file = $img_file -> getClientOriginalName();
            $i=1;
            while(file_exists($media_path.$file)){
                if($i == 1){
                    $file = str_replace('.','-'.$i++.'.',$file);
                }else{
                    $a =$i-1;
                    $file = str_replace($a.'.',$i++.'.',$file);
                }
            }
            $img_file->move($media_path,$file);
        }else{
            $file = '';
        }
        $result -> result = $file;
        $result -> file_size = $size;

        $result -> save();


        return response()->json($result);

    }
    // get ket qua 1 cqau tra loi
    public function exercise_user_reply(Request $request){
        $question_id = $request -> question_id;
        $question = M_exercise_question::find($question_id);
        $reply = M_exercise_result::where('question_id',$question_id)->first();
        if($reply){
            return response()->json([
                "result_b" => 'true',
                "question_id" => $question_id,
                "result" => $reply -> result,
                "question_type" => $question -> question_type,
                "user_id" => $reply -> user_id,
            ]);
        }else{
            return response()->json([
                "result_b" => 'false',
            ]);
        }
    }
}
