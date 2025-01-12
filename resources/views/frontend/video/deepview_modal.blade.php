<div class="modal fade" id="deepModal" tabindex="-1" aria-labelledby="deepModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content ">

        <div class="modal-body color-main">
            <div class="modal-body-question ">
                @if(isset($question_array))
                    @foreach($question_array as $question)

                        <div class="">
                            <div class="question_modal_head text-center deepview_modal_head">

                            </div>
                            <div class="deepview_modal_body fw-bold">

                            </div>

                        </div>

                    @endforeach
                @endif
            </div>


            <div class="question_modal_footer">

                <div class="  text-end">
                    <button type="button" class="btn   rounded-pill px-4 fw-bold point-modal-title" data-bs-dismiss="modal">Tiếp theo</button>
                    </div>

            </div>

        </div>

    </div>
    </div>
</div>
