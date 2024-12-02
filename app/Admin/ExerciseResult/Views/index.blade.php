@extends('admin.index')
@section('content')
<div class="container-fluid">
    <!-- Content Header (Page header) -->
    <section class="content-header mb-3">
        <a href="{{asset('admin/student?course_id='.$course_id)}}" class="btn btn-primary btn-sm">Quay lại</a>
    </section>
    @include('admin/alert')
    <!-- Main content -->
    <section class="content">
        <div>

        <form clas="form-inline" action="{{url()->current()}}" method="get">
            <div class="row">
                <div class="col-md-2">
                    <select class="form-select mr-2" name="course_id" onchange='if(this.value != 0) { this.form.submit(); }'>
                        <option value="">Tất cả khóa học</option>
                        @foreach($course_list as $course_list_r)
                            <option value="{{$course_list_r->id}}" @if(isset($course_id)) @if($course_id == $course_list_r->id) selected @endif @endif>{{$course_list_r->name}}</option>
                        @endforeach
                    </select>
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
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Ảnh</th>
                                        <th>Học viên</th>
                                        @foreach($exercise_list as $key => $b)
                                            <th class="text-center">{{$b->name}} <br /> @if($b->deadline){{$b->deadline}}@else{{'Cập nhật'}}@endif</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                @foreach($user_course_list as $key_w => $val)
                                    @if(isset($val -> f_user))
                                        <tr>
                                            <td class="">{{$key_w+1}}</td>

                                            <td>
                                                @if($val->F_user->img)
                                                    <img height="30px" src="{{asset('media/'.$val->user_id.'/img/avatar/'.$val->F_user->img)}}" />
                                                @else
                                                    <img height="30px" src="{{asset('media/no-avatar.png')}}" />
                                                @endif
                                            </td>
                                            <td class="" >
                                                <?php echo $val -> f_user ->name ?>
                                            </td>
                                            @foreach($exercise_list as $key_c => $exercise)
                                                <td class="text-center" >
                                                    <?php
                                                        $result = App\Model\M_exercise_result::where('user_id',$val->user_id)->where('course_id',$course->id)->where('exercise_id',$exercise->id)->first();
                                                    ?>

                                                        @if($result)
                                                            <div data-tg_bai_tap="{{$exercise->deadline}}" data-tg_lam_bai="{{$result->created_at}}">
                                                                <?php
                                                                    // thoi gian lam bai
                                                                    $tg_lam_bai = strtotime($result->created_at);
                                                                    //thoi han cua bai tap
                                                                    $tg_bai_tap =  strtotime($exercise->deadline);
                                                                ?>
                                                                {{-- check qua han  --}}
                                                                    @if($tg_lam_bai <= $tg_bai_tap)
                                                                        <img height="30px" src="{{asset('theme/true.svg')}}" />
                                                                    @else
                                                                        <img height="30px" src="{{asset('theme/check-yellow.svg')}}" />
                                                                    @endif
                                                            </div>
                                                        @else
                                                            <img height="30px" src="{{asset('theme/false.svg')}}" />
                                                        @endif


                                                </td>
                                            @endforeach
                                        </tr>
                            @endif
                                @endforeach
                            </table>



                    </div>

                </div>

                <!-- /.box -->
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>
@endsection
