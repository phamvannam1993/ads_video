<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class M_exercise_question extends Model
{
    protected $table = "exercise_question";
    public function F_choice(){
		return $this->hasMany('App\Model\M_exercise_answer','question_id','id');
	}
    public function F_essay(){
		return $this->hasOne('App\Model\M_exercise_answer','question_id','id');
	}
}
