      
<div class="modal fade" id="slide_new_fast" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h6 class="modal-title" id="exampleModalCenterTitle"> Thêm mới ảnh </h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form action="{{asset('admin/slide/'.$slide_id.'/img_fast')}}" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="{{csrf_token()}}">
            <div>
                <div class="form-group">
                    <div class="widget-img">
                        <div class="">
                        <label>Tải ảnh lên (bôi đen nhiều ảnh hoặc giữ nút shift)</label><br />
                        <input type="file" name="img_fast[]" class="form-controll" multiple="multiple">
                        </div>
                    </div>

                </div>
                </div>
            <div class="modal-footer">
                 <button type="submit" class="btn btn-sm btn-primary">Thêm mới</button>
            </div>
            </form>
        </div> <!-- dong the modal -body -->
    </div>
</div>
</div>
