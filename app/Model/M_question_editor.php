<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class M_question_editor extends Model
{
    protected $table = "question_editor";
    public function F_book(){
        return $this->hasOne('App\Model\M_book','id','book_id');
    }
    public function F_week(){
        return $this->hasOne('App\Model\M_week','id','week_id');
    }
    public function F_practice(){
        return $this->hasOne('App\Model\M_practice','id','practice_id');
    }

    public function F_template(){
        return $this->hasOne('App\Model\M_template','code','playable');
    }

}
