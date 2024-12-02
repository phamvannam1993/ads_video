<div class="course-mod mb-3 " data-link="{{asset('khoa-hoc/'.$course_r->id)}}">
    <div class="course-mod-img">
        <div class="img-post">
            <a href="{{asset('khoa-hoc/'.$course_r->id)}}">
                @if($course_r->img)
                    <img src="{{asset('media/'.$course_r->user_id.'/img/course/'.$course_r->img)}}" class="w-100 img-course">
                @else
                    <img src="{{asset('theme/img_def.png')}}" class="w-100 img-course">
                @endif
            </a>
        </div>
    </div>
    <div class="course-mod-name p-3">
        <div class="course-mod-cat">
            @if($course_r->F_cat)
                <a href="{{asset('danh-muc/'.$course_r->F_cat->url)}}" class="course-mod-cat">
                    {{$course_r->F_cat->name}}
                </a>
            @endif
        </div>
        <div class="course-mod-title">

            <a href="{{asset('khoa-hoc/'.$course_r->id)}}">
                {{$course_r->name}}
            </a>

        </div>
        <div class="my-2 ">
            <span class="learning_method {{$course_r->learning_method}}">
                <i class="fa-solid fa-circle"></i> {{$course_r->learning_method}}
            </span>
        </div>

        <div class="my-2 course-mod-des">{{$course_r->des}}</div>
        <div class="my-2 course-local div-flex">
            @if($course_r->learning_method == 'offline')
                <i class="fa-solid fa-location-dot"></i> <span class="ps-2">{{$course_r->learning_local}}</span>
            @else
                <i class="fa-solid fa-gift"></i> <span class="ps-2">{{$course_r->gift}}</span>
            @endif
        </div>
        <div class="my-2 course-teacher div-flex">
            <i class="fa-solid fa-chalkboard-user"></i>  <span class="ps-2">@if($course_r->F_teacher){{$course_r->F_teacher->name}}@endif</span>
        </div>

        <div class="my-2">
            <i class="fa-solid fa-calendar-days"></i> <b>Khai giảng: </b> <span class="ps-2 text-danger">{{$course_r->date}}</span>
        </div>

        <hr class="course-mod-hr">
         <div class="course-mod-price">
            @if($course_r->price)
                <span class="course-mod-price-new  title-main text-danger">
                    {{number_format($course_r->price)}} VNĐ
                </span>
                <span class="course-mod-price-old">
                    {{number_format($course_r->price_old)}} VNĐ
                </span>
            @else
                <span class="title-main text-success">Miễn phí</span>
            @endif
        </div>
    </div>
</div>
