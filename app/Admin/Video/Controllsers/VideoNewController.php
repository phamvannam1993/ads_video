<?php namespace App\Admin\Video\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_video;
use App\Model\M_video_cat;
use App\Model\M_video_tag;
use App\Model\M_question;
use App\Model\M_cat;
use App\Model\M_tag;

use Auth;
use DB;
use Storage;

class VideoNewController extends Controller {
    public function get_post_new(){
        $this->authorize('post_edit');
        $post = new M_video;
        $post -> title_short = 'Bản nháp';
        $post -> user_id = Auth::user()->id;
        $cat_list = M_cat::orderby('created_at','desc')->where('type','video')->get();
        $tag_list = M_tag::where('status','on')->get();

        $post -> save();

        return redirect('admin/video/edit/' . $post->id);
    }


}
