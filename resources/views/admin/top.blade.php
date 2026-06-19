<div class="">
    <nav class="navbar navbar-expand-lg navbar-light" aria-label="Eleventh navbar example">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{asset('')}}" target="_blank">
                <img src="{{asset('theme/logo-3goc.png')}}" height="40px" alt="logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample09"
                aria-controls="navbarsExample09" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarsExample09">


                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Hướng dẫn</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"> {{auth::user()-> email}}</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="dropdown09" data-bs-toggle="dropdown"
                            aria-expanded="false"></a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdown09">
                            <li>
                                <a href="{{asset('auth/logout')}}" class="dropdown-item">
                                    <i class="fa fa-sign-out-alt"></i> Thoát
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <nav class="navbar navbar-expand-lg navbar-blue bg-blue" aria-label="Eleventh navbar example">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{asset('admin/dashboard')}}">
                <i class="fa-solid fa-house-chimney"></i>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample09"
                aria-controls="navbarsExample09" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>


            <div class="collapse navbar-collapse" id="navbarsExample09">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <!-- <li class="nav-item dropdown mx-2">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa-solid fa-circle-play"></i> Quản lý khóa học</a>
                        <ul class="dropdown-menu">
                            

                    
                            @can('course_view')
                                <li>
                                    <a class="dropdown-item" href="{{asset('admin/videoLive')}}">
                                        <i class="fa-solid fa-circle-play"></i> Video Live
                                    </a>
                                </li>
                            @endcan
                            @can('course_view')
                                <li>
                                    <a class="dropdown-item" href="{{asset('admin/slideCourse')}}">
                                        <i class="fa-brands fa-slideshare"></i> Slide bài học
                                    </a>
                                </li>
                            @endcan
                            @can('comment_view')
                                <li>
                                    <a class="dropdown-item" href="{{asset('admin/comment')}}">
                                        <i class="fa-solid fa-comment"></i> Bình luận
                                    </a>
                                </li>
                            @endcan
                            
                            
                           
                            <li >
                                <a class="dropdown-item" href="{{asset('admin/exercise?type=support')}}">
                                    <i class="fa-solid fa-headset"></i> Hỗ trợ
                                </a>
                            </li>
                        </ul>
                    </li> -->
                    @can('course_view')
 
                        <li class="nav-item ">
                            <a class="nav-link" href="{{asset('admin/course')}}"  ><i class="fa-solid fa-chalkboard-user"></i> Video</a>
                        </li>
                        
                    @endcan
                    <!-- @can('student_view')
                        <li class="nav-item ">
                            <a class="nav-link" href="{{asset('admin/student')}}">
                                <i class="fa-solid fa-users"></i> Học viên
                            </a>
                        </li>
                    @endcan
                    @can('teacher_view')
                        <li class="nav-item ">
                            <a class="nav-link" href="{{asset('admin/teacher')}}">
                            <i class="fa-solid fa-person-chalkboard"></i> Giảng viên
                            </a>
                        </li>
                    @endcan
                    @can('exercise_view')
                        <li class="nav-item ">
                            <a class="nav-link" href="{{asset('admin/exercise?type=exercise')}}">
                                <i class="fa-solid fa-file-invoice"></i> Bài tập
                            </a>
                        </li>
                    @endcan
                    @can('exercise_view')
                        <li class="nav-item ">
                            <a class="nav-link" href="{{asset('admin/exercise?type=challenge')}}">
                                <i class="fa-solid fa-dumbbell"></i> Thử thách
                            </a>
                        </li>
                    @endcan -->
                    {{-- edittor  --}}
                    <!-- <li class="nav-item dropdown mx-2">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa-solid fa-edit"></i>Tool Editor</a>
                        <ul class="dropdown-menu">
                            @can('editor')

                                <li>
                                    <a class="dropdown-item" href="{{asset('admin/app')}}"  ><i class="fa-brands fa-app-store"></i> App</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{asset('admin/gift')}}"  ><i class="fa-solid fa-gift"></i> Quà tặng</a>
                                </li>
                            @endcan

                        </ul>
                    </li> -->

                </ul>
                <ul class="navbar-nav me-end mb-2 mb-lg-0">
                    @can('setting')
                        <li class="nav-item dropdown mx-2">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">Cài đặt</a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @can('user_view')
                                    <li><a class="dropdown-item" href="{{asset('admin/user/user_type')}}"> Tài khoản</a></li>
                                @endcan
                                <li><a class="dropdown-item" href="{{asset('admin/cat')}}"> Danh mục</a></li>
                                <li><a class="dropdown-item" href="{{asset('admin/menu')}}">Menu</a></li>
                                <li><a class="dropdown-item" href="{{asset('admin/slide')}}">Slide</a></li>
                                <li><a class="dropdown-item" href="{{asset('admin/teacher_manager/username_teacher_manager_setting')}}">Đồng bộ tài khoản giáo viên</a></li>
                                <li><a class="dropdown-item" href="{{asset('admin/config')}}">Cài đặt</a></li>
                            </ul>
                        </li>
                    @endcan

                </ul>

            </div>
        </div>
    </nav>
    <div class="container-fluid">
        <div class="row my-3">
            <div class="col-6">
                <h3 class="">
                    {{$title}}
                </h3>
            </div>

        </div>
    </div>

</div>
