<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class M_course extends Model
{
    protected $table = "course";

	public function F_cat(){
		return $this->hasOne('App\Model\M_cat','id','cat_id');
	}
	public function F_teacher(){
		return $this->hasOne('App\Model\User','id','user_id');
	}

}
