@extends('admin.index')
@section('content')
    <div class="container-fluid">
    <!-- Content Header (Page header) -->
    <section class="content-header">
         <a href="{{asset('admin/slide')}}" class="btn btn-primary btn-sm">Quay lại</a>
         <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#slide_new">Thêm ảnh mới</button>
         <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#slide_new_fast">Thêm nhanh nhiều ảnh</button>
         @include('Slide::inc_slide_new')
         @include('Slide::V_slide_img_multi_new')
   
    </section>
    @include('admin/alert')
    <!-- Main content -->
    <section class="content">
      <!-- /.row -->
      <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header">
               <h3 class="box-title">Danh sách slide </h3>
            </div>
            <div class="box-body table-responsive no-padding">
               <table class="table table-hover">
                  <tr>
                     <th>Ảnh</th>
                     <th>Mobile</th>
                     <th>Tên</th>
                     <th class="text-center">Link</th>
                     <th class="text-center">id</th>
                     <th class="text-center"></th>
                  </tr>
                  @if(count($slide_img) != 0)
                     @foreach($slide_img as $key => $val)
                        <tr>
                           <!-- cot anh dai dien -->
                           <td class=""> 
                              @if($val->img)
                                 <img width="100px" src="{{asset('/theme/slide/'.$val->img)}}" />
                              @else
                                  <img width="100px" src="{{asset('upload/theme/noimg.jpg')}}" />
                              @endif
                           </td>
                           <td class=""> 
                              @if($val->img_m)
                                 <img width="100px" src="{{asset('/theme/slide/'.$val->img_m)}}" />
                              @else
                                  <img width="100px" src="{{asset('upload/theme/noimg.jpg')}}" />
                              @endif
                           </td>
                       
                           <!-- cot tieu de -->
                           <td class="">
                              <div class="admin-list-post">
                                 <div class="si_title">
                                    <b  class="text-dark">{{$val->title}}</b>
                                 </div>
                                 <div class="si_title">{{$val->des}}
                                 </div>
                              </div>
                           </td>
                        
                           <!-- link  -->
                           <td  class="text-center">
                              @if($val -> link != '')
                                 <a href="{{$val -> link}}" target="_blank"> Xem</a>
                              @endif
                           </td>
                           <!-- id  -->
                           <td  class="text-center">
                              {{$val -> id}}
                           </td>
                           <td  class="text-center">
                               <!-- cot  trang thai  -->
                               <?php if($val->status == 'off'){ ?>
                                 <a href="<?php echo url()->current().'/status/'.$val->id; ?>">
                                    <i class="fa fa-exclamation-circle text-danger"></i>
                                 </a>
                              <?php }elseif($val->status == 'on'){ ?>
                                 <a href="<?php echo url()->current().'/status/'.$val->id; ?>">
                                    <i class="fa fa-check-circle text-success"></i>
                                 </a>
                              <?php } ?>
                              <!-- xoa -->
                              <a  href="#" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#call_del_{{$val -> id}}">
                                 <i class="fa fa-trash"></i> Xóa
                              </a>
                              <div class="modal fade" id="call_del_{{$val -> id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                 <div class="modal-dialog modal-dialog-centered" role="document">   
                                    <div class="modal-content">
                                       <div class="modal-header">
                                          <h5 class="modal-title"><i class="fa fa-trash text-danger"></i> Bạn có chắc chắn muốn xóa?</h5>
                                         
                                       </div>
                                       <div class="modal-body text-right">
                                          <!-- id thuoc tinh -->
                                          <b>Thông tin xóa: </b> {{$val -> title}}
                                       </div>
                                       <div class="modal-footer">
                                          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Đóng</button>
                                          <a href="<?php echo url()->current().'/del/'.$val->id; ?>" role="button" class="btn btn-danger">Ok Xóa</a>
                                       </div>
                                    </div>
                                 </div>    
                              </div>
                              <!-- sua  -->
                              <a  href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#call_edit_{{$val -> id}}">
                                 <i class="fa fa-edit"></i> Sửa
                              </a>
                        
                           </td>
                        </tr>
                        @include('Slide::V_slide_img_edit')
                     @endforeach   
                  @else
                     <tr>
                        <td colspan="9" class="text-center">
                           <h6>Không có bài viết đủ điều kiện lọc</h6>
                        </td>
                     </tr>
                  @endif
               </table>
            </div>
            <!-- /.box-body -->
            <div class="box-footer clearfix">
               {{$slide_img->appends(request()->input()) ->links()}}
            </div>
          </div>
          <!-- /.box -->
        </div>
      </div>
    </section>
    <!-- /.content -->
  </div>
@endsection