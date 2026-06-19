<div class="row mt-3">
    <div class="col">
        <div class="d-flex flex-start">

            @if(isset($comment_r->F_user))
                @if($comment_r->F_user->img)
                    <img class="rounded-circle shadow-1-strong me-3"  src="{{asset('media/'.$comment_r->F_user->id.'/img/avatar/'.$comment_r->F_user->img)}}" height="45px"/>
                @else
                <img src="{{asset('theme/img_def.png')}}" height="40px" class="rounded-circle shadow-1-strong me-3">
                @endif
            @endif

            <div class="flex-grow-1 flex-shrink-1">
                <div>
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="mb-1">
                            @if(isset($comment_r->F_user)){{$comment_r->F_user->name}}@endif
                            <?php
                                $comment_star = $comment_r->review;
                                for($cc=1;$cc <= $comment_star ; $cc++) {
                                    echo '<img src="'.asset("theme/star.svg").'" height="13px">';
                                }
                                $comment_star_null = 5-$comment_star;
                                for($cn=1;$cn <= $comment_star_null ; $cn++) {
                                    echo '<img src="'.asset("theme/null-star.svg").'" height="13px">';
                                }
                            ?>
                        </p>

                    </div>
                    <p class="small mb-0">
                        {{$comment_r->content}}
                    </p>
                    <!-- tim  -->
                    <div>
                        <span class="heart_count heart_count_{{$comment_r->id}}"></span> <span class="pointer heart heart_{{$comment_r->id}}" data-comment_id="{{$comment_r->id}}"><i class="fa-solid fa-heart"></i></span>
                    </div>
                    <script>
                       $(document).ready(function(){
                            var video_id = '{{$video->id}}';
                            var comment_id =  '{{$comment_r->id}}';
                            var user_id = '{{Auth::user()->id}}';
                            var url = '{{asset("api/form/get_heart")}}?video_id='+video_id+'&comment_id='+comment_id+'&user_id='+user_id;
                            $.get(url, function(result){
                                // console.log(result);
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

                   
                    <div class="comment-form-reply text-primary pointer" data-comment_reply_id="{{$comment_r->id}}"><i class="fas fa-reply fa-xs"></i><span class="small"> Trả lời</span></div>
                    
                    <script>
                    $('.comment-form-reply').click(function(){
                        var comment_reply_id = $(this).attr('data-comment_reply_id');
                        $('.comment-form-reply-'+comment_reply_id).css('display','block');
                    })
                    </script>
                    <div class="comment-form-reply-{{$comment_r->id}}" style="display:none">
                        <form action="{{asset('form/comment')}}" method="POST">
                            @csrf
                            <input type="hidden" name="review" value="0">
                            <input type="hidden" name="video_id" value="{{$video->id}}">
                            <input type="hidden" name="course_id" value="{{$video->course_id}}">
                            <input type="hidden" name="back" value="{{url()->current()}}">
                            <input type="hidden" name="parent_id" value="{{$comment_r->id}}">
                            <div class="div-flex">

                                <div class="video-comment-form-input w-100">
                                    <div>
                                        <textarea type="textarea" name="content" class="form-control" placeholder="Viết bình luận"></textarea>
                                    </div>

                                    <div class=" my-2 text-end">
                                        <button class="btn btn-sm btn-primary rounded-pill">Bình luận</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                @if(isset($comment_r->F_child))
                    @if($comment_r->F_child->count() > 0)
                        @foreach($comment_r->F_child as $comment_child)
                            <div class="d-flex flex-start mt-4 comment-reply">
                                <a class="me-3" href="#">
                                    @if($comment_child->F_user)
                                        @if($comment_child->F_user->img)
                                            <img class="rounded-circle shadow-1-strong me-3"  src="{{asset('media/'.$comment_child->F_user->id.'/img/avatar/'.$comment_child->F_user->img)}}" height="45px"/>
                                        @else
                                            <img src="{{asset('theme/img_def.png')}}" height="40px" class="rounded-circle shadow-1-strong me-3">
                                        @endif
                                    @else
                                        <img src="{{asset('theme/img_def.png')}}" height="40px" class="rounded-circle shadow-1-strong me-3">
                                    @endif
                                </a>
                                <div class="flex-grow-1 flex-shrink-1">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <p class="mb-1">
                                            @if(isset($comment_child->F_user)){{$comment_child->F_user->name}}@endif
                                        </p>
                                        </div>
                                        <p class="small mb-0">
                                            {{$comment_child->content}}
                                        </p>
                                         <!-- tim  -->
                                        <div>
                                            <span class="heart_count heart_count_{{$comment_child->id}}"></span> <span class="pointer heart heart_{{$comment_child->id}}" data-comment_id="{{$comment_child->id}}"><i class="fa-solid fa-heart"></i></span>
                                        </div>
                                        <script>
                                        $(document).ready(function(){
                                                var video_id = '{{$video->id}}';
                                                var comment_id =  '{{$comment_child->id}}';
                                                var user_id = '{{Auth::user()->id}}';
                                                var url = '{{asset("api/form/get_heart")}}?video_id='+video_id+'&comment_id='+comment_id+'&user_id='+user_id;
                                                $.get(url, function(result){
                                                    // console.log(result);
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

                                    </div>
                                    <div class="comment-form-reply text-primary pointer" data-comment_reply_id="{{$comment_r->id}}"><i class="fas fa-reply fa-xs"></i><span class="small"> Trả lời</span></div>
                                    
                                </div>
                                 
                            </div>
                        @endforeach
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
