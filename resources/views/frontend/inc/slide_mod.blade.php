<div class="video-mod mb-3 request-login" data-link="{{asset('video/'.$slide_r->id)}}">
    <div class="video-mod-icon-img">
        <a href="{{asset('media/'.$slide_r->user_id.'/file/slide/'.$slide_r->name)}}">

            <div class="video-mod-img">
                @if($slide_r->img)
                    <img src="{{asset('media/'.$slide_r->user_id.'/img/videoLive/'.$slide_r->img)}}" class="w-100">
                @else
                    <img src="{{asset('theme/img_def.png')}}" class="w-100">
                @endif
            </div>
        </a>
    </div>
    <div class="video-mod-title">
        <div class="mt-2">
            <a href="{{asset('media/'.$slide_r->user_id.'/file/slide/'.$slide_r->name)}}" class="text-dark title-main">
                {{$slide_r->title}}
            </a>
        </div>


        {{-- review  --}}
        <div class="video-mod-info mt-1">
            <div class="row">
                <div class="col-6">
                    <div class="video-mod-view">
                        <?php
                            $date = date_create($slide_r -> created_at);
                            echo date_format($date,'d/m/Y')
                        ?>
                    </div>
                </div>
                <div class="col-6">
                    <div class="text-end fw-bold">
                        @if($slide_r->name)
                            <a target="_blank" href="{{asset('media/'.$slide_r->user_id.'/file/slide/'.$slide_r->name)}}">
                            Tải slide
                            </a>
                        @else
                            Đang cập nhật
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
