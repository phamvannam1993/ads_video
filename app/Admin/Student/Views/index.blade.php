@extends('admin.index')
@section('content')
<div class="container-fluid">
    <!-- Content Header (Page header) -->
  @if($course_id)
    <section class="content-header mb-3">
        @include('Course::menu')
    </section>
  @endif
    @include('admin/alert')
    <!-- Main content -->
    <section class="content">
        <!-- /.row -->
        <div>

        <form clas="form-inline" action="{{url()->current()}}" method="get">
            <div class="row">

                <div class="col-md-2">
                    <select class="form-select mr-2" name="course_id" onchange='this.form.submit()'>
                        <option value="">Tất cả khóa học</option>
                        @foreach($course_list as $course_list_r)
                            <option value="{{$course_list_r->id}}" @if(isset($course_id)) @if($course_id == $course_list_r->id) selected @endif @endif>{{$course_list_r->name}}</option>
                        @endforeach
                    </select>
                </div>
                @if($course_id)
                    <div class="col-md-2">
                        <select class="form-select mr-2" name="g_filter" onchange='this.form.submit()'>
                            <option value="">Tất cả nhóm</option>
                            @foreach($student_group_list as $gl)
                                <option value="{{$gl->id}}" @if(isset($g_filter)) @if($g_filter == $gl->id) selected @endif @endif>{{$gl->group_name}}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="col-md-3">
                   
                        <input type="text" name="search" class="form-control pull-right" value="@if(isset($search)) {{$search}} @endif"
                            placeholder="Tìm kiếm">

                       
               
                </div>
                <div class="col-md-1">
                
                    <div><input type="checkbox" name="export" value="on" id="export_excel"> <label for="export_excel">Xuất Excel</label></div>
                </div>
                <div class="col-md-2">
                   
                        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Tìm kiếm</button>
                        <a href="{{asset('admin/student')}}" class="btn  btn-info">xóa lọc</a>
                     
                </div>
                 
            </div>
        </form>

        </div>

        <div class="text-danger">
            <div>Chọn 1 khóa học bất kỳ để chia nhóm học viên</div>
            <div class="alert_success"></div>
        </div>
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="box">

                    <div class="box-body table-responsive no-padding">
                        <form action="{{asset('admin/student/action')}}" method="POST">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                            <table class="table table-hover">
                                <tr>
                                    <th>STT</th>
                                     <th>

                                        <?php
                                            $sort_type_link_name = '';
                                            if($sort_type == 'desc'){
                                                $sort_type_link_name = 'asc';
                                            }else{
                                                $sort_type_link_name = 'desc';
                                            }
                                        ?>

                                       <a href="{{asset('admin/student?course_id='.$course_id.'&sort=name&sort_type='.$sort_type_link_name)}}">
                                        Tên
                                            @if($sort == 'name')
                                                @if($sort_type == 'asc')
                                                <i class="fa-solid fa-down-long"></i>
                                                @endif
                                                @if($sort_type == 'desc')
                                                <i class="fa-solid fa-up-long"></i>
                                                @endif
                                            @endif
                                       </a>
                                    </th>
                                     <th>
                                        <?php
                                                $sort_type_link_email = '';
                                                if($sort_type == 'desc'){
                                                    $sort_type_link_email = 'asc';
                                                }else{
                                                    $sort_type_link_email = 'desc';
                                                }
                                            ?>

                                        <a href="{{asset('admin/student?course_id='.$course_id.'&sort=email&sort_type='.$sort_type_link_email)}}">
                                            Tài khoản
                                            @if($sort == 'email')
                                                @if($sort_type == 'asc')
                                                <i class="fa-solid fa-down-long"></i>
                                                @endif
                                                @if($sort_type == 'desc')
                                                <i class="fa-solid fa-up-long"></i>
                                                @endif
                                            @endif
                                       </a>
                                     </th>
                                     <th>

                                        <?php
                                                $sort_type_linkemail_2 = '';
                                                if($sort_type == 'desc'){
                                                    $sort_type_linkemail_2 = 'asc';
                                                }else{
                                                    $sort_type_linkemail_2 = 'desc';
                                                }
                                            ?>

                                        <a href="{{asset('admin/student?course_id='.$course_id.'&sort=email_2&sort_type='.$sort_type_linkemail_2)}}">
                                            Email
                                            @if($sort == 'email_2')
                                                @if($sort_type == 'asc')
                                                <i class="fa-solid fa-down-long"></i>
                                                @endif
                                                @if($sort_type == 'desc')
                                                <i class="fa-solid fa-up-long"></i>
                                                @endif
                                            @endif
                                        </a>
                                     </th>
                                     <th>
                                        <?php
                                            $sort_type_link_code = '';
                                            if($sort_type == 'desc'){
                                                $sort_type_link_code = 'asc';
                                            }else{
                                                $sort_type_link_code = 'desc';
                                            }
                                        ?>

                                        <a href="{{asset('admin/student?course_id='.$course_id.'&sort=code&sort_type='.$sort_type_link_code)}}">
                                            Mã học viên
                                            @if($sort == 'code')
                                                @if($sort_type == 'asc')
                                                <i class="fa-solid fa-down-long"></i>
                                                @endif
                                                @if($sort_type == 'desc')
                                                <i class="fa-solid fa-up-long"></i>
                                                @endif
                                            @endif
                                        </a>
                                     </th>
                                    <th>
                                        Nhóm
                                        <!-- <?php
                                            $sort_type_link_group = '';
                                            if($sort_type == 'desc'){
                                                $sort_type_link_group = 'asc';
                                            }else{
                                                $sort_type_link_group = 'desc';
                                            }
                                        ?>

                                        <a href="{{asset('admin/student?course_id='.$course_id.'&sort=group&sort_type='.$sort_type_link_group)}}">
                                        Nhóm
                                        @if($sort == 'group')
                                            @if($sort_type == 'asc')
                                            <i class="fa-solid fa-down-long"></i>
                                            @endif
                                            @if($sort_type == 'desc')
                                            <i class="fa-solid fa-up-long"></i>
                                            @endif
                                        @endif
                                        </a> -->
                                    </th>
                                    <th>
                                        <?php
                                            $sort_type_link_tinh_name = '';
                                            if($sort_type == 'desc'){
                                                $sort_type_link_tinh_name = 'asc';
                                            }else{
                                                $sort_type_link_tinh_name = 'desc';
                                            }
                                        ?>

                                        <a href="{{asset('admin/student?course_id='.$course_id.'&sort=tinh_name&sort_type='.$sort_type_link_tinh_name)}}">
                                        Tỉnh thành
                                        @if($sort == 'tinh_name')
                                            @if($sort_type == 'asc')
                                            <i class="fa-solid fa-down-long"></i>
                                            @endif
                                            @if($sort_type == 'desc')
                                            <i class="fa-solid fa-up-long"></i>
                                            @endif
                                        @endif
                                        </a>
                                    </th>
                                    <!-- mien         -->
                                    <th>
                                        <?php
                                            $sort_type_link_mien = '';
                                            if($sort_type == 'desc'){
                                                $sort_type_link_mien = 'asc';
                                            }else{
                                                $sort_type_link_mien = 'desc';
                                            }
                                        ?>

                                        <a href="{{asset('admin/student?course_id='.$course_id.'&sort=mien&sort_type='.$sort_type_link_mien)}}">
                                            Miền
                                            @if($sort == 'mien')
                                                @if($sort_type == 'asc')
                                                <i class="fa-solid fa-down-long"></i>
                                                @endif
                                                @if($sort_type == 'desc')
                                                <i class="fa-solid fa-up-long"></i>
                                                @endif
                                            @endif
                                            </a>
                                    </th>

                                    <th>
                                        <?php
                                            $sort_type_link_study_type = '';
                                            if($sort_type == 'desc'){
                                                $sort_type_link_study_type = 'asc';
                                            }else{
                                                $sort_type_link_study_type = 'desc';
                                            }
                                        ?>

                                        <a href="{{asset('admin/student?course_id='.$course_id.'&sort=study_type&sort_type='.$sort_type_link_study_type)}}">
                                            Cách học
                                            @if($sort == 'study_type')
                                                @if($sort_type == 'asc')
                                                <i class="fa-solid fa-down-long"></i>
                                                @endif
                                                @if($sort_type == 'desc')
                                                <i class="fa-solid fa-up-long"></i>
                                                @endif
                                            @endif
                                            </a>
                                    </th>
                                    <th class="text-center">
                                        <?php
                                            $sort_type_link_created_at = '';
                                            if($sort_type == 'desc'){
                                                $sort_type_link_created_at = 'asc';
                                            }else{
                                                $sort_type_link_created_at = 'desc';
                                            }
                                        ?>

                                        <a href="{{asset('admin/student?course_id='.$course_id.'&sort=created_at&sort_type='.$sort_type_link_created_at)}}">
                                            Ngày tham gia
                                            @if($sort == 'created_at')
                                                @if($sort_type == 'asc')
                                                <i class="fa-solid fa-down-long"></i>
                                                @endif
                                                @if($sort_type == 'desc')
                                                <i class="fa-solid fa-up-long"></i>
                                                @endif
                                            @endif
                                            </a>
                                    </th>
                                    <th class="text-center">Sửa</th>

                                </tr>
                                @if(count($student_list) != 0)
                                @foreach($student_list as $key => $val)
                                <tr>
                                    <td>{{$key+1}}</td>

                                    <!-- cot tieu de -->
                                    <td class="">
                                         <b class="text-dark">{{$val->name}}</b>
                                    </td>
                                    <td class="">
                                       {{$val->email}}
                                   </td>
                                    <td class="">
                                       {{$val->email_2}}
                                   </td>
                                    <td class="">
                                       {{$val->code}}
                                   </td>
                                    <td class="">
                                        <?php
                                            $group_id_f = '';
                                            $user_student_group_DB = App\Model\M_user_student_group::where('user_id',$val->id)->where('course_id', $course_id)->first();
                                            if($user_student_group_DB){
                                                $group_id_f = $user_student_group_DB->student_group_id;
                                            }
                                        ?>

                                        @if($course_id)
                                            <select class="add_group" data-user_id="{{$val->id}}" >
                                                <option value="" >Tất cả nhóm</option>
                                                @foreach($student_group_list as $gl_val)
                                                    <option value="{{$gl_val->id}}" @if($gl_val -> id == $group_id_f) selected @endif>{{$gl_val->group_name}}</option>
                                                @endforeach
                                            </select>
                                        @endif
                                    </td>
                                    <td>
                                        {{$val->tinh_name}}
                                    </td>
                                    <td>
                                        {{$val->mien}}
                                    </td>
                                    <td>
                                        @if($val->study_type == 'cam_ket')
                                            Cam kết
                                        @endif
                                        @if($val->study_type == 'tu_do')
                                            Tự do
                                        @endif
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
                                        <a target="_blank" href="{{asset('admin/user/edit/'.$val->id.'?type_id=5&back=admin/student?course_id='.$course_id)}}" class="btn btn-sm btn-primary">Sửa</a>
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
                                                   <a href="{{asset('admin/student/del?id='.$val->id.'&course_id='.$course_id)}}" class="btn text-white btn-danger">Ok Xóa</a>
                                               </div>
                                           </div>
                                       </div>
                                   </div>

                                    </td>
                                 </tr>

                                @endforeach
                                @else
                                <tr>
                                    <td colspan="11" class="text-center">
                                        <h6>Trống</h6>
                                    </td>
                                </tr>
                                @endif
                            </table>
 
                        </form>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer clearfix">
                        {{$student_list->appends(request()->input()) ->links()}}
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
    <script>
        $(document).ready(function() {
            $('.add_group').change(function() {
                var course_id = '{{$course_id}}';
                var user_id = $(this).attr('data-user_id');
                var group_id = $(this).val();
                $.ajax({
                    url: "{{asset('admin/student/add_group')}}",
                    type: "GET",
                    data: {course_id: course_id, user_id: user_id, group_id:  group_id},
                    success: function(response) {

                        $('.alert_success').html(response);
                    }
                });
            });
        });
    </script>
</div>
@endsection
