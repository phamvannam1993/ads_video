@extends('frontend.index')
@section('content')

    <div class="main pt-3">
        <div class="container-fluid">

            <div class="row">

                <div class="col-md-12">

                    <div class="cat_list">

                    <div class="course_new_list">
                        <div class="cat_list_mod mt-3">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="cat_list_title title-main text-center">
                                        <a href="#">
                                            {{$title}}
                                        </a>
                                    </div>

                                </div>

                                <div class="col-md-12"><hr></div>
                            </div>
                            <div class="row">
                                @foreach($course_list as $course_r)
                                    <div class="col-md-2">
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
