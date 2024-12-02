@extends('admin.index')
@section('content')
<div class="container-fluid">
    <!-- Content Header (Page header) -->
    <section class="content-header mb-3">
    <small><a href="{{asset('admin/exercise?course_id='.$course_id.'&type='.$type)}}" class="btn btn-primary btn-sm">Quay lại</a></small>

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
                    <a href="{{asset('admin/student')}}" class="btn  btn-info">xóa lọc</a>
                </div>
            </div>
        </form>

        </div>
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="box">

                    <div class="box-body table-responsive no-padding">
                        <form action="{{asset('admin/student/action')}}" method="POST">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                            <table class="table table-hover">
                                <tr>
                                    <th scope="col" width="1%"><input type="checkbox" value="" onClick="toggle(this)"></th>
                                    <th>Ảnh</th>
                                    <th>Tên</th>
                                    @foreach($question_id_list as $key_q => $question_id_r)
                                        <th class="text-center">Câu {{$key_q+1}}</th>
                                    @endforeach
                                    <th>Câu trả lời</th>
                                </tr>
                                @if(count($student_list) != 0)
                                @foreach($student_list as $key => $val)
                                    @if(isset($val->F_user))
                                        <tr>
                                            <td><input type="checkbox" value="{{$val->id}}" name="check[]"></td>
                                            <!-- cot anh dai dien -->
                                            <td class="">
                                                @if($val->F_user->img)
                                                    <img height="30px" src="{{asset('media/'.$val->user_id.'/img/avatar/'.$val->F_user->img)}}" />
                                                @else
                                                    <img height="30px" src="{{asset('theme/no-avatar.png')}}" />
                                                @endif
                                            </td>
                                            <!-- cot tieu de -->
                                            <td class="">
                                                <b class="text-dark">{{$val->F_user->name}}</b>

                                            </td>
                                            @foreach($question_id_list as  $question_id_qr)
                                                <td class="text-center">
                                                    <?php
                                                        $result = App\Model\M_exercise_result::where('question_id', $question_id_qr)->where('user_id', $val->user_id)->select('right_answer')->first();

                                                    ?>
                                                    @if($result)
                                                        {{-- @if($result -> right_answer == 'true')
                                                            <img height="30px" src="{{asset('theme/true.svg')}}" />
                                                        @else
                                                            <img height="30px" src="{{asset('theme/false.svg')}}" />
                                                        @endif --}}
                                                        <img height="30px" src="{{asset('theme/true.svg')}}" />
                                                    @else
                                                        Chưa làm
                                                    @endif
                                                </td>
                                            @endforeach
                                            <td>
                                                <a href="{{asset('admin/exercise/result/'.$exercise->id.'/view?user_id='.$val->user_id)}}">
                                                    Xem câu trả lời
                                                </a>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="9" class="text-center">
                                        <h6>Trống</h6>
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
</div>
@endsection
