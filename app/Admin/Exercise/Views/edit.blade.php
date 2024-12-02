@extends('admin.index')
@section('content')
    <div class="container-fluid">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <a href="{{asset('admin/course?course_id='.$course_id.'&type='.$type)}}" class="btn btn-primary btn-sm">Quay lại</a>
         </section>
        @include('admin/alert')
        <section class="content my-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="box-body">
                        <form action="{{asset('admin/exercise/edit/'.$exercise->id)}}" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="name_course">Tên câu hỏi</label>
                                        <input type="text" class="form-control" name="name"  value="{{$exercise->name}}">
                                    </div>
                                    @if($type_DB->theo_lo_trinh === 'on')
                                        <div class="form-group mb-3">
                                            <label class="fw-bold">Lộ trình học</label>
                                            <select name="lesson_id" class="form-control">
                                                @foreach($lesson_list as $val)
                                                    <option value="{{$val->id}}" @if($val->id == $exercise->lesson_id) selected @endif>{{$val->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif
                                    <div class="form-group row mb-3">
                                        <div class="col-7">
                                            <label for="name_course">Thời hạn</label>
                                            <input type="text" class="form-control date_edit_ex" name="deadline" required value="<?php  if($exercise -> deadline){$date = date_create($exercise -> deadline); echo date_format($date,'d-m-Y');} ?>">
                                            <script>
                                                $('.date_edit_ex').datepicker({autoclose: true,  format: 'dd-mm-yyyy'})
                                            </script>
                                        </div>
                                        <div class="col-5">
                                            <label for="name_course">Giờ</label>
                                            <input type="text" class="form-control time_edit_ex" name="deadline_time" required value="<?php  if($exercise -> deadline){$date = date_create($exercise -> deadline); echo date_format($date,'h:mm');} ?>" >
                                            <script>
                                                $(document).ready(function(){
                                                    $('.time_edit_ex').timepicker({ timeFormat: 'h:mm p' });
                                                });
                                            </script>
                                        </div>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label >Thể loại</label>
                                        <select name="type" class="form-select">
                                            @foreach($exercise_type_list as $val)
                                                <option value="{{$val->url}}" @if($exercise->type == $val->url) selected @endif>{{$val->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-course mb-3">
                                        <label for="name_course">Khóa học</label>
                                        <select name="course_id" class="form-select">
                                            @foreach($course_list as $course)
                                                <option value="{{$course->id}}" @if($exercise->course_id == $course->id){{'selected'}}@endif>{{$course->name}}</option>
                                            @endforeach
                                        </select>
                                     </div>

                                    <div class="form-group mb-3">
                                        <label for="name_course_seo">Mô tả ngắn</label>
                                        <textarea class="form-control" name="des">{{$exercise->des}}</textarea>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="img">Ảnh</label>
                                        {{F_input_image($exercise -> img,'img','edit_post',asset('/media/'.$exercise->user_id.'/img/exercise/'))}}
                                    </div>
                                </div>

                            </div>

                            <div class="mt-3">
                                 <button type="submit" class="btn btn-primary">Gửi</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </section>
  </div>
@endsection
