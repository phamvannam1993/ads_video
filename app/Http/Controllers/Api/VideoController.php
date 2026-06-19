<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_video;
use App\Model\M_user_course;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function get_video_view(Request $request){
        $video_id = $request->video_id;
        $user_id = $request->user_id;
        $user_course = M_user_course::where('video_id',$video_id)->where('user_id',$user_id)->first();
        return response()->json($user_course->time);
    }
    public function save_time_view(Request $request){
        $video_id = $request->video_id;
        $user_id = $request->user_id;
        $time_user_view = $request-> time_user_view;
        $time_video_total = $request-> time_video_total;
        $video_orderby = $request-> video_orderby;
        $video = M_video::find($video_id);

        $user_course = M_user_course::where('video_id',$video_id)->where('user_id',$user_id)->where('type','video')->first();
        if(!$user_course){
            $user_course = new M_user_course;
            $user_course -> video_id = $request->video_id;
            $user_course -> user_id = $request->user_id;
            $user_course -> course_id = $video->course_id;
            $user_course -> type = 'video';
            $user_course -> save();
        }else{
            // kiem tra thoi gian nhieu hon thoi gian xem  cu
            if($time_user_view > $user_course->time){
                $user_course -> time = $time_user_view;
                // tinh pham tram xem
                if($time_video_total && $time_user_view){
                    $percent = $time_user_view/$time_video_total*100;
                }else{
                    $percent =0;
                }
            }else{
                $percent =0;
            }
        }

        $user_course -> time_percent = $percent;
        $user_course -> time_total = $time_video_total;
        $user_course -> video_orderby = $video_orderby;
        $user_course -> save();

        return response()->json($user_course);
    }


}
