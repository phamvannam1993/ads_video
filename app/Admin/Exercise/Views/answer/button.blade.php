<div class="form-group my-3  multiple-choice">
    <label > Danh sách đáp án lựa chọn</label>
    <div><i>Tích vào ô vuông để chọn câu trả lời đúng</i></div>
    <div id="answer_list">
        <div class="row row-answer row-1">

            <input type="text" class="form-control answer_button answer_button_1"  data-right="true" data-key="1" aria-label="Text input with checkbox" value="@if($answer_list->count()>0){{$answer_list->first()->name}}@endif" required>
         </div>
    </div>
    <div class="result_answer text-success"> </div>
    {{-- them  --}}
    <div class="col-md-12">
        <div class="my-2 text-end">
            <button class="btn-sm btn-danger save_button" type="button">Lưu câu trả lời</button>
         </div>
    </div>
</div>
<script>


    //save

    $('.save_button').click(function(e){
        var answer_button = $('.answer_button').val();

        var question_id = '{{$question->id}}';
        var video_id = '{{$video->id}}';
        var course_id = '{{$course->id}}';
        data = {
            _token: '{{csrf_token()}}',
            question_id: question_id,
            question_type: 'essay',
            answer_button: answer_button,
            video_id: video_id,
            course_id: course_id
        }
        var url = '{{asset("admin/question/answer_button")}}'
        $.post( url , data, function(result) {
            $('.result_answer').html('Bạn đã lưu thành công');
            location.reload();
        })
    });
</script>
