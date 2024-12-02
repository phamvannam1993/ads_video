<div class="my-3">
    <div class="question_title">
        <b>{{$question_r->name}}</b>
    </div>
    <div class="question_des my-3">
        <?php echo html_entity_decode(nl2br($question_r->des)) ?>
    </div>
    <div class="question_answer">

            <div class="row">
                <div class="col-12">
                    <div class="answer_mod">
                        <form action="{{asset("form/exercise_reply_file")}}" method="POST" id="form_answer_{{$question_r->id}}" enctype="multipart/formdata">
                            @csrf
                            <input type="hidden" name="question_id" value="{{$question_r->id}}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="input-group mb-3">
                                        <input accept="image/*"  type="file" class="form-control form-control-custome"  name="file" data-question_id="{{$question_r->id}}" id="answer_file_{{$question_r->id}}">
                                        <button type="submit" class="input-group-text pointer bg-primary text-white btn-save-file" id="basic-addon2">
                                            Lưu hình ảnh
                                        </button>
                                    </div>
                                    <i class="text-primary">Bấm vào nút lưu hình ảnh trước khi sang câu hỏi tiếp theo</i>
                                </div>
                                <div class="col-md-6">
                                    <div class="answer_mod_img_pre">
                                        <img src="{{asset('theme/no_img.jpg')}}" height="200px" id="blah_{{$question_r->id}}" class="result_answer_file_{{$question_r->id}}">
                                    </div>
                                </div>
                                <script>
                                    // xem truoc hinh anh upload
                                    answer_file_{{$question_r->id}}.onchange = evt => {
                                        const [file] = answer_file_{{$question_r->id}}.files
                                        if (file) {
                                            blah_{{$question_r->id}}.src = URL.createObjectURL(file)
                                        }
                                    }
                                </script>
                            </div>
                        </form>

                     </div>

                </div>
             </div>

    </div>
</div>
