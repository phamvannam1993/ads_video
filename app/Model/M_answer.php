<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class M_answer extends Model
{
    protected $table = "answer";
	public function F_question(){
		return $this->hasMany('App\Model\M_question','id','question_id');
	}

}
