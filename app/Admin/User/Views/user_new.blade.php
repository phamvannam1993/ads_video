@extends('admin.index')
@section('content')
    <div class="container-fluid">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <a href="{{asset('admin/user')}}" class="btn btn-primary btn-sm">Quay lại</a>
         </section>
        @include('admin/alert')
        <section class="content my-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="box-body">
                        <form action="{{asset('admin/user/new')}}" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">

                            <div class="row">
                                <div class="col-md-6">
                                    <!-- email thanh vien -->
                                    <div class="form-group mb-3">
                                        <label>Tài khoản của bạn (*)</label>
                                        <input type="text" class="form-control" placeholder="Email thành viên" name="email" value="{{old('email')}}" required>
                                    </div>
                                     <!-- Mat khau  -->
                                     <div class="form-group mb-3">
                                        <label>Mật khẩu(*)</label>
                                        <input type="password" class="form-control" placeholder="Mật khẩu" name="password">
                                    </div>
                                    <!-- nhap lai mat khau -->
                                    <div class="form-group mb-3">
                                        <label>Nhập lại mật khẩu(*)</label>
                                        <input type="password" class="form-control" placeholder="Nhập lại mật khẩu" name="password_again">
                                    </div>

                                </div>
                                <div class="col-md-6">

                                    <!-- tên đây đủ -->
                                    <div class="form-group mb-3">
                                        <label>Họ tên</label>
                                        <input type="text" class="form-control" id="name" placeholder="Họ tên" name="name" value="{{old('name')}}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Mã học viên</label>
                                        <input type="text" class="form-control"   name="code" value="{{old('code')}}">
                                    </div>
                                    <!-- so dien thoai -->
                                    <div class="form-group mb-3">
                                        <label>Số điện thoại</label>
                                        <input type="text" class="form-control" placeholder="Điện thoại" name="tel" value="{{old('tel')}}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label> Quyền truy cập</label>
                                        <select name="user_type_id" class="form-control">
                                            @foreach($user_type_list as $user_type_r)
                                                <option value="{{$user_type_r->id}}" @if($type_id == $user_type_r->id) selected @endif>{{$user_type_r->name}}</option>
                                            @endforeach
                                        </select>
                                     </div>
                                    <div class="form-group mb-3">
                                        <label>Giới tính</label>
                                        <select name="sex" class="form-control">
                                            <option value="nam">Nam</option>
                                            <option value="nu">Nữ</option>
                                         </select>
                                     </div>
                                    <div class="form-group mb-3">
                                        <label for="name_course">Ngày sinh</label>
                                        <input type="text" class="form-control exercise_ds" name="birthday">
                                        <script>
                                            $('.exercise_ds').datepicker({autoclose: true,  format: 'dd-mm-yyyy'})
                                        </script>
                                    </div>

                                    <!-- anh dại diện  -->
                                    <div class="form-group mb-3">
                                        <b>Trạng thái: </b>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="on" checked>
                                            <label class="form-check-label" for="inlineRadio1">Công khai</label>
                                        </div>

                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="off">
                                            <label class="form-check-label" for="inlineRadio2">Khóa</label>
                                        </div>
                                    </div>


                                </div>
                            </div>

                            <div>
                                 <button type="submit" class="btn btn-primary">Gửi</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </section>
  </div>
@endsection
