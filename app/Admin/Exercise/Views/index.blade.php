@extends('admin.index')
@section('content')
<div class="container-fluid">
    <!-- Content Header (Page header) -->
    <section class="content-header mb-3">
    <small><a href="{{asset('admin/course')}}" class="btn btn-primary btn-sm">Quay lại</a></small>
    <small><a href="{{asset('admin/exercise/new?course_id='.$course_id.'&type='.$type)}}" class="btn btn-danger btn-sm">Thêm mới</a></small>


    </section>
    @include('admin/alert')
    <!-- Main content -->
    <div>
    <form clas="form-inline" action="{{url()->current()}}" method="get">
            <div class="row">

                <div class="col-md-2">
                    <select class="form-select mr-2" name="lesson_id" onchange='this.form.submit();'>
                        <option value="">Tất cả lộ trình học</option>
                        @foreach($lesson_list as $val)
                            <option value="{{$val->id}}" @if($val->id == $lesson_id) selected @endif>{{$val->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select mr-2" name="course_id" onchange='this.form.submit()'>
                        <option value="">Tất cả khóa học</option>
                        @foreach($course_list as $course_list_r)
                            <option value="{{$course_list_r->id}}" @if(isset($course_id)) @if($course->id == $course_list_r->id) selected @endif @endif>{{$course_list_r->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="form-group mb-3">
                        <select name="type" class="form-select" onchange='this.form.submit()'>
                            <option value="">Tất cả thể loại</option>
                            @foreach($exercise_type_list as $etl)
                                <option value="{{$etl->url}}" @if(isset($_GET['type'])) @if($_GET['type'] ==  $etl->url) selected @endif @endif>{{$etl->name}}</option>
                            @endforeach
                        </select>
                     </div>
                </div>
                <div class="col-md-4">
                    <div class="input-group input-group-sm" >
                        <input type="text" name="search" class="form-control pull-right" value="@if(isset($search)) {{$search}} @endif"
                            placeholder="Tìm kiếm">

                        <div class="input-group-btn">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Tìm kiếm</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <a href="{{asset('admin/course')}}" class="btn btn-info">Xóa lọc</a>
                </div>
            </div>
        </form>
    </div>
    <section class="content my-3">
      <!-- /.row -->
      <div class="row">
        <div class="col-md-12">
            <div class="box">
                    <table class="table table-striped table-hover">
                        <tr>
                            <th>STT</th>
                            <th>Ảnh</th>
                            <th>Tên</th>
                            <th>Lộ trình</th>
                            <th>Khóa học</th>
                            <th>Thể loại</th>
                            <th>Câu hỏi</th>
                            <th>Kết quả</th>
                            <th>Thời hạn</th>
                            <th></th>
                            <th>id</th>
                        </tr>
                        @foreach($exercise_list as $key => $val)
                        <tr>
                            <td class="">
                                {{$key+1}}
                            </td>
                            <td class="">
                                @if($val->img)
                                     <img width="30px" src="{{asset('/media/'.$val->user_id.'/img/exercise/'.$val->img)}}" />
                                @else
                                    <img width="30px" src="{{asset('theme/img_def.png')}}" />
                                @endif
                            </td>
                            <td >
                                <?php echo $val ->name ?>
                            </td>

                            <td >
                                 <?php if(isset( $val ->F_lo_trinh)){ echo $val ->F_lo_trinh ->name;} ?></a>
                            </td>
                            <td >
                                 <?php if(isset( $val ->f_course)){ echo $val ->f_course ->name;} ?></a>
                            </td>
                            <td>
                                <?php
                                    echo $exercise_type_list->where('url', $val->type)->first()->name;
                                ?>

                            </td>
                            <td >
                                <a href="{{asset('admin/exercise/page?course_id='.$val->course_id.'&exercise_id='.$val->id.'&type='.$type)}}">Danh sách câu hỏi</a>
                            </td>
                            <td >
                                @if($type == 'attendance')
                                    <a href="{{asset('admin/attendance?course_id='.$val->course_id)}}"> Xem kết quả</a>
                                @else 
                                    <a href="{{asset('admin/exercise/result/'.$val->id.'?course_id='.$val->course_id.'&type='.$type)}}"> Xem kết quả</a>
                                @endif
                                
                            </td>

                            <td>
                                <?php echo $val ->deadline ?>
                            </td>
                            <td>
                               <div class="admin-action">
                                  <!-- trang thai -->
                                  <?php if($val->status != 'on'){ ?>
                                       <a class="btn btn-sm btn-warning" href="<?php echo asset('/admin/exercise/status/'.$val->id) ?>">
                                           <i class="fa fa-exclamation-circle"></i> Trạng thái
                                       </a>
                                   <?php }else{ ?>
                                       <a class="btn btn-sm btn-success" href="<?php echo asset('/admin/exercise/status/'.$val->id) ?>">
                                           <i class="fa fa-check-circle"></i>  Trạng thái
                                       </a>
                                   <?php } ?>
                                   <a href="<?php echo asset('admin/exercise/edit/'.$val->id.'?course_id='.$course_id.'&type='.$type) ?>" data-toggle="modal" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i> Sửa</a>
                                  <!-- xoa -->
                                   <a  href="#" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#del_<?php echo $val -> id ?>" >
                                       <i class="fa fa-trash"></i> Xóa
                                   </a>
                                  <!-- modal xoa  -->
                                   <div class="modal fade" id="del_<?php echo $val -> id ?>" tabindex="-1" aria-labelledby="delLabel_course_<?php echo $val -> id ?>" aria-hidden="true">
                                       <div class="modal-dialog">
                                           <div class="modal-content">
                                               <div class="modal-header">
                                               <h1 class="modal-title fs-5" id="delLabel_course_<?php echo $val -> id ?>">Xóa khóa học</h1>
                                               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                               </div>
                                               <div class="modal-body">
                                                   <div class="text-start">
                                                        Tên: <?php echo  $val -> name ?>
                                                   </div>

                                               </div>
                                               <div class="modal-footer">
                                                   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                                   <a href="<?php echo asset('admin/exercise/del/'.$val->id) ?>" class="btn text-white btn-danger">Ok Xóa</a>
                                               </div>
                                           </div>
                                       </div>
                                   </div>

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
