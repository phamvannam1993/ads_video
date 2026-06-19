
    <div class="modal fade" id="selectQuestionModal" tabindex="-1" aria-labelledby="selectQuestionModal" aria-hidden="true" data-bs-keyboard="false" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered  modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h1 class="modal-title fs-5" id="selectQuestionModal">Chọn câu hỏi</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="">
                    <div class="row">
                        @foreach($question_list as $selectQuestion)
                            <div class="col-md-8"></div>
                            <div class="col-md-8"></div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
        </div>
    </div>
