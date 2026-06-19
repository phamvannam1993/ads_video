<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class M_exercise extends Model
{
    protected $table = "exercise";
    public function F_course(){
		return $this->hasOne('App\Model\M_course','id','course_id');
	}
    public function F_lo_trinh(){
        return $this->hasOne('App\Model\M_learning_roadmap_lesson','id','lesson_id');
    }
}
