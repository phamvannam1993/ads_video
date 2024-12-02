<form action="{{asset('tai-khoan/change-password')}}" method="POST">
    @csrf
    <!-- <div class="form-group mb-3">
        <label>Nhập mật khẩu cũ</label>
        <input type="password" class="form-control rounded-pill" name="password_old" required>
    </div> -->
    <div class="form-group mb-3">
        <label>Nhập mật mới</label>
        <input type="password" class="form-control rounded-pill" name="password" required>
    </div>
    <div class="form-group mb-3">
        <label>Nhập lại mật khẩu mới</label>
        <input type="password" class="form-control rounded-pill" name="password_again"  required>
    </div>
    <div class="form-group">
        <button class="btn btn-primary rounded-pill">Lưu thông tin</button>
    </div>
</form>