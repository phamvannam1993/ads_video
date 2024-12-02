<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class M_zoom_history extends Model
{
    protected $table = "zoom_history";

    public function F_user(){
        return $this->hasOne('App\Model\User','id','user_id');
    }
    public function F_lesson(){
        return $this->hasOne('App\Model\M_learning_roadmap_lesson','id','learning_roadmap_lesson_id');
    }
}
