<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_book;
use App\Model\M_week;
class WeekController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function get_week(Request $request){
        if($request->id){
            $week = M_week::find($request->id);
        }else{

            $week = M_week::orderby('id','desc');
            if($request->book_id){
                $week = $week -> where('book_id',$request->book_id);
            }

            $week = $week -> get();
        }


        return response()->json([
            "result" => "success",
             "data" => $week
        ]);

    }


}
