<!-- Modal -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header  text-center">
            <h5 class="modal-title title-main " id="loginModalLabel" >Đăng ký</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="p-3">
                <form class="form-signin" action="{{asset('auth/register')}}" method="POST">
                    <input type="hidden" name="_token" value="{{csrf_token()}}">
                    <input  type="hidden" name="user_type_id" value="5" >
                    @include('alert')

                    <div>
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
                        <button class="btn btn-primary rounded-pill fs-5 px-3" type="submit">Đăng ký</button>

                    </div>

                </form>
            </div>
        </div>

      </div>
    </div>
</div>
<script>
    $(document).ready(function(){
         //shortcut for $(document).ready
        $(function(){
            if(window.location.hash) {
                var hash = window.location.hash;
                $(hash).modal('toggle');
            }
        });
    });
</script>
