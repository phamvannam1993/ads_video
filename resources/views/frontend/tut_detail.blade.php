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

                            <h2><img src="{{asset('theme/tut/hoi.svg')}}" height="40px" class="me-2" /> {{$title}}</h2>
                        </div>
                        <hr>
                        <div class="exercise_list mt-4">
                            <div class="row justify-content-center">
                                <div class="col-md-12">
                                    @if(isset($post->content))
                                        <?php echo html_entity_decode($post->content) ?>
                                    @else 
                                        Nội dung trống

                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class=" mt-3 text-center" >
                            <a href="{{asset('khoa-hoc/'.$course->id.'/huong-dan')}}" class=" btn btn-primary rounded-pill fs-5 fw-bold">Quay lại</a>
                        </div>
                    </div>
                </div>

                </div>
            </div>
        </div>


    </div>
@endsection('content')
