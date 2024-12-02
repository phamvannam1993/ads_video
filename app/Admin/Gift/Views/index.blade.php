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
                    <a href="{{asset('admin/gift')}}" class="btn btn-info">xóa lọc</a>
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
 
                                    <th class="text-center">Ngày</th>
                                     <th class="text-center"></th>
                                    <th class="text-center">ID</th>
                                </tr>
                                @if(count($gift_list) != 0)
                                @foreach($gift_list as $key => $val)
                                <tr>
                                    <td><input type="checkbox" value="{{$val->id}}" name="check[]"></td>
                                    <!-- cot anh dai dien -->
                                    <td class="">
                                        @if($val->img)
                                        <img height="30px" src="{{asset('editor/img/gift/'.$val->img)}}" />
                                        @else
                                        <img height="30px" src="{{asset('theme/img_def.png')}}" />
                                        @endif
                                    </td>
                                    <!-- cot tieu de -->
                                    <td class="">
                                        <a href="{{ asset('admin/gift/edit/'.$val->id)}}">
                                            <b class="text-dark">{{$val->name}}</b>
                                        </a>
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
                                        <div class="admin-action">
                                            <!-- trang thai -->
                                            <?php if($val->status != 'on'){ ?>
                                                <a class="btn btn-sm btn-warning" href="<?php echo asset('/admin/gift/status/'.$val->id) ?>">
                                                    <i class="fa fa-exclamation-circle"></i> Trạng thái
                                                </a>
                                            <?php }else{ ?>
                                                <a class="btn btn-sm btn-success" href="<?php echo asset('/admin/gift/status/'.$val->id) ?>">
                                                    <i class="fa fa-check-circle"></i>  Trạng thái
                                                </a>
                                            <?php } ?>
                                            <a href="<?php echo asset('admin/gift/edit/'.$val->id) ?>" data-toggle="modal" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i> Sửa</a>
                                            <!-- xoa -->
                                            <a  href="#" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#del_<?php echo $val -> id ?>" >
                                                <i class="fa fa-trash"></i> Xóa
                                            </a>
                                            <!-- modal xoa  -->
                                            <div class="modal fade" id="del_<?php echo $val -> id ?>" tabindex="-1" aria-labelledby="delLabel_course_<?php echo $val -> id ?>" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="delLabel_course_<?php echo $val -> id ?>">Xóa</h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="text-start">
                                                                Tên: <?php echo  $val -> title ?>
                                                            </div>

                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                                            <a href="<?php echo asset('admin/gift/del/'.$val->id) ?>" class="btn text-white btn-danger">Ok Xóa</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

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
                        {{$gift_list->appends(request()->input()) ->links()}}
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
