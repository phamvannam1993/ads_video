<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_book;
use App\Model\M_week;
use App\Model\M_practice;
class PracticeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function get_practice(Request $request){
        if($request->id){
            $practice = M_practice::find($request->id);
        }else{

            $practice = M_practice::orderby('id','desc');
            if($request->book_id){
                $practice = $practice -> where('book_id',$request->book_id);
            }
            if($request->week_id){
                $practice = $practice -> where('week_id',$request->week_id);
            }

            $practice = $practice -> get();
        }


        return response()->json([
            "result" => "success",
             "data" => $practice
        ]);

    }


}
