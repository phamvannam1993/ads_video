<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_book;
use App\Model\M_week;
use App\Model\M_practice;
use App\Model\M_question_editor;

class QuestionEditorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function get_question_editor(Request $request){
        if($request->id){
            $questionEditor = M_question_editor::find($request->id);
        }else{

            $questionEditor = M_question_editor::orderby('id','desc');
            if($request->book_id){
                $questionEditor = $questionEditor -> where('book_id',$request->book_id);
            }
            if($request->week_id){
                $questionEditor = $questionEditor -> where('week_id',$request->week_id);
            }
            if($request->practice_id){
                $questionEditor = $questionEditor -> where('practice_id',$request->practice_id);
            }

            $questionEditor = $questionEditor -> get();
        }


        return response()->json([
            "result" => "success",
             "data" => $questionEditor
        ]);

    }


}
