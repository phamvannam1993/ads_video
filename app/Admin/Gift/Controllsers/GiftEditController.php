<?php namespace App\Admin\Gift\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_gift;
use Auth;
use DB;

class GiftEditController extends Controller {
    public function get_gift_edit(Request $request,$id){
        $this->authorize('editor');
        $gift = M_gift::where('id',$id)->first();

        $title = 'Sửa quà tặng';


        return view('Gift::edit',[    'gift'=>$gift,'title' => $title]);
     }


    public function post_gift_edit(Request $request,$id){
        $this->authorize('editor');
        $this -> validate($request,
            [
                'name' => 'required',
                'img' => 'max:2250'
            ],
            [
                'name.required' => 'Bạn chưa nhập tên',
                'img.max' => 'Kích ảnh đại diện chỉ bé hơn 2Mb'
            ]);

           $gift =  M_gift::find($id);
           $gift -> user_id = Auth::user()->id;
           $gift -> name = $request -> name;
           $gift -> status = $request -> status;
            $media_path = 'editor/img/gift/';


            if($request -> del_img == 'del_img'){
                $gift = M_gift::find($id);
                if($gift -> img){
                   while(file_exists($media_path.$gift->img)){
                      unlink($media_path.$gift->img);
                   }
                }
                M_gift::where('id',$id) -> update(['img'=> '']);
            }
            if($request -> hasFile('img')){
                $img_file = $request -> file('img');
                if($gift -> img){
                    while(file_exists($media_path.$gift->img)){
                        unlink($media_path.$gift->img);
                    }
                }

                $exten_img = $img_file -> getClientOriginalExtension();
                if($exten_img != 'pdf' && $exten_img != 'PDF' && $exten_img != 'docx' && $exten_img != 'doc' && $exten_img != 'webp' && $exten_img != 'jpg' && $exten_img != 'png' && $exten_img != 'jpeg' && $exten_img != 'JPEG' && $exten_img != 'PNG' && $exten_img != 'JPG') {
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
                M_gift::where('id',$gift->id) -> update(['img'=>$img]);
            }




            $gift -> save();
            return redirect('admin/gift') -> with('alert','Lưu thành công');

    }

     public function get_gift_del($id){
        $this->authorize('editor');
        $gift = M_gift::where('id',$id)->first();
        $media_path = 'editor/img/gift/';

         //   xoa anh
        if($gift -> img  != '' or $gift -> img != null){
            while(file_exists($media_path.$gift -> img)){
               unlink($media_path.$gift -> img) ;
            }
        }

        M_gift::where('id',$id) -> delete();
        return redirect()-> back() -> with('alert','Bạn đã xóa thành công');
     }

     public function get_change_status($id){
        $this->authorize('editor');
        $gift = M_gift::where('id',$id)->first();

        if($gift -> status != 'on'){
           M_gift::where('id',$id)->update(['status' => 'on']);
        }
        else{
           M_gift::where('id',$id)->update(['status' => 'off']);
        }
        return redirect() -> back() -> with('alert','Bạn đã thay đổi thành công');
     }
}
