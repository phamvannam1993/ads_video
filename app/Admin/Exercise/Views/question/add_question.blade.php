
    <div class="modal fade" id="addQuestionModal" tabindex="-1" aria-labelledby="addQuestionModalLabel" aria-hidden="true" data-bs-keyboard="false" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered  modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h1 class="modal-title fs-5" id="addQuestionModalLabel">Câu hỏi</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{-- moi // edit  --}}
            <input type="hidden" name="question_id">
            <div class="modal-body">
                <div class="form-group">
                    <label >Câu hỏi</label>
                    <input type="text" class="form-control"  name="question" value="{{old('question')}}" maxlength="500" required>
                </div>
                <div class="form-group">
                    <label >Mô tả câu hỏi</label>
                    <input type="text" class="form-control"  name="question_des" value="{{old('question_des')}}" maxlength="500" required>
                </div>
                <hr>
                <div class="form-group row">
                    <label class="fw-bold">Câu trả lời</label>
                    <div>
                        <div class="form-group row">
                           <div class="col-md-6">
                               <div class="mb-2">
                                    <label >Loại câu trả lời</label>
                                    <select name="question_type" class="form-select question_type">
                                        <option value="essay">Tự luận</option>
                                        <option value="choice">Trắc nghiệm</option>
                                        <option value="img">Hình ảnh</option>
                                        <option value="video">Video</option>
                                        <option value="file">Tài liệu</option>
                                        <!-- <option value="muilt_choice">Chọn nhiều đáp án</option> -->
                                     </select>
                               </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-2">
                                    <label for="">Điểm</label>
                                    <input type="number" name="point_true" class="form-control" value="0">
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
                                    var url = '{{asset("admin/exercise/page/question/edit/")}}/'+question_id;
                                }else{
                                    var url = '{{asset("admin/exercise/page/question/new")}}';
                                }
                                var course_id = '{{$course_id}}';
                                var question = $("input[name=question]").val();
                                var question_des = $("input[name=question_des]").val();
                                var exercise_id = '{{$exercise_id}}';
                                var point_true = $("input[name=point_true]").val();
                                var answer_des = $(".answer_des").val();
                                var question_type = $("select[name=question_type]").val();
                                var page_id = '{{$page->id}}';
                                var type = '{{$type}}';

                                if(question ==  ''){
                                    alert('Bạn chưa nhập tên câu hỏi');
                                    return false;
                                }

                                data = {
                                    _token: '{{csrf_token()}}',
                                    question: question,
                                    question_type: question_type,
                                    question_des: question_des,
                                    exercise_id: exercise_id,
                                    page_id: page_id,
                                    answer_des: answer_des,
                                    point_true: point_true,
                                    course_id: course_id
                                 }
                                $.post( url , data, function(result) {
                                    var question_save_id = result.question_id;
                                    $('#addQuestionModal').modal('hide');
                                    // location.reload();
                                    window.location.replace("{{asset('admin/exercise/page/question')}}?course_id="+course_id+"&exercise_id="+exercise_id+"&page_id="+page_id+"&question_id="+question_save_id+"&type="+type);

                                })

                            });


                        </script>
                    </div>
                </div>

            </div>

        </div>
        </div>
    </div>
