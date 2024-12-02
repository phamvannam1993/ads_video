@extends('frontend.index')
@section('content')
    <div class="main bg-wave-top bg-blue-nhat pt-2" style="background-image: url('{{asset("theme/bg-wave-top.svg")}}')">
        <div class="container-fluid">
            @include('frontend/inc/course_func_sm')
        </div>
        <div class="container">

            <div class="row">
                <div class="col-md-12">
                    <div class="box-page exercise-ditail">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="exercise_title text-center ">
                                   <div class="exercise_name title-main">
                                        <h3>{{$exercise -> name}}</h3>
                                   </div>
                                   <div class="exercise_img_title">
                                    @if($exercise->img)
                                            <img  src="{{asset('/media/'.$exercise->user_id.'/img/exercise/'.$exercise->img)}}" />
                                        @else
                                            <img   src="{{asset('theme/img_def.png')}}" />
                                        @endif
                                   </div>
                                   <div class="exercise_des">
                                        {{$exercise -> des}}
                                    </div>
                                </div>
                                <hr>
                                <!-- buoc   -->
                                <div class="exercise_process">
                                    <div class="exercise_process_title">
                                        Bước {{$page->orderby}}/{{$page_list->count()}}
                                    </div>
                                    <!-- tinh phan tram  -->
                                    <?php
                                        $page_orderby  = $page->orderby;
                                        $page_pre  = $page->orderby - 1;
                                        $page_next  = $page->orderby + 1;
                                        $page_total = $page_list->count();

                                        $percent = number_format($page_orderby/$page_total*100);

                                    ?>
                                    <div class="progress" role="progressbar" aria-label="Success example" aria-valuenow="{{ $percent}}" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar bg-success" style="width: {{$percent}}%">{{$percent}}%</div>
                                    </div>
                                </div>
                                @if($page->img)
                                    <div class="page_img text-center my-3">
                                        <img src="{{asset('media/'.$page->user_id.'/img/page/'.$page->img)}}" >
                                    </div>
                                @endif
                                <div class="question_list mt-5">
                                    @foreach($question_list as $question_r)
                                        <div class="question_mod mb-5">
                                            @include('frontend/exercise/'.$question_r->question_type)
                                            <div class="reply_mess_{{$question_r->id}} text-success"></div>
                                        </div>
                                        <script>
                                            // get cau tra loi cua user
                                            $(document).ready(function() {
                                                var question_id = '{{$question_r->id}}';
                                                var answer_id = '{{$question_r->id}}';
                                                var url = '{{asset("form/exercise_user_reply")}}';
                                                $.get(url+'?question_id='+question_id, function(result){
                                                    if(result.result_b == 'true'){
                                                        if(result.question_type == 'choice'){
                                                            $('.answer_'+question_id+'_'+result.result).prop('checked','checked')
                                                        }else if(result.question_type == 'essay'){
                                                            $('.answer_'+question_id).val(result.result)
                                                        }else if(result.question_type == 'img'){
                                                            var url = '{{asset("media/")}}/'+result.user_id+'/img/exercise_reply/'+result.result;
                                                            $('.result_answer_file_'+question_id).attr('src',url)
                                                        }else if(result.question_type == 'video'){
                                                            var url = '{{asset("media/")}}/'+result.user_id+'/video/exercise_reply/'+result.result;
                                                            $('.result_answer_file_'+question_id).attr('src',url)
                                                        }else if(result.question_type == 'file'){
                                                            var url = '{{asset("media/")}}/'+result.user_id+'/file/exercise_reply/'+result.result;
                                                            $('.result_answer_file_'+question_id).attr('href',url)
                                                        }
                                                    }
                                                });
                                            });

                                            //gui cau tra loi file

                                                $("#form_answer_{{$question_r->id}}").on('submit',(function(e) {
                                                    e.preventDefault();
                                                    var url = '{{asset("form/exercise_reply_file")}}';
                                                    $.ajax({
                                                        url: url,
                                                        type: "POST",
                                                        data:  new FormData(this),
                                                        contentType: false,
                                                        cache: false,
                                                        processData:false,

                                                        success: function(data) {
                                                            if(data.file_size){
                                                                var mess = 'Bạn đã gửi thành công';
                                                            }else{
                                                                var mess = 'Lỗi, Bạn bạn chỉ gửi được file dưới 30mb';
                                                            }
                                                             $('.reply_mess_'+data.question_id).html(mess)
                                                        }
                                                    });
                                                    })
                                                );

                                        </script>
                                     @endforeach
                                </div>
                                <script>
                                    // tra loi text
                                    $('.reply').on("change",function(){
                                        var question_id = $(this).attr('data-question_id');
                                        var url = '{{asset("form/exercise_reply")}}';
                                        var value = $(this).val();
                                        var data = {
                                            _token: '{{csrf_token()}}',
                                            question_id : question_id,
                                            value: value
                                        }
                                        $.post(url,data, function(result){
                                            console.log(result);
                                            $('.reply_mess_'+question_id).html('Bạn đã trả lời thành công')

                                        })
                                    });


                                </script>


                            </div>
                            <!-- tra loi  -->
                            <div class="col-md-12">
                                <hr>
                                <div class="reply my-3">
                                    <div class="row">
                                        <div class="col-4" style="padding-right:2px; padding-left:2px">
                                            @if($page_orderby > 1)
                                                <a href="{{asset('khoa-hoc/'.$course->id.'/exercise/'.$exercise->id.'?page_order='.$page_pre)}}" class="btn exercise_button btn-primary rounded-pill fs-5 fw-bold">Quay lại</a>
                                            @endif
                                        </div>
                                        <div class="col-4" style="padding-right:2px; padding-left:2px">
                                            <div class="text-center" >
                                                <a href="{{asset('khoa-hoc/'.$course->id.'/exercise/?type=exercise')}}" class="btn exercise_button btn-primary rounded-pill fs-5 fw-bold">Quay lại</a>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end" style="padding-right:2px; padding-left:2px">
                                            @if($page_next <= $page_total )
                                                <a href="{{asset('khoa-hoc/'.$course->id.'/exercise/'.$exercise->id.'?page_order='.$page_next)}}" class="btn exercise_button btn-danger rounded-pill fs-5 fw-bold">Tiếp theo</a>
                                            @else
                                                <a href="{{asset('khoa-hoc/'.$course->id.'/exercise/?type=exercise')}}" class="btn exercise_button btn-success rounded-pill fs-5 fw-bold">Hoàn thành</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection('content')
