<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class M_user_point_total extends Model
{
    protected $table = "user_point_total";
	public function F_user(){
		return $this->hasOne('App\Model\User','id','user_id');
	}

}
