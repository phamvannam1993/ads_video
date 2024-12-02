@extends('frontend.index')
@section('content')
    <div class="main bg-wave-top bg-blue-nhat pt-2" style="background-image: url('{{asset("theme/bg-wave-top.svg")}}')">

        <div class="container">

            <div class="row">

                <div>
                    <img src="{{asset('theme/banner-insight.png')}}" class="w-100 rounded">
                </div>
                <div class="col-md-12 text-center my-4 fs-1 title-main">
                   <h1> Bạn thân mến, để chúng ta hiểu nhau hơn, để BTC có thể sẻ chia và hỗ trợ bạn tối đa, hãy bỏ ra vài phút để điền form thông tin dưới đây nhé!</h1>
                </div>
                <div class="col-md-12">
                <form action="{{asset('form/insight')}}" method="POST">
                    @csrf

                    <div>
                        <!-- zalo  -->
                        <div class="form-group row  mb-4">
                            <div class="col-md-4">
                                <label class="SVN-Volte-Rounded-Bold mb-2">Họ và tên: {{Auth::user()->name}}</label>

                             </div>
                            <div class="col-md-4">
                                <label class="SVN-Volte-Rounded-Bold mb-2">Email: {{Auth::user()->email_2}}</label>
                            </div>

                            <div class="col-md-4">
                                <label class="SVN-Volte-Rounded-Bold mb-2">Số điện thoại: {{Auth::user()->tel}}</label>
                            </div>
                        </div>
                        <div class="form-group row  mb-4">
                            <div class="col-md-4">
                                <label class="SVN-Volte-Rounded-Bold mb-2">Số điện thoại đăng ký Zalo? *</label>
                                <input type="text" class="form-control" name="tel_zalo" required>
                                <div> Nếu là số điện thoại nước ngoài, hãy ghi rõ mã quốc gia (ví dụ: số đt ở Mỹ +1 987654321)</div>
                            </div>
                            <div class="col-md-4">
                                <label class="SVN-Volte-Rounded-Bold mb-2">Tên Zalo </label>
                                <input type="text" class="form-control" name="name_zalo" required>
                                <div>(tên hiển thị bạn đặt cho tài khoản Zalo của mình, dùng cho BTC nhận diện để kết nối bạn vào lớp học)</div>
                            </div>
                            <div class="col-md-4">
                                <label class="SVN-Volte-Rounded-Bold mb-2">Ngày tháng năm sinh của bạn </label>
                                <input type="text" class="form-control birthday" name="birthday" required>
                                <div>(lấy ngày in trên CCCD/Hộ chiếu, định dạng Ngày/Tháng/Năm)</div>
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
                                        <option value="{{$val->id}}">{{$val->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="SVN-Volte-Rounded-Bold mb-2">Bạn thuộc miền nào? (Bắc/Trung/Nam)</label>
                                <select name="mien" class="form-select" required>
                                        <option value="Bắc">Bắc</option>
                                        <option value="Trung">Trung</option>
                                        <option value="Nam">Nam</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="SVN-Volte-Rounded-Bold mb-2">Nếu ở nước ngoài, hãy ghi tên quốc gia của bạn</label>
                                <input type="text" class="form-control birthday" name="nation">
                            </div>
                        </div>
                        <!-- row   -->
                        <div class="form-group row mb-4">
                            <div class="col-md-6">
                                <label class="SVN-Volte-Rounded-Bold mb-2">Bạn đang làm mảng công việc gì?</label>
                                <select name="work" class="form-select" required>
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
                            </div>
                            <div class="col-md-6">
                                <label class="SVN-Volte-Rounded-Bold mb-2">Chuyên môn, chức vụ của bạn?*</label>
                                <select name="skill" class="form-select" required>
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
                            </div>
                        </div>

                        <!-- row   -->
                        <div class="form-group row mb-4">
                            <div class="col-md-6">
                                <label class="SVN-Volte-Rounded-Bold mb-2">Thu nhập bình quân của bạn khoảng bao nhiêu 1 tháng?</label>
                                <select name="wage" class="form-select" required>
                                    <option>Dưới 10 triệu/tháng</option>
                                    <option>10-15 triệu/tháng</option>
                                    <option>15-20 triệu/tháng</option>
                                    <option>20-30 triệu/tháng</option>
                                    <option>30-50 triệu/tháng</option>
                                    <option>50-100 triệu/tháng</option>
                                    <option>Trên 100 triệu/tháng</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="SVN-Volte-Rounded-Bold mb-2">Bạn thuộc nhóm giới tính nào sau đây?</label>
                                <select name="sex" class="form-select" required>
                                    <option value="nam">Nam</option>
                                    <option value="nu">Nữ</option>
                                    <option value="khac">Khác</option>

                                </select>
                            </div>
                        </div>

                        <!-- row  -->
                        <div class="form-group row mb-4">
                            <div class="col-md-4">
                                <label class="SVN-Volte-Rounded-Bold mb-2">Bạn thuộc nhóm độ tuổi nào sau đây?</label>
                                <select name="old_ranger" class="form-select" required>
                                    <option>Dưới 18 tuổi</option>
                                    <option>Từ 18 - 25 tuổi</option>
                                    <option>Từ 26 - 30 tuổi</option>
                                    <option>Từ 31 - 35 tuổi</option>
                                    <option>Từ 36 - 40 tuổi</option>
                                    <option>Từ 41 - 55 tuổi</option>
                                    <option>Trên 55 tuổi</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="SVN-Volte-Rounded-Bold mb-2">Tình trạng hôn nhân *</label>
                                <select name="marital_status" class="form-select" required>
                                <option>Chưa kết hôn</option>
                                <option>Đã kết hôn</option>
                                <option>Đã ly hôn</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="SVN-Volte-Rounded-Bold mb-2">Bạn biết tới khóa học từ đâu? *</label>
                                <select name="course_source" class="form-select" required>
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
                                                <input class="form-check-input" type="checkbox" name="course_list[]" value="{{$course['name']}}" id="course_name_{{$course['id']}}">
                                                <label class="form-check-label" for="course_name_{{$course['id']}}">
                                                {{$course['name']}}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <!-- chon cach hoc  -->
                                <div class="row my-4">
                                    <div class="col-md-6">
                                        <img src="{{asset('theme/cach-hoc.png')}}" class="w-100">
                                    </div>
                                    <div class="col-md-6">
                                        <img src="{{asset('theme/cach-hoc-1.png')}}" class="w-100">
                                    </div>
                                </div>
                                <div class="row my-4 justify-content-center">
                                    <div class="col-md-7">
                                    ️    <label class="SVN-Volte-Rounded-Bold mb-2">🎯 🎯  🎯 Mời bạn hãy chọn Cách Học Phù Hợp với bạn nhé!</lablel>

                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="study_type" id="cam_ket" value="cam_ket" checked>
                                                <label class="form-check-label" for="cam_ket">
                                                    Nhóm Cam Kết
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="study_type" id="tu_do" value="tu_do">
                                                <label class="form-check-label" for="tu_do">
                                                    Nhóm Tự Do
                                                </label>
                                        </div>
                                    </div>
                                </div>
                                <!-- chon cach hoc  -->
                                <div class="row my-4 justify-content-center">
                                    <div class="col-md-7">
                                    ️    <label class="SVN-Volte-Rounded-Bold mb-2">️🎯 🎯  🎯 Mời bạn hãy đọc thật kỹ Quy định bảo lưu của lớp học nhé! </label>
                                        <div>
                                            1. Thời hạn nhận form đăng ký bảo lưu: 23h59' ngày 22/12/2024, BTC không tiếp nhận form đăng ký bảo lưu sau thời điểm này <br />
                                            2. Chỉ được bảo lưu 1 lần và phải nhập học khóa Đọc vị K9T (lịch học K9T sẽ được thông báo sau). <br />
                                            3. Ban tổ chức không tiếp nhận form đăng ký bảo lưu của những người đã từng bảo lưu lớp Đọc vị bất kỳ ai trước đây.<br />
                                        </div>
                                        <div class="form-check my-3">
                                            <input class="form-check-input" type="checkbox" name="approve" value="on" id="approve" required>
                                    
                                            <label class="form-check-label" for="approve">
                                            Tôi đã hiểu rõ và đồng ý với Quy định bảo lưu
                                        </label>
                                    </div>
                                </div>


                            </div>
                        </div>


                        <!-- submit  -->

                        <div class="form-group row my-4">
                            <div class="col-md-12 text-center">
                                <button class="btn  btn-primary" >Gửi thông tin</button>
                            </div>
                        </div>


                    </div>
                </form>

              </div>
            </div>
        </div>


    </div>
@endsection('content')
