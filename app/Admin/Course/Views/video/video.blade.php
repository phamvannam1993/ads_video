@extends('admin.index')
@section('content')
    <div class="container-fluid">


    <!-- Main content -->
    <div>
    <form clas="form-inline" action="{{url()->current()}}" method="get">
            <div class="row">

                <div class="col-md-2">
                    <select class="form-select mr-2" name="course_id" onchange='this.form.submit()'>
                        @foreach($course_list as $course_list_r)
                            <option value="{{$course_list_r->id}}" @if(isset($course_id)) @if($course_id == $course_list_r->id) selected @endif @endif>{{$course_list_r->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select mr-2" name="lesson_id" onchange='this.form.submit();'>
                        <option value="">Tất cả lộ trình học</option>
                        @foreach($lesson_list as $val)
                            <option value="{{$val->id}}" @if($val->id == $lesson_id) selected @endif>{{$val->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </form>
    </div>
    <section class="content my-8">
      <!-- /.row -->
      <div class="row mt-5">
        <div class="col-md-3">
            <h4>Danh sách video </h4>
            <ul class="list-group">

                @foreach($video_list as $video_list_r)
                    <li class="list-group-item d-flex justify-content-between align-items-center @if($video_list_r->id == $video_id) active @endif">
                        <a class="@if($video_list_r->id == $video_id) text-white @endif" href="{{asset('admin/course/video?course_id='.$course_id.'&video_id='.$video_list_r->id)}}">{{$video_list_r->title}} - @if(isset($video_list_r->F_lo_trinh->name)) {{$video_list_r->F_lo_trinh->name}} @endif</a>
                        <span class="badge bg-info rounded-pill">
                            <a href="{{asset('admin/course/video?course_id='.$course_id.'&video_id='.$video_list_r->id.'&action_video=edit')}}" class="text-white">Sửa</a>
                        </span>

                    </li>
                @endforeach
            </ul>
            <div class="text-center mt-3">
                <a href="{{asset('admin/course/video?course_id='.$course_id)}}" class="btn btn-danger">Thêm video</a>
            </div>
        </div>
        <div class="col-md-9">
            @include('admin/alert')
            <div>
                @if($video_id)
                     @if(isset($_GET['action_video']))
                        @if($_GET['action_video'] == 'edit')
                            @include('Course::video/edit_video')
                        @endif
                    @else
                        @include('Course::question/question')
                    @endif
                @else
                    @include('Course::video/new_video')
                @endif
            </div>

        </div>
      </div>
    </section>
    <!-- /.content -->
  </div>
@endsection
