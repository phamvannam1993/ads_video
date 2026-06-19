<!-- Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header  text-center">
          <h5 class="modal-title title-main " id="loginModalLabel" >Đăng nhập</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="p-3">
                <form class="form-signin" action="{{asset('auth/login')}}" method="POST">

                    <input type="hidden" name="back" value="@if(isset($_GET['back'])){{$_GET['back']}}@endif">
                    <input type="hidden" name="_token" value="{{csrf_token()}}">

                    @include('alert')
                    <div class="login-form">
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

                        <button class="btn btn-primary rounded-pill fs-5 px-3" type="submit">Đăng nhập</button>

                    </div>


                </form>
            </div>
        </div>

      </div>
    </div>
</div>
