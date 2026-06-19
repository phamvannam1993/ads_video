<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class M_question extends Model
{
    protected $table = "question";
	public function F_answer_multiple(){
		return $this->hasMany('App\Model\M_answer','question_id','id');
	}
	public function F_answer_button(){
		return $this->hasOne('App\Model\M_answer','question_id','id');
	}
	public function F_video(){
		return $this->hasOne('App\Model\M_video','question_id','id')->select('id','name');
	}

}
