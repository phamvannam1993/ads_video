@extends('frontend.index')
@section('content')
    <div>
        @include('frontend.home.slide')
    </div>
    <div class="main">
        <div class="container-fluid">

            <div class="row">

                <div class="col-md-12">

                    <div class="cat_list">


                    <!-- moi  -->
                    <div class="course_new_list">
                        <div class="cat_list_mod">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="cat_list_title title-main">
                                        <a href="#">
                                            Các khóa học được mua nhiều nhất tuần qua
                                        </a>
                                    </div>
                                    {{-- <div class="cat_list_des">
                                        Các khóa học được người dùng sử dụng nhiều nhất tuần qua.
                                    </div> --}}
                                </div>

                                <div class="col-md-12"><hr></div>
                            </div>
                            <div class="row">
                                @foreach($course_buy_list as $course_r)
                                    <div class="col-xl-3 col-lg-4 col-md-6">
                                        @include('frontend/inc/course_mod')
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <!-- moi  -->
                    <div class="course_new_list">
                        <div class="cat_list_mod mt-3">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="cat_list_title title-main">
                                        <a href="#">
                                            khóa học  nổi bật
                                        </a>
                                    </div>
                                    {{-- <div class="cat_list_des">
                                        Các khóa học được xem nhiều nhất tuần qua
                                    </div> --}}
                                </div>

                                <div class="col-md-12"><hr></div>
                            </div>
                            <div class="row">
                                @foreach($course_hot_list as $course_r)
                                    <div class="col-xl-3 col-lg-4 col-md-6">
                                        @include('frontend/inc/course_mod')
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <!-- moi  -->
                    <div class="course_new_list">
                        <div class="cat_list_mod mt-3">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="cat_list_title title-main">
                                        <a href="#">
                                            Khóa học mới
                                        </a>
                                    </div>
                                    {{-- <div class="cat_list_des">
                                        Các khóa học mới đăng tải
                                    </div> --}}
                                </div>

                                <div class="col-md-12"><hr></div>
                            </div>
                            <div class="row">
                                @foreach($course_new_list as $course_r)
                                    <div class="col-xl-3 col-lg-4 col-md-6">
                                        @include('frontend/inc/course_mod')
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
