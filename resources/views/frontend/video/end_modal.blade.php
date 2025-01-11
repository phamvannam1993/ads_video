<style>
    #bgr {
        background-image: url({{asset('/theme/bg-r.png')}});

    }
    #btbg {
        background-image: url({{asset('/theme/bg-n.png')}});

    }
    #btbg2 {
        background-image: url({{asset('/theme/bg-n2.png')}});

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
                                        <div class=" title-main text-center color-orgin" >
                                            <h4>Điền thông tin của bạn để nhận quà</h4>
                                        </div>
                                        <div class="form-group row mt-2">
                                           <div class="col-6">
                                                <label class=" mb-1"><img src="{{ asset('theme/user.svg') }}" height="20px"> Họ và tên</label>
                                                <input name="name" type="text" class="form-control rounded-pill" required>
                                           </div>
                                           <div class="col-6">
                                                <label class=" mb-1"><img src="{{ asset('theme/user.svg') }}" height="20px">Số điện thoại</label>
                                                <input name="tel" maxlength="10" minlength="10" type="number" class="form-control rounded-pill" required>
                                           </div>
                                        </div>

                                        <div class="form-group row mt-2">
                                           <div class="col-6">
                                                <label class=" mb-1">Ngân hàng</label>
                                                <input name="bank"  type="text" class="form-control rounded-pill" required>
                                           </div>
                                           <div class="col-6">
                                                <label class=" mb-1">Số tài khoản</label>
                                                <input name="bank_stk"  type="text" class="form-control rounded-pill" required>
                                           </div>
                                        </div>
                                    @else
                                        <div class=" title-main text-center color-orgin" >
                                            <h4>Thông báo</h4>
                                        </div>
                                    @endif
                                </div>

                            <div class="modal-footer text-center">
                                <button type="submit" class="btn text-white" id="btbg">NHẬN THƯỞNG</button>
                                <a href="{{asset('vq')}}" class="btn text-white"  id="btbg2">XEM LẠI VIDEO</a>
                            </div>


                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
