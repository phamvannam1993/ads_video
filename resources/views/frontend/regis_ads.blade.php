@extends('index_auth')
@section('content')
    <div class="container">
        <div class="row justify-content-center">

            <div class="col-md-4">
                <div class="bg-white-main mt-5 ">
                    <form class="form-signin" action="{{asset('regis-ads')}}" method="POST">
                        <input type="hidden" name="_token" value="{{csrf_token()}}">
                        <input type="hidden" name="user_type_id" i value="5">
                        @include('alert')

                        <div>
                            <div class=" title-main text-center" style="color: #1D7A92;">
                                <h4>Điền thông tin của bạn</h4>
                            </div>
                            <div class="first-tut">
                                1. CHỌN TỪ KHÓA ở góc dưới <br />
                                2. Trả lời câu hỏi trắc nghiệm <br />
                                3. Nhận phần thưởng <br />
                            </div>

                            <div class="form-group mt-2">
                                <label class=" mb-1"><img src="{{ asset('theme/user.svg') }}" height="20px"> Họ và tên</label>
                                <input name="name" type="text" class="form-control form-control-lg rounded-pill" required>
                            </div>
                            <div class="form-group mt-2">
                                <label class=" mb-1"><img src="{{ asset('theme/user.svg') }}" height="20px">Số điện thoại</label>
                                <input name="tel" maxlength="10" minlength="10" type="number" class="form-control form-control-lg rounded-pill" required>
                            </div>
                        </div>


                        <div class="text-center mt-2 ">
                            <button class="btn btn-primary rounded-pill  px-3" type="submit" style="background-color: #1D7A92;">Xem video</button>

                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>



@endsection('content')
