<div class="video-comment-count my-3 fw-bold">
    @if(isset($comment_list)){{$comment_list->count()}}@else{{'0'}}@endif Bình luận
</div>
<div class="video-comment" id="video_comment">
    <div class="video-comment-form">

        <form action="{{asset('form/comment')}}" method="POST">
            @csrf
            <input type="hidden" name="review" class="input_review" value="3">
            <input type="hidden" name="video_id" value="{{$video->id}}">
            <input type="hidden" name="course_id" value="{{$video->course_id}}">
            <input type="hidden" name="teacher_id" value="{{$video->user_id}}">
            <input type="hidden" name="back" value="{{url()->current()}}">
            <input type="hidden" name="parent_id" value="0">
            <div class="div-flex">
                <div class="video-comment-form-avatar me-3">
                    <div>
                        @if($video->F_user)
                            <img src="{{asset('media/'.$video->F_user->id.'/img/avatar/'.$video->F_user->img)}}" height="40px" class="rounded-circle" >
                        @else
                            <img src="{{asset('theme/img_def.png')}}" height="40px" class="rounded-circle">
                        @endif
                    </div>
                </div>
                <div class="video-comment-form-input w-100">
                    <div>
                        <textarea type="textarea" name="content" class="form-control" placeholder="Viết bình luận"></textarea>
                    </div>
                    <div class="comment-review-star text-end my-2">

                        <?php
                            for($n=1;$n<=3;$n++){
                                echo '<img src="'.asset("theme/star.svg").'" height="20px" data-review="'.$n.'" class="pointer review-star comment-review-star-'.$n.'">';
                            }
                            for($s=4;$s<=5;$s++){
                                echo '<img src="'.asset("theme/null-star.svg").'" height="20px" data-review="'.$s.'" class="pointer review-star comment-review-star-'.$s.'">';
                            }
                        ?>
                        <script>
                            $('.review-star').click(function() {
                                var review = $(this).attr('data-review');
                                $('.input_review').val(review);
                                $('.review-star').attr('src','{{asset("theme/null-star.svg")}}');
                                for(a=1;a<=review;a++){
                                    $('.comment-review-star-'+a).attr('src','{{asset("theme/star.svg")}}');
                                }
                            });
                        </script>
                    </div>
                    <div class=" my-2 text-end">
                        @if(Auth::user())
                            <button class="btn btn-sm btn-primary rounded-pill">Bình luận</button>
                        @else
                            <a href="{{asset('auth/login?back='.url()->current())}}" class="btn btn-sm btn-primary rounded-pill">Đăng nhập để được bình luận</a>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
    {{-- noi dung  --}}
    <div class="video-comment-list">
        @foreach($comment_list as $comment_r)
            @include('frontend/inc/comment_list')
        @endforeach
    </div>
</div>
<script>
    $('.heart').click(function(){
        var url = '{{asset("api/form/post_heart")}}';
        var video_id = '{{$video->id}}';
        var user_id = '{{Auth::user()->id}}';
        var comment_id =  $(this).attr('data-comment_id');
        var data = {
            video_id: video_id,
            user_id: user_id,
            comment_id: comment_id
        }
        $.post(url, data, function(result){
            $('.heart_count_'+comment_id).html(result.count);

            if(result.user_heart == 'true'){
                $('.heart_'+comment_id).removeClass('text-dark');
                $('.heart_'+comment_id).addClass('text-danger');
            }else{
                $('.heart_'+comment_id).addClass('text-dark');
                $('.heart_'+comment_id).removeClass('text-danger');
            }

        });
    });
</script>
