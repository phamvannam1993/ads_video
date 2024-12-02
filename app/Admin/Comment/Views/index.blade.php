@extends('admin.index')
@section('content')
<div class="container-fluid">
@include('admin/alert')
    <!-- Main content -->

        <div class="row mt-3">
            <div class="col-md-12">
                <div class="box">

                    <div class="box-body table-responsive no-padding">
                        <form action="{{asset('admin/comment/action')}}" method="POST">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                            <table class="table table-hover">
                                <tr>
                                    <th scope="col" width="1%"><input type="checkbox" value="" onClick="toggle(this)"></th>
                                    <th>Ảnh</th>
                                    <th>Tài khoản</th>
                                    <th>Nội dung</th>
                                    <th class="text-center">Ngày</th>
                                    <th class="text-center"></th>
                                    <th class="text-center">ID</th>
                                </tr>
                                @if($comment_list->count() > 0)
                                    @foreach($comment_list as $key => $val)
                                        <tr>
                                            <td><input type="checkbox" value="{{$val->id}}" name="check[]"></td>
                                            <!-- cot anh dai dien -->
                                            <td class="">

                                                @if(isset($val->F_user))
                                                    @if($val->F_user->img)
                                                        <img width="30px" src="{{asset('media/'.$val->user_id.'/img/avatar/'.$val->F_user->img)}}" />
                                                    @else
                                                        <img width="30px" src="{{asset('images/logo.png')}}" />
                                                    @endif
                                                @else
                                                    <img width="30px" src="{{asset('images/logo.png')}}" />
                                                @endif
                                            </td>
                                            <td>
                                                @if(isset($val->F_user))
                                                    {{$val->F_user->name}}
                                                @endif

                                            </td>
                                            <!-- cot tieu de -->
                                            <td class="">
                                                {{$val->content}}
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
                                                <?php if($val->status != 'on'){ ?>
                                                <a href="<?php echo url()->current().'/status/'.$val->id; ?>" class="btn btn-danger">
                                                    <i class="fa fa-exclamation-circle "></i> Khóa
                                                </a>
                                                <?php }else{ ?>
                                                <a href="<?php echo url()->current().'/status/'.$val->id; ?>" class="btn btn-success">
                                                    <i class="fa fa-check-circle "></i> Hoạt động
                                                </a>
                                                <?php } ?>
                                                <!-- xoa -->
                                                <a href="" class="btn btn-danger" data-toggle="modal" data-target="#call_del_{{$val -> id}}">
                                                    <i class="fa fa-trash"></i> Xóa
                                                </a>
                                                <div class="modal fade" id="call_del_{{$val -> id}}" tabindex="-1" role="dialog"
                                                    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title"><i class="fa fa-trash text-danger"></i> Bạn có chắc chắn muốn xóa?</h5>
                                                                <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body text-left">
                                                                <!-- id thuoc tinh -->
                                                                <b>Thông tin xóa: </b> {{$val -> name}}
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-primary" data-dismiss="modal">Đóng</button>
                                                                <a href="<?php echo url()->current().'/del/'.$val->id; ?>" role="button" class="btn btn-danger">Ok Xóa</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- sua  --}}
                                                <a href="" class="btn btn-primary"  data-bs-toggle="modal" data-bs-target="#call_del_{{$val -> id}}Modal" id="edit_comment_{{$val->id}}">
                                                    <i class="fa fa-edit"></i> Sửa
                                                </a>
                                                <script>
                                                    $('#edit_comment_{{$val->id}}').click(function(){
                                                        $('#c_name').val('{{$val->name}}');
                                                        $('#c_tel').val('{{$val->tel}}');
                                                        $('#c_email').val('{{$val->email}}');
                                                        $('#c_content').val('{{$val->content}}');
                                                        $('#c_review').val('{{$val->review}}');
                                                        var img = '{{$val->img}}';
                                                        if(img != ''){
                                                            $('#img-previewedit_comment').attr('src','{{asset("source/comment/".$val->img)}}');
                                                            $('#img-currentedit_comment').css('display','unset');
                                                            $('#button-del-edit_comment').css('display','unset');
                                                        }
                                                        $('#c_form').attr('action','{{asset("admin/comment/edit/".$val->id)}}');
                                                    });
                                                </script>
                                                {{-- xem  --}}

                                                <a target="_blank" class="btn btn-info"  href="{{asset('video/'.$val->video_id.'.html')}}"><i class="fa fa-eye"></i> Xem</a>
                                            </td>
                                            <td class="text-center">{{$val-> id}}</td>
                                        </tr>
                                        @if($comment_list->count() > 0)
                                            @include('Comment::edit_modal')
                                        @endif
                                    @endforeach
                                @else
                                <tr>
                                    <td colspan="9" class="text-center">
                                        <h6>Bình luận trống</h6>
                                    </td>
                                </tr>
                                @endif
                            </table>
                            <!-- nut submit -->
                            <button type="submit" class="btn btn-sm btn-light" name="action" value="del">
                                Xóa lựa chọn
                            </button>
                            <button type="submit" class="btn btn-sm btn-light" name="action" value="status">
                                Thay đổi trạng thái
                            </button>
                        </form>
                    </div>

                    <!-- /.box-body -->
                    @if($comment_list->count() > 0)
                         <div class="box-footer clearfix">
                            {{$comment_list->appends(request()->input()) ->links()}}
                        </div>
                    @endif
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

    <!-- /.content -->
</div>
@endsection
