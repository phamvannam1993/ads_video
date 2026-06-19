<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class M_comment extends Model
{
    protected $table = "comment";
    public function F_child(){
        return $this->hasMany('App\Model\M_comment','parent_id','id');
    }
    public function F_video(){
        return $this->hasOne('App\Model\M_video','id','video_id');
    }
    public function F_user(){
        return $this->hasOne('App\Model\User','id','user_id');
    }

}
