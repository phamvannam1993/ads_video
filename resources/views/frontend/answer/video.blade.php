<div class="my-3">
    <div class="question_title">
        <b>{{$question_r->name}}</b>
    </div>
    <div class="question_answer">
        @if(isset($question_r->F_choice))
            <div class="row">
                <div class="col-12">
                    <div class="answer_mod">
                        <input type="file" class="form-control form-control-custome" name="answer[]">
                        <div>Upload Video</div>
                    </div>
                </div>
             </div>
        @endif
    </div>
</div>