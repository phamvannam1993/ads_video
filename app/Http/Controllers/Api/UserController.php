<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_video;
use App\Model\M_user_point;
use App\Model\User;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function get_user_scores(Request $request){
        $video_id = $request->video_id;

        $user = M_user_point::orderby('id','desc');
        if($request->user_id){
            $user = $user -> where('user_id',$request->user_id);
        }
        if($request->video_id){
            $user = $user -> where('video_id',$request->video_id);
        }
        if($request->question_id){
            $user = $user -> where('question_id',$request->question_id);
        }

        $user = $user ->get();

        $list = [
            'point_deepview_total' => $user -> sum('point_deepview'),
            'point_knowledge_total' => $user -> sum('point_knowledge'),
            'data' => $user
        ];
        return response()->json( $list);
    }

    public function get_user_profile(Request $request){
        $user = User::find($request->user_id);
        if($request -> app == 'on'){
            $user =  User::where('user_id_app', $request->user_id) ->first();
        }
        return response()->json($user);
    }

}
