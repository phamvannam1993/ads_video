@extends('frontend.index')
@section('content')
    <div class="main bg-wave-top bg-blue-nhat pt-2" style="background-image: url('{{asset("theme/bg-wave-top.svg")}}')">
        <div class="container-fluid">
            @include('frontend/inc/course_func_sm')
        </div>
        <div class="container">

            <div class="row">
                <div class="col-md-12">
                    <div class=" box-page">
                        <div class="exercise_title title-main">
                            <?php

                                $icon = '<img src="'.asset('theme/c-file.svg').'" height="40px" class="me-2" />';


                                if($type == 'challenge'){
                                    $icon = '<img src="'.asset('theme/challenge-icon.svg').'" height="40px" class="me-2" />';
                                }

                                if($type == 'support'){
                                    $icon = '<img src="'.asset('theme/c-sos.svg').'" height="40px" class="me-2" />';
                                }
                            ?>
                            <h2><?php echo html_entity_decode($icon); ?>{{$title}}</h2>
                        </div>
                        <hr>
                        <div class="exercise_list mt-4">
                            <div class="row justify-content-center">
                                @if(isset($_GET['type']))
                                    @if($_GET['type'] == 'support')
                                        @foreach($exercise_list as $exercise_r)
                                           <div class="col-md-3 col-12">
                                                <a href="{{asset('khoa-hoc/'.$course->id.'/exercise/'.$exercise_r->id.'?page_order=1')}}">
                                                    <div class="mb-3 text-center support-mod">

                                                        @if($exercise_r->img)
                                                            <img src="{{asset('media/'.$exercise_r->user_id.'/img/exercise/'.$exercise_r->img)}}" height="30px">
                                                        @else
                                                            <img src="{{asset('theme/img_def.png')}}" height="30px">
                                                        @endif
                                                        {{$exercise_r->name}}


                                                    </div>
                                                </a>
                                           </div>


                                        @endforeach
                                        <div class="col-md-3 col-12">
                                            <a href="https://zalo.me/0988893001">
                                                <div class="mb-3 text-center support-mod">

                                                    <img src="{{asset('theme/chat.svg')}}" height="30px">
                                                            Chat với chăm sóc học viên


                                                </div>
                                            </a>
                                    @else
                                        @foreach($exercise_list as $exercise_r)
                                            <div class="col-lg-3 col-md-6">
                                                @include('frontend/inc/exercise_mod')
                                            </div>
                                        @endforeach
                                    @endif
                                @else
                                    @foreach($exercise_list as $exercise_r)
                                        <div class="col-lg-3 col-md-6">
                                            @include('frontend/inc/exercise_mod')
                                        </div>
                                    @endforeach

                                @endif
                            </div>

                        </div>
                        <div class="text-center mt-3">
                            <a href="{{asset('khoa-hoc/'.$course->id)}}" class=" btn btn-primary rounded-pill fs-5 fw-bold">Quay lại</a>
                        </div>
                    </div>
                </div>

                </div>
            </div>
        </div>


    </div>
@endsection('content')
