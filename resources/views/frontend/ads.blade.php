@extends('frontend.index')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">

        {{-- diem kien thuc  --}}
        <div class="video_button  mt-2">

            {{-- video  --}}
            <div class="video-mode">

                <div class="video-point my-2">
                    @include('frontend/video/inc_point')
                </div>
                <div class="video_view">
                    <div class="video">
                        <?php
                            if($video->img){
                                $video_thumb = asset('media/'.$video->user_id.'/img/video/'.$video->img);
                            }else{
                                $video_thumb = asset('theme/df.png');
                            }
                        ?>

                        <video width="100%" controls id="vid" webkit-playsinline playsinline  poster="{{$video_thumb}}" preload="auto" class="radius-20">
                            <source src="{{asset('media/'.$video->user_id.'/video/course/'.$video->name_video)}}" type="video/mp4" class="radius-20">
                            <source src="movie.ogg" type="video/ogg" width="100%">
                            Trình duyệt không hỗ trợ video
                        </video>
                    </div>
                    <div class="text-end" style="display:none">  Thời gian: <span id="currentTime">0</span> giây </div>

                </div>
            </div>

            {{-- deep   --}}
            <div class="button-deep text-center">
                <div class="button-deep-text">
                    <div class="">Tập trung xem video và nhấn “CHỌN” </div>
                    <div class="">khi nghe thấy từ khóa:</div>
                </div>

                <div class="my-2">
                    @foreach($question_button_list as $key_b => $question_button)
                        <div class=" question_button question_button-{{$key_b+1}} @if($key_b > 0) question_button_none @endif ">
                            <div class="color-orgin my-2 "><h5>@if($question_button->F_answer_button){{$question_button->F_answer_button->name}}@endif"</h5></div>

                            <div class="text-center">
                                <div class="w-100 button_answer text-deep  text-deep-{{$question_button->time_display}} point-modal-title time_video_button point-modal-title text-white" data-question_id="{{$question_button->id}}" data-question_type="button" data-key="{{$key_b+1}}" data-count="{{$question_button_list->count()}}" id="nut_bam">CHỌN</div>
                            </div>
                        </div>

                    @endforeach

                </div>

            </div>
            {{-- like  --}}
            <div class="like-mod my-3">
                <div class="row">
                    <div class="col-6">
                        <div class="div-flex">
                            {{number_format(687+(int)$video->view)}} Lượt xem
                        </div>
                    </div>

                    <div class="col-6 justify-content-end">
                        @include('frontend/video/like_and_star')

                    </div>
                </div>
            </div>


            <div style="display:none">
                <audio id="audio_false" src="{{asset('/theme/false.mp3')}}"></audio>
                <audio id="audio_true" src="{{asset('/theme/true.mp3')}}"></audio>

            </div>
        </div>
    </div>
</div>

  <!-- Modal -->
  <div class="row justify-content-center">
    <div class="col-md-12">
        <div class="content">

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


                                // Cập nhật thời gian cuối cùng nếu người dùng không đang tua video
                            if (!player.seeking) {
                                lastTime = player.currentTime;
                            }


                            player.addEventListener('seeking', function() {
                                // Kiểm tra nếu người dùng đang cố tua ngược
                                if (player.currentTime < lastTime) {
                                    player.currentTime = lastTime; // Đặt lại thời gian về thời điểm cuối cùng được phát
                                }
                            });



                            // Display the current position of the video in a p element with id="demo"
                            document.getElementById("currentTime").innerHTML = player.currentTime;
                            time =  Math.floor(player.currentTime);

                            // chuyen tua khoa
                            var time_display_list = @json($time_display_list);

                            $.each(time_display_list, function(index, value) {

                                var time_play = Math.floor(player.currentTime);
                                var time_bam_false  = parseInt(value)+6;

                                if (time_play == time_bam_false) {

                                    var question_id = $('.text-deep-'+value).data('question_id');
                                    var question_type = $('.text-deep-'+value).attr('data-question_type');
                                    var key = $('.text-deep-'+value).attr('data-key');
                                    var time = $('.text-deep-'+value).attr('data-time');
                                    var question_modal = $('.text-deep-'+value).attr('data-questionModal');
                                    var count = $('.text-deep-'+value).attr('data-count');

                                    button_answer_tr(question_id, question_type, key, time, question_modal, count, 'auto');
                                }
                            });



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
                                            var counter = 600000;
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
                            // previousTime = time_view_db;
                            // player.addEventListener('timeupdate', function (evt) {
                            // if (!player.seeking) {
                            //         previousTime = Math.max(previousTime, player.currentTime);
                            // }
                            // }, false);

                            // player.addEventListener('seeking', function (evt) {
                            //     if (player.currentTime > previousTime) {
                            //         player.currentTime = previousTime;
                            //     }
                            // }, true);




                            // khi xem het video
                            player.addEventListener("ended", function() {

                                // similar behavior as clicking on a link
                                window.location.href = "{{asset('info-user#result_Modal')}}";
                            });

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

</div>



