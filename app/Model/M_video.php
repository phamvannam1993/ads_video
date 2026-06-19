<?php

namespace App\Model;
use DB;
use Illuminate\Database\Eloquent\Model;

class M_video extends Model
{
    protected $table = "video";

    public function F_cat(){
      return $this->belongstoMany('App\Model\M_cat','video_cat','video_id','cat_id');
    }
    public function F_tag(){
		  return $this->belongstoMany('App\Model\M_tag','video_tag','video_id','tag_id');
    }
    public function F_comment_count(){
        return $this->hasMany('App\Model\M_comment','video_id','id')->select('id');
    }
    public function F_comment(){
        return $this->hasMany('App\Model\M_comment','video_id','id')->select('user_id');;
    }
    public function F_course(){
        return $this->hasOne('App\Model\M_course','id','course_id');
    }
    public function F_user(){
        return $this->hasOne('App\Model\User','id','user_id');
    }
    public function F_like(){
        return $this->hasMany('App\Model\M_likes','video_id','id')->select('user_id');
    }
    public function F_user_like(){
        return $this->hasOne('App\Model\M_likes','video_id','id')->select('user_id');
    }
    public function F_star(){
        return $this->hasMany('App\Model\M_comment','video_id','id')->select('video_id', \DB::raw('avg(review) as avg'))->where('review','>=',1)->groupBy('video_id');
    }
    public function F_point(){
        return $this->hasOne('App\Model\M_user_point','video_id','id')->select('point_deepview','point_knowledge');
    }
    public function F_lo_trinh(){
        return $this->hasOne('App\Model\M_learning_roadmap_lesson','id','lesson_id');
    }

}
