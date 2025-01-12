@extends('admin.index')
@section('content')
    <div class="container-fluid">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <a href="{{asset($back)}}" class="btn btn-primary btn-sm">Quay lại</a>
         </section>
        @include('admin/alert')
        <section class="content my-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="box-body">
                        <form action="{{asset('admin/user/edit/'.$user->id)}}" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">

                            <div class="row">
                                <div class="col-md-4">
                                    <!-- email thanh vien -->
                                    <div class="form-group mb-3">
                                        <label>Email của bạn (*)</label>
                                        <input type="text" class="form-control" placeholder="Email thành viên" name="email" value="{{$user->email}}" required>
                                    </div>
                                    <!-- Mat khau  -->
                                    <div class="form-group">
                                        <label><i class="fa fa-user-secret"></i> <b>Mật khẩu(*)</b></label>
                                        <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="on" id="changepass_{{$user->id}}" name="changepass">
                                        <label class="form-check-label" for="changepass_{{$user->id}}">
                                            Đổi mật khẩu
                                        </label>
                                        </div>
                                        <input type="password" class="form-control form-control-sm pass" placeholder="******" name="password" disabled>
                                    </div>
                                    <!-- nhap lai mat khau -->
                                    <div class="form-group">
                                        <label>Nhập lại mật khẩu(*)</label>
                                        <input type="password" class="form-control form-control-sm pass" placeholder="******" name="password_again" disabled>
                                    </div>
                                    <script>
                                        $(document).ready(function(){
                                        $("#changepass_{{$user->id}}").change(function(){
                                            if($(this).is(":checked")){
                                                $(".pass").removeAttr('disabled');
                                            }
                                            else {
                                                $(".pass").attr('disabled','');
                                            }
                                        });
                                        });
                                    </script>


                                    <!-- tên đây đủ -->
                                    <div class="form-group mb-3">
                                        <label>Họ tên</label>
                                        <input type="text" class="form-control" id="name" placeholder="Họ tên" name="name" value="{{$user->name}}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Mã học viên</label>
                                        <input type="text" class="form-control"  name="code" value="{{$user->code}}">
                                    </div>
                                    <!-- so dien thoai -->
                                    <div class="form-group mb-3">
                                        <label>Số điện thoại</label>
                                        <input type="text" class="form-control" placeholder="Điện thoại" name="tel" value="{{$user->tel}}">
                                    </div>


                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label>Điểm hiểu biết</label>
                                        <input type="number" class="form-control"  name="point_knowledge" value="{{$user->point_knowledge}}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Điểm tập trung</label>
                                        <input type="number" class="form-control"  name="point_deepview" value="{{$user->point_deepview}}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Giới tính</label>
                                        <select name="sex" class="form-control">
                                            <option value="nam" @if($user->sex == 'name') selected @endif>Nam</option>
                                            <option value="nu" @if($user->sex == 'nu') selected @endif>Nữ</option>
                                         </select>
                                     </div>
                                    <div class="form-group mb-3">
                                        <label for="name_course">Ngày sinh</label>
                                        <input value="<?php  if($user->birthday){$date_birthday = date_create($user->birthday); echo date_format($date_birthday,'d-m-Y');} ?>" type="text" class="form-control exercise_ds" name="birthday">
                                        <script>
                                            $('.exercise_ds').datepicker({autoclose: true,  format: 'dd-mm-yyyy'})

                                        </script>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label> Quyền truy cập</label>
                                        <select name="user_type_id" class="form-control">
                                            @foreach($user_type_list as $user_type_r)
                                                <option value="{{$user_type_r->id}}" @if($user_type_r->id == $user->user_type_id) selected @endif>{{$user_type_r->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>



                                    <!-- anh dại diện  -->
                                    <div class="form-group mb-3">
                                        <b>Trạng thái: </b>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="status" id="statusOn" value="on" @if($user->status == 'on') checked @endif>
                                            <label class="form-check-label" for="statusOn">Công khai</label>
                                        </div>

                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="status" id="statusOff" value="off" @if($user->status == 'off') checked @endif>
                                            <label class="form-check-label" for="statusOff">Khóa</label>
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
