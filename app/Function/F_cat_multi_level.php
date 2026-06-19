<?php
//hien thi o danh sach danh muc da cap
function F_cat_multi_level($data,$parent = 0,$str = ""){
   foreach ($data as $key => $val){
      $id_cat = $val -> id;
      $name = $val -> name;
      if($val -> parent_id == $parent){
?>
      <tr>
         <td >
            <?php echo $str; ?> <?php echo $name ?>
         </td>
         <!-- url -->
         <td><?php echo $val -> url ?></td>
         <td><?php echo $val -> type ?></td>

         <td>
            <div class="admin-action">
                <?php if($val->id !== 20){ ?>
                <!-- trang thai -->
                <?php if($val->status != 'on'){ ?>
                        <a class="btn btn-sm btn-warning" href="<?php echo asset('/admin/cat/status/'.$val->id) ?>">
                            <i class="fa fa-exclamation-circle"></i> Trạng thái
                        </a>
                    <?php }else{ ?>
                        <a class="btn btn-sm btn-success" href="<?php echo asset('/admin/cat/status/'.$val->id) ?>">
                            <i class="fa fa-check-circle"></i>  Trạng thái
                        </a>
                    <?php } ?>
                    <a href="<?php echo asset('admin/cat/edit/'.$val->id) ?>" data-toggle="modal" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i> Sửa</a>

                <!-- xoa -->

                    <a  href="#" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#del_<?php echo $val -> id ?>" >
                        <i class="fa fa-trash"></i> Xóa
                    </a>
                <?php } ?>
                <!-- modal xoa  -->


                <div class="modal fade" id="del_<?php echo $val -> id ?>" tabindex="-1" aria-labelledby="delLabel_cat_<?php echo $val -> id ?>" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                            <h1 class="modal-title fs-5" id="delLabel_cat_<?php echo $val -> id ?>">Xóa tài khoản</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div>
                                    <i class="fa fa-caret-right"></i> Tên: <?php echo  $val -> name ?>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                <a href="<?php echo asset('admin/cat/del/'.$val->id) ?>" class="btn  btn-danger">Ok Xóa</a>
                            </div>
                        </div>
                    </div>
                </div>

               <!-- xem -->
               <a class="btn btn-sm btn-info text-white" target="_blank" href="<?php echo asset($val->url); ?>" target="_blank">
                  <i class="fa fa-eye"></i> Xem
               </a>
            </div>
         </td>
         <td><?php echo $id_cat; ?></td>
      </tr>

<?php
         F_cat_multi_level($data,$id_cat,$str."&nbsp------");//de quuy danh muc
      }//end if parent
   }//end foreach data
}//end funcito
