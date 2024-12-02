<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\M_user_point_practice_editor;
use App\Model\M_user_point_editor;
use App\Model\M_user_point_total_practice_editor;
use App\Model\M_user_point_total; //tong diem ca deepview va practice

class RankUserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function rank_user_total_app(Request $request){
        $app_id = $request -> app_id;
        if(!$app_id){
            return 'app_id null';
        }

        $book_id = $request -> book_id;
        $week_id = $request -> week_id;
        $practice_id = $request -> practice_id;
        $order = $request -> order; // asc desc
        if(!$order){
            $order = 'desc';
        }

        $point = M_user_point_total::orderBy('point',$order)->orderBy('time','asc');

        if($app_id){
            $point = $point->where('app_id',$app_id);
        }
        if($book_id){
            $point = $point->where('book_id',$book_id);
        }
        if($week_id){
            $point = $point->where('week_id',$week_id);
        }
        if($practice_id){
            $point = $point->where('practice_id',$practice_id);
        }

        $point = $point->get();


        $data = array(
            'app_id' => $app_id,
            'rank' => $point
        );

        return response()->json($data);
    }
    public function rank_user_app_total_practice(Request $request){
        $app_id = $request -> app_id;
        if(!$app_id){
            return 'app_id null';
        }

        $book_id = $request -> book_id;
        $week_id = $request -> week_id;
        $practice_id = $request -> practice_id;
        $order = $request -> order; // asc desc
        if(!$order){
            $order = 'desc';
        }

        $point = M_user_point_total_practice_editor::orderBy('point',$order)->orderBy('time','asc');

        if($app_id){
            $point = $point->where('app_id',$app_id);
        }
        if($book_id){
            $point = $point->where('book_id',$book_id);
        }
        if($week_id){
            $point = $point->where('week_id',$week_id);
        }
        if($practice_id){
            $point = $point->where('practice_id',$practice_id);
        }

        $point = $point->get();


        $data = array(
            'app_id' => $app_id,
            'rank' => $point
        );

        return response()->json($data);


    }
    public function rank_user_deepview_app(Request $request){
        $app_id = $request -> app_id;
        if(!$app_id){
            return 'app_id null';
        }
        $user_id = $request -> user_id;

        $book_id = $request -> book_id;
        $week_id = $request -> week_id;
        $practice_id = $request -> practice_id;
        $order = $request -> order; // asc desc
        if(!$order){
            $order = 'desc';
        }

        $point = M_user_point_editor::select('point','user_id','name','image','question_id', 'time');
        //neu muon lay 1 user
        if($user_id){
            $point = $point->where('user_id',$user_id);
        }
        if($app_id){
            $point = $point->where('app_id',$app_id);
        }
        if($book_id){
            $point = $point->where('book_id',$book_id);
        }
        if($week_id){
            $point = $point->where('week_id',$week_id);
        }
        if($practice_id){
            $point = $point->where('practice_id',$practice_id);
        }

        $point = $point->get()->groupBy('user_id');


        $rank = array();
        foreach($point as $key => $val){
            $question_point = [];
            foreach($val as $kq => $que){
                $question_point[$kq]['point'] = $que->point;
                $question_point[$kq]['question_id'] = $que->question_id;
                $question_point[$kq]['answer_times'] = $que->answer_times;
                $question_point[$kq]['screen_shot'] = $que->screen_shot;
                $question_point[$kq]['time'] = $que->time;

            }
            $rank[] = array(
                'user_id' => $key,
                'name' => $val->first()->name,
                'image' => $val->first()->image,
                'point_total' => $val->sum('point'),
                'answer_times_total' => $val->sum('answer_times'),
                'time_total' => $val->sum('time'),
                'point_question' => $question_point,
                'name_video' => $val->first()->name_video
            );

        }
        // sort rank
        $rankSortDesc = collect($rank)->sortByDesc('point_total')->sortByDesc('answer_times_total');
        $rank_result = array();
        foreach($rankSortDesc as $ksr => $sr){
            $rank_result[] = $sr;
        }
        $data = array(
            'app_id' => $app_id,
            'rank' => $rank_result
        );

        return response()->json($data);


    }
    public function rank_user_practice_app(Request $request){
        $app_id = $request -> app_id;
        if(!$app_id){
            return 'app_id null';
        }
        $user_id = $request -> user_id;

        $book_id = $request -> book_id;
        $week_id = $request -> week_id;
        $practice_id = $request -> practice_id;
        $order = $request -> order; // asc desc
        if(!$order){
            $order = 'desc';
        }

        $point = M_user_point_practice_editor::select('point','user_id','name','image','question_id','playable','tem_playable_id','answer_times','screen_shot', 'time');
        //neu muon lay 1 user
        if($user_id){
            $point = $point->where('user_id',$user_id);
        }
        if($app_id){
            $point = $point->where('app_id',$app_id);
        }
        if($book_id){
            $point = $point->where('book_id',$book_id);
        }
        if($week_id){
            $point = $point->where('week_id',$week_id);
        }
        if($practice_id){
            $point = $point->where('practice_id',$practice_id);
        }

        $point = $point->get()->groupBy('user_id');


        $rank = array();
        foreach($point as $key => $val){
            $question_point = [];
            foreach($val as $kq => $que){
                $question_point[$kq]['point'] = $que->point;
                $question_point[$kq]['question_id'] = $que->question_id;
                $question_point[$kq]['tem_playable_id'] = $que->tem_playable_id;
                $question_point[$kq]['answer_times'] = $que->answer_times;
                $question_point[$kq]['playable'] = $que->playable;
                $question_point[$kq]['screen_shot'] = $que->screen_shot;
                $question_point[$kq]['time'] = $que->time;
            }
            $rank[] = array(
                'user_id' => $key,
                'name' => $val->first()->name,
                'image' => $val->first()->image,
                'point_total' => $val->sum('point'),
                'answer_times_total' => $val->sum('answer_times'),
                'time_total' => $val->sum('time'),
                'point_question' => $question_point
            );

        }
        // sort rank
        $rankSortDesc = collect($rank)->sortByDesc('point_total')->sortByDesc('answer_times_total');
        $rank_result = array();
        foreach($rankSortDesc as $ksr => $sr){
            $rank_result[] = $sr;
        }
        $data = array(
            'app_id' => $app_id,
            'rank' => $rank_result
        );

        return response()->json($data);
    }


}
