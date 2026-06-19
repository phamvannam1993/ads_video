<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_likes;
use App\Model\M_dislike;
class LikesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function get_like(Request $request){
        $user_id = $request -> user_id;
        $video_id = $request -> video_id;
        $like = M_likes::where('video_id',$video_id)->where('user_id',$user_id)->first();

        if($like){
            $like ->delete();
            $action = 'unlike';
        }else{
            // xoa ben dislike
            $dislike = M_dislike::where('video_id',$video_id)->where('user_id',$user_id)->delete();
            $new_like = new M_likes;
            $new_like -> video_id = $video_id;
            $new_like -> user_id = $user_id;
            $new_like ->save();
            $action = 'unlike';
        }
        $number_like = M_likes::where('video_id',$video_id)->get()->count();
        $number_dislike = M_dislike::where('video_id',$video_id)->get()->count();
        return response()->json([
            "result" => "success",
            "action" => $action,
            "number_like" => $number_like,
            "number_dislike" => $number_dislike
        ]);
    }
    public function get_user_like(Request $request){
        $user_id = $request -> user_id;
        $video_id = $request -> video_id;
        $like = M_likes::where('video_id',$video_id)->where('user_id',$user_id)->first();
        $number_like = M_likes::where('video_id',$video_id)->get()->count();
        $number_dislike = M_dislike::where('video_id',$video_id)->get()->count();
        if($like){
            $user_like = 'true';
        }else{
            $user_like =  'false';
        }

        return response()->json([
            "result" => "success",
            "user_like" => $user_like ,
            "number_like" => $number_like,
            "number_dislike" => $number_dislike
        ]);


    }
    public function get_dislike(Request $request){
        $user_id = $request -> user_id;
        $video_id = $request -> video_id;
        $dislike = M_dislike::where('video_id',$video_id)->where('user_id',$user_id)->first();

        if($dislike){
            $dislike ->delete();
            $action = 'unlike';
        }else{
              // xoa ben like
            $dislike = M_likes::where('video_id',$video_id)->where('user_id',$user_id)->delete();
            $new_like = new M_dislike;
            $new_like -> video_id = $video_id;
            $new_like -> user_id = $user_id;
            $new_like ->save();
            $action = 'unlike';
        }
        $number_dislike = M_dislike::where('video_id',$video_id)->get()->count();
        $number_like = M_likes::where('video_id',$video_id)->get()->count();
        return response()->json([
            "result" => "success",
            "action" => $action,
            "number_dislike" => $number_dislike,
            "number_like" => $number_like
        ]);
    }
    public function get_user_dislike(Request $request){
        $user_id = $request -> user_id;
        $video_id = $request -> video_id;
        $dislike = M_dislike::where('video_id',$video_id)->where('user_id',$user_id)->first();
        $number_dislike = M_dislike::where('video_id',$video_id)->get()->count();
        $number_like = M_likes::where('video_id',$video_id)->get()->count();
        if($dislike){
            $user_dislike = 'true';
        }else{
            $user_dislike =  'false';
        }

        return response()->json([
            "result" => "success",
            "user_dislike" => $user_dislike ,
            "number_dislike" => $number_dislike,
            "number_like" => $number_like
        ]);

    }

}
