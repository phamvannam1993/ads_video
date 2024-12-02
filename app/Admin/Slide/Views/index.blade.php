@extends('admin.index')
@section('content')
<div class="container-fluid">
    <!-- Content Header (Page header) -->
    <section class="content-header">
         <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#slide_new">Thêm mới</button>

        @include('Slide::slide_type/inc_slide_type_new')
    </section>
    @include('admin/alert')
    <!-- Main content -->
    <section class="content">
      <!-- /.row -->
      <hr>
      <div class="row">
        <div class="col-md-12">
          <div class="box">

            <div class="box-body table-responsive no-padding">
               <table class="table table-hover">
                  <tr>
                     <th>Tên</th>
                     <th class="text-center">Thể loại</th>
                     <th class="text-center">Css id</th>
                     <th class="text-center">Css class</th>
                     <th class="text-center">Mô tả</th>
                     <th class="text-center">id</th>
                     <th class="text-center"></th>
                  </tr>
                  @if(count($slide) != 0)
                     @foreach($slide as $key => $val)
                        <tr>

                           <!-- cot tieu de -->
                           <td class="">
                              <div class="admin-list-post">
                                 <a href="{{ asset('admin/slide/'.$val->id.'/img')}}">
                                    <b  class="text-dark">{{$val->name}}</b>
                                 </a>
                              </div>
                           </td>
                          <!-- the loai  -->
                           <td   class="text-center">
                              {{$val -> type}}
                           </td>
                           <!-- mo ta  -->
                           <td  class="text-center">
                              {{$val -> des}}
                           </td>
                           <td  class="text-center">
                              {{$val -> css_id}}
                           </td>
                           <td  class="text-center">
                              {{$val -> css_class}}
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
                              <a  href="" data-bs-toggle="modal" data-bs-target="#call_del_{{$val -> id}}">
                                 <i class="fa fa-trash text-danger"></i>
                              </a>

                              <!-- sua  -->
                              <a  href="" data-bs-toggle="modal" data-bs-target="#call_edit_{{$val -> id}}">
                                 <i class="fa fa-edit text-primary"></i>
                              </a>

                           </td>
                        </tr>
                        @include('Slide::slide_type/inc_slide_type_delete')
                        @include('Slide::slide_type/inc_slide_type_edit')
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
          <!-- /.box -->
        </div>
      </div>
    </section>
    <!-- /.content -->
  </div>
@endsection
