<div class="modal fade" id="call_edit_{{$val -> id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">   
    <div class="modal-content">
        <div class="modal-header">
            <h6 class="modal-title" id="exampleModalCenterTitle"> Sửa hình ảnh slide </h6>
        </div>
        <div class="modal-body text-left">
            <form action="{{asset('admin/slide/'.$slide_id.'/img/edit/'.$val->id)}}" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{{csrf_token()}}">
                <div>
                <div class="form-group">
                    <label class="fw-bold"> Tiêu đề ảnh silde</label>
                    <input name="title" class="form-control" value="{{$val -> title}}" type="text" required>
                </div>
                <!-- ảnh slide  -->
                <div class="form-group">
                    <label class="fw-bold">Tải ảnh slide</label>
                    {{F_input_image($val -> img,'img',$val -> id,asset('/theme/slide/'))}}
                </div>   

                <div class="form-group mt-3">
                    <label class="fw-bold">Tải ảnh slide mobile</label>
                    {{F_input_image($val -> img_m,'img_m',$val -> id.'_m',asset('/theme/slide/'))}}
                </div>   
                                           
                <!-- link  -->
                <div class="form-group">
                    <label class="fw-bold"> Link ảnh</label>
                    {{F_input_basic('text',$val -> link,'link','','form-control','','')}}
                </div>
                
                <div class="form-group">
                    <label class="fw-bold"> Mô tả</label>
                    {{F_input_textarea($val ->des,'des','','form-control','','')}}
                </div>
                <!-- nut bam  -->
                <div class="form-group row">
                    <div class="col-md-6">
                        <label class="fw-bold">Tên 2</label>
                        {{F_input_basic('text',$val -> button,'button','','form-control','','')}}
                    </div>
                    <!-- link nut bam-->
                    <div class="col-md-6">
                        <label class="fw-bold">Link nút bấm</label>
                        {{F_input_basic('text',$val -> link_button,'link_button','','form-control','','')}}
                    </div>
                </div>
                <!-- css class id  -->
                <div class="form-group row">
                    <div class="col-md-6">
                        <label class="fw-bold">Class Css</label>
                        {{F_input_basic('text',$val ->css_class,'css_class','','form-control','','')}}
                        {{-- type, value, name, id,class , attri, placeholder --}}
                    </div>
                    <!-- css id -->
                    <div class="col-md-6">
                        <label class="fw-bold">Id Css</label>
                        {{F_input_basic('text',$val ->css_id,'css_id','','form-control','','')}}
                        {{-- type, value, name, id,class , attri, placeholder --}}
                    </div>
                    {{-- thu tu  --}}
                    <div class="col-md-6">
                        <label class="fw-bold">Thứ tự</label>
                        {{F_input_basic('number',$val -> orderby,'orderby','','form-control','required','')}}
                        {{-- type, value, name, id,class , attri, placeholder --}}
                    </div>
                </div>
                </div>
                <div class="modal-footer">
                <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Đóng</button>
                 <button type="submit" class="btn btn-primary">Lưu</button>
                </div>
            </form>
        </div>
    </div>
    </div>    
</div>