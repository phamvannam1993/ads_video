<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_comment;
class StarController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function get_star(Request $request){
        $video_id = $request -> video_id;

        $star_count = M_comment::where('video_id',$video_id)->where('review','>=',1)->select('review')->get()->count();
        $star = 0;
        if($star_count > 0){
            $star = M_comment::where('video_id',$video_id)->where('review','>=',1)->select('review')->get()->avg('review');
        }
        return response()->json([
            "result" => "success",
            "avg" => number_format($star),
            "count" => $star_count
        ]);
    }


}
