@extends('admin.index')
@section('content')
    <div class="container-fluid">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <a href="{{asset('admin/learningRoadmap?course_id='.$course_id)}}" class="btn btn-primary btn-sm">Quay lại</a>
         </section>
        @include('admin/alert')
        <section class="content my-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="box-body">
                        <form action="{{asset('admin/learningRoadmap/edit/'.$learning_roadmap->id)}}" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                            <input type="hidden" name="course_id" value="{{$course_id}}">
                            <input type="hidden" name="user_id" value="{{$learning_roadmap->user_id}}">
                            <div class="row">
                                <div class="col-md-6">
                                    <!-- ten danh muc -->
                                    <div class="form-group mb-3">
                                        <label>Tên tuần</label>
                                        <input type="text" class="form-control"  name="name"  value="{{$learning_roadmap->name}}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label >Khóa học</label>
                                        <select name="course_id" class="form-select">
                                            @foreach($course_list as $course_r)
                                                <option value="{{$course_r->id}}" @if($course_r->id == $learning_roadmap->course_id) selected @endif>{{$course_r->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="name_group_seo">Mô tả ngắn</label>
                                        <textarea class="form-control" name="des">{{$learning_roadmap->des}}</textarea>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label >Thứ tự</label>
                                        <input type="text" class="form-control" name="orderby" value="{{$learning_roadmap->orderby}}">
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
