<div class="form-group my-3  multiple-choice">
    <label > Danh sách đáp án lựa chọn</label>
    <div><i>Tích vào ô vuông để chọn câu trả lời đúng</i></div>
    <div id="answer_list">
        @foreach($answer_list as $keya => $answer_list_r)
            <div class="row row-answer row-{{$keya+1}}">

                <div class="col-md-10">

                        <div class="input-group mb-3" style="padding-right:5px">
                            <div class="input-group-text">
                            <input class="form-check-input mt-0 answer_right answer_right_{{$keya+1}}" data-key="{{$keya+1}}" type="checkbox" name="answer_right[]"  aria-label="Checkbox for following text input" checked disabled>
                            </div>
                            <input type="text" class="form-control answer_choice answer_choice_{{$keya+1}}"  data-right="@if($answer_list_r->right_answer == 'true'){{'true'}}@else{{'false'}}@endif" data-key="{{$keya+1}}" aria-label="Text input with checkbox" value="{{$answer_list_r->name}}" required>
                            <script>
                                $('#answer_list').on('change','.answer_right',function() {
                                    var key = $(this).data('key');
                                    $('#answer_list .answer_choice_'+key).attr('data-right',this.checked);
                                });
                            </script>
                        </div>

                </div>

                <div class="col-md-2" style="padding-left:5px">
                    <button class="btn-delete btn btn-danger w-100" data-row="row-{{$keya+1}}" type="button">Xóa</button>
                </div>

            </div>
        @endforeach
        <div class="append">

        </div>
    </div>
    <div class="result_answer text-success"> </div>
    {{-- them  --}}
    <div class="col-md-12">
        <div class="my-2 text-end">
            <button class="btn-sm btn-danger save_choice" type="button">Lưu câu trả lời</button>
            <button class="add btn btn-sm btn-primary" type="button">Thêm câu đúng</button>
        </div>
    </div>
</div>
<script>
    // them
    $( ".add" ).click(function(e){
        var count = $('.row-answer').length;
        var key = count + 1;
        e.preventDefault();
        $( ".append" ).append( '<div class="row row-answer row-'+key+'">'+
        '<div class="col-md-10">'+
            '<div class="input-group mb-3">'+
                '<div class="input-group-text">'+
                    '<input class="form-check-input mt-0 answer_right " data-key="'+key+'" type="checkbox" name="answer_right[]" value="" aria-label="Checkbox for following text input" checked disabled>'+
                '</div>'+
                '<input type="text" class="form-control answer_choice answer_choice_'+key+'" data-key="'+key+'" data-right="true" answer_choice[] aria-label="Text input with checkbox" required>'+
            '</div>'+
        ' </div>'+

        '<div class="col-md-2">'+
                '<button class="btn-delete btn btn-danger w-100" type="button" data-row="row-'+key+'">Xóa</button>'+
        '</div>'+
    '</div>' );
    });

    // xoa
    $('.btn-delete').click(function(){
        var row = $(this).data('row');
        delete_answer_choice(row)
    });
    $('.append').on('click', '.btn-delete',function(){
        var row = $(this).data('row');
        delete_answer_choice(row)
    });
    function delete_answer_choice(row){
        $('.'+row).remove();
    }

    //save

    $('.save_choice').click(function(e){
        var answer_choice = [];
        $('.answer_choice').each(function() {
            var right = $(this).attr('data-right');
            answer_choice.push({
                right: right,
                name: this.value
            });
        });
        var question_id = '{{$question->id}}';
        var page_id = '{{$page->id}}';
        var exercise_id = '{{$exercise->id}}';
        var course_id = '{{$course->id}}';
        data = {
            _token: '{{csrf_token()}}',
            question_id: question_id,
            question_type: 'essay',
            answer_choice: answer_choice,
            page_id: page_id,
            exercise_id: exercise_id,
            course_id: course_id
        }
        var url = '{{asset("admin/exercise/page/question/answer_choice")}}'
        $.post( url , data, function(result) {
            $('.result_answer').html('Bạn đã lưu thành công');
            // location.reload();
        })
    });
</script>
