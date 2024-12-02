
    <div class="modal fade" id="addQuestionModal" tabindex="-1" aria-labelledby="addQuestionModalLabel" aria-hidden="true" data-bs-keyboard="false" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered  modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h1 class="modal-title fs-5" id="addQuestionModalLabel">Câu hỏi</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{-- moi // edit  --}}
            <input type="hidden" name="question_id">
            <input type="hidden" name="question_key">
            <div class="modal-body">
                <div class="form-group">
                    <label >Câu hỏi</label>
                    <input type="text" class="form-control"  name="question" value="{{old('question')}}" maxlength="500" required>
                </div>
                <hr>
                <div class="form-group row">
                    <label class="fw-bold">Câu trả lời</label>
                    <div>
                        <div class="form-group row">
                           <div class="col-md-6">
                                <label >Loại câu trả lời</label>
                                <select name="question_type" class="form-control question_type">
                                    <option value="multiple-choice">Trắc nghiệm</option>
                                    <option value="essay">Tự luận</option>
                                    <option value="button">Nút bấm</option>
                                </select>
                           </div>
                           <div class="col-md-6">
                                Thời gian hiển thị câu hỏi trong video (giây)
                                <input type="number" class="form-control time_display"  name="time_display"  required>
                           </div>
                           <div class="col-md-6">
                                Kịch bản trả lời sai
                                <select name="answers_incorrectly" class="form-control answers_incorrectly">
                                    <option value="watch_continue">Học tiếp</option>
                                    <option value="watch_again">Học từ đầu</option>
                                    <option value="watch_form_second">Xem lại từ giây</option>
                                </select>
                            </div>
                            <div class="md-6">
                                Mô tả câu trả lời
                                <textarea name="answers_des" class="form-control"></textarea>
                            </div>
                            <div class="col-md-6">
                                <div class="div_watch_form_second" style="display:none">
                                    <label >Xem lại từ giây thứ ... khi trả lời sai</label>
                                    <input type="number" class="form-control watch_form_second" name="watch_form_second" placeholder="Điền giây" >
                                        <script>
                                            $('.answers_incorrectly').change(function(){
                                                var answers_incorrectly = $(this).val();
                                                if(answers_incorrectly == 'watch_form_second'){
                                                    $('.div_watch_form_second').css('display','block');
                                                }else{
                                                    $('.div_watch_form_second').css('display','none');
                                                }

                                            });
                                        </script>
                                </div>
                            </div>
                        </div>

                        <div class="form-group my-3  multiple-choice">
                            <label > Danh sách đáp án lựa chọn</label>
                            <div><i>Tích vào ô vuông để chọn câu trả lời đúng</i></div>
                            <div id="answer_list">
                                <div class="row row-answer row-1">
                                    <div class="col-md-10">
                                        <div class="input-group mb-3">
                                            <div class="input-group-text">
                                              <input class="form-check-input mt-0 answer_right answer_right_1" data-key="1" type="checkbox" name="answer_right[]"  aria-label="Checkbox for following text input" checked>
                                            </div>
                                            <input type="text" class="form-control answer_choice answer_choice_1" name="answer_choice[]" data-right="true" data-key="1" aria-label="Text input with checkbox" required>
                                            <script>
                                                $('#answer_list').on('change','.answer_right',function() {
                                                    var key = $(this).data('key');
                                                    $('#answer_list .answer_choice_'+key).attr('data-right',this.checked);
                                                 });
                                            </script>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        {{-- <button class="add btn btn-danger w-100" type="button">Xóa</button> --}}
                                    </div>
                                </div>
                                <div class="append">

                                </div>
                            </div>
                            {{-- them  --}}
                            <div class="col-md-3 offset-9">
                                <div class="my-2 text-end">
                                    <button class="add btn w-100 btn-sm btn-primary" type="button">Thêm lựa chọn</button>
                                </div>
                            </div>
                        </div>
                        {{-- cau tra loi tu luan  --}}
                        <div class="form-group essay my-3" style="display:none">
                            <label >Câu trả lời đúng</label>
                            <input type="text" class="form-control"  name="answer_essay" value="{{old('answer')}}" maxlength="500">
                        </div>
                        <hr>

                            <button type="button" class="btn btn-danger add_answer">Lưu câu hỏi</button>

                        <script>
                            $('.question_type').change(function() {
                                val = $(this).val();
                                if(val == 'multiple-choice'){
                                    $('.multiple-choice').css('display', 'block');
                                    $('.essay').css('display', 'none');
                                }else if(val == 'essay'){
                                    $('.multiple-choice').css('display', 'none');
                                    $('.essay').css('display', 'block');
                                }else if(val == 'button'){
                                    $('.multiple-choice').css('display', 'none');
                                    $('.essay').css('display', 'none');
                                }
                            });


                            // them
                            $( ".add" ).click(function(e){
                                var count = $('.row-answer').length;
                                var key = count + 1;
                                e.preventDefault();
                                $( ".append" ).append( '<div class="row row-answer row-'+key+'">'+
                                '<div class="col-md-10">'+
                                    '<div class="input-group mb-3">'+
                                        '<div class="input-group-text">'+
                                          '<input class="form-check-input mt-0 answer_right " data-key="'+key+'" type="checkbox" name="answer_right[]" value="" aria-label="Checkbox for following text input">'+
                                        '</div>'+
                                        '<input type="text" class="form-control answer_choice answer_choice_'+key+'" data-key="'+key+'" data-right="false" answer_choice[] aria-label="Text input with checkbox" required>'+
                                    '</div>'+
                               ' </div>'+

                                '<div class="col-md-2">'+
                                     '<button class="btn-delete btn btn-danger w-100" type="button" data-row="row-'+key+'">Xóa</button>'+
                                '</div>'+
                            '</div>' );
                            });

                            // xoa
                            $('.append').on('click', '.btn-delete',function(e){
                                e.preventDefault();
                                var row = $(this).data('row');
                                $('.'+row).remove();

                            });

                            // ajax them
                            $('.add_answer').click(function(){
                                var question_id = $("input[name=question_id]").val();
                                if(question_id){
                                    var url = '{{asset("admin/question/edit/")}}/'+question_id;
                                }else{
                                    var url = '{{asset("admin/question/new")}}'
                                }
                                var question = $("input[name=question]").val();
                                var time_display = $("input[name=time_display]").val();
                                var answer_essay = $("input[name=answer_essay]").val();
                                var question_type = $("select[name=question_type]").val();
                                var answers_incorrectly = $("select[name=answers_incorrectly]").val();

                                if(answers_incorrectly == 'watch_form_second'){
                                    var watch_form_second = $("input[name=watch_form_second]").val();
                                }else{
                                    var watch_form_second = 0;
                                }
                                var video_id = '{{$video->id}}';


                                var answer_choice = [];
                                $('.answer_choice').each(function() {
                                    var right = $(this).attr('data-right');
                                    answer_choice.push({
                                        right: right,
                                        name: this.value
                                    });
                                });;



                                if(question ==  ''){
                                    alert('Bạn chưa nhập tên câu hỏi');
                                    return false;
                                }

                                data = {
                                    _token: '{{csrf_token()}}',
                                    question: question,
                                    question_type: question_type,
                                    answer_essay: answer_essay,
                                    answer_choice: answer_choice,
                                    time_display: time_display,
                                    video_id: video_id,
                                    answers_incorrectly: answers_incorrectly,
                                    watch_form_second: watch_form_second
                                 }
                                $.post( url , data, function(result) {
                                    var question_save_id = result.question_id;
                                    $('#addQuestionModal').modal('hide');
                                    var answer_choice_string = '';
                                    var index_c_string = '';
                                    $.each(answer_choice, function(index_c, val_c) {
                                        if(index_c > 0 ){
                                             index_c_string = ' || ';
                                        }
                                        answer_choice_string += index_c_string+val_c.name+'|'+val_c.right;
                                    })

                                    // neu sua cau hoi
                                    if(question_id){
                                        // key hien tao
                                        var question_key  = $("input[name=question_key]").val();
                                        $('.question_list_name_'+question_key).html(question_key+'. '+question);
                                        // thay doi data
                                        $('.edit_question_'+question_key).attr('data-question',question);
                                        //tu luan
                                        $('.edit_question_'+question_key).attr('data-question_assay',answer_essay);
                                        // trach nghiem
                                        $('.edit_question_'+question_key).attr('data-question_multiple',answer_choice_string);
                                        $('.time_display_'+question_key).attr('data-time_display',time_display);
                                    }
                                    // neu them
                                    else{

                                          //them cau hoi vao lua chon
                                        var count_question = $('.row-question').length;
                                        var key_question = count_question + 1;
                                        var type = '';
                                        if(question_type == 'multiple-choice'){
                                            type = 'Trắc nghiệm';
                                        }
                                        if(question_type == 'essay'){
                                            type = 'Tự luận';
                                        }
                                        if(question_type == 'button'){
                                            type = 'Nút bấm';
                                        }
                                        $('.question_list_append').append('<div class="row row-question ">'+
                                                '<div class="col-6">'+key_question+'. '+question+'</div>'+
                                                '<div class="col-2 text-end">'+type+'</div>'+
                                                '<div class="col-2 text-end">'+time_display+' giây</div>'+
                                                '<div class="col-2 text-end">'+
                                                    '<button class="btn btn-sm btn-primary edit_question edit_question_'+key_question+'"'+
                                                        'data-key="'+key_question+'"'+
                                                        'data-question_assay="'+answer_essay+'"'+
                                                        'data-question_multiple="'+answer_choice_string+'"'+
                                                        'data-question_type="'+question_type+'"'+
                                                        'data-type="'+type+'"'+
                                                        'data-id="'+question_save_id+'"'+
                                                        'data-question="'+question+'"'+
                                                        'data-time_display="'+time_display+'"'+
                                                        'data-answers_incorrectly="'+answers_incorrectly+'"'+
                                                        'data-watch_form_second="'+     +'"'+
                                                        'type="button">'+
                                                        'Sửa'+
                                                        '</button>'+
                                                    '<button class="btn btn-sm btn-danger delete_question delete_question_'+key_question+'" data-time_display="'+time_display+'" data-key="'+key_question+'" data-id="'+question_save_id+'" type="button"> Xóad</button>'+
                                                '</div>'+
                                                '<div class="col-12"><hr></div>'+
                                            '</div>')

                                    }
                                    // thong bao
                                    alert( "Bạn đã lưu thành công" );

                                })

                            });


                        </script>
                    </div>
                </div>

            </div>

        </div>
        </div>
    </div>
