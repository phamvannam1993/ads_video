@extends('frontend.index')
@section('content')

    <div class="acc-page pt-3 bg-wave-top"  style="background-image: url('{{asset("theme/bg-wave-top.svg")}}')">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="box-page py-3">
                        <div class="row">
                            <div class="col-md-12">
                                @include('alert')
                            </div>
                        </div>
                        <div class="row pt-3">
                            <div class="col-md-8">
                                <div class="row ">
                                    <div class="col-md-6"> <h2 class="title-main">Cài đặt tài khoản</h2></div>
                                    <div class="col-md-6 text-end">
                                        <span class="button-custome text-white pointer submit-form-setting" >LƯU SỰ THAY ĐỔI</span>
                                    </div>
                                </div>


                            </div>
                            <div class="col-md-4">

                            </div>
                            <script>
                                $('.submit-form-setting').click(function(){
                                    $('.form-setting').submit();
                                })
                            </script>

                        </div>
                        <div class="row py-4">
                            <div class="col-md-8">

                                <div class="">
                                    @include('frontend/account/'.$type)
                                </div>

                            </div>
                            <!-- sidebar  -->
                            <div class="col-md-4">
                                <div class="account-sidebar">
                                    <div class="row px-3 pt-3">
                                        <div class="col-auto">
                                            @if(Auth::user()->img)
                                                <img height="50px" class="acc-img-logo" src="{{asset('media/'.Auth::user()->id.'/img/avatar/'.Auth::user()->img)}}" />
                                            @else
                                                <img height="50px" class="acc-img-logo" src="{{asset('media/logo.png')}}" />
                                            @endif
                                        </div>
                                        <div class="col">
                                           <div>
                                                <div><h3> {{Auth::user()->name}}</h3></div>
                                                <div>{{Auth::user()->email}}</div>
                                           </div>

                                        </div>
                                     </div>
                                     <hr>
                                    <div class="row">
                                        <div class="col-md-12">

                                            <div class="acc-list-group">
                                                <div class="acc-list-mod @if($type == 'setting') active @endif">
                                                    <a href="{{asset('tai-khoan?type=setting')}}"  aria-current="true">
                                                        <img height="20px"  src="{{asset('theme/acc-acc.svg')}}" class="me-2" /> Cài đặt tài khoản
                                                    </a>
                                                </div>
                                                <div class="acc-list-mod @if($type == 'change_password') active @endif">
                                                    <a href="{{asset('tai-khoan?type=change_password')}}"  > <img height="20px"  src="{{asset('theme/acc-pass.svg')}}" class="me-2" /> Đổi mật khẩu</a>
                                                </div>
                                                <div class="acc-list-mod">
                                                    <a href="{{asset('auth/logout')}}" class=""><img height="20px"  src="{{asset('theme/acc-logout.svg')}}" class="me-2" /> Đăng xuất</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection('content')
