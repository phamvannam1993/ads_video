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
                    <textarea name="answer"  class="form-control reply answer_{{$question_r->id}} form-control-custome" data-question_id="{{$question_r->id}}"></textarea>
                    <!-- <input type="text" class="form-control reply answer_{{$question_r->id}} form-control-custome" name="answer" data-question_id="{{$question_r->id}}"> -->
                </div>
            </div>
        </div>
     </div>
</div>
