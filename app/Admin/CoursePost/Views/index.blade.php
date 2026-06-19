@extends('admin.index')
@section('content')
<div class="container-fluid">
    <!-- Content Header (Page header) -->
    <section class="content-header mb-3">
        <a href="{{asset('admin/courser')}}" class="btn btn-primary btn-sm">Quay lại</a>
        <a href="{{asset(url()->current().'/new?course_id='.$course_id)}}" class="btn btn-danger btn-sm">Thêm mới</a>
    </section>
    @include('admin/alert')
    <!-- Main content -->
    <section class="content">
        <!-- /.row -->
        <div>

        <form clas="form-inline" action="{{url()->current()}}" method="get">
            <div class="row">
                 
                <div class="col-md-2"> 
                    <select class="form-control mr-2" name="course_id" onchange='this.form.submit()'>
                        <option value="">Tất cả khóa học</option>
                        @foreach($course_list as $cl)
                            <option value="{{$cl->id}}"  @if($cl->id == $course_id) selected @endif>{{$cl->name}}</option>
                        @endforeach
                              
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-control mr-2" name="type" onchange='this.form.submit()'>
                            <option value="">Tất cả loại</option>
                            @foreach($course_post_type_list as $ptl)
                                <option value="{{$ptl->type}}"  @if($ptl->type == $type) selected @endif>{{$ptl->name}}</option>
                            @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="input-group input-group-sm" style="width: 200px;">
                        <input type="text" name="search" class="form-control pull-right" value="@if(isset($search)) {{$search}} @endif"
                            placeholder="Tìm kiếm">

                        <div class="input-group-btn">
                            <button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <a href="{{asset('admin/course-post')}}" class="btn btn-sm btn-light">xóa lọc</a>
                </div>
            </div>
        </form>

        </div>
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="box">

                    <div class="box-body table-responsive no-padding">
                        <form action="{{asset('admin/course-post/action')}}" method="POST">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                            <table class="table table-hover">
                                <tr>
                                    <th scope="col" width="1%"><input type="checkbox" value="" onClick="toggle(this)"></th>
                                    <th>Ảnh</th>
                                    <th>Tên</th>
                                    <th>Khóa học</th>
                                    <th>Loại</th>
                                     <th class="text-center">Ngày</th>
                                    <th class="text-center"></th>
                                    <th class="text-center">ID</th>
                                </tr>
                                @if(count($post_list) != 0)
                                @foreach($post_list as $key => $val)
                                <tr>
                                    <td><input type="checkbox" value="{{$val->id}}" name="check[]"></td>
                                    <!-- cot anh dai dien -->
                                    <td class="">
                                        @if($val->img)
                                            <img width="30px" src="{{asset('/images/course_post/'.$val->img)}}" />
                                       
                                        @endif
                                    </td>
                                    <!-- cot tieu de -->
                                    <td class="">
                                        <a href="{{ asset('admin/course-post/edit/'.$val->id)}}">
                                            <b class="text-dark">{{$val->title}}</b>
                                        </a>
                                        <br>
 
                                    </td>
                                  
                                    <td>
                                        @if(isset($val->F_course->name))
                                            @if(isset($val->F_course->name))
                                                {{$val->F_course->name}}
                                            @endif
                                        @endif
                                    </td>
                                    <td>
                                        {{$val->type}}
                                    </td>
                                  
                                    <!-- cot ngay dang  -->
                                    <td class="text-center">
                                        <?php
                                            $date = date_create($val -> created_at);
                                            echo date_format($date,'d/m/Y').'<br />';
                                            echo date_format($date,'H:i:s');
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <!-- cot  trang thai  -->
                                        @if($val->status != 'on')
                                            <a class="btn btn-sm btn-warning" href="{{asset('/admin/course-post/status/'.$val->id)}}">
                                                <i class="fa fa-exclamation-circle"></i> Trạng thái
                                            </a>
                                        @else
                                            <a class="btn btn-sm btn-success" href="{{asset('/admin/post/status/'.$val->id)}}">
                                                <i class="fa fa-check-circle"></i>  Trạng thái
                                            </a>
                                        @endif
                                        <!-- xoa -->
                                        <a  href="{{asset('admin/course-post/edit/'.$val->id.'?course_id='.$course_id)}}" class="btn btn-sm btn-primary">
                                            <i class="fa fa-edit"></i> Sửa
                                        </a>
                                        <a  href="#" data-bs-toggle="modal" data-bs-target="#del_user_{{$val -> id}}"  class="btn btn-sm btn-danger">
                                            <i class="fa fa-trash"></i> Xóa
                                        </a>

                                        {{-- xem  --}}
                                        @if(isset($val->f_cat))
                                            <a class="btn btn-sm btn-info text-white" href="{{asset($val->url.'.html')}}">
                                                <i class="fa fa-eye"></i> xem
                                            </a>
                                        @endif

                                    </td>
                                    <td class="text-center">{{$val-> id}}</td>
                                </tr>
                                @include('CoursePost::modal_del')
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="9" class="text-center">
                                        <h6>Không có bài viết đủ điều kiện lọc</h6>
                                    </td>
                                </tr>
                                @endif
                            </table>

                           
                        </form>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer clearfix">
                        {{$post_list->appends(request()->input()) ->links()}}
                    </div>
                    <script language="JavaScript">
                        function toggle(source) {
                            checkboxes = document.getElementsByName('check[]');
                            for (var i = 0, n = checkboxes.length; i < n; i++) {
                                checkboxes[i].checked = source.checked;
                            }
                        }

                    </script>
                </div>

                <!-- /.box -->
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>
@endsection
