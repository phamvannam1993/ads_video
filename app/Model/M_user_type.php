<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class M_user_type extends Model
{
    protected $table = "user_type";

    public function F_permission(){
		return $this->belongstoMany('App\Model\M_permission','role','user_type_id','permission');
	}
    public function F_role(){
		return $this->hasMany('App\Model\M_role', 'user_type_id','id',);
	}
}
