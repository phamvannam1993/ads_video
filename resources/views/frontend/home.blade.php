@extends('frontend.index')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="auth-name text-white  text-center">
            <div class="video-des">Chúc mừng bạn đã may mắn nhận<br /> được thông tin này.</div>
        </div>
        <div class="my-3">
            <img src="{{asset('theme/home.png')}}" class="w-100 radius-20">
        </div>
        <div class="my-3">
            <div class="tut bg-white px-3 py-1 radius-20">
                <div class="tut-title text-center SVN-Volte-Rounded-Bold radius-20 py-1">
                    HÃY TẬP TRUNG XEM VIDEO DƯỚI ĐÂY
                </div>
                <div class="tut-step color-orgin SVN-Volte-Rounded-Bold mt-3">
                    <div class="my-2">1. Chọn từ khoá</div>
                    <div class="my-2">2. Trả lời câu hỏi</div>
                    <div class="my-2">3. Nhận phần thưởng tiền mặt ngay</div>
                </div>
            </div>
        </div>
        <div class="my-2 text-center SVN-Volte-Rounded-Bold text-white">
            Dễ dàng, thú vị, phần thưởng <br> hấp dẫn đang chờ bạn!
        </div>
        <div class="my-2 text-center">

            <a href="{{asset('vq')}}" class="btn bg-white radius-30 btn-white color-orgin SVN-Volte-Rounded-Bold px-4"> XEM NGAY</a>
        </div>
    </div>
</div>
@endsection('content')

