<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class M_learning_roadmap_lesson extends Model
{
    protected $table = "learning_roadmap_lesson";

	public function F_course(){
	    return $this->hasOne('App\Model\M_course','id','course_id');
	}
	public function F_exercise(){
	    return $this->hasOne('App\Model\M_exercise','lesson_id','id');
	}
	public function F_week(){
	    return $this->hasOne('App\Model\M_learning_roadmap','id','learning_roadmap_id');
	}
	 
}
