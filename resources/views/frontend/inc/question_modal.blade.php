<div class="modal fade" id="questionModal_{{$time_display}}" tabindex="-1" aria-labelledby="questionModal_{{$time_display}}Label" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content ">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="questionModal_{{$time_display}}Label">Câu hỏi</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            @foreach($question_array as $question)

                <div class="mt-3">
                    <h4>{{$question->name}}</h4>
                    <div class="">
                        @if($question -> question_type == 'essay')
                            <div class="form-group">
                                <label for="">Câu trả lời</label>
                                <input type="text" class="form-control reply" data-question_id="{{$question->id}}" data-question_type="{{$question->question_type}}" name="anwser_assay_{{$question->id}}">
                            </div>
                        @endif
                        @if($question -> question_type == 'choice')
                            <div class="row">
                                @if(isset($question -> F_answer_multiple))
                                    @foreach($question->F_answer_multiple as $answer)
                                        <div class="col-md-6">

                                            <div class="form-check">
                                                <input class="form-check-input reply" type="radio" name="anwser_choice_{{$question->id}}" data-question_id="{{$question->id}}" data-question_type="{{$question->question_type}}" value="{{$answer->id}}" id="flexRadio_{{$answer->id}}">
                                                <label class="form-check-label" for="flexRadio_{{$answer->id}}">
                                                    {{$answer->name}}
                                                </label>
                                            </div>

                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        @endif

                    </div>
                    {{-- dien giai  --}}
                    <div class="result_des_{{$question->id}}">
                        <div class="result_{{$question->id}}"></div>
                        <div class="answer_des_{{$question->id}}"></div>
                    </div>
                </div>
                <div>
                    <hr>
                </div>
            @endforeach
        </div>

    </div>
    </div>
</div>
