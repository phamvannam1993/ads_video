<div class="my-3">
    <div class="question_title">
        <b>{{$question_r->name}}</b>
    </div>
    <div class="question_answer">
        @if(isset($question_r->F_choice))
            <div class="row">
                <div class="col-12">
                    <div class="answer_mod">
                        <div class="input-group mb-3">
                            <input type="file" class="form-control form-control-custome"  data-question_id="{{$question_r->id}}">
                            <span class="input-group-text pointer bg-primary text-white" id="basic-addon2">
                                Lưu hình ảnh
                            </span>
                        </div>
                        <div>Upload hình ảnh</div>
                    </div>
                    
                </div>
             </div>
        @endif
    </div>
</div>