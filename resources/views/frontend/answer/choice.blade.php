<div class="my-3">
    <div class="question_title">
        <b>{{$question_r->name}}</b>
    </div>
    <div class="question_answer">
        @if(isset($question_r->F_choice))
            <div class="row">
                @foreach($question_r->F_choice as $key_qa => $answer)
                    <div class="col-12">
                        <div class="answer_mod">
                            <div class="form-check form-check-inline">
                                <input   class="form-check-input reply form-control-custome reply-{{$question_r->id}}" data-question_id="{{$question_r->id}}" name="answer_{{$question_r->id}}" type="radio"  id="inline_{{$answer->id}}" value="{{$answer->id}}">
                                <label class="form-check-label" for="inline_{{$answer->id}}">{{$answer->name}}</label>
                            </div>
                           
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

