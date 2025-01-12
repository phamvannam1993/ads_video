@extends('frontend.index')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="auth-name text-white  text-center">
            <div class="video-des">Để nhận phần thưởng, vui lòng </div>
            <div class="video-des">cung cấp đủ các thông tin sau:</div>
        </div>

        <div class="my-3">
            <div class="tut text-white p-3 radius-20">
                <form class="form-signin" action="{{asset('regis-ads')}}" method="POST" >
                    <input type="hidden" name="_token" value="{{csrf_token()}}">
                    <div class="form-group mt-2">
                        <label class=" mb-1"> Họ và tên</label>
                        <input value="{{Auth::user()->name}}" name="name" type="text" class="form-control rounded-pill" required>
                    </div>
                    <div class="form-group mt-2">
                        <label class=" mb-1">Địa chỉ</label>
                        <input  value="{{Auth::user()->address}}" name="address" maxlength="10" minlength="10" type="text" class="form-control rounded-pill" required>
                    </div>
                    <div class="form-group mt-2">
                        <label class=" mb-1">Số điện thoại</label>
                        <input  value="{{Auth::user()->tel}}" name="tel" maxlength="10" minlength="10" type="number" class="form-control rounded-pill" required>
                    </div>
                    <div class="form-group mt-2">
                        <label class=" mb-1">Số tài khoản</label>
                        <input  value="{{Auth::user()->bank_stk}}" name="bank_stk"  type="text" class="form-control rounded-pill" required>
                    </div>


                    <div class="form-group mt-2">
                        <label class=" mb-1">Ngân hàng</label>
                        <input  value="{{Auth::user()->bank}}" name="bank"  type="text" class="form-control rounded-pill" required>
                    </div>
                    <div class="form-group mt-2">
                        <label class=" mb-1">Nghề nghiệp</label>
                        <input  value="{{Auth::user()->job}}" name="job"  type="text" class="form-control rounded-pill" required>
                    </div>
                    <div class="form-group mt-3 text-center">
                        <button type="submit" class="btn bg-white color-orgin radius-15 SVN-Volte-Rounded-Bold" id="btbg">GỬI</button>
                    </div>
                </form>
            </div>
        </div>


    </div>
</div>
<!-- modau  xem ket qua  -->
@include('frontend/video/result_modal')
@endsection('content')

