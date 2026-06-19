<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_attendance;
use App\Model\M_schedule;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function  attendance(Request $request){
        $course_id = $request -> course_id;
        $user_id = $request -> user_id;
        $day_of_week =  date('w');
        if($day_of_week <=6){
            $day_of_week_thu = $day_of_week+1;
            $thu = 't'.$day_of_week_thu;
        }
        if($day_of_week == 7){
            $thu = 'cn';
        }
         // lich hoc 
        $schedule_db = M_schedule::where('course_id',$course_id)->first();
        $shcedule_thu = $schedule_db -> {$thu};
        $shcedule_thu_ex = explode(', ', $shcedule_thu);


        if(count($shcedule_thu_ex) > 0 ){
            // foreach cac ca hoc / buoi hoc 
            foreach($shcedule_thu_ex as $time_item){
                $time_item_ex = explode('-',$time_item);
                if(count($time_item_ex)>0){
                    $star = $time_item_ex[0];
                    if(!isset($time_item_ex[1])){
                        return response()->json([
                            "result" => "error",
                            "result_a" => "false",
                            "start_time" => "",
                            "end_time" => "",
                            "time" => time()
                        ]);
                    }
                    $end = $time_item_ex[1];

                    // ngay hien tai  
                    $today = date('Y-m-d');
                    $start_time = strtotime($today.' '.$star.':00');
                    $end_time = strtotime($today.' '.$end.':00');

                //    return  $start_time.'--'.time().'--'.$end_time;
                    
                    if(time() >= $start_time && time() <= $end_time) {
                        // luu vao bang diem danh 
                        $attendance = M_attendance::where('course_id',$course_id)->where('user_id',$user_id)->where('time_ca',$time_item )->first();
                        if(!$attendance){
                            $attendance = new M_attendance;
                            $attendance -> course_id = $course_id;
                            $attendance -> time  = time();
                            $attendance -> time_ca  = $time_item;
                            $attendance -> status  = 'on';
                            $attendance -> save();
                        }
                        
                        return response()->json([
                            "result" => "success",
                            "result_a" => "true",
                            "start_time" => $start_time,
                            "end_time" => $end_time,
                            "time" => time()
                        ]);
                        break;
                    } 
                }
                 
            }
        }else{
            return response()->json([
                "result" => "error",
                "result_a" => "false",
                "start_time" => "",
                "end_time" => "",
                "time" => time()
            ]);
        }

  
    }


}
