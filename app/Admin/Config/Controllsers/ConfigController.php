<?php namespace App\Admin\Config\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_config;
use App\Model\M_slide;
use App\Model\M_menu_type;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class ConfigController extends Controller {

    public function index(Request $request){
        $this->authorize('setting');

       $slide_list = M_slide::get();
       $menu_list = M_menu_type::get();
        $banner = M_config::where('name','banner')->first();
        if($banner){
            $banner = $banner->value;
        }
        $partner = M_config::where('name','partner')->first();
        if($partner){
            $partner = $partner->value;
        }
        $img_footer = M_config::where('name','img_footer')->first();
        if($img_footer){
            $img_footer = $img_footer->value;
        }
        $menu_footer_1 = M_config::where('name','menu_footer_1')->first();
        if($menu_footer_1){
            $menu_footer_1 = $menu_footer_1->value;
        }
        $menu_footer_2 = M_config::where('name','menu_footer_2')->first();
        if($menu_footer_2){
            $menu_footer_2 = $menu_footer_2->value;
        }
        $menu_footer_3 = M_config::where('name','menu_footer_3')->first();
        if($menu_footer_3){
            $menu_footer_3 = $menu_footer_3->value;
        }
        $menu_footer_4 = M_config::where('name','menu_footer_4')->first();
        if($menu_footer_4){
            $menu_footer_4 = $menu_footer_4->value;
        }
        $menu_footer_5 = M_config::where('name','menu_footer_5')->first();
        if($menu_footer_5){
            $menu_footer_5 = $menu_footer_5->value;
        }
        $address = M_config::where('name','address')->first();
        if($address){
            $address = $address->value;
        }
        $phone = M_config::where('name','phone')->first();
        if($phone){
            $phone = $phone->value;
        }
        $email = M_config::where('name','email')->first();
        if($email){
            $email = $email->value;
        }
        $company = M_config::where('name','company')->first();
        if($email){
            $company = $company->value;
        }
        $mst = M_config::where('name','mst')->first();
        if($mst){
            $mst = $mst->value;
        }
        $slogan = M_config::where('name','slogan')->first();
        if($slogan){
            $slogan = $slogan->value;
        }
        $web = M_config::where('name','web')->first();
        if($slogan){
            $web = $web->value;
        }



        return view('Config::index',['slogan' =>$slogan, 'web' =>$web, 'mst' =>$mst, 'company' =>$company, 'email' =>$email, 'phone' =>$phone, 'address' => $address, 'menu_footer_1' =>$menu_footer_1,'menu_footer_2' =>$menu_footer_2,'menu_footer_3' =>$menu_footer_3, 'menu_footer_4' =>$menu_footer_4,'menu_footer_5' =>$menu_footer_5,'menu_list' => $menu_list, 'img_footer' =>$img_footer, 'slide_list' =>$slide_list, 'partner'=>$partner, 'banner' =>$banner, 'title'=>'Cài đặt giao diện']);

     }
    public function post_save(Request $request){
        $this->authorize('setting');
        //danh sach danh muc
        M_config::where('name','banner')->update(['value' => $request->banner]);
        M_config::where('name','partner')->update(['value' => $request->partner]);
        // menu
        M_config::where('name','menu_footer_1')->update(['value' => $request->menu_footer_1]);
        M_config::where('name','menu_footer_2')->update(['value' => $request->menu_footer_2]);
        M_config::where('name','menu_footer_3')->update(['value' => $request->menu_footer_3]);
        M_config::where('name','menu_footer_4')->update(['value' => $request->menu_footer_4]);
        M_config::where('name','menu_footer_5')->update(['value' => $request->menu_footer_5]);
        M_config::where('name','address')->update(['value' => $request->address]);
        M_config::where('name','phone')->update(['value' => $request->phone]);
        M_config::where('name','email')->update(['value' => $request->email]);
        M_config::where('name','company')->update(['value' => $request->company]);
        M_config::where('name','mst')->update(['value' => $request->mst]);
        M_config::where('name','slogan')->update(['value' => $request->slogan]);
        M_config::where('name','web')->update(['value' => $request->web]);

        // hinh anh
        $img_footer =  M_config::where('name','img_footer')->first();
        if($request -> hasFile('img_footer')){
            if($img_footer -> value){
                while(file_exists('theme/config/'.$img_footer -> value)){
                    unlink('theme/config/'.$img_footer -> value);
                }
            }
            $img_file = $request -> file('img_footer');
            $exten_img = $img_file -> getClientOriginalExtension();
            if($exten_img != 'svg' &&  $exten_img != 'webp' && $exten_img != 'jpg' && $exten_img != 'png' && $exten_img != 'jpeg' && $exten_img != 'JPEG' && $exten_img != 'PNG' && $exten_img != 'JPG') {
            return redirect()->back() -> with('alert','Lỗi, Bạn chỉ được chọn file ảnh có đuôi là .jpg, .png, .jpeg (phân biệt viết hoa và viết thường)');
            }
            $img_footer = $img_file -> getClientOriginalName();


            $i=1;
            while(file_exists('theme/config/'.$img_footer)){
               if($i == 1){
                  $img = str_replace('.','-'.$i++.'.',$img_footer);
               }else{
                  $a =$i-1;
                  $img = str_replace($a.'.',$i++.'.',$img_footer);
               }
            }
            $img_file->move('theme/config/',$img_footer);
            M_config::where('name','img_footer')->update(['value' =>$img_footer]);

      }



       return redirect()->back()->with('alert','Bạn đã thay đổi cấu hình thành công');

     }



}
