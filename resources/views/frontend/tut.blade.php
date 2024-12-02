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

                            <h2><img src="{{asset('theme/tut/hoi.svg')}}" height="40px" class="me-2" /> Hướng dẫn học tập</h2>
                        </div>
                        <hr>
                        <div class="exercise_list mt-4">
                            <div class="row justify-content-center">
                                <div class="col-md-3 col-12">
                                    <a href="{{asset('khoa-hoc/'.$course_id.'/huong-dan/noi_quy')}}">
                                        <div class="mb-3  support-mod">
                                            <img src="{{asset('theme/tut/huong-dan.svg')}}" height="30px" mr-2>
                                            Nội quy lớp học
                                        </div>
                                    </a>
                               </div>
                                <div class="col-md-3 col-12">
                                    <a href="{{asset('khoa-hoc/'.$course_id.'/huong-dan/tai_lieu_hoc')}}">
                                        <div class="mb-3  support-mod">
                                            <img src="{{asset('theme/tut/tai-lieu.svg')}}" height="30px" mr-2>
                                            Tài liệu học tập
                                        </div>
                                    </a>
                               </div>
                                <div class="col-md-3 col-12">
                                    <a href="#">
                                        <div class="mb-3  support-mod">
                                            <img src="{{asset('theme/tut/tot-nghiep.svg')}}" height="30px" mr-2>
                                            Bài tập tốt nghiệp
                                        </div>
                                    </a>
                               </div>
                                <div class="col-md-3 col-12">
                                    <a href="{{asset('khoa-hoc/'.$course_id.'/huong-dan/bo_video_coach')}}">
                                        <div class="mb-3  support-mod">
                                            <img src="{{asset('theme/tut/video.svg')}}" height="30px" mr-2>
                                            Bộ video Coach
                                        </div>
                                    </a>
                               </div>
                                <div class="col-md-3 col-12">
                                    <a href="{{asset('khoa-hoc/'.$course_id.'/huong-dan/huong_dan_zoom')}}">
                                        <div class="mb-3  support-mod">
                                            <img src="{{asset('theme/tut/zoom.svg')}}" height="30px" mr-2>
                                            HDSD Zoom
                                        </div>
                                    </a>
                               </div>
                                <div class="col-md-3 col-12">
                                    <a href="{{asset('khoa-hoc/'.$course_id.'/huong-dan/hinh_nen_zoom')}}">
                                        <div class="mb-3  support-mod">
                                            <img src="{{asset('theme/tut/hinh.svg')}}" height="30px" mr-2>
                                            Hình nền Zoom
                                        </div>
                                    </a>
                               </div>
                                <div class="col-md-3 col-12">
                                    <a href="{{asset('khoa-hoc/'.$course_id.'/huong-dan/avatar')}}">
                                        <div class="mb-3  support-mod">
                                            <img src="{{asset('theme/tut/avatar.svg')}}" height="30px" mr-2>
                                            Avatar
                                            Facebook/ Zalo
                                        </div>
                                    </a>
                               </div>
                                <div class="col-md-3 col-12">
                                    <a href="#">
                                        <div class="mb-3  support-mod">
                                            <img src="{{asset('theme/tut/doc.svg')}}" height="30px" mr-2>
                                            Làng Đọc vị 3 Gốc
                                        </div>
                                    </a>
                               </div>
                               <div class="col-md-3 col-12">
                                    <a href="{{asset('khoa-hoc/'.$course->id.'/exercise/'.$bao_luu->id.'?page_order=1')}}">
                                        <div class="mb-3  support-mod">
                                            <img src="{{asset('theme/tut/huong-dan.svg')}}" height="30px" mr-2>
                                            Bảo lưu
                                        </div>
                                    </a>
                               </div>
                            </div>

                        </div>
                        <div class=" mt-3 text-center" >
                            <a href="{{asset('khoa-hoc/'.$course->id)}}" class=" btn btn-primary rounded-pill fs-5 fw-bold">Quay lại</a>
                        </div>
                    </div>
                </div>

                </div>
            </div>
        </div>


    </div>
@endsection('content')
