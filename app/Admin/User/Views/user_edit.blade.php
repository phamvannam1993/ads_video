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
                                    <div class="form-group mb-3">
                                        <label> Quyền truy cập</label>
                                        <select name="user_type_id" class="form-control">
                                            @foreach($user_type_list as $user_type_r)
                                                <option value="{{$user_type_r->id}}" @if($user_type_r->id == $user->user_type_id) selected @endif>{{$user_type_r->name}}</option>
                                            @endforeach
                                        </select>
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
                                {{-- insight  --}}
                                @if($type_id==5)
                                    <div class="col-md-8">
                                        <div>
                                            <div class="form-group row  mb-4">
                                                <div class="col-md-4">
                                                    <label class="SVN-Volte-Rounded-Bold mb-2">Số điện thoại đăng ký Zalo? *</label>
                                                    <input value="{{$user->tel_zalo}}" type="text" class="form-control" name="tel_zalo" required >
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="SVN-Volte-Rounded-Bold mb-2">Tên Zalo </label>
                                                    <input value="{{$user->name_zalo}}" type="text" class="form-control" name="name_zalo" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="SVN-Volte-Rounded-Bold mb-2">Ngày tháng năm sinh của bạn </label>
                                                    <input value="<?php  $date = date_create($user -> birthday);echo date_format($date,'d-m-Y');?>" type="text" class="form-control birthday" name="birthday" required>
                                                    <script>
                                                        $('.birthday').datepicker({autoclose: true,  format: 'dd-mm-yyyy'})
                                                    </script>
                                                </div>
                                            </div>
                                            <div class="form-group row mb-4">
                                                <div class="col-md-4">
                                                    <label class="SVN-Volte-Rounded-Bold mb-2">Tỉnh/thành phố bạn đang sinh sống?</label>
                                                    <select name="tinh_id" class="form-select" required>
                                                        @foreach($tinh_list as $val)
                                                            <option value="{{$val->id}}" @if($user->tinh_id == $val->id) selected @endif>{{$val->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="SVN-Volte-Rounded-Bold mb-2">Bạn thuộc miền nào? (Bắc/Trung/Nam)</label>
                                                    <select name="mien" class="form-select" required>
                                                            <option value="Bắc" @if($user->mien == 'Bắc') selected @endif>Bắc</option>
                                                            <option value="Trung" @if($user->mien == 'Trung') selected @endif>Trung</option>
                                                            <option value="Nam" @if($user->mien == 'Nam') selected @endif>Nam</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="SVN-Volte-Rounded-Bold mb-2">Nếu ở nước ngoài, hãy ghi tên quốc gia của bạn</label>
                                                    <input value="{{$user->nation}}" type="text" class="form-control birthday" name="nation">
                                                </div>
                                            </div>
                                            <!-- row   -->
                                            <div class="form-group row mb-4">
                                                <div class="col-md-6">
                                                    <label class="SVN-Volte-Rounded-Bold mb-2">Bạn đang làm mảng công việc gì?</label>
                                                    <select name="work" class="form-select" required id="work">
                                                        <option>Khối hành chính nhà nước (Công chức, viên chức)</option>
                                                        <option>Khối hành chính sự nghiệp (Giáo dục đào tạo, Y tế)</option>
                                                        <option>Khối an ninh, quốc phòng</option>
                                                        <option>Khối doanh nghiệp sản xuất tư nhân</option>
                                                        <option>Khối kinh doanh dịch vụ, bán lẻ, marketing, sales (B2B, B2C)</option>
                                                        <option>Khối kinh doanh cá thể</option>
                                                        <option>Khối ngành tài chính, ngân hàng</option>
                                                        <option>Khối công nghệ thông tin, lập trình viên, thiết kế</option>
                                                        <option>Làm việc độc lập, tự do (Freelancer)</option>
                                                        <option>Nội trợ/ Không đi làm</option>
                                                        <option>Đang đi học</option>
                                                        <option>KHÁC</option>
                                                    </select>
                                                    <script>
                                                        $('#work').val('{{$user->work}}')
                                                    </script>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="SVN-Volte-Rounded-Bold mb-2">Chuyên môn, chức vụ của bạn?*</label>
                                                    <select name="skill" class="form-select" required id="skill">
                                                    <option>Công chức / viên chức / nhân viên văn phòng / kế toán</option>
                                                    <option>Chuyên viên/chuyên gia/kỹ sư làm việc chuyên môn</option>
                                                    <option>Quản lý <20 nhân sự</option>
                                                    <option>Quản lý 20-100 nhân sự</option>
                                                    <option>Quản lý >100 nhân sự</option>
                                                    <option>Người kinh doanh cá thể, hộ gia đình</option>
                                                    <option>Giáo viên/Cán bộ quản lý ngành giáo dục</option>
                                                    <option>Công an/bộ đội</option>
                                                    <option>Y bác sĩ, dược sĩ</option>
                                                    <option>Nội trợ/ Không đi làm</option>
                                                    <option>Đang đi học</option>
                                                    <option>Đã nghỉ hưu</option>
                                                    <option>KHÁC</option>
                                                    </select>
                                                    <script>
                                                        $('#skill').val('{{$user->skill}}')
                                                    </script>
                                                </div>
                                            </div>

                                            <!-- row   -->
                                            <div class="form-group row mb-4">
                                                <div class="col-md-6">
                                                    <label class="SVN-Volte-Rounded-Bold mb-2">Thu nhập bình quân của bạn khoảng bao nhiêu 1 tháng?</label>
                                                    <select name="wage" class="form-select" required id="wage">
                                                        <option>Dưới 10 triệu/tháng</option>
                                                        <option>10-15 triệu/tháng</option>
                                                        <option>15-20 triệu/tháng</option>
                                                        <option>20-30 triệu/tháng</option>
                                                        <option>30-50 triệu/tháng</option>
                                                        <option>50-100 triệu/tháng</option>
                                                        <option>Trên 100 triệu/tháng</option>
                                                    </select>
                                                    <script>
                                                        $('#wage').val('{{$user->wage}}')
                                                    </script>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="SVN-Volte-Rounded-Bold mb-2">Bạn thuộc nhóm giới tính nào sau đây?</label>
                                                    <select name="sex" class="form-select" required id="sex">
                                                        <option value="nam">Nam</option>
                                                        <option value="nu">Nữ</option>
                                                        <option value="khac">Khác</option>

                                                    </select>
                                                    <script>
                                                        $('#sex').val('{{$user->sex}}')
                                                    </script>
                                                </div>
                                            </div>

                                            <!-- row  -->
                                            <div class="form-group row mb-4">
                                                <div class="col-md-4">
                                                    <label class="SVN-Volte-Rounded-Bold mb-2">Bạn thuộc nhóm độ tuổi nào sau đây?</label>
                                                    <select name="old_ranger" class="form-select" required id="old_ranger">
                                                        <option>Dưới 18 tuổi</option>
                                                        <option>Từ 18 - 25 tuổi</option>
                                                        <option>Từ 26 - 30 tuổi</option>
                                                        <option>Từ 31 - 35 tuổi</option>
                                                        <option>Từ 36 - 40 tuổi</option>
                                                        <option>Từ 41 - 55 tuổi</option>
                                                        <option>Trên 55 tuổi</option>
                                                    </select>
                                                    <script>
                                                        $('#old_ranger').val('{{$user->old_ranger}}')
                                                    </script>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="SVN-Volte-Rounded-Bold mb-2">Tình trạng hôn nhân *</label>
                                                    <select name="marital_status" class="form-select" required id="marital_status">
                                                    <option>Chưa kết hôn</option>
                                                    <option>Đã kết hôn</option>
                                                    <option>Đã ly hôn</option>
                                                    </select>
                                                    <script>
                                                        $('#marital_status').val('{{$user->marital_status}}')
                                                    </script>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="SVN-Volte-Rounded-Bold mb-2">Bạn biết tới khóa học từ đâu? *</label>
                                                    <select name="course_source" class="form-select" required id="course_source">
                                                        <option>Do bạn bè/người thân đã học giới thiệu.</option>
                                                        <option>Thông qua truyền thông trong các nhóm/các lớp đã học tại BKE</option>
                                                        <option>Được BKE tặng</option>
                                                        <option>Thông qua buổi livestream của Thầy Cô</option>
                                                        <option>Từ Facebook/Youtube Thầy Trần Việt Quân</option>
                                                        <option>Từ Facebook/Youtube Cô Kim Sơn/Làng hạnh phúc</option>
                                                        <option>Người thân đăng ký cho đi học</option>
                                                        <option>Lướt trên mạng XH vô tình thấy thông tin</option>
                                                        <option>Khác</option>
                                                    </select>
                                                    <script>
                                                        $('#course_source').val('{{$user->course_source}}')
                                                    </script>
                                                </div>
                                            </div>
                                            <!-- row  -->
                                            <div class="form-group row mb-4">

                                                <div class="col-md-12">
                                                    <label class="SVN-Volte-Rounded-Bold mb-2">Bạn đã từng học khóa học nào của BKE? *</label>
                                                    <?php
                                                        $course_old = [
                                                            [
                                                                'name' => 'Chánh kiến 1 offline',
                                                                'id' => '1'
                                                            ],
                                                            [
                                                                'name' => 'Chánh kiến 2 offline',
                                                                'id' => '2'
                                                            ],
                                                            [
                                                                'name' => 'Chánh kiến 3H ( Học-Hiểu-Hành )',
                                                                'id' => '3'
                                                            ],
                                                            [
                                                                'name' => 'Trái tim thông tuệ',
                                                                'id' => '4'
                                                            ],
                                                            [
                                                                'name' => 'Rèn trí sáng suốt',
                                                                'id' => '5'
                                                            ],
                                                            [
                                                                'name' => 'Nhân sự kế thừa',
                                                                'id' => '6'
                                                            ],
                                                            [
                                                                'name' => 'Dạy con 3 gốc/ 30 Ngày chuyển hoá cùng con',
                                                                'id' => '7'
                                                            ],
                                                            [
                                                                'name' => 'Nhân tướng ứng dụng',
                                                                'id' => '8'
                                                            ],
                                                            [
                                                                'name' => 'Kinh Dịch',
                                                                'id' => '9'
                                                            ],
                                                            [
                                                                'name' => 'Tinh hoa lãnh đạo á đông',
                                                                'id' => '10'
                                                            ],
                                                            [
                                                                'name' => 'Bí quyết xây dựng đội ngũ',
                                                                'id' => '11'
                                                            ],
                                                            [
                                                                'name' => 'Tình Yêu Hôn Nhân 3 Gốc',
                                                                'id' => '12'
                                                            ],
                                                            [
                                                                'name' => 'Giải mã sự nghiệp',
                                                                'id' => '13'
                                                            ],
                                                            [
                                                                'name' => 'Thay đổi cuộc đời bằng Thần số học',
                                                                'id' => '14'
                                                            ],
                                                            [
                                                                'name' => 'Lãnh đạo chính mình (Cô Kim Sơn)',
                                                                'id' => '15'
                                                            ],
                                                            [
                                                                'name' => 'Một ngày hạnh phúc (Thầy Nguyễn Mạnh Cường)',
                                                                'id' => '16'
                                                            ],
                                                            [
                                                                'name' => 'X3 năng suất',
                                                                'id' => '17'
                                                            ],
                                                            [
                                                                'name' => 'Đây là lần đầu tôi đăng ký học tại BKE',
                                                                'id' => '18'
                                                            ],
                                                            [
                                                                'name' => 'Thức tỉnh mục đích sống (Thầy Nguyễn Mạnh Cường)',
                                                                'id' => '19'
                                                            ]
                                                        ];




                                                    ?>
                                                <div class="row">
                                                        @foreach($course_old as $course)
                                                            <div class="col-md-4">
                                                                <div class="form-check">
                                                                    <input

                                                                    @if($user->course_list)
                                                                        @foreach(json_decode($user->course_list) as $val)
                                                                            @if($val == $course['name']) checked @endif
                                                                        @endforeach
                                                                    @endif
                                                                    class="form-check-input" type="checkbox" name="course_list[]" value="{{$course['name']}}" id="course_name_{{$course['id']}}">
                                                                    <label class="form-check-label" for="course_name_{{$course['id']}}">
                                                                    {{$course['name']}}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        @endforeach

                                                </div>
                                                </div>
                                            </div>
                                            <div class="row my-4 justify-content-center">
                                                <div class="col-md-12">
                                                ️    <label class="SVN-Volte-Rounded-Bold mb-2">🎯 🎯  🎯 Mời bạn hãy chọn Cách Học Phù Hợp với bạn nhé!</lablel>

                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="study_type" id="cam_ket" value="cam_ket" @if($user-> study_type == 'cam_ket') checked @endif>
                                                            <label class="form-check-label" for="cam_ket">
                                                                Nhóm Cam Kết
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" name="study_type" id="tu_do" value="tu_do" @if($user-> study_type == 'tu_do') checked @endif>
                                                            <label class="form-check-label" for="tu_do">
                                                                Nhóm Tự Do
                                                            </label>
                                                    </div>
                                                </div>
                                            </div>



                                        </div>
                                    </div>
                                @endif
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
