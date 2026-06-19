

<div class="modal fade" id="del_{{$val->id}}" tabindex="-1" aria-labelledby="delLabel_permission_{{$val->id}}" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="delLabel_permission_{{$val->id}}">Xóa tài khoản</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div>
                <i class="fa fa-caret-right"></i> Tên: {{$val -> name}}
             </div>
             <div>
                <i class="fa fa-caret-right"></i> Tiêu đề: {{$val -> title}}
             </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            <a href="{{asset('admin/permission/del/'.$val->id)}}" class="btn btn-sm btn-danger">Ok Xóa</a>
        </div>
      </div>
    </div>
</div>
