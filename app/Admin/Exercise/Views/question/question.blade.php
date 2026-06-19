
<div class="row">
    <div class="col-md-8">
        <h4>Danh sách câu hỏi: {{$page->name}}</h4>
        <div class="row">
            <div class="col-md-6"></div>
            <div class="col-md-6 text-end">

                <button type="button" class="btn btn-primary" id="add_question">
                    Thêm câu hỏi
                </button>
            </div>
        </div>
        <script>
             $('#add_question').click(function() {
                clear_content_question()
                $('#addQuestionModal').modal('show');
            })
        </script>
        <div class="box-body">
            <hr>
            @foreach($question_list as $key => $question_r)
                <div class="row row-question row-question-{{$key+1}} @if(isset($question))@if($question->id == $question_r->id) row-question-active @endif @endif">
                    <div class="col-9 question_list_name question_list_name_{{$key+1}}">
                        <b>{{$key+1}}. {{$question_r->name}}</b> <br>
                        Thể loại: {{$question_r->type}}
                    </div>

                     <div class="col-3 text-end">
                        <button class="btn btn-sm btn-primary edit_question edit_question_{{$key+1}}" data-question_id="{{$question_r->id}}" data-key="{{$key+1}}"  type="button">
                            Sửa
                        </button>
                        <button class="btn btn-sm btn-danger delete_question delete_question_{{$key+1}}" data-key="{{$key+1}}" data-id="{{$question_r->id}}" type="button"> Xóa</button>
                        @if($question_r->question_type == 'choice' or $question_r->question_type == 'essay')
                            <a class="btn btn-sm btn-success" href="{{asset('admin/exercise/page/question?course_id='.$course_id.'&exercise_id='.$exercise->id.'&page_id='.$page_id.'&question_id='.$question_r->id.'&type='.$type)}}">Trả lời</a>
                        @endif
                    </div>

                </div>

            @endforeach

        </div>
    </div>
    {{-- cau tra loi  --}}
    @if(isset($question))
        <div class="col-md-4">
            <div class="answer_list">
                <h4>Câu trả lời</h4>
                @if($question->question_type == 'choice')
                    @include('Exercise::answer/choice')
                @endif
                @if($question->question_type == 'essay')
                    @include('Exercise::answer/essay')
                @endif
                @if($question->question_type == 'button')
                    @include('Exercise::answer/button')
                @endif
            </div>
        </div>
    @else

    @endif
</div>
@include('Exercise::question/add_question')
<script>
      //sua cau hoi
        $('.edit_question').click(function(event) {
                var question_type = $(this).attr('data-question_type');
                edit_question.bind($(this))();
            });

            function edit_question(){
                $('#addQuestionModal').modal('show');
                 //add noi dung
                var question_id = $(this).attr('data-question_id');
                data = {
                    question_id: question_id,
                }
                $.get( '{{asset("admin/exercise/page/question/view")}}' , data, function(result) {
                    var question  = result.question; console.log(question.watch_form_second);
                    $("input[name=question_id]").val(question.id);
                    $("input[name=question]").val(question.name);
                    $("input[name=question_des]").val(question.question_des);
                    $("input[name=point_false]").val(question.point_false);
                    $("input[name=point_true]").val(question.point_true);
                    $('.question_type').val(question.question_type);
                    $('.time_display').val(question.time_display);
                    $('textarea.answer_des').val(question.des);
                    $('select[name=answer_incorrect]').val(question.answer_incorrect);
                    if(question.answer_incorrect == 'watch_form_second'){
                        $('.div_watch_form_second').css('display', 'block');

                    }else{
                        $('.div_watch_form_second').css('display', 'none');
                        $('input[name=watch_form_second]').val('0');
                    }
                    $('input[name=watch_form_second]').val(question.watch_form_second);

                })


            }
        function clear_content_question(){
            $("input[name=question_id]").val('');
            $("input[name=time_display]").val('');
            $("input[name=question]").val('');
            $("input[name=question_des]").val('');
            $("input[name=point_true]").val('');
            $("input[name=point_false]").val('');
            $(".answer_des").val('');
            $('select[name=answer_incorrect]').val('watch_continue');

        }

        // xoa
        $('.delete_question').click(function(event){
                delete_question.bind($(this))();
        });

        function delete_question(){
            var question_id = $(this).attr('data-id');
            var question_key = $(this).attr('data-key');
            var url = '{{asset("admin/exercise/page/question/del/")}}/'+question_id;
            $.get( url ,  function(result) {
                $('.row-question-'+question_key).remove();
                alert( "Bạn đã xóa thành công" );
                location.reload();

            });
        }

</script>
