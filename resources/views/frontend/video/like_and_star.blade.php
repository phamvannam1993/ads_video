<div class="div-flex-right-multi video-like-review">

    <div class="video-mod-like div-flex">
        <div class="icon-1 me-1 like pointer">
            <img src="{{asset('theme/like.png')}}" style="height: 15px">
        </div>
        <div class="number_like" style="margin-right:30px"></div>
        <img src="{{asset('theme/share.png')}}"   style="cursor:pointer; height:25px" id="share_modal_button">
        <script>
            $('#share_modal_button').click(function(){
                $('#share_Modal').modal('show');;
                
            });
        </script>
    </div>
    @if(Auth::user())
        <script>
            $('.like').click(function(){
                var user_id = '{{ Auth::user()->id }}';
                var video_id = '{{ $video->id}}';

                var url = 'https://qcv.consangtao.vn/api/form/like?video_id='+video_id+'&user_id='+user_id;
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
                var url = 'https://qcv.consangtao.vn/api/form/user_like?video_id='+video_id+'&user_id='+user_id;
                $.get(url,function(result){
                    $('.number_like').html(result.number_like);
                    if(result.user_like == 'true'){
                        $('.like').addClass('text-primary');
                    }else{
                        $('.like').removeClass('text-primary');
                    }
                });
            });


            $(document).ready(function(){
                var user_id = '{{ Auth::user()->id }}';
                var video_id = '{{ $video->id}}';
                var url = 'https://qcv.consangtao.vn/api/form/user_dislike?video_id='+video_id+'&user_id='+user_id;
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
