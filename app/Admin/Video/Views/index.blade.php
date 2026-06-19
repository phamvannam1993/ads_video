@extends('admin.index')
@section('content')
<div class="container-fluid">
    <!-- Content Header (Page header) -->
    <section class="content-header mb-3">
        <a href="{{asset(url()->current().'/new')}}" class="btn btn-danger btn-sm">Thêm mới</a>
    </section>
    @include('admin/alert')
    <!-- Main content -->
    <section class="content">
        <!-- /.row -->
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
                    <select class="form-select mr-2" name="course_id" onchange='if(this.value != 0) { this.form.submit(); }'>
                        <option value="">Tất cả khóa học</option>
                        @foreach($course_list as $course_list_r)
                            <option value="{{$course_list_r->id}}" @if(isset($course)) @if($course == $course_list_r->id) selected @endif @endif>{{$course_list_r->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <div class="input-group input-group-sm" >
                        <input type="text" name="search" class="form-control pull-right" value="@if(isset($search)) {{$search}} @endif"
                            placeholder="Tìm kiếm">

                        <div class="input-group-btn">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Tìm kiếm</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <a href="{{asset('admin/video')}}" class="btn btn-info">xóa lọc</a>
                </div>
            </div>
        </form>

        </div>
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="box">

                    <div class="box-body table-responsive no-padding">
                        <form action="{{asset('admin/video/action')}}" method="POST">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                            <table class="table table-hover">
                                <tr>
                                    <th scope="col" width="1%"><input type="checkbox" value="" onClick="toggle(this)"></th>
                                    <th>Ảnh</th>
                                    <th>Tên</th>
                                    <th>Khóa học</th>
                                    <th class="text-center">Ngày</th>
                                    <th class="text-center"></th>
                                    <th class="text-center">ID</th>
                                </tr>
                                @if(count($video_list) != 0)
                                @foreach($video_list as $key => $val)
                                <tr>
                                    <td><input type="checkbox" value="{{$val->id}}" name="check[]"></td>
                                    <!-- cot anh dai dien -->
                                    <td class="">
                                        @if($val->img)
                                        <img height="30px" src="{{asset('media/'.$val->user_id.'/img/video/'.$val->img)}}" />
                                        @else
                                        <img height="30px" src="{{asset('theme/img_def.png')}}" />
                                        @endif
                                    </td>
                                    <!-- cot tieu de -->
                                    <td class="">
                                        <a href="{{ asset('admin/video/edit/'.$val->id)}}">
                                            <b class="text-dark">{{$val->title}}</b>
                                        </a>

                                    </td>
                                    {{-- danh muc  --}}
                                    <td>
                                        <?php
                                            if(isset($val -> f_course)){
                                                echo $val->f_course->name;
                                            }
                                        ?>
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

                                    <a class="btn btn-primary" href="{{asset('admin/course/video?course_id='.$val->course_id.'&video_id='.$val->id.'&action_video=edit')}}"> Chỉnh sửa </a>
                                    </td>
                                    <td class="text-center">{{$val-> id}}</td>
                                </tr>
                                @include('Video::modal_del')
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="9" class="text-center">
                                        <h6>Không có bài viết đủ điều kiện lọc</h6>
                                    </td>
                                </tr>
                                @endif
                            </table>

                            <button type="submit" class="btn btn-sm btn-light" name="action" value="del">
                                Xóa lựa chọn
                            </button>
                            <button type="submit" class="btn btn-sm btn-light" name="action" value="status">
                                Thay đổi trạng thái
                            </button>
                        </form>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer clearfix">
                        {{$video_list->appends(request()->input()) ->links()}}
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
