@extends('admin.index')
@section('content')
    <div class="container-fluid">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <a href="{{asset('admin/course')}}" class="btn btn-primary btn-sm">Quay lại</a>
        <a href="{{asset('admin/learningRoadmap/new?course_id='.$course->id)}}" class="btn btn-primary btn-sm">Thêm mới tuần</a>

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
                            <th>STT</th>
                            <th>Tuần</th>
                            <th>Bài học</th>
                            <th>Khóa học</th>
                            <th>Mô tả</th>
                            <th></th>
                            <th>id</th>
                        </tr>
                        @foreach($learning_roadmap_list as $key_w => $val)
                            <tr>
                                <td class="">{{$key_w+1}}</td>
                                <td class="" >
                                <?php echo $val ->name ?>
                                </td>
                                <td>
                                    <a href="{{asset('admin/learningRoadmap/lesson?learning_roadmap_id='.$val->id.'&course_id='.$course->id)}}">Danh sách bài học</a>
                                </td>
                                <td>
                                    <?php
                                        if(isset($val -> f_course)){
                                            echo $val -> f_course -> name;
                                        }
                                    ?>
                                </td>
                                <td><?php echo $val -> des ?></td>

                                <td>
                                <div class="admin-action">
                                    <!-- trang thai -->
                                    <?php if($val->status != 'on'){ ?>
                                        <a class="btn btn-sm btn-warning" href="<?php echo asset('/admin/learningRoadmap/status/'.$val->id) ?>">
                                            <i class="fa fa-exclamation-circle"></i> Off
                                        </a>
                                    <?php }else{ ?>
                                        <a class="btn btn-sm btn-success" href="<?php echo asset('/admin/learningRoadmap/status/'.$val->id) ?>">
                                            <i class="fa fa-check-circle"></i>  Đang học
                                        </a>
                                    <?php } ?>
                                    <a href="<?php echo asset('admin/learningRoadmap/edit/'.$val->id.'?course_id='.$course->id) ?>" data-toggle="modal" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i> Sửa</a>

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
                                                    <a href="<?php echo asset('admin/learningRoadmap/del/'.$val->id) ?>" class="btn text-white btn-danger">Ok Xóa</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                </td>
                                <td>{{$val->id}}</td>
                            </tr>
                            <?php
                                        $lesson_list = M_learning_roadmap_lesson::orderby('id','desc')->where('course_id', $course_id)->where('learning_roadmap_id',$val->learning_roadmap_id);
                            ?>
                            @foreach($lesson_list as $lesson)

                            @endforeach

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
