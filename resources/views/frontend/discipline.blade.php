@extends('frontend.index')
@section('content')
<div class="main bg-wave-top bg-blue-nhat pt-2" style="background-image: url('{{asset("theme/bg-wave-top.svg")}}')">
    <div class="container-fluid">
        @include('frontend/inc/course_func_sm')
    </div>
    <div class="container-fluid">

            <div class="row">
                <div class="col-md-12">
                    <div class="discipline_list box-page">
                        <div class="row">
                            <div class="col-10">
                                <div class="title-main">
                                    <h2><img src="{{asset('theme/c-hv.svg')}}" height="40px" /> Kỷ luật</h2>
                                </div>
                            </div>
                           
                        </div>
                        <hr>
                        <div class="my-3">
                            @include('frontend/discipline/menu')
                        </div>
                        <div class="table-scroll">
                            @include('frontend/discipline/'.$type_list)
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
