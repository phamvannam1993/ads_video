@extends('frontend.index')
@section('content')
    <div class="main bg-wave-top bg-blue-nhat pt-2" style="background-image: url('{{asset("theme/bg-wave-top.svg")}}')">
        <div class="container-fluid">
            @include('frontend/inc/course_func_sm')
        </div>
        <div class="container">

            <div class="row">
                <div class="col-md-12">
                    <div class="box-page">
                        <div class="videoLive_title course_function_title title-main ">
                            <img src="{{asset('theme/c-video.svg')}}" height="30px" class="me-2">Tổng hợp video live
                       </div>
                       <hr>
                       <div class="videoLive_list">
                           <div class="row">
                               @foreach($video_list as $video_r)
                                   <div class="col-lg-3 col-md-6">
                                       @include('frontend/inc/video_live_mod')
                                   </div>
                               @endforeach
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
