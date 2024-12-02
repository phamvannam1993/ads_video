@extends('frontend.index')
@section('content')
    <div class="main pt-3" >
        <div class="container-fluid">
            @include('frontend/inc/course_func_sm')
            <div class="row">
                <div class="col-md-12 col-lg-8 col-xl-9">
                    <div class="video_view">

                        <div class="video">
                            <?php
                                if($video->img){
                                    $video_thumb = asset('media/'.$video->user_id.'/img/video/'.$video->img);
                                }else{
                                    $video_thumb = asset('theme/img_def.png');
                                }
                            ?>

                            <video width="100%" controls id="vid" webkit-playsinline playsinline  poster="{{$video_thumb}}" >
                                <source src="{{asset('media/'.$video->user_id.'/video/course/'.$video->name_video)}}" type="video/mp4">
                                <source src="movie.ogg" type="video/ogg">
                                Trình duyệt không hỗ trợ video
                            </video>
                        </div>
                        <div class="text-end" style="display:none">  Thời gian: <span id="currentTime">0</span> giây </div>
                        <div class="video-title">
                            {{$video->title}}
                        </div>
                    </div>
                </div>
                <div class="col-md-12  col-lg-4 col-xl-3">
                    <div class="video_button  mt-2">
                        <div class="video-point">
                            <table class="table-pointer w-100">
                                <thead>
                                    <tr >
                                        <th class="table-pointer-th text-center">Điểm kiến thức</th>
                                        <th class="table-pointer-th text-center">Điểm tập trung</th>

                                        <th class="table-pointer-th text-center">Phần thưởng</th>
                                    </tr>
                                </thead>
                                <tbody >
                                   <tr class="">
                                        <td class="text-center table-pointer-number point_knowledge">
                                            @if(Auth::user())
                                                {{Auth::user()->point_knowledge}}
                                            @else
                                                0
                                            @endif
                                        </td>
                                        <td class="text-center table-pointer-number point_deepview">
                                            @if(Auth::user())
                                                {{Auth::user()->point_deepview}}
                                            @else
                                                0
                                            @endif
                                        </td>


                                        <td class="text-center">
                                            <img src="{{asset('theme/gift.svg')}}" class="img_gift">
                                        </td>
                                   </tr>
                                </tbody>
                            </table>
                        </div>
                        {{-- deep   --}}
                        <div class="button-deep text-center">
                            <div class="color-main">Hãy nhấn vào nút “3 GỐC”</div>
                            <div class="color-main">để nhận thưởng mỗi khi nghe từ</div>
                            <div>
                                @foreach($question_button_list as $key_b => $question_button)
                                    <div class="question_button question_button-{{$key_b+1}} @if($key_b > 0) question_button_none @endif">
                                        <div class="color-orgin text-deep"><h5>"@if($question_button->F_answer_button){{$question_button->F_answer_button->name}}@endif"</h5></div>
                                        <img src="{{asset('theme/deep-3goc.svg')}}" class=" button_answer time_video_button" data-question_id="{{$question_button->id}}" data-question_type="button" data-key="{{$key_b+1}}" data-count="{{$question_button_list->count()}}" id="nut_bam" width="150px" />
                                    </div>
                                @endforeach
                            </div>

                        </div>

                    </div>
                </div>

            </div>
            <div class="row">
                <div class="col-xl-9 col-lg-8 col-md-7">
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

                    <div class="webux-bg-light my-4 p-3">
                        Bạn nhận được <span class="text-danger">10 điểm/mỗi</span> lượt bấm đúng và <span class="text-danger">15 điểm</span> cho mỗi câu trả lời quiz đúng <br>
                    </div>
                    <div class="content">

                        {{-- binh luan --}}
                       <div>
                            <?php $comment_type = 'videoLive'; ?>
                            @include('frontend/video/comment')
                       </div>
                        <!-- Modal -->
                        <?php $time_and_question = ''; $n=0; ?>
                            @foreach($question_list as $time_display => $question_array)
                                <?php
                                    $n++;
                                    if(  $n > 1){
                                        $st = ' || ';
                                    }else{
                                        $st = '';
                                    }
                                    $time_and_question .= $st.$time_display;

                                ?>
                                @include('frontend/video/question_modal')
                            @endforeach


                            <script>

                              // A $( document ).ready() block.
                                $( document ).ready(function() {
                                    var video_id = '{{$video->id}}';
                                    var video_orderby = '{{$video->orderby}}';
                                    var user_id = '{{Auth::user()->id}}';
                                    // Get the video element with id="myVideo"
                                    let player = document.getElementById("vid");

                                    // Assign an ontimeupdate event to the video element, and execute a function if the current playback position has changed
                                    player.ontimeupdate = function() {myFunction()};

                                    function myFunction() {
                                    // Display the current position of the video in a p element with id="demo"
                                        document.getElementById("currentTime").innerHTML = player.currentTime;
                                        time =  Math.floor(player.currentTime);
                                        var time_video_total = Math.floor(player.duration);
                                        var time_view_db = '{{$time_view}}';
                                        // luu thoi gian xem video
                                        if(time > 0 && time < time_video_total){
                                            if(time % 5 === 0 ){
                                                data_stv = {
                                                    video_id : video_id,
                                                    user_id : user_id,
                                                    time_user_view : time,
                                                    time_video_total : time_video_total,
                                                    video_orderby: video_orderby
                                                }
                                                setTimeout( function() {
                                                    $.post('{{asset("api/save-time-view")}}',data_stv, function(result_stv){
                                                        console.log(result_stv);
                                                    })
                                                },1000);
                                            }
                                        }

                                        // cua hoi
                                        var time_and_question = '{{$time_and_question}}';
                                        if( time_and_question){
                                            var time_and_question_ex = time_and_question.split(' || ');
                                            $.each(time_and_question_ex, function(index, val_time) {
                                                if(time == val_time){
                                                    setTimeout( function() {
                                                        $('#questionModal_'+ val_time).modal('show');
                                                        player.pause();
                                                        // bat dau tinh thoi gian
                                                        var counter = 60;
                                                        var interval = setInterval(function() {
                                                            counter--;
                                                            // Display 'counter' wherever you want to display it.
                                                            // console.log(counter);

                                                            if (counter <= 0) {
                                                                    clearInterval(interval);
                                                                    $('.time_display_answer_mess').html("Bạn không tập trung, vui lòng học lại");
                                                                    $('.modal-body-question').css('display', 'none');

                                                                    player.currentTime = 0;
                                                                    setTimeout( function() {
                                                                        $('#questionModal_'+ val_time).modal('hide');
                                                                        $('.modal-body-question').css('display', 'block');
                                                                        $('.time_display_answer_mess').html("");
                                                                    }, 5000);

                                                                return;
                                                            }else{
                                                                $('.time_display_answer-'+val_time).text(counter);
                                                                // console.log("Timer --> " + counter);
                                                            }
                                                        }, 1000);
                                                        // tam dugn dem nguoc khi t a modal
                                                        $(".modal").on("hidden.bs.modal", function () {
                                                            clearInterval(interval);
                                                            player.play();
                                                        });
                                                    },901);
                                                }
                                            });
                                        }

                                        // add tim vao nut bam
                                        $('.time_video').val(time);
                                        $('.time_video_button').attr('data-time', time);


                                        // tat modal cau hoi
                                        $(".modal").on("hidden.bs.modal", function () {

                                            player.play();
                                        });

                                        // cam tua video

                                        previousTime = time_view_db;
                                        console.log(previousTime);

                                        player.addEventListener('timeupdate', function (evt) {
                                            if (!player.seeking) {
                                                previousTime = Math.max(previousTime, player.currentTime);
                                            }
                                        }, false);

                                        player.addEventListener('seeking', function (evt) {
                                            // console.log('seeking', player.currentTime, previousTime);
                                            if (player.currentTime > previousTime) {
                                                player.currentTime = previousTime;
                                                // console.log('reset time to ', player.currentTime);
                                            }
                                        }, true);



                                    }
                                })

                                // bat video
                                function playVideo(){
                                    player.play();
                                }

                                function rewind() {
                                    var currentTime = player.info.currentTime;
                                    player.seekTo(currentTime - 2, true);
                                    player.play();
                                 }


                            </script>

                    </div>

                </div>
                <div class="col-xl-3 col-lg-4 col-md-5">
                    <div class="sidebar">

                        <hr>
                        <button class="btn btn-primary rounded-pill  mb-3">Video cùng khóa học</button>
                        <div class="video-relate">
                            @foreach($video_relate as $video_r)
                                @include('frontend/inc/video_mod')

                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('frontend/video/deepview_modal')
        {{-- tra loi   --}}
        @if(Auth::user())
            <script>

                // tra loi cua hoi
                $('.button_reply').click(function(){
                    // kiem tra xem da tra loi dung chua
                    var check_answer_right = $(this).attr('data-answer_action');
                    // neu tra loi dung tat modal
                    if(check_answer_right == 'true'){
                        var question_modal = $(this).attr('data-questionModal');
                        $('#'+question_modal).modal('hide');
                        var player = document.getElementById("vid");
                        player.play();
                    }

                    var user_id = '{{Auth::user()->id}}';
                    var question_id = $(this).attr('data-question_id');
                    var question_type = $(this).attr('data-question_type');
                    var video_id = '{{$video->id}}';
                    if(question_type== 'choice'){
                        var answer = $("input[name='anwser_choice_"+question_id+"']:checked").val();

                    }else if(question_type== 'essay'){
                        var answer = $("input[name='anwser_essay_"+question_id+"']").val();
                    }
                    console.log(answer)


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
                            if(result.result_b == 'true'){
                                color = 'text-success';
                            }else{
                                var color = 'text-danger';
                            }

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

                            // them thuoc tinh vao nut bam
                            $('.button_reply_'+question_id).attr('data-answer_action', result.result_b );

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

                        $('#deepModal').modal('show');
                        $('.deepview_modal_head').html(result.mess_title);
                        $('.deepview_modal_body').html(result.mess);
                        console.log(result);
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
