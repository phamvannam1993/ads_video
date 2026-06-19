<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class M_learning_roadmap extends Model
{
    protected $table = "learning_roadmap";

	public function F_course(){
	    return $this->hasOne('App\Model\M_course','id','course_id');
	}
	public function F_lesson(){
		return $this->hasMany('App\Model\M_learning_roadmap_lesson','learning_roadmap_id','id')->orderby('orderby','asc');
	}
}
