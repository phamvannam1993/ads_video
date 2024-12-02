<div class="div-flex-right-multi video-like-review">
    <div class="video-review div-flex">
        <div class="star_agv me-1"></div>
        <div class="video-mod-star icon-1">
            <img class="video-star-review-1" src="{{asset("theme/null-star.svg")}}" height="16px">
            <img class="video-star-review-2" src="{{asset("theme/null-star.svg")}}" height="16px">
            <img class="video-star-review-3" src="{{asset("theme/null-star.svg")}}" height="16px">
            <img class="video-star-review-4" src="{{asset("theme/null-star.svg")}}" height="16px">
            <img class="video-star-review-5" src="{{asset("theme/null-star.svg")}}" height="16px">
        </div>

    </div>
    <script>
        $(document).ready(function(){
            var video_id = '{{ $video->id}}';
             var url = '{{asset("api/form/get_star")}}/?video_id='+video_id;
            $.get(url, function(result){
                var star = result.avg;
                $('.star_agv').html(star);
                for(sv=1;sv<=star;sv++){
                    $('.video-star-review-'+sv).attr('src','{{asset("theme/star.svg")}}');
                }
            });
        })
    </script>
    <div class="video-mod-dislike div-flex me-5">
        <div class="icon-1 me-1 dislike pointer" ><i class="fa-solid fa-thumbs-down"></i></div>
        <div class="number_dislike" ></div>

    </div>
    <div class="mx-3"> | </div>
    <div class="video-mod-like div-flex">
        <div class="icon-1 me-1 like pointer"><i class="fa-solid fa-thumbs-up"></i></div>
        <div class="number_like"></div>

    </div>
    @if(Auth::user())
        <script>
            $('.like').click(function(){
                var user_id = '{{ Auth::user()->id }}';
                var video_id = '{{ $video->id}}';

                var url = '{{asset("api/form/like")}}/?video_id='+video_id+'&user_id='+user_id;
                data = {
                    _token: '{{csrf_token()}}',
                    user_id: user_id,
                    video_id: video_id
                }
                $.get(url, function(result){
                    $('.like').toggleClass('text-primary');
                    $('.dislike').removeClass('text-primary');
                    $('.number_like').html(result.number_like);
                    $('.number_dislike').html(result.number_dislike);
                })

            });

            $(document).ready(function(){
                var user_id = '{{ Auth::user()->id }}';
                var video_id = '{{ $video->id}}';
                var url = '{{asset("api/form/user_like")}}/?video_id='+video_id+'&user_id='+user_id;
                $.get(url,function(result){
                    $('.number_like').html(result.number_like);
                    if(result.user_like == 'true'){
                        $('.like').addClass('text-primary');
                    }else{
                        $('.like').removeClass('text-primary');
                    }
                });
            });

            // dislike
            $('.dislike').click(function(){
                var user_id = '{{ Auth::user()->id }}';
                var video_id = '{{ $video->id}}';

                var url = '{{asset("api/form/dislike")}}/?video_id='+video_id+'&user_id='+user_id;
                data = {
                    _token: '{{csrf_token()}}',
                    user_id: user_id,
                    video_id: video_id
                }
                $.get(url, function(result){

                    $('.dislike').toggleClass('text-primary');
                    $('.like').removeClass('text-primary');
                    $('.number_dislike').html(result.number_dislike);
                    $('.number_like').html(result.number_like);
                })

            });

            $(document).ready(function(){
                var user_id = '{{ Auth::user()->id }}';
                var video_id = '{{ $video->id}}';
                var url = '{{asset("api/form/user_dislike")}}/?video_id='+video_id+'&user_id='+user_id;
                $.get(url,function(result){

                    var number_dislike = result.number_dislike;
                    $('.number_dislike').html(number_dislike);
                    if(result.user_dislike == 'true'){
                        $('.dislike').addClass('text-primary');
                    }else{
                        $('.dislike').removeClass('text-primary');
                    }
                });
            });


        </script>
    @else
        <script>
            $('.like').click(function(){
                 alert('Bạn vui lòng đăng nhập trươc');
            });
        </script>
    @endif
</div>
