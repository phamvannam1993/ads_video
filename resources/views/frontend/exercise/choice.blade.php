<div class="my-3">
    <div class="question_title">
        <b>{{$question_r->name}}</b>
    </div>
    <div class="question_des my-3">
        <?php echo html_entity_decode(nl2br($question_r->des)) ?>
    </div>
    <div class="question_answer">
        @if(isset($question_r->F_choice))
            <div class="row">
                @foreach($question_r->F_choice as $key_qa => $answer_r)
                    <div class="col-12">
                        <div class="answer_mod ms-4">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input reply reply-{{$question_r->id}} answer_{{$question_r->id}}_{{$answer_r->id}}" data-answer_id="{{$answer_r->id}}" data-question_id="{{$question_r->id}}" name="answer_{{$question_r->id}}" type="radio"  id="inline_{{$answer_r->id}}" value="{{$answer_r->id}}">
                                <label class="form-check-label" for="inline_{{$answer_r->id}}">{{$answer_r->name}}</label>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
{{-- ket qua tra loi cua user  --}}

