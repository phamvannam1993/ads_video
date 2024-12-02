<?php namespace App\Admin\Gift\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_gift;
use Illuminate\Database\Eloquent\Model;
use Auth;


class GiftController extends Controller {

    public function index(Request $request){
        $this->authorize('editor');
        //danh sach khoa hoc
        $gift_list = M_gift::orderby('id','asc');

 
        $gift_list = $gift_list->paginate(20);


        return view('Gift::index',['gift_list' =>$gift_list,  'search'=>$request->search, 'title'=>'Danh quà tặng']);

     }


}
