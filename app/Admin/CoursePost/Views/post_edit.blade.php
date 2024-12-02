@extends('admin.index')
@section('content')
<div class="container-fluid">
    <!-- Content Header (Page header) -->
 
    @include('admin/alert')
    <!-- Main content -->
    <section class="content">

        <form action="{{$post->id}}" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="{{csrf_token()}}">
            <div class="row">
                <!-- left column -->
                <div class="col-md-9">
                    <!-- general form elements -->
                    <div class="box box-primary">

                        <!-- /.box-header -->
                        <!-- form start -->
                        <div class="box-body">
                            <!-- tiêu đề -->
                            <div class="form-group mb-3">
                                <div>
                                    <label>Tiêu đề</label>
                                    <input type="text" class="form-control"  value="{{$post->title}}" id="title_post" placeholder="Bạn điền tiêu đề" name="title">
                                </div>

                            </div>

                            
                            <!-- Url-->
                            <div class="form-group mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">{{asset('')}}</div>
                                    </div>
                                    <input type="text" class="form-control" id="url_post" name="url" value="{{$post->url}}">

                                </div>
                                <div>

                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label for="">Mô tả</label>
                                <textarea name="des" class="form-control">{{$post->des}}</textarea>
                            </div>
                            <div>
                                <hr>
                            </div>

                            <div class="form-group mb-3">
                                @include('Post::content_edit')
                            </div>
 
                        </div>
                    </div>
                    <!-- seo bai viet -->

                </div>

                <!-- cot phai -->
                <div class="col-md-3">
                    <!-- duyet -->
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><label><b>Ngày: </b></label>
                                <?php $ldate = new DateTime(); echo $ldate->format('d-m-Y H:i'); ?>
                            </h3>
                        </div>

                        <div class="box-body">
                            <!-- trang thai -->
                            <div class="">
                                <!-- trang thai -->
                                <div class="form-group">
                                    <b>Trạng thái: </b> <br />
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" type="radio" name="status" id="on" value="on" @if($post -> status =='on') {{'checked'}} @endif class="custom-control-input">
                                        <label class="custom-control-label" for="on">Công khai</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" type="radio" name="status" id="off" value="off" @if($post -> status !='on') {{'checked'}} @endif class="custom-control-input">
                                        <label class="custom-control-label" for="off">Khóa</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                   
                    <!-- Ảnh đại diện -->
                    <div class="box box-danger">
                        <div class="box-header with-border">
                            <h3 class="box-title">Ảnh đại diện</h3>
                        </div>
                        <div class="box-body">
                            {{F_input_image($post -> img,'img','edit_post',asset('/images/course_post/'))}}
                        </div>
                    </div>
                    <hr>
                    <div class="box box-danger mt-3">
                        <div class="box-header with-border">
                            <h3 class="box-title">Khóa học</h3>
                        </div>
                        <div class="box-body">
                            <select class="form-control mr-2" name="course_id">
                                <option value="">Tất cả khóa học</option>
                                @foreach($course_list as $cl)
                                    <option value="{{$cl->id}}"  @if($cl->id == $post->course_id) selected @endif>{{$cl->name}}</option>
                                @endforeach
                                    
                            </select>
                        </div>
                    </div>
                    <hr>
                    <div class="box box-danger mt-3">
                        <div class="box-header with-border">
                            <h3 class="box-title">Loại</h3>
                        </div>
                        <div class="box-body">
                            <select class="form-control mr-2" name="type">
                                     @foreach($course_post_type_list as $ptl)
                                        <option value="{{$ptl->type}}"  @if($ptl->type == $post->type) selected @endif>{{$ptl->name}}</option>
                                    @endforeach
                            </select>
                        </div>
                    </div>
                    <hr>

                </div>
            </div>
            <div class="button_action">
                <button type="submit" name="save_list" class="btn btn-primary" value="on">
                    Lưu
                </button>
                <button type="submit" name="save_new" class="btn btn-primary" value="on">
                    Lưu và thêm mới
                </button>
                <button type="submit" name="save_edit" class="btn btn-primary" value="on">
                    Lưu và xem lại
                </button>
             
                <a href="{{asset('admin/course-post/new')}}" target="_blank" class="btn btn-danger">
                   Thêm mới
                </a>
                <a href="{{asset('admin/course-post?course_id='.$course_id)}}" class="btn btn-danger">Quay lại</a>

            </div>
        </form>

    </section>
    <!-- /.content -->
</div>

@endsection
