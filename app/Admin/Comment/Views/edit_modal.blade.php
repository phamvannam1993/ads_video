
<div class="modal fade" id="call_del_{{$val -> id}}Modal" tabindex="-1" aria-labelledby="call_del_{{$val -> id}}ModalLabel" aria-hidden="true" data-bs-keyboard="false" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered  modal-lg">
    <div class="modal-content">
    <form action="" method="POST" enctype="multipart/form-data" id="c_form">
        <input type="hidden" name="_token" value="{{csrf_token()}}">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="call_del_{{$val -> id}}ModalLabel">Sửa bình luận</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        
        <div class="modal-body">           
            <div class="form-group row">
                <div class="col-md-6 mt-2">
                    <label>Họ tên</label>
                    <input class="form-control" type="text" name="name" id="c_name">
                </div>
                <div class="col-md-6 mt-2">
                    <label>Email</label>
                    <input class="form-control" type="text" name="email" id="c_email">
                </div>
                <div class="col-md-6 mt-2">
                    <label>Điện thoại</label>
                    <input class="form-control" type="text" name="tel" id="c_tel">
                </div>
                <div class="col-md-6 mt-2">
                    <label>Đánh giá</label>
                    <select name="review" class="form-control" id="c_review">
                        <option value="1">1 sao</option>
                        <option value="2">2 sao</option>
                        <option value="3">3 sao</option>
                        <option value="4">4 sao</option>
                        <option value="5">5 sao</option>
                    </select>
                </div>
                <div class="col-md-12 mt-2">
                    <label>Nội dung</label>
                    <textarea class="form-control" name="content" id="c_content"></textarea>
                </div>
               
            </div>
                                
                                
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" data-dismiss="modal">Đóng</button>
            <button type="submit" class="btn btn-primary">Sửa</button>
        </div>
    </form>
    </div>
    </div>
</div>
