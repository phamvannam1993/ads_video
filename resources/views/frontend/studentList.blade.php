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
                        <div class="title-main">
                            <h2><img src="{{asset('theme/c-hv.svg')}}" height="40px" /> Danh sách học viên</h2>
                        </div>
                   
                        <div class="table-scroll">
                            <table class="table table-hover table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">STT</th>
                                        <th scope="col">Gia đình</th>
                                        <th scope="col">Mã HV</th>
                                        <th scope="col">Học viên</th>
                                        <th scope="col">SĐT</th>
                                        <th scope="col">Mail</th>
                                        <th scope="col">Nhóm Zalo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($student_list as $key => $val)
                                        <tr>
                                            <th scope="row">{{$key+1}}</th>
                                            <td>1</td>
                                            <td>T01{{$key+1}}</td>
                                            <td>{{$val->name}}</td>
                                            <td>{{$val->tel}}</td>
                                            <td>{{$val->email}}</td>
                                            <td>{{$val->zalo}}</td>
                                        </tr>
                                    @endforeach 
                                </tbody>
                            </table>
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
