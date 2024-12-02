<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class M_role extends Model
{
    protected $table = "role";
    public function F_permission(){
        return $this->hasOne('App\Model\M_permission','id','permission');
    }
}
