@extends('index_auth')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-6 login-cay">
                <div style="height: 100%; display: flex;    align-items: center;">
                    <img src="{{asset('theme/bg-login.png')}}" class="w-100">
               </div>
            </div>
            <div class="col-md-4">
                <div class="bg-white-main mt-5">
                    <form class="form-signin" action="{{asset('auth/login')}}" method="POST">

                        <input type="hidden" name="back" value="@if(isset($_GET['back'])){{$_GET['back']}}@endif">
                        <input type="hidden" name="_token" value="{{csrf_token()}}">

                        @include('alert')
                        <div class="login-form">
                            <div class=" title-main text-center" style="color: #1D7A92;">
                                <h4>Đăng nhập tài khoản</h4>
                            </div>
                            <div class="form-group ">
                                <label class="fs-5 mb-1"><img src="{{ asset('theme/user.svg') }}" height="20px"> Tên đăng nhập</label>
                                <input name="email" type="text" class="form-control form-control-lg rounded-pill" value="hocvien@gmail.com" required>
                            </div>

                            <div class="form-group mt-3">
                                <label class="fs-5  mb-1"><img src="{{ asset('theme/pass.svg') }}" height="20px"> Mật khẩu</label>
                                <input name="password" type="password" class="form-control form-control-lg rounded-pill" value="130190" required>
                            </div>
                        </div>


                        <div class="text-center mt-4">

                            <button class="btn btn-primary rounded-pill fs-5 px-3" type="submit" style="background-color: #1D7A92;">Đăng nhập</button>
                            <div class="mt-2">
                                <a href="{{asset('')}}"> Về trang chủ</a>
                            </div>
                        </div>

                        <div class="login-footer">

                            <div class="mt-5 text-center">
                                Bạn chưa có tài khoản? <a href="{{asset('auth/register')}}" class="fw-bold mb-1">Đăng ký ngay</a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>



@endsection('content')
