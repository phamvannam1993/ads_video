<?php namespace App\Admin\Gift\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_gift;

use Auth;
use Storage;

class GiftNewController extends Controller {
    public function get_gift_new(){
        $this->authorize('editor');


        return view('Gift::new',[ 'title'=>'Thêm mới quà tặng']);
    }

    public function post_gift_new(Request $request) {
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

            $gift = new M_gift;
            $gift -> user_id = Auth::user()->id;
            $gift -> name = $request -> name;
            $gift -> status = $request -> status;
            $gift -> save();

            $media_path = 'editor/img/gift/';
            if($request -> hasFile('img')){
                $img_file = $request -> file('img');
                if($gift -> img){
                    while(file_exists($media_path.$gift->img)){
                        unlink($media_path.$gift->img);
                    }
                }

                $exten_img = $img_file -> getClientOriginalExtension();
                if($exten_img != 'pdf' && $exten_img != 'PDF' &&  $exten_img != 'docx' && $exten_img != 'doc' && $exten_img != 'webp' && $exten_img != 'jpg' && $exten_img != 'png' && $exten_img != 'jpeg' && $exten_img != 'JPEG' && $exten_img != 'PNG' && $exten_img != 'JPG') {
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
}
