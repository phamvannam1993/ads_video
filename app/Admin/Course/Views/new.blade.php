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
                        <form action="{{asset('admin/course/new')}}" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">

                            <div class="row">
                                <div class="col-md-6">
                                    <!-- ten danh muc -->
                                    <div class="form-group mb-3">
                                        <label>Tên Khóa học</label>
                                        <input type="text" class="form-control" id="name" placeholder="Bạn điền tên Khóa học" name="name" value="{{old('name')}}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Link zoom</label>
                                        <input type="text" class="form-control" name="link_zoom" value="{{old('link_zoom')}}">
                                    </div>
                                    
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label>Danh mục</label>
                                        <select name="cat_id" class="form-select">
                                            @foreach($cat_list as $cat)
                                                <option value="{{$cat->id}}">{{$cat->name}}</option>
                                            @endforeach
                                        </select>
                                     </div>
                                    <div class="form-group mb-3">
                                        <label for="name_course_seo">Mô tả ngắn</label>
                                        <textarea class="form-control" name="des">{{old('des')}}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Phương thức học</label>
                                        <select name="learning_method" class="form-select">
                                            <option value="offline">Offline</option>
                                            <option value="zoom">Zoom</option>
                                            <option value="video">Video</option>
                                            <option value="meet">Meet</option>
                                            <option value="zalo">Zalo</option>
                                            <option value="other">Khác</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Địa điểm</label>
                                        <input type="text" class="form-control" name="learning_local" value="{{old('learning_local')}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="">Ngày khai giảng</label>
                                        <input type="text" class="form-control" name="date" value="{{old('date')}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="">Quà tặng</label>
                                        <input type="text" class="form-control" name="gift" value="{{old('gift')}}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Giá</label>
                                        <input type="text" class="form-control" name="price" value="{{old('price')}}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Giá cũ</label>
                                        <input type="text" class="form-control" name="price_old" value="{{old('price_old')}}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="img">Ảnh</label>
                                        {{F_input_image('','img','new_news','')}}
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
