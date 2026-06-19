<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_heart_comment;
use App\Model\M_comment;
class HeartController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function post_heart(Request $request){
        $comment_id = $request -> comment_id;
        $user_id = $request -> user_id;
        $video_id = $request -> video_id;
        $heart = M_heart_comment::where('video_id',$video_id)->where('user_id',$user_id)->where('comment_id',$comment_id)->first();
      
        if(!$heart){
            $heart = new M_heart_comment;
            $heart-> comment_id = $comment_id;
            $heart -> user_id = $user_id;
            $heart -> video_id = $video_id;
            $heart -> save();
            $result = 'true';
        }else{
            $heart ->delete();
            $result = 'false';
        }
        $heart_count = M_heart_comment::where('video_id',$video_id)->where('comment_id',$comment_id)->get()->count();
        return response()->json([
            "count" => $heart_count,
            "user_heart" => $result
        ]);

    }
    public function get_heart(Request $request){
        $comment_id = $request -> comment_id;
        $user_id = $request -> user_id;
        $video_id = $request -> video_id;
        $heart_count = M_heart_comment::where('video_id',$video_id)->where('comment_id',$comment_id)->get()->count();
        $heart = M_heart_comment::where('video_id',$video_id)->where('user_id',$user_id)->where('comment_id',$comment_id)->first();
        if($heart){
            $result = 'true';
        }else{
            $result = 'false';
        }

        return response()->json([
            "count" => $heart_count,
            "user_heart" => $result
        ]);
    }


}
