<?php namespace App\Admin\Exercise\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_course;
use App\Model\M_exercise;
use App\Model\M_exercise_page;
use App\Model\M_exercise_question;
use App\Model\M_exercise_answer;
use Auth;
use DB;

class PageController extends Controller {

    public function index(Request $request) {
         $this->authorize('exercise_edit');
        $page_id = $request->page_id;
        $course_id = $request->course_id;
        $exercise_id = $request->exercise_id;
        $exercise = M_exercise::find($exercise_id);
        $course = M_course::find($course_id);
        $course_list = M_course::get();
        if(Auth::user()->user_type_id == 4){
            $course_list = M_course::where('user_id',Auth::user()->id)->get();
        }
        $page = M_exercise_page::find($page_id);
        $type = $request->type;
        $page_list = M_exercise_page::orderby('created_at', 'desc')->where('course_id',$course_id)->where('exercise_id',$exercise_id);
        if(Auth::user()->user_type_id == 4){
            $page_list =  $page_list->where('user_id',Auth::user()->id);
        }

        $page_list =  $page_list->get();
        $page_list_count =  $page_list->count();

        $question_list = M_exercise_question::where('status','on')->where('page_id',$page_id)->get();

        return view('Exercise::page/question', ['type' => $type, 'page_list_count' =>$page_list_count,'exercise' =>$exercise, 'exercise_id' =>$exercise_id,  'question_list'=>$question_list, 'course' =>$course,'course_id' =>$course_id, 'page_id' =>$page_id,  'page' =>$page, 'page_list'=> $page_list, 'course_list'=> $course_list, 'title'=>'Câu hỏi']);
    }
    public function post_page(Request $request) {
        $this->authorize('course_edit');
        $this -> validate($request,
            [
                'name' => 'required',
                'img' => 'max:2250'
            ],
            [
                'name.required' => 'Bạn chưa nhập tiêu đề',
                'img.max' => 'Kích ảnh đại diện chỉ bé hơn 2Mb'
            ]);
            $id = $request -> page_id;
            $type = $request -> type;
            $course_id = $request -> course_id;
            if($id){
                $page = M_exercise_page::find($id);
            }else{
                $page = new M_exercise_page;
            }
            $exercise_id = $request -> exercise_id;
            $page -> name = $request -> name;
            $page -> des = $request -> des;
            $page -> status = $request -> status;
            $page -> user_id = Auth::user() -> id;
            $page -> course_id =  $request -> course_id;
            $page -> exercise_id =  $request -> exercise_id;
            $page -> orderby =  $request -> orderby;
            $page -> save();

            $media_path = 'media/'.Auth::user()->id.'/img/page/';
            if($request -> del_img == 'del_img'){
                $page = M_exercise_page::find($id);
                if($page -> img){
                   while(file_exists($media_path.$page->img)){
                      unlink($media_path.$page->img);
                   }
                }
                M_exercise_page::where('id',$id) -> update(['img'=> '']);
            }

            if($request -> hasFile('img')){
                $img_file = $request -> file('img');
                if($page -> img){
                    while(file_exists($media_path.$page->img)){
                        unlink($media_path.$page->img);
                    }
                }

                $exten_img = $img_file -> getClientOriginalExtension();
                if($exten_img != 'avif' && $exten_img != 'webp' && $exten_img != 'jpg' && $exten_img != 'png' && $exten_img != 'jpeg' && $exten_img != 'JPEG' && $exten_img != 'PNG' && $exten_img != 'JPG') {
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
                M_exercise_page::where('id',$page->id) -> update(['img'=>$img]);
            }

            $page -> save();

            return redirect('admin/exercise/page/?course_id='.$course_id.'&exercise_id='.$exercise_id.'&page_id='.$page->id.'&type='.$type) -> with('alert','Lưu thành công');

    }



    public function get_page_del(Request $request){

         $this->authorize('exercise_edit');
        $id = $request -> page_id;
        $course_id = $request -> course_id;
        M_exercise_answer::where('page_id',$id)->delete();
        M_exercise_question::where('page_id',$id)->delete();
        M_exercise_page::where('id',$id)->delete();

        $page_first = M_exercise_page::first();
        if($page_first){
            $url = asset('admin/exercise/page?course_id='.$course_id.'&page_id='.$page_first->id);
        }else{
            $url = asset('admin/exercise/page?course_id='.$course_id);
        }
        return redirect($url)->with('alert','Bạn đã xóa thành công');
    }


}
