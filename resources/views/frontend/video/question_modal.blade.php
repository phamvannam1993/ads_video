<div class="modal fade" id="questionModal_{{$time_display}}" tabindex="-1" aria-labelledby="questionModal_{{$time_display}}Label" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content ">

        <div class="modal-body">
            <div class="modal-body-question ">
                @foreach($question_array as $question)

                    <div class="">
                        <div class="question_modal_head">
                            {{$question->name}}
                        </div>
                        <div class="question_modal_body">
                            @if($question -> question_type == 'essay')
                                <div class="form-group">
                                    <label for="">Câu trả lời</label>
                                    <input type="text" class="form-control reply rounded-pill " data-question_id="{{$question->id}}" data-question_type="{{$question->question_type}}" name="anwser_essay_{{$question->id}}">
                                </div>
                            @endif
                             @if($question -> question_type == 'choice')
                                <div class="question_row_{{$time_display}}">
                                    <div class="row">
                                        @if(isset($question -> F_answer_multiple))
                                            @foreach($question->F_answer_multiple as $key_ac => $answer)
                                                <div class="col-12 my-1">

                                                    <div class="form-check form-check-quest input_selected_{{$answer->id}} @if($key_ac == 0) input_selected @endif">
                                                        <input style="display:none" class="form-check-input reply reply-choice" @if($key_ac == 0) checked @endif  type="radio" name="anwser_choice_{{$question->id}}" data-question_id="{{$question->id}}" data-question_type="{{$question->question_type}}" value="{{$answer->id}}" id="flexRadio_{{$answer->id}}">
                                                        <label class="form-check-label label_choice label_choice_{{$answer->id}} fw-bold" for="flexRadio_{{$answer->id}}" >
                                                            {{$answer->name}}
                                                        </label>
                                                    </div>

                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            @endif

                                {{-- dien giai  --}}
                            <div class="result_des result_des_{{$question->id}} mt-3 text-center">
                                {{-- <hr class="gach-blue"> --}}
                                <div class="result_{{$question->id}}"></div>
                                <div class="answer_des_{{$question->id}}"></div>
                            </div>
                        </div>

                    </div>

                @endforeach

                <script>
                    $('.reply-choice').click(function(){
                        var answer_id = $(this).val();
                        // $('.label_choice').css('color', '#0057CC');
                        // $('.label_choice_'+answer_id).css('color', 'orange');
                        $('.form-check-quest').removeClass('input_selected');
                        $('.input_selected_'+answer_id).addClass('input_selected');
                    });
                </script>
                <div class="time_display_answer_mess">

                </div>
            </div>


            <div class="question_modal_footer">
                <div class="row">
                    <!-- <div class="col-md-6 ">
                          Thời gian trả lời: <span class="time_display_answer time_display_answer-{{$time_display}}" ></span>
                    </div> -->
                    <div class="col-md-12 text-center">
                        <button type="button" class="btn point-modal-title button_reply button_reply_{{$question->id}} rounded-pill px-4  fw-bold" data-timeDisplay="{{$time_display}}" data-questionModal="questionModal_{{$time_display}}" data-question_id="{{$question->id}}" data-question_type="{{$question->question_type}}">Tiếp theo</button>
                     </div>
                </div>

            </div>

        </div>

    </div>
    </div>
</div>
