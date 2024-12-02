@extends('frontend.index')
@section('content')
    <div class="main bg-wave-top bg-blue-nhat pt-2" style="background-image: url('{{asset("theme/bg-wave-top.svg")}}')">
        <div class="container-fluid">
            @include('frontend/inc/course_func_sm')
        </div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-11">
                    <div class="learning_roadmap_list box-page">
                        <div class="title-main">
                            <h2><img src="{{asset('theme/c-lo-trinh.svg')}}" height="40px" /> Lộ trình học</h2>
                        </div>

                     
                        <div class="">
                            @foreach($learning_roadmap_list as $key_c => $lesson_r)
                                <div class=" ">
                                    <div class="lesson_list">
                                                  <div class="lesson_mod">
                                                    <div class="row">
                                                        <div class="col-auto lr-mobile">
                                                            <div class="lesson_mod_orderby">
                                                                <div class="button-tron-main w-100 text-center">Buổi {{$lesson_r->orderby}}</div>
                                                            </div>
                                                            <div>
                                                                @if($lesson_r->date)
                                                                    <div class="lesson_mod_date">
                                                                        {{$lesson_r->date}}
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="lesson_mod_name">
                                                                {{$lesson_r->name}}
                                                            </div>
                                                            <div class="lesson_mod_des_datetime mt-3">
                                                                <div class="row">
                                                                    <div class="col">
                                                                        <a href="#" class="button-blue">Tài liệu</a>
                                                                    </div>
                                                                    <div class="col">
                                                                        <a href="#" class="button-yellow">Video</a>
                                                                    </div>
                                                                    <div class="col">
                                                                        <?php 
                                                                            $exercise = App\Model\M_exercise::where('lesson_id', $lesson_r->id)->first();
                                                                        ?>
                                                                        @if(isset($exercise))
                                                                            <a href="{{asset('khoa-hoc/'.$course->id.'/exercise/'.$exercise->id.'?page_order=1')}}" class="button-blue">Bài tập CN</a>
                                                                        @endif
                                                                    </div>
                                                                    <div class="col">
                                                                        <a href="{{asset('khoa-hoc/'.$course->id.'/attendance')}}" class="button-blue">Điểm danh</a>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                         
                                    </div>
                                </div>
                            @endforeach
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
