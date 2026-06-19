<div class="video-mod mb-3 request-login" data-link="{{asset('video/'.$video_r->id)}}">
    <div class="video-mod-icon-img">
        <a href="{{asset('khoa-hoc/'.$video_r->course_id.'/video-live/'.$video_r->id)}}">
            <div class="video-mod-icon">
                <img src="{{asset('theme/v-video.svg')}}" height="50px">
            </div>
            <div class="video-mod-img">
                @if($video_r->img)
                    <img src="{{asset('media/'.$video_r->user_id.'/img/videoLive/'.$video_r->img)}}" class="w-100">
                @else
                    <img src="{{asset('theme/img_def.png')}}" class="w-100">
                @endif
            </div>
        </a>
    </div>
    <div class="video-mod-title">
        <div class="mt-2">
            <a href="{{asset('khoa-hoc/'.$video_r->course_id.'/video-live/'.$video_r->id)}}" class="text-dark">
                {{$video_r->title}}
            </a>
        </div>
        <div class="video-mod-teacher">
           <div class="div-flex">
            <div class="video-mod-teacher-img padding-right-5">
                @if(isset($video_r->F_user))
                    <img src="{{asset('media/'.$video_r->F_user->id.'/img/avatar/'.$video_r->F_user->img)}}" height="30px" class="rounded-circle">
                @else
                    <img src="{{asset('theme/img_def.png')}}" height="30px" class="rounded-circle">
                @endif
            </div>
            <div class="video-mod-teacher-name padding-left-5">
                <div class="video-mod-teacher">
                    @if(isset($video_r->F_user))
                        <a href="{{asset('giang-vien/'.$video_r->F_user->id)}}">{{$video_r->F_user->name}}</a>
                    @endif
                </div>
            </div>
           </div>
        </div>
        {{-- review  --}}
        <div class="video-mod-info mt-1">
            <div class="row">
                <div class="col-5">
                    <div class="video-mod-view">
                        {{number_format($video_r->view)}} lượt xem
                    </div>
                </div>
                <div class="col-3">

                    <div class="video-mod-like div-flex me-3">
                        <div class="icon-1 me-1"><img src="{{asset('theme/like.svg')}}" height="10px"></div>
                        <div>@if(isset($video->F_like)){{$video->F_like->count()}}@else{{'0'}}@endif</div>
                    </div>

                </div>
                <div class="col-4 text-end">

                        <div class="video-mod-review div-flex">
                            <?php
                                if(isset($video_r->F_star)){
                                    if(isset($video_r->F_star->first()->avg)){
                                        $star = number_format($video_r->F_star->first()->avg);
                                        $unstar = 5-$star;
                                        echo '<div class=" me-1">'.$star.'</div>';
                                        echo '<div class="video-mod-star icon-1">';
                                            for($i=1;$i<=$star;$i++){
                                                echo '<img src="'.asset("theme/star.svg").'" height="9px">';
                                            }
                                            for($u=1;$u<=$unstar;$u++){
                                                echo '<img src="'.asset("theme/null-star.svg").'" height="9px">';
                                            }
                                        echo '</div>';
                                    }
                                }
                            ?>
                        </div>

                </div>
            </div>
        </div>
    </div>
</div>
