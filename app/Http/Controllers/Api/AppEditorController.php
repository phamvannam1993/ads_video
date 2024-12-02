<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_app;
use App\Model\M_book;


class AppEditorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function get_app_editor_by_book(Request $request){
        if($request->id){
            $app = M_app::find($request->id);
        }else{
            return 'id trống';
        }


            $book_list = M_book::orderby('id','asc')->where('app_id',$app->id)->get();
            $book_data = [];
            foreach($book_list as $key_b => $val){

                $book_id_string = $val->bo_sach.'.'.$val->lop.'.'.$val->name.'.'.$val->quyen;
                if($val->img){
                    $url_img = asset("editor/img/book/".$val->img);
                }else{
                    $url_img = '';
                }

                $book_data[$key_b] = array(
                    "id"=>  $val->id,
                    "title"=>  $val->title,
                    "app_id"=> $val->app_id,
                    "app_name"=> $app -> name,
                    "name"=>  $val->name,
                    "book_id" => $book_id_string,
                    "bo_sach"=>  $val->bo_sach,
                    "status"=> $val->status,
                    "quyen"=> $val->quyen,
                    "lop"=> $val->lop,
                    "cover_image" => $url_img,
                    "created_date" => $val -> created_at,
                );
            }

            $app_data  = array(
                "id"=> $app->id,
                "name"=> $app->name,
                "status"=> $app->statú,
                "created_at"=> $app->created_at,
                "updated_at"=> $app->updated_at,
                "book_list" => $book_data
            );



        return response()->json([
            "result" => "success",
             "data" => $app_data
        ]);

    }
    public function get_app_editor(Request $request){
        $app_list = M_app::orderby('id','desc')->get();

        $app_data = [];
        foreach($app_list as $key => $app){
            $book_list = M_book::orderby('id','desc')->where('app_id',$app->id)->get();
            $book_data = [];
            foreach($book_list as $key_b => $val){

                $book_id_string = $val->bo_sach.'.'.$val->lop.'.'.$val->name.'.'.$val->quyen;
                if($val->img){
                    $url_img = asset("editor/img/book/".$val->img);
                }else{
                    $url_img = '';
                }

                $book_data[$key_b] = array(
                    "id"=>  $val->id,
                    "title"=>  $val->title,
                    "app_id"=> $val->app_id,
                    "app_name"=> $app -> name,
                    "name"=>  $val->name,
                    "book_id" => $book_id_string,
                    "bo_sach"=>  $val->bo_sach,
                    "status"=> $val->status,
                    "quyen"=> $val->quyen,
                    "lop"=> $val->lop,
                    "cover_image" => $url_img,
                    "created_date" => $val -> created_at,
                );
            }

            $app_data[$key]  = array(
                "id"=> $app->id,
                "name"=> $app->name,
                "status"=> $app->statú,
                "created_at"=> $app->created_at,
                "updated_at"=> $app->updated_at,
                "book_list" => $book_data
            );

        }

        return response()->json([
            "result" => "success",
             "data" => $app_data
        ]);

    }


}
