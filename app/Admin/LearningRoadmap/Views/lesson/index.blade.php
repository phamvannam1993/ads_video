@extends('admin.index')
@section('content')
    <div class="container-fluid">
    <!-- Content Header (Page header) -->
    <section class="content-header">

        <a href="{{asset('admin/course')}}" class="btn btn-primary btn-sm">Quay lại</a>
        <small><a href="{{asset('admin/learningRoadmap/lesson/new?learning_roadmap_id='.$learning_roadmap_id.'&course_id='.$course_id)}}" class="btn btn-primary btn-sm">Thêm mới bài học</a></small>

    </section>
    @include('admin/alert')
    <section class="my-3">
        <form clas="form-inline" action="{{url()->current()}}" method="get">
            <input type="hidden" name="course_id" value="{{$course_id}}">
            <div class="row">
                <div class="col-md-2">
                    <select class="form-select mr-2" name="learning_roadmap_id" onchange='this.form.submit()'>
                        <option value="">Tất cả khóa học</option>
                        @foreach($learning_roadmap_list as $val)
                            <option value="{{$val->id}}" @if(isset($learning_roadmap_id)) @if($learning_roadmap_id == $val->id) selected @endif @endif>{{$val->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <a href="{{asset('admin/learningRoadmap/lesson?course_id='.$course_id)}}" class="btn  btn-info">xóa lọc</a>
                </div>
            </div>
        </form>
    </section>
    <!-- Main content -->
    <section class="content my-3">
      <!-- /.row -->
      <div class="row">
        <div class="col-md-12">
            <div class="box">
                    <table class="table table-striped table-hover">
                        <tr>
                            <th>STT</th>
                            <th>Tên</th>
                            <th>Tuần</th>
                            <th>Mô tả</th>
                            <th>Ngày giờ</th>
                            <th>Tài liệu</th>
                            <th></th>
                            <th>id</th>
                        </tr>
                        @foreach($lesson_list as $key_w => $val)
                        <tr>
                            <td class="">{{$key_w+1}}</td>
                            <td class="" >
                              <?php echo $val ->name ?>
                            </td>

                             <td>
                                <?php
                                    if(isset($val -> F_week)){
                                        echo $val -> F_week -> name;
                                    }
                                ?>
                            </td>
                            <td><?php echo $val -> des ?></td>
                            <td><?php echo $val -> date.' - '.$val->time ?></td>
                            <td>
                                <div><a target="_blank" href="{{asset('admin/slideCourse?course_id='.$course_id.'&lesson_id='.$val->id)}}">Slide bài học </a></div>
                                <div><a target="_blank" href="{{asset('admin/course/video?course_id='.$course_id.'&lesson_id='.$val->id)}}">Video Live</a></div>
                                <div><a target="_blank" href="{{asset('admin/exercise?type=exercise&'.$course_id.'&lesson_id='.$val->id)}}">Bài tập</a></div>
                                <div><a target="_blank" href="{{asset('admin/exercise?type=attendance&'.$course_id.'&lesson_id='.$val->id)}}">Điểm danh</a></div>
                                <div><a target="_blank" href="{{asset('admin/exercise?type=challenge&'.$course_id.'&lesson_id='.$val->id)}}">Thử thách</a></div>
                            </td>
                            <td>
                               <div class="admin-action">
                                  <!-- trang thai -->
                                    <!-- @if($val->status != 'on')
                                       <a class="btn btn-sm btn-warning" href="<?php echo asset('/admin/learningRoadmap/lesson/status/'.$val->id) ?>">
                                           <i class="fa fa-exclamation-circle"></i> Off
                                       </a>
                                   @else
                                       <a class="btn btn-sm btn-success" href="<?php echo asset('/admin/learningRoadmap/lesson/status/'.$val->id) ?>">
                                           <i class="fa fa-check-circle"></i>  Đang học
                                       </a>
                                    @endif -->
                                   <a href="<?php echo asset('admin/learningRoadmap/lesson/edit/'.$val->id.'?learning_roadmap_id='.$val->learning_roadmap_id.'&course_id='.$course_id) ?>" data-toggle="modal" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i> Sửa</a>

                                  <!-- xoa -->
                                   <a  href="#" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#del_<?php echo $val -> id ?>" >
                                       <i class="fa fa-trash"></i> Xóa
                                   </a>
                                  <!-- modal xoa  -->
                                   <div class="modal fade" id="del_<?php echo $val -> id ?>" tabindex="-1" aria-labelledby="delLabel_learningRoadmap_<?php echo $val -> id ?>" aria-hidden="true">
                                       <div class="modal-dialog">
                                           <div class="modal-content">
                                               <div class="modal-header">
                                               <h1 class="modal-title fs-5" id="delLabel_learningRoadmap_<?php echo $val -> id ?>">Xóa tài khoản</h1>
                                               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                               </div>
                                               <div class="modal-body">
                                                   <div>
                                                       <i class="fa fa-caret-right"></i> Tên: <?php echo  $val -> name ?>
                                                   </div>
                                               </div>
                                               <div class="modal-footer">
                                                   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                                   <a href="<?php echo asset('admin/learningRoadmap/lesson/del/'.$val->id) ?>" class="btn text-white btn-danger">Ok Xóa</a>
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