@include('frontend/video/deepview_modal')
{{-- tra loi   --}}
@if(Auth::user())
    <script>

        // tra loi cua hoi
        $('.button_reply').click(function(){
            // kiem tra xem da tra loi dung chua
            var check_answer_right = $(this).attr('data-answer_action');
            var question_modal = $(this).attr('data-questionModal');
            // cho ca true va false qua
            // if(check_answer_right == 'true' || check_answer_right == 'false'){
            //     var question_modal = $(this).attr('data-questionModal');
            //     $('#'+question_modal).modal('hide');
            //     var player = document.getElementById("vid");
            //     player.play();
            // }

            var user_id = '{{Auth::user()->id}}';
            var question_id = $(this).attr('data-question_id');
            var question_type = $(this).attr('data-question_type');
            var time_display = $(this).attr('data-timeDisplay');
            var video_id = '{{$video->id}}';

            if(question_type== 'choice'){
                var answer = $("input[name='anwser_choice_"+question_id+"']:checked").val();

            }else if(question_type== 'essay'){
                var answer = $("input[name='anwser_essay_"+question_id+"']").val();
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
                    if(result.result_b == 'true'){
                        color = 'text-success';
                        $('#audio_true').get(0).play();
                    }else{
                        var color = 'text-danger';
                        $('#audio_false').get(0).play();
                    }

                    if(result.answer_des){
                        if(result.result_b == 'true'){
                            color = 'text-success';
                        }else{
                            color = 'text-danger';
                        }
                        $('.answer_des_'+question_id).html('<p class="'+color+'">'+result.answer_des+'</p>');

                    }
                    // hien thi thong bao
                    // if(result.mess){
                    //     $('.result_'+question_id).html('<p class="'+color+'"><b>'+result.mess+'</b></p>');
                    // }
                    if(result.point_knowledge >= 0){

                         $('.point_knowledge').html(result.point_knowledge);
                     }

                    // them thuoc tinh vao nut bam
                    $('.button_reply_'+question_id).attr('data-answer_action', result.result_b );
                    //an cau hoi
                    // $('.question_row_'+time_display).css('display','none');
                    $('#'+question_modal).modal('hide');

                }else {
                    alert('Lỗi từ máy tính của bạn, vui lòng kiếm trả lại interner');
                }


            });
        });

        // bam deeview
        $('.button_answer').click(function(){
            var question_id = $(this).attr('data-question_id');
            var question_type = $(this).attr('data-question_type');
            var key = $(this).attr('data-key');
            var time = $(this).attr('data-time');
            var question_modal = $(this).attr('data-questionModal');
            var count = $(this).attr('data-count');

            button_answer_tr(question_id, question_type, key, time, question_modal, count,'click');
        });

        function button_answer_tr (question_id, question_type, key, time, question_modal, count, type) {




            var user_id = '{{Auth::user()->id}}';
            var video_id = '{{$video->id}}';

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
            if(type == 'click'){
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
                    $('#'+question_modal).modal('hide');
                    // $('#deepModal').modal('show');
                    // $('.deepview_modal_head').html(result.mess_title);
                    // $('.deepview_modal_body').html(result.mess);
                    if(result.result_b == 'true'){
                        $('#audio_true').get(0).play();
                    }else{
                        $('#audio_false').get(0).play();
                    }
                });
            }else{

                var key_new = parseInt(key)+1;
                // console.log(key_new +'fff'+ count)
                if(key_new  <= count){
                    $('.question_button').css('display','none');
                    $('.question_button-'+key_new).css('display','block');
                }
                $('#'+question_modal).modal('hide');
            }
        }
    </script>
@else
    <script>
        $('.reply').change(function(){
            alert('Bạn cần đăng nhập để trả lời câu hỏi');
            location.reload();
        });
    </script>
@endif



<!-- modal share -->
@include('frontend/video/share_modal')
<!-- modau  xem ket qua  -->
@include('frontend/video/result_modal')

<!-- modau  xem ket qua  -->
@include('frontend/video/nhan_thuong_modal')

<!-- modal dang ky -->
@include('frontend/video/end_modal')


<!-- mod al cua hoi  -->
<div class="modal fade" id="noti_Modal" tabindex="-1" aria-labelledby="noti_ModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-body">
                @if(session('alert'))
                    <div class="text-center px-3">
                        <div class="text-success" style="font-size:80px"><i class="fa-solid fa-circle-check"></i></div>
                        <div class="title-main fs-4">Thành công</div>
                    </div>
                    <div class="text-center p-3 title-main">
                        {{session('alert')}}
                    </div>
                @endif
                @if(session('alert_error'))
                    <div class="text-danger text-center fs-4">
                        <div class="text-danger" style="font-size:80px"><i class="fa-solid fa-circle-xmark"></i></div>
                        <div class="text-center p-3">
                            {{session('alert_error')}}
                        </div>
                    </div>
                @endif
            </div>
            <div class="modal-footer text-center">
                <a href="{{url()->current()}}" class="btn btn-secondary" >Ok</a>
            </div>
        </div>
    </div>
</div>
@endsection('content')

