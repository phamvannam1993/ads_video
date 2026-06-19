<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class M_tag extends Model
{
    protected $table = "tag";

	public function F_post(){
	return $this->belongstoMany('App\Model\M_post','post_tag','tag_id','post_id');
	}
	public function F_post_title(){
	    return $this->belongstoMany('App\Model\M_post','post_tag','tag_id','post_id')->select('post.id','post.url','post.title');
	}

}
