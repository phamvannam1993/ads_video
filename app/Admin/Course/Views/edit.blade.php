@extends('admin.index')
@section('content')
    <div class="container-fluid">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <a href="{{asset('admin/course')}}" class="btn btn-primary btn-sm">Quay lại</a>
         </section>
        @include('admin/alert')
        <section class="content my-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="box-body">
                        <form action="{{asset('admin/course/edit/'.$course->id)}}" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="name_course">Tên khóa học</label>
                                        <input type="text" class="form-control" id="name" placeholder="Bạn điền tên khóa học" name="name"  value="{{$course->name}}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="name_course">Link zoom</label>
                                        <input type="text" class="form-control" name="link_zoom" value="{{$course->link_zoom}}">
                                    </div>
                                    <!-- <div class="form-group mb-3">
                                        <label for="name_course">Lịch học</label>
                                        <div>Ví dụ: 08:00-13:30, 14:00-16:00, 20:12-22:30</div>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text" >Thứ 2</span>
                                            <input type="text" class="form-control" name="t2" value="@if(isset($schedule->t2)){{$schedule->t2}}@endif">
                                        </div>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text" >Thứ 3</span>
                                            <input type="text" class="form-control" name="t3" value="@if(isset($schedule->t3)){{$schedule->t3}}@endif">
                                        </div>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text" >Thứ 4</span>
                                            <input type="text" class="form-control" name="t4" value="@if(isset($schedule->t4)){{$schedule->t4}}@endif">
                                        </div>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text" >Thứ 5</span>
                                            <input type="text" class="form-control" name="t5" value="@if(isset($schedule->t5)){{$schedule->t5}}@endif">
                                        </div>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text" >Thứ 6</span>
                                            <input type="text" class="form-control" name="t6" value="@if(isset($schedule->t6)){{$schedule->t6}}@endif">
                                        </div>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text" >Thứ 7</span>
                                            <input type="text" class="form-control" name="t7" value="@if(isset($schedule->t7)){{$schedule->t7}}@endif">
                                        </div>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text" >Chủ nhật</span>
                                            <input type="text" class="form-control" name="cn" value="@if(isset($schedule->cn)){{$schedule->cn}}@endif">
                                        </div>
                                    </div> -->
                                </div>
                                <div class="col-md-6">
                                    <div class="form-course mb-3">
                                        <label for="name_course">Danh mục</label>
                                        <select name="cat_id" class="form-select">
                                            @foreach($cat_list as $cat)
                                                <option value="{{$cat->id}}" @if($course->cat_id == $cat->id){{'selected'}}@endif>{{$cat->name}}</option>
                                            @endforeach
                                        </select>
                                     </div>

                                    <div class="form-group mb-3">
                                        <label for="name_course_seo">Mô tả ngắn</label>
                                        <textarea class="form-control" name="des">{{$course->des}}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Phương thức học</label>
                                        <select name="learning_method" class="form-select">
                                            <option value="offline" @if($course->learning_method == 'offline'){{'selected'}}@endif>Offline</option>
                                            <option value="zoom" @if($course->learning_method == 'zoom'){{'selected'}}@endif>Zoom</option>
                                            <option value="video" @if($course->learning_method == 'video'){{'video'}}@endif>Video</option>
                                            <option value="meet" @if($course->learning_method == 'meet'){{'selected'}}@endif>Meet</option>
                                            <option value="zalo" @if($course->learning_method == 'zalo'){{'selected'}}@endif>Zalo</option>
                                            <option value="other"  @if($course->learning_method == 'other'){{'selected'}}@endif>Khác</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Địa điểm</label>
                                        <input type="text" class="form-control" name="learning_local" value="{{$course->learning_local}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="">Ngày khai giảng</label>
                                        <input type="text" class="form-control" name="date" value="{{$course->date}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="">Quà tặng</label>
                                        <input type="text" class="form-control" name="gift" value="{{$course->gift}}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Giá</label>
                                        <input type="text" class="form-control" name="price" value="{{$course->price}}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Giá cũ</label>
                                        <input type="text" class="form-control" name="price_old" value="{{$course->price_old}}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="img">Ảnh</label>
                                        {{F_input_image($course -> img,'img','edit_post',asset('/media/'.$course->user_id.'/img/course/'))}}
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
