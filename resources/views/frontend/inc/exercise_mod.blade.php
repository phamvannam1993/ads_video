<div class="exercise_mod request-login mb-3" data-link="{{asset('khoa-hoc/'.$course->id)}}">
    <div class="">
        <div class="img-post">
            <a href="{{asset('khoa-hoc/'.$course->id.'/exercise/'.$exercise_r->id.'?page_order=1')}}">
                @if($exercise_r->img)
                    <img src="{{asset('media/'.$exercise_r->user_id.'/img/exercise/'.$exercise_r->img)}}" class="w-100">
                @else
                    <img src="{{asset('theme/img_def.png')}}" class="w-100">
                @endif
            </a>
        </div>
    </div>
    <div class="exercise_mod_title py-2 px-3">
        <div class="title-main">

            <a href="{{asset('khoa-hoc/'.$course->id.'/exercise/'.$exercise_r->id.'?page_order=1')}}">
                {{$exercise_r->name}}
            </a>
            <div>
                @if($exercise_r->deadline)
                    @php $deadline = $exercise_r->deadline @endphp
                @else
                    @php $deadline = 'Đang cập nhật' @endphp
                @endif
                Thời hạn: {{$deadline}}
            </div>
        </div>

    </div>
</div>
