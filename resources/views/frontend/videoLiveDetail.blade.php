@extends('frontend.index')
@section('content')
    <div class="main pt-2" >
        <div class="container-fluid">
            @include('frontend/inc/course_func_sm')
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-9 col-md-8">
                    <div class="content">
                        @include('admin/alert')
                        <div class="video">
                            <video width="100%" controls id="vid">
                                <source src="{{asset('media/'.$video->user_id.'/video/live/'.$video->name_video)}}" type="video/mp4">
                                <source src="movie.ogg" type="video/ogg">
                                Trình duyệt không hỗ trợ video
                            </video>
                        </div>
                        <div class="text-end" style="display:none">  Thời gian: <span id="currentTime">0</span> giây </div>
                        <div class="video-title">
                            {{$video->title}}
                        </div>
                        <div class="mt-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="div-flex">
                                        @if(Auth::user())
                                            <div class="me-3">
                                                @if(Auth::user()->img)
                                                    <img src="{{asset('media/'.Auth::user()->id.'/img/avatar/'.Auth::user()->img)}}" height="50px" class="rounded-circle mt-2">
                                                @else
                                                    <img src="{{asset('theme/img_def.png')}}" height="50px" class="rounded-circle">
                                                @endif
                                            </div>
                                            <div class="video-title-techer-name mt-2">
                                                {{Auth::user()->name}}
                                            </div>

                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6  justify-content-end">
                                    @include('frontend/video/like_and_star')
                                </div>
                            </div>
                        </div>

                        <div>

                        </div>
                        <div class="webux-bg-light my-4 p-3">
                            Bạn nhận được <span class="text-danger">10 điểm/mỗi</span> lượt bấm đúng và <span class="text-danger">15 điểm</span> cho mỗi câu trả lời quiz đúng <br>
                         </div>
                        {{-- binh luan --}}
                       <div>
                            @include('frontend/video/comment')
                       </div>

                    </div>

                </div>
                <div class="col-lg-3 col-md-4">
                    <div class="sidebar">

                        <button class="btn btn-primary rounded-pill mb-3 w-100">Video cùng khóa học</button>
                        <div class="video-relate">
                            <?php $comment_type = 'videoLive'; ?>
                            @foreach($video_relate as $video_r)
                                @include('frontend/inc/video_live_mod')
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- tra loi   --}}
        @if(Auth::user())
            <script>


                // tra loi cua hoi
                $('.reply').change(function(){
                    var user_id = '{{Auth::user()->id}}';
                    var question_id = $(this).attr('data-question_id');
                    var question_type = $(this).attr('data-question_type');
                    var video_id = '{{$video->id}}';
                    if(question_type== 'choice'){
                        var answer = $(this).val();

                    }else if(question_type== 'essay'){
                        var answer = $(this).val();
                    }
                    var url = '{{asset("api/answer-the-question")}}';
                    data = {
                        _token: '{{csrf_token()}}',
                        question_id: question_id,
                        question_type: question_type,
                        answer : answer,
                        user_id: user_id,
                        video_id: video_id
                    }
                    $.post( url, data , function(result) {
                        if(result){
                            if(result.answer_des){
                                if(result.result_b == 'true'){
                                    color = 'text-success';
                                }else{
                                    color = 'text-danger';
                                }
                                $('.answer_des_'+question_id).html('<p class="'+color+'">'+result.answer_des+'</p>');
                            }
                            if(result.mess){
                                $('.result_'+question_id).html('<p class="'+color+'"><b>'+result.mess+'</b></p>');
                            }
                            if(result.point_knowledge){
                                $('.point_knowledge').html(result.point_knowledge);
                            }

                        }else {
                            alert('Lỗi từ máy tính của bạn, vui lòng kiếm trả lại interner');
                        }


                    });
                });

                // bam deeview
                $('.button_answer').click(function(){
                    var user_id = '{{Auth::user()->id}}';
                    var video_id = '{{$video->id}}';
                    var question_id = $(this).attr('data-question_id');
                    var question_type = $(this).attr('data-question_type');
                    var key = $(this).attr('data-key');
                    var count = $(this).attr('data-count');
                     // thoi gian tra loivideo
                    var time = $(this).attr('data-time');
                    var answer = time;
                    data = {
                        _token: '{{csrf_token()}}',
                        question_id: question_id,
                        question_type: question_type,
                        answer : answer,
                        user_id: user_id,
                        video_id: video_id
                    }

                    var url = '{{asset("api/answer-the-button")}}';
                    $.post( url ,data,  function(result) {
                        if(result.point_deepview){
                            $('.point_deepview').html(result.point_deepview);
                        }
                        var key_new = parseInt(key)+1;
                        // console.log(key_new +'fff'+ count)
                        if(key_new  <= count){
                            $('.question_button').css('display','none');
                            $('.question_button-'+key_new).css('display','block');
                        }
                        alert(result.mess);


                    });
                });
            </script>
        @else
            <script>
                $('.reply').change(function(){
                    alert('Bạn cần đăng nhập để trả lời câu hỏi');
                    location.reload();
                });
            </script>
        @endif




    </div>
@endsection('content')
