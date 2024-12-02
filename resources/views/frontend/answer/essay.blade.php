<div class="my-3">
    <div class="question_title">
        <b>{{$question_r->name}}</b>
    </div>
    <div class="question_answer">
        @if(isset($question_r->F_choice))
            <div class="row">
                <div class="col-12">
                    <div class="answer_mod">
                        <input type="text" class="form-control reply form-control-custome" name="answer" data-question_id="{{$question_r->id}}">
                    </div>
                </div>
             </div>
        @endif
    </div>
</div>
