@extends('frontend.index')
@section('content')
<div class="main bg-wave-top bg-blue-nhat pt-2" style="background-image: url('{{asset("theme/bg-wave-top.svg")}}')">
    <div class="container-fluid">
        @include('frontend/inc/course_func_sm')
    </div>
    <div class="container">

            <div class="row">
                <div class="col-md-12">
                    <div class="attendance_list box-page">
                        <div class="title-main">
                            <h2><img src="{{asset('theme/c-list.svg')}}" height="40px" /> Điểm danh</h2>
                        </div>
                        <hr>

                        @if($lesson_current)
                            <div class="text-center">
                                <img src="{{asset('theme/tinhtam.jpg')}}"   />
                                <div class="mt-3">
                                    Xin mời <span class="title-main">{{Auth::user()->name}}</span> điểm danh buổi học: <span class="title-main">{{$lesson_current->name}}</span>
                                </div>
                            </div>
                            <hr>
                            <!-- cau hoi  -->
                            <form action="{{asset('/khoa-hoc/'.$course->id.'/attendance')}}" method="post">
                                @csrf
                                <input type="hidden" name="type" value="attendance">
                                <input type="hidden" name="exercise_id" value="{{$exercise_type->id}}">
                                <input type="hidden" name="course_id" value="{{$course->id}}">
                                <input type="hidden" name="learning_roadmap_id" value="{{$lesson_current->learning_roadmap_id}}">
                                <input type="hidden" name="lesson_id" value="{{$lesson_current->id}}">
                                <div class="attendance_question px-3">
                                    @foreach($attendance_question as $key_q => $question)
                                        <div class="attendance_question_mod">
                                            <div class="attendance_question_text my-3">
                                                <b>{{ $question -> name}}</b>
                                            </div>

                                            @if($question -> question_type == 'essay')
                                                <textarea class="form-control" name="answer[{{$key_q}}][{{$question->id}}]"></textarea>
                                            @endif
                                            @if($question -> question_type == 'choice')
                                                 <div class="attendance_question_select">
                                                    <!-- danh sach cau hoi  -->
                                                    @if(isset($question ->F_choice))
                                                        @foreach($question ->F_choice as $que)
                                                            <div class="form-check mb-3">
                                                                <input class="form-check-input" type="radio" value="{{$que->name}}" name="answer[{{$key_q}}][{{$question->id}}]" id="flexRadioDefault_{{$que->id}}">
                                                                <label class="form-check-label" for="flexRadioDefault_{{$que->id}}">
                                                                    {{$que->name}}
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                <div class="text-center mt-3">
                                    <a href="{{asset('khoa-hoc/'.$course->id)}}" class=" btn btn-primary rounded-pill fs-5 fw-bold">Quay lại</a>
                                    <button type="subit" class=" btn btn-danger rounded-pill fs-5 fw-bold">Gửi điểm danh</button>
                                </div>
                            </form>
                        @else
                            Ngoài giờ điểm danh
                        @endif
                    </div>
                </div>

                </div>
            </div>
        </div>


    </div>
@endsection('content')
