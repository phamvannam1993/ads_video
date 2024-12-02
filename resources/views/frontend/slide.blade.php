@extends('frontend.index')
@section('content')
    <div class="main bg-wave-top bg-blue-nhat pt-2" style="background-image: url('{{asset("theme/bg-wave-top.svg")}}')">
        <div class="container-fluid">
            @include('frontend/inc/course_func_sm')
        </div>
        <div class="container">
             <div class="row">
                <div class="col-md-12">
                    <div class="slide_list box-page">
                        <div class="slide_list_title course_function_title title-main ">
                            <img src="{{asset('theme/c-slide.svg')}}" height="30px"> Tổng hợp slide buổi học
                        </div>
                        <hr>
                        <div class="slide_list_table">
                           <div class="row">
                                <!-- @foreach($slide_list as $slide_r)
                                    <div class="col-lg-3 col-md-6">
                                        @include('frontend/inc/slide_mod')
                                      
                                    </div>
                                @endforeach -->
                                @include('frontend/inc/slide_table_mod')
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
