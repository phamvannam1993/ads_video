<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_user_gift;
use App\Model\M_gift;


class GiftController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function get_gift_list(Request $request){
        if($request->id){
            $gift = M_gift::find($request->id);
        }else{
            $gift = M_gift::get();
        }
        
        $result = array(
            'message' => 'success',
            'img_url' => asset('editor/img/gift/')
        );
      
        return response()->json( $result);
    }
 
    public function get_user_gift(Request $request){
        $user_id = $request->user_id;
        $app_id = $request->app_id;
        $gift_id = $request->gift_id;
        $percent = $request->percent;
        $user_gift = M_user_gift::where('user_id',$user_id)->where('app_id',$app_id)->where('gift_id',$gift_id)->first();

        $gift = M_gift::find($gift_id);
        $result = array(
            'message' => 'success',
            'user_gift' => $user_gift,
            'gift' => $gift,
            'img_url' => asset('editor/img/gift/'),
        );

        return response()->json($result);
    }

    public function post_user_gift(Request $request){
        $user_id = $request->user_id;
        $app_id = $request->app_id;
        $gift_id = $request->gift_id;
        $percent = $request->percent;

        $user_gift = M_user_gift::where('user_id',$user_id)->where('app_id',$app_id)->where('gift_id',$gift_id)->first();
        if($user_gift){
            $user_gift -> percent = $percent;
        }else{
            $user_gift = new M_user_gift;
            $user_gift -> percent = $percent;
            $user_gift -> app_id = $app_id;
            $user_gift -> user_id = $user_id;
            $user_gift -> gift_id = $gift_id;
        }

        $user_gift -> save();
      
        return response()->json(true);
    }
 


}
