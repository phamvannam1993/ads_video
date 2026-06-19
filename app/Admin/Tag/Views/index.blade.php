@extends('admin.index')
@section('content')
    <div class="container-fluid">
    <!-- Content Header (Page header) -->
    <section class="content-header">

        <small><a href="{{asset('admin/tag/new')}}" class="btn btn-primary btn-sm">Thêm mới</a></small>

    </section>
    @include('admin/alert')
    <!-- Main content -->
    <section class="content my-3">
      <!-- /.row -->
      <div class="row">
        <div class="col-md-12">
            <div class="box">


                    <table class="table table-striped table-hover">
                        <tr>
                            <th>Tên</th>
                            <th>URL</th>
                            <th>Loại</th>
                            <th></th>
                            <th>id</th>
                        </tr>
                        @foreach($tag_list as $val)
                        <tr>
                            <td class="" >
                              <?php echo $val ->name ?>
                            </td>
                            <!-- url -->
                            <td><?php echo $val -> url ?></td>
                            <td><?php echo $val -> type ?></td>

                            <td>
                               <div class="admin-action">
                                  <!-- trang thai -->
                                  <?php if($val->status != 'on'){ ?>
                                       <a class="btn btn-sm btn-warning" href="<?php echo asset('/admin/tag/status/'.$val->id) ?>">
                                           <i class="fa fa-exclamation-circle"></i> Trạng thái
                                       </a>
                                   <?php }else{ ?>
                                       <a class="btn btn-sm btn-success" href="<?php echo asset('/admin/tag/status/'.$val->id) ?>">
                                           <i class="fa fa-check-circle"></i>  Trạng thái
                                       </a>
                                   <?php } ?>
                                   <a href="<?php echo asset('admin/tag/edit/'.$val->id) ?>" data-toggle="modal" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i> Sửa</a>

                                  <!-- xoa -->
                                   <a  href="#" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#del_<?php echo $val -> id ?>" >
                                       <i class="fa fa-trash"></i> Xóa
                                   </a>
                                  <!-- modal xoa  -->


                                   <div class="modal fade" id="del_<?php echo $val -> id ?>" tabindex="-1" aria-labelledby="delLabel_tag_<?php echo $val -> id ?>" aria-hidden="true">
                                       <div class="modal-dialog">
                                           <div class="modal-content">
                                               <div class="modal-header">
                                               <h1 class="modal-title fs-5" id="delLabel_tag_<?php echo $val -> id ?>">Xóa tài khoản</h1>
                                               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                               </div>
                                               <div class="modal-body">
                                                   <div>
                                                       <i class="fa fa-caret-right"></i> Tên: <?php echo  $val -> name ?>
                                                   </div>

                                               </div>
                                               <div class="modal-footer">
                                                   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                                   <a href="<?php echo asset('admin/tag/del/'.$val->id) ?>" class="btn  btn-danger">Ok Xóa</a>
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
                            <td>{{$val->id}}</td>
                         </tr>

                        @endforeach
                    </table>

            </div>
          <!-- /.box -->
        </div>
      </div>
    </section>
    <!-- /.content -->
  </div>
@endsection
