@extends('frontend.index')
@section('content')
    <div class="main" >
        <div class="container-fluid">
            <div class="row">
               <div class="col-md-12">
                    <div class="my-5 text-center">
                        <h1> {{$cat->name}}</h1>
                    </div>
               </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="cat_list">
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
