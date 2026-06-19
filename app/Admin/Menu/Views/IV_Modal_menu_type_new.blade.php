
<div class="modal fade" id="new_type_menu" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
   <form action="<?php echo asset('admin/menu/type/new') ?>" method="post">
      <input type="hidden" name="_token" value="<?php echo csrf_token() ?>">
      <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <div class="modal-header">
         <h5 class="modal-title" id="exampleModalCenterTitle">Thêm vị trí menu</h5>
         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <!-- ten vi tri menu -->
            <div class="form-group">
               <label> Tên vị trí menu</label>
               <input type="text" class="form-control" name="name">
            </div>
            <div class="form-group">
                <label>Thể loại</label>
                <input type="text" class="form-control" name="type">
            </div>

         </div>
         <div class="modal-footer">
         <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
         <button type="submit" class="btn btn-primary">Gửi</button>
         </div>
      </div>

   </div>
   </form>
</div>
