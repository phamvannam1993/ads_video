<nav class="navbar navbar-expand-md top" aria-label="Fourth navbar example">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{asset('')}}">
            <img src="{{asset('theme/logo-3goc.png')}}" >
        </a>
        <form action="{{asset('search')}}" method="GET" id="form_search" class="my-1">
            <input type="hidden" name="type" value="course">
            <div class="input-group">
                <input class="form-control rounded-start-pill menu-search" type="text" name="keyword" placeholder="Tìm kiếm" value="@if(isset($keyword)){{$keyword}}@endif">

                <span class="input-group-text rounded-end-pill  menu-search" id="basic-addon2"><img class="pointer button_submit_form" src="{{asset('theme/search.svg')}}" height="20px"></span>
              </div>
        </form>


        <script>
            $('.button_submit_form').click(function(){
                $('#form_search').submit();
            });

            $('.input').keypress(function (e) {
            if (e.which == 13) {
                $('#form_search').submit();
                return false;    //<---- Add this line
            }
            });
        </script>
        <!-- desktop  -->
        <div class="navbar-collapse menu-desktop" id="navbarsExample04" style="">

            <script>
                $('.button_submit_form').click(function(){
                    $('#form_search').submit();
                });

                $('.input').keypress(function (e) {
                if (e.which == 13) {
                    $('#form_search').submit();
                    return false;    //<---- Add this line
                }
                });
            </script>
            <ul class="navbar-nav me-auto mb-2 mb-md-0">
                <li class="nav-item nav-item-sign">
                    <a href="{{asset('')}}" class=" a-top-menu  ">
                        <img src="{{asset('theme-bke/i-home.svg')}}" style="height: 25px"  class="me-2"/> Trang chủ
                    </a>
                </li>
                @if(Auth::user())
                    @if(Auth::user()->user_type_id == 1 or Auth::user()->user_type_id == 4)
                        <li class="nav-item nav-item-sign" >
                            <a href="{{asset('admin/course')}}" class="a-top-menu">
                                <i class="fa-solid fa-circle-play"></i> Thêm khóa học
                            </a>
                        </li>
                    @endif
                    @if(Auth::user()->user_type_id == 5)
                        <li class="nav-item nav-item-sign" >
                            <a href="#" class="a-top-menu text-warning" data-bs-toggle="modal" data-bs-target="#scoresModal">
                                <i class="fa-solid fa-star"></i> Thang điểm
                            </a>
                        </li>
                    @endif
                @endif
            </ul>

            <ul class="navbar-nav ms-auto mb-2 mb-md-0">


                @if(Auth::user())
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                            @if(Auth::user()->img)
                                <img  src="{{asset('media/'.Auth::user()->id.'/img/avatar/'.Auth::user()->img)}}" height="40px" class="rounded-circle menu-avatar" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @else
                                <img src="{{asset('theme/img_def.png')}}" height="40px" class="rounded-circle  menu-avatar" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @endif
                            {{Auth::user()->name}}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end " style="width: 230px; padding:10px">
                            <li>
                                <div class="row">
                                    <div class="col-auto" style="padding-right:5px">
                                        @if(Auth::user()->img)
                                            <img src="{{asset('media/'.Auth::user()->id.'/img/avatar/'.Auth::user()->img)}}" height="40px" class="rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        @else
                                            <img src="{{asset('theme/img_def.png')}}" height="40px" class="rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        @endif
                                    </div>
                                    <div class="col" style="padding-left:5px">
                                        <div class="SVN-Volte-Rounded-Bold"> {{Auth::user()->name}}</div>
                                        {{Auth::user()->email}}
                                    </div>
                                </div>
                            </li>
                            <li><hr></li>
                            <li class="my-1"><a class="dropdown-item div-flex" href="{{asset('tai-khoan?type=setting')}}">  <img src="{{asset('theme/menu-account.svg')}}" height="20px"  class="me-2" /> Tài khoản</a></li>
                            @if(Auth::user()->user_type_id == 1 or Auth::user()->user_type_id == 4 or Auth::user()->user_type_id == 7)
                                <li><a class="dropdown-item div-flex" href="{{asset('admin/dashboard')}}"><img src="{{asset('theme/menu-quan-ly.svg')}}" height="20px" class="me-2" /> Quản trị</a></li>
                            @endif
                            <li><a class="dropdown-item div-flex" href="{{asset('auth/logout')}}"><img src="{{asset('theme/menu-logout.svg')}}" height="20px"  class="me-2"/> Đăng xuất</a></li>
                        </ul>

                    </li>
            @else
                    <li class="nav-item  nav-item-sign">
                        <a href="{{asset('auth/login')}}" class="text-white a-top-menu"><img src="{{asset('theme-bke/i-login.svg')}}"  style="height: 25px"  class="me-2"/> Đăng nhập </a>
                    </li>
                    <li class="nav-item nav-item-sign">
                        <a href="{{asset('auth/register')}}" class="text-white a-top-menu" ><img src="{{asset('theme-bke/i-regis.svg')}}"  style="height: 25px"  class="me-2"/> Đăng ký </a>
                    </li>
                @endif


            </ul>

        </div>

        <!-- mobile  -->
        <div class="dropdown menu-mobile">

                <button class="btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa-solid fa-bars text-white"></i>
                </button>
            @if(Auth::user())
                <ul class="dropdown-menu  dropdown-menu-end drop15" style="width:210px">
                    <li>
                        <a href="{{asset('tai-khoan?type=setting')}}">
                            @if(Auth::user()->img)
                                <img  src="{{asset('media/'.Auth::user()->id.'/img/avatar/'.Auth::user()->img)}}" height="40px" class="rounded-circle menu-avatar" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @else
                                <img src="{{asset('theme/img_def.png')}}" height="40px" class="rounded-circle  menu-avatar" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @endif
                            <span class="menu-name text-darkt"> {{Auth::user()->name}}</span>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{asset('')}}"><img src="{{asset('theme/menu-home.svg')}}" height="15px" class="me-2" /> Trang chủ</a></li>
                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#scoresModal"><img src="{{asset('theme/menu-thang-diem.svg')}}" height="15px" class="me-2" /> Thang điểm</a></li>
                    <li><a class="dropdown-item" href="{{asset('admin/dashboard')}}"> <img src="{{asset('theme/menu-quan-ly.svg')}}" height="20px" class="me-2" /> Thêm khóa học</a></li>
                    <li><a class="dropdown-item" href="{{asset('admin/dashboard')}}"> <img src="{{asset('theme/menu-quan-ly.svg')}}" height="20px" class="me-2" /> Quản trị</a></li>
                    <li><hr class="dropdown-divider"></li>

                    <li><a class="dropdown-item" href="{{asset('tai-khoan?type=setting')}}"> <img src="{{asset('theme/menu-account.svg')}}" height="20px"  class="me-2"/> Tài khoản</a></li>
                    <li><a class="dropdown-item" href="{{asset('auth/logout')}}"> <img src="{{asset('theme/menu-logout.svg')}}" height="20px"  class="me-2"/> Đăng xuất</a></li>
                </ul>
            @else
                <ul class="dropdown-menu  dropdown-menu-end drop15">
                    <li><a class="dropdown-item" href="{{asset('auth/login')}}" ><img src="{{asset('theme-bke/i-login.svg')}}" height="20px"  class="me-2"/>  Đăng nhập</a></li>
                    <li><a class="dropdown-item" href="{{asset('auth/register')}}"><img src="{{asset('theme-bke/i-regis.svg')}}" height="20px"  class="me-2"/> Đăng ký</a></li>

                </ul>
            @endif
        </div>



    </div>
  </nav>



@include('frontend/layout/scoresModal')
@include('frontend/layout/loginModal')
@include('frontend/layout/registerModal')
