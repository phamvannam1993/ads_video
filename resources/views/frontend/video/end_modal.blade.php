<style>
    #bgr {
        background-image: url({{asset('/theme/bg-r.png')}});

    }
    #btbg {
        background-image: url({{asset('/theme/bg-n.png')}});

    }
</style>

<div class="modal fade" id="end_Modal" tabindex="-1" aria-labelledby="end_ModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content" id="bgr">
                <div class="modal-body" >
                    <div class="  p-4">
                            <form class="form-signin" action="{{asset('regis-ads')}}" method="POST" >
                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                                @include('alert')


                                <div>

                                    @if(Auth::user()->name == '')
                                        <div class=" title-main text-center" style="color: #1D7A92;">
                                            <h4>Điền thông tin của bạn để nhận quà</h4>
                                        </div>
                                        <div class="form-group mt-2">
                                            <label class=" mb-1"><img src="{{ asset('theme/user.svg') }}" height="20px"> Họ và tên</label>
                                            <input name="name" type="text" class="form-control form-control-lg rounded-pill" required>
                                        </div>
                                        <div class="form-group mt-2">
                                            <label class=" mb-1"><img src="{{ asset('theme/user.svg') }}" height="20px">Số điện thoại</label>
                                            <input name="tel" maxlength="10" minlength="10" type="number" class="form-control form-control-lg rounded-pill" required>
                                        </div>
                                    @else
                                        <div class=" title-main text-center" style="color: #1D7A92;">
                                            <h4>Thông báo</h4>
                                        </div>
                                    @endif
                                </div>

                            <div class="modal-footer text-center">
                                <button type="submit" class="btn " id="btbg">Xem kết quả</button>
                                <a href="{{asset('')}}" class="btn "  id="btbg">Làm lại</a>
                            </div>


                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
