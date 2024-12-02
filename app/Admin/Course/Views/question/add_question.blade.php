
    <div class="modal fade" id="addQuestionModal" tabindex="-1" aria-labelledby="addQuestionModalLabel" aria-hidden="true" data-bs-keyboard="false" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered  modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h1 class="modal-title fs-5" id="addQuestionModalLabel">Thêm câu hỏi / nút bấm</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{-- moi // edit  --}}
            <input type="hidden" name="question_id">
            <div class="modal-body">
                <div class="form-group mb-2">
                    <label >Câu hỏi</label>
                    <input type="text" class="form-control"  name="question" value="{{old('question')}}" maxlength="500" required>
                </div>
                @if($course -> cat_id == 20)
                    <div class="form-group mb-2">
                        <label >Trường title cho app (canhdieu.lop2.khosachnb.quyen1.tuan1.luyentap1.cau1)</label>
                        <input type="text" class="form-control title_for_app"  name="title_for_app" value="{{old('title_for_app')}}" maxlength="500" required>
                    </div>
                @endif
                <hr>
                <div class="form-group row">
                    <label class="fw-bold">Câu trả lời</label>
                    <div>
                        <div class="form-group row">

                           <div class="col-md-6">
                                <div class="mb-2">
                                    Thời gian hiển thị / bấm nút(giây)
                                    <input type="number" class="form-control time_display"  name="time_display"  required>
                                </div>
                           </div>
                           <div class="col-md-6">
                               <div class="mb-2">
                                    <label >Loại câu trả lời</label>
                                    <select name="question_type" class="form-select question_type">
                                        <option value="choice">Trắc nghiệm</option>
                                        <option value="essay">Tự luận</option>
                                        <option value="button">Nút bấm</option>
                                    </select>
                               </div>
                            </div>
                        </div>
                        <div class="form-group row" style="display:none">
                            <div class="col-md-6">
                                <div class="mb-2">
                                    <label for="">Kịch bản trả lời sai</label>
                                    <select name="answer_incorrect" class="form-select answer_incorrect">
                                        <option value="watch_continue">Học tiếp</option>
                                        <option value="watch_again">Học từ đầu</option>
                                        <option value="watch_form_second">Xem lại từ giây</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="div_watch_form_second mb2" style="display:none">
                                    <label >Xem lại từ giây thứ ... khi trả lời sai</label>
                                    <input type="number" class="form-control watch_form_second" name="watch_form_second" placeholder="Điền giây" >
                                        <script>
                                            $('.answer_incorrect').change(function(){
                                                var answer_incorrect = $(this).val();
                                                if(answer_incorrect == 'watch_form_second'){
                                                    $('.div_watch_form_second').css('display','block');
                                                }else{
                                                    $('.div_watch_form_second').css('display','none');
                                                }

                                            });
                                        </script>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-6">
                                <div class="mb-2">
                                    <label for="">Điểm cộng trả lời đúng</label>
                                    <input type="number" name="point_true" class="form-control" value="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-2">
                                    <label for="">Điểm trừ trả lời sai</label>
                                    <input type="number" name="point_false" class="form-control" value="0">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-12">
                                Mô tả câu trả lời
                                <textarea name="answer_des" class="form-control answer_des"></textarea>
                            </div>
                        </div>


                        <hr>

                        <button type="button" class="btn btn-danger add_answer">Lưu câu hỏi</button>

                        <script>
                            // ajax them
                            $('.add_answer').click(function(){
                                var question_id = $("input[name=question_id]").val();
                                if(question_id){
                                    var url = '{{asset("admin/question/edit/")}}/'+question_id;
                                }else{
                                    var url = '{{asset("admin/question/new")}}';
                                }
                                var course_id = '{{$course_id}}';
                                var question = $("input[name=question]").val();
                                var point_false = $("input[name=point_false]").val();
                                var point_true = $("input[name=point_true]").val();
                                var time_display = $("input[name=time_display]").val();
                                var title_for_app = $("input[name=title_for_app]").val();
                                var answer_des = $(".answer_des").val();
                                var question_type = $("select[name=question_type]").val();
                                var video_id = '{{$video->id}}';
                                var answer_incorrect = $("select[name=answer_incorrect]").val();
                                if(answer_incorrect == 'watch_form_second'){
                                    var watch_form_second = $("input[name=watch_form_second]").val();
                                }else{
                                    var watch_form_second = 0;
                                }

                                if(question ==  ''){
                                    alert('Bạn chưa nhập tên câu hỏi');
                                    return false;
                                }

                                data = {
                                    _token: '{{csrf_token()}}',
                                    question: question,
                                    question_type: question_type,
                                    time_display: time_display,
                                    title_for_app: title_for_app,
                                    video_id: video_id,
                                    answer_des: answer_des,
                                    point_true: point_true,
                                    point_false: point_false,
                                    answer_incorrect: answer_incorrect,
                                    watch_form_second: watch_form_second,
                                    course_id: course_id
                                 }

                                 
                            $.ajax({
                                url: url,
                                type: 'post',
                                data: data,
                                headers: {
                                    'X-CSRF-TOKEN': '{{csrf_token()}}'
                                },
                                dataType: 'json',
                                success: function (result) {
                                    var question_save_id = result.question_id;
                                    $('#addQuestionModal').modal('hide');
                                    window.location.replace("{{asset('admin/course/video/question')}}?course_id="+course_id+"&video_id="+video_id+"&question_id="+question_save_id);
                                }
                            });


                                // $.post( url , data, function(result) {
                                //     var question_save_id = result.question_id;
                                //     $('#addQuestionModal').modal('hide');
                                //     // location.reload();
                                //     window.location.replace("{{asset('admin/course/video/question')}}?course_id="+course_id+"&video_id="+video_id+"&question_id="+question_save_id);

                                // })

                            });


                        </script>
                    </div>
                </div>

            </div>

        </div>
        </div>
    </div>
