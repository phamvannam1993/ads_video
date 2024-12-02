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
                <div class="bg-white-main mt-5 ">
                    <form class="form-signin" action="{{asset('auth/register')}}" method="POST">
                        <input type="hidden" name="_token" value="{{csrf_token()}}">
                        <input type="hidden" name="user_type_id" i value="5">
                        @include('alert')

                        <div>
                            <div class=" title-main text-center" style="color: #1D7A92;">
                                <h4>Đăng ký thành viên</h4>
                            </div>
                            {{-- <div class="form-group text-center">
                                Chọn vai trò của bạn để đăng ký
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="user_type_id" id="user_type_student" value="5" checked>
                                        <label class="form-check-label" for="user_type_student">Học viên</label>
                                      </div>
                                      <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="user_type_id" id="user_type_teacher" value="4">
                                        <label class="form-check-label" for="user_type_teacher">Giảng viên</label>
                                      </div>
                                </div>
                            </div> --}}
                            <div class="form-group mt-2">
                                <label class=" mb-1"><img src="{{ asset('theme/user.svg') }}" height="20px"> Họ và tên</label>
                                <input name="name" type="text" class="form-control form-control-lg rounded-pill" required>
                            </div>
                            <div class="form-group mt-2">
                                <label class=" mb-1"><img src="{{ asset('theme/user.svg') }}" height="20px"> Tài khoản đăng nhập</label>
                                <input name="email" type="text" class="form-control form-control-lg rounded-pill" required>
                            </div>

                            <div class="form-group mt-3">
                                <label class="  mb-1"><img src="{{ asset('theme/pass.svg') }}" height="20px"> Mật khẩu</label>
                                <input name="password" type="password" class="form-control form-control-lg rounded-pill" required>
                            </div>
                            <div class="form-group mt-3">
                                <label class="  mb-1"><img src="{{ asset('theme/pass.svg') }}" height="20px"> Nhập lại Mật khẩu</label>
                                <input name="password_again" type="password" class="form-control form-control-lg rounded-pill" required>
                            </div>
                        </div>


                        <div class="text-center mt-2 ">
                            <button class="btn btn-primary rounded-pill  px-3" type="submit" style="background-color: #1D7A92;">Đăng ký</button>
                            <div class="mt-2">
                                <a href="{{asset('')}}"> Về trang chủ</a>
                            </div>
                        </div>
                        <div class="mt-2 text-center ">
                            Bạn đã có tài khoản? <a href="{{asset('auth/login')}}" class="fw-bold mb-1">Đăng nhập</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>



@endsection('content')
