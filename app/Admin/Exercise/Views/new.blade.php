@extends('admin.index')
@section('content')
    <div class="container-fluid">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <a href="{{asset('admin/exercise?course_id='.$course_id.'&type='.$type)}}" class="btn btn-primary btn-sm">Quay lại</a>
         </section>
        @include('admin/alert')
        <section class="content my-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="box-body">
                        <form action="{{asset('admin/exercise/new?type='.$type)}}" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">

                            <div class="row">
                                <div class="col-md-6">
                                    <!-- ten danh muc -->
                                    <div class="form-group mb-3">
                                        <label >Tên câu hỏi</label>
                                        <input type="text" class="form-control" id="name" placeholder="Bạn điền tên bài tập" name="name" value="{{old('name')}}">
                                    </div>
                                        @if($type_DB->theo_lo_trinh === 'on')
                                            <div class="form-group mb-3">
                                                <label class="fw-bold">Lộ trình học</label>
                                                <select name="lesson_id" class="form-control">
                                                    @foreach($lesson_list as $val)
                                                        <option value="{{$val->id}}">{{$val->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endif
                                    <div class="form-group row mb-3">
                                        <div class="col-7">
                                            <label for="name_course">Thời hạn</label>
                                            <input type="text" class="form-control date_edit_ex" name="deadline" required>
                                            <script>
                                                $('.date_edit_ex').datepicker({autoclose: true,  format: 'dd-mm-yyyy'})
                                            </script>
                                        </div>
                                        <div class="col-5">
                                            <label for="name_course">Giờ</label>
                                            <input type="text" class="form-control time_edit_ex" name="deadline_time" value="" required>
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
                                                <option value="{{$val->url}}" @if($type == $val->url) selected @endif>{{$val->name}}</option>
                                            @endforeach
                                        </select>
                                     </div>

                                </div>
                                <div class="col-md-6">


                                    <div class="form-group mb-3">
                                        <label >Khóa học</label>
                                        <select name="course_id" class="form-select">
                                            @foreach($course_list as $course_r)
                                                <option value="{{$course_r->id}}" @if($course_r->id == $course_id) selected @endif>{{$course_r->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Mô tả ngắn</label>
                                        <textarea class="form-control" name="des">{{old('des')}}</textarea>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="img">Ảnh</label>
                                        {{F_input_image('','img','new_news','')}}
                                    </div>
                                </div>
                            </div>

                            <div class="mt-3">
                                 <button type="submit" class="btn btn-primary">Thêm mới</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </section>
  </div>
@endsection
