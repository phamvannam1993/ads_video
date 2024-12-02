@extends('frontend.index')
@section('content')
    <div class="main mt-4">
        <div class="container-fluid">
            @include('frontend/inc/course_func_sm')
        </div>

        <div class="container-fluid">
             @include('frontend/course/course_head')
            <div class="row">
                <div class="col-md-12">
                    <hr>
                    <div class="coures_video_list">

                        <div class="row">
                            <div class="col-md-12">

                                <div class="my-4 text-center">
                                    <div class="title-main fs-3">Danh sách video trong khóa học</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            @foreach($video_list as $video_r)
                                <div class="col-xl-3 col-lg-4 col-md-6">
                                    @include('frontend/inc/video_mod')
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>

                </div>
            </div>
        </div>


    </div>
@endsection('content')
