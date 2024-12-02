<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class ImageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function image_view(Request $request){
        $url = $request->url;
        
        return $url;
    }
    public function image_base64(Request $request){
     $filepath =  public_path($request->url);
 
     $filetype = pathinfo($filepath, PATHINFO_EXTENSION);
         
        
        $get_img = file_get_contents($filepath);
        return 'data:image/' . $filetype . ';base64,' . base64_encode($get_img );
     }
}
