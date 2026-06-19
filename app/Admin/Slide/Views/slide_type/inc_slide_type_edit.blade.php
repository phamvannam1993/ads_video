<div class="modal fade" id="call_edit_{{$val -> id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered   modal-lg" role="document">   
    <div class="modal-content">
        <div class="modal-header">
            <h6 class="modal-title" id="exampleModalCenterTitle"><i class="text-danger fa fa-edit"></i> Sửa slide </h6>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-left">
            <form action="{{asset('admin/slide/edit/'.$val->id)}}" method="POST">
            <input type="hidden" name="_token" value="{{csrf_token()}}">
            <div>
                <div class="form-group">
                <label class="font-weight-bold"> Tên silde</label>
                <input name="name" value="{{$val->name}}" class="form-control" required>
                </div>
                <div class="form-group">
                <label class="font-weight-bold"> Loại slide ( url dành cho function kiểu dáng)</label>
                {{F_input_basic('text',$val->type,'type','','form-control','required','')}}
                </div>
                 
                <div class="form-group">
                <label class="font-weight-bold"> Mô tả</label>
                {{F_input_textarea($val -> des,'des','','form-control','','')}}
                </div>
            </div>
            <div class="modal-footer">
                 <button type="submit" class="btn btn-sm btn-primary">Lưu</button>
            </div>
        </form>
    </div>
    </div>    
</div>