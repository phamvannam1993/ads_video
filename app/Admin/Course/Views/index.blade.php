@extends('admin.index')
@section('content')
<div class="container-fluid">
    <!-- Content Header (Page header) -->
    <section class="content-header mb-3">

        <small><a href="{{asset('admin/course/new')}}" class="btn btn-danger btn-sm">Thêm mới</a></small>

    </section>
    @include('admin/alert')
    <!-- Main content -->
    <div>
    <form clas="form-inline" action="{{url()->current()}}" method="get">
            <div class="row">
                <div class="col-md-2">
                    <select class="form-select mr-2" name="display" onchange='if(this.value != 0) { this.form.submit(); }'>
                        <option value="50">Hiển thị</option>
                        <option value="50" @if(isset($display)) @if($display == '50') selected @endif @endif>50</option>
                        <option value="75" @if(isset($display)) @if($display == '75') selected @endif @endif>75</option>
                        <option value="100" @if(isset($display)) @if($display == '100') selected @endif @endif>100</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <select class="form-select mr-2" name="cat_id" onchange='this.form.submit()'>
                        <option value="">Tất cả danh mục</option>
                        @foreach($cat_list as $cat_list_r)
                            <option value="{{$cat_list_r->id}}" @if(isset($cat_id)) @if($cat_id == $cat_list_r->id) selected @endif @endif>{{$cat_list_r->name}}</option>
                        @endforeach
                    </select>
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
                            <th>Ảnh</th>
                            <th>Tên</th>

                            <th>Media</th>
                            <th>Học viên</th>
                            <!-- <th>Câu hỏi / Form</th>
                            <th>Lộ trình</th> -->
                            <th></th>
                            <th>id</th>
                        </tr>
                        @foreach($course_list as $val)
                        <tr>
                            <td class="">
                                @if($val->img)
                                <img width="30px" src="{{asset('/media/'.$val->user_id.'/img/course/'.$val->img)}}" />
                                @else
                                <img width="30px" src="{{asset('theme/img_def.png')}}" />
                                @endif
                            </td>
                            <td >
                                <a href="{{asset('admin/course/video?course_id='.$val->id)}}">
                                    <?php echo $val ->name ?>
                                </a>
                                <div>
                                    Danh mục:   <?php if(isset( $val ->f_cat)){ echo $val ->f_cat ->name;} ?></a>
                                </div>
                            </td>

                            {{-- media  --}}
                            <td >
                                <div>
                                    <a href="{{asset('admin/course/video?course_id='.$val->id)}}"> Danh sách video</a>
                                </div>
                                <!-- <div>
                                    <a href="{{asset('admin/videoLive?course_id='.$val->id)}}"> Danh sách Video Live</a>
                                </div>
                                <div>
                                    <a href="{{asset('admin/slideCourse?course_id='.$val->id)}}"> Danh sách Slide</a>
                                </div> -->
                            </td>
                            {{-- hoc vien  --}}
                          <td >
                                <div>
                                    <a href="{{asset('admin/student?course_id='.$val->id)}}"> Danh sách Học viên</a>
                                </div>
                                <!-- <div>
                                    <a target="_blank" href="{{asset('khoa-hoc/'.$val->id.'/discipline?type_list=attendance')}}"> Điểm danh</a>
                                </div>
                                <div>
                                    <a target="_blank" href="{{asset('admin/exercise?course_id='.$val->id.'&type=support')}}"> Hỗ trợ</a>
                                </div> -->

                            </td>
                            {{-- bai tap  --}}
                             <!--  <td>
                                @foreach($exercise_type_list as $etl)
                                    <div>
                                        <a href="{{asset('admin/exercise?course_id='.$val->id.'&type='.$etl->url)}}">{{$etl->name}}</a>
                                    </div>
                                @endforeach
                            </td>
                            {{-- lo trinh  --}}
                            <td>
                                <div><a href="{{asset('admin/learningRoadmap/lesson?course_id='.$val->id)}}">Lộ trình</a></div>
                                
                                <div><a href="{{asset('admin/course-post?course_id='.$val->id)}}">Bài viết</a></div>
                            </td> -->
                            <td>
                               <div class="admin-action">
                                  <!-- trang thai -->
                                  <?php if($val->status != 'on'){ ?>
                                       <a class="btn btn-sm btn-warning" href="<?php echo asset('/admin/course/status/'.$val->id) ?>">
                                           <i class="fa fa-exclamation-circle"></i> Trạng thái
                                       </a>
                                   <?php }else{ ?>
                                       <a class="btn btn-sm btn-success" href="<?php echo asset('/admin/course/status/'.$val->id) ?>">
                                           <i class="fa fa-check-circle"></i>  Trạng thái
                                       </a>
                                   <?php } ?>
                                   <a href="<?php echo asset('admin/course/edit/'.$val->id) ?>" data-toggle="modal" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i> Sửa</a>
                                  <!-- sao chep -->
                                   <a  href="<?php echo asset('admin/course/copy/'.$val->id) ?>" class="btn btn-sm btn-info"  >
                                       <i class="fa fa-copy"></i> Sao chép
                                   </a>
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
                                                   <a href="<?php echo asset('admin/course/del/'.$val->id) ?>" class="btn text-white btn-danger">Ok Xóa</a>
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
