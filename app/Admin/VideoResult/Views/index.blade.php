@extends('admin.index')
@section('content')
<div class="container-fluid">
    <!-- Content Header (Page header) -->
  @if($course_id)
    <section class="content-header mb-3">
        <!-- @include('Course::menu') -->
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
                                    <th class="text-center">Câu trả lời</th>
                                    <th class="text-center">Điểm</th>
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
                                    
                                    <!-- cot ngay dang  -->
                                    <td class="text-center">
                                        <?php
                                            $date = date_create($val -> created_at);
                                            echo date_format($date,'d/m/Y').'<br />';
                                            echo date_format($date,'H:i:s');
                                        ?>
                                    </td>
                                    <td class="text-center">
                                       <a href="{{asset('admin/video_result/result?course_id='.$course_id.'&user_id='.$val->id)}}">Kết quả</a>
                                    </td>
                                    <td class="text-center">
                                        <div>Điểm hiểu biết: {{$val->point_knowledge}}</div>
                                        <div>Điểm chọn: {{$val->point_deepview}}</div>
                                    </td>
                                    <td class="text-center">
                                        <a target="_blank" href="{{asset('admin/user/edit/'.$val->id.'?type_id=5&back=admin/student?course_id='.$course_id)}}" class="btn btn-sm btn-primary">Sửa</a>
                                        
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
