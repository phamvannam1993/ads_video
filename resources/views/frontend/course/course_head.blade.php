<div class="row">
    <div class="col-md-6">
        <div class="course-img text-center mt-3">
            @if($course->img)
                <img src="{{asset('media/'.$course->user_id.'/img/course/'.$course->img)}}" class="w-100">
            @else
                <img src="{{asset('theme/img_def.png')}}" class="w-100">
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="">
            <h1 class="title-main"> {{$course->name}}</h1>
        </div>
        <div class=" my-2 fs-4">
            @if(isset($course->F_teacher))
                <b>Giảng viên: {{$course->F_teacher->name}}</b>
            @endif
        </div>
        <div class="my-2 fs-4">
            Học phí: <span class="title-main text-danger">{{number_format($course->price)}} VNĐ</span>
        </div>
        <div class="my-2">
            <?php echo nl2br ($course->des) ?>
        </div>

        <div class="my-3 p-3">

            <div class="row">
                <div class="col-md-12 my-3">
                    <div class="text-center">
                         @if(!$check_user_course)
                            <a href="{{asset('form/register-course?course_id='.$course->id)}}" class="button-yellow ">Đăng ký khóa học</a>
                        @else
                            <button type="button" class="button-yellow">Bạn đã đăng ký khóa học này</button>
                        @endif
                    </div>

                </div>
                <div class="col-md-6 my-3">
                    <a href="{{asset('form/register-course?course_id='.$course->id)}}" class="button-green ">
                        <div class="text-white">Sổ tay</div>
                        <div class="text-white">TRÁI TIM THÔNG TUỆ</div>
                    </a>
                </div>
                <div class="col-md-6 my-3">
                    <a href="{{asset('form/register-course?course_id='.$course->id)}}" class="button-blue">
                        <div class="text-white">LAN TỎA KHÓA HỌC</div>
                        <div class="text-white">Lan tỏa khóa học và nhận quà</div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
