<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class M_user_course extends Model
{
    protected $table = "user_course";

    public function F_user(){
		return $this->hasOne('App\Model\User','id','user_id');
	}
}
