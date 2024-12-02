@extends('admin.index')
@section('content')
<div class="container-fluid">
    <!-- Content Header (Page header) -->

    @include('admin/alert')
    <!-- Main content -->
    <section class="content">

        <form action="new" method="POST" enctype="multipart/form-data">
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
                                    <label>Tiêu đề bài viết</label>
                                    <input type="text" class="form-control " id="title_post" placeholder="Bạn điền tiêu đề" name="title" onkeyup="ChangeToSlug();" value="{{old('title')}}" maxlength="255">
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <div>
                                    <label>Tiêu đề ngắn</label>
                                    <input type="text" class="form-control" name="title_short" value="{{old('title_short')}}" maxlength="255">
                                </div>
                            </div>

                            <!-- Url-->
                            <div class="form-group mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">{{asset('')}}</div>
                                    </div>
                                    <input type="text" class="form-control" id="url_post" name="url"
                                        value="{{old('url')}}" maxlength="500">
                                </div>
                            </div>

                            <script>
                                function ChangeToSlug() {
                                    var title, slug;
                                    //Lấy text từ thẻ input title_news
                                    title = document.getElementById("title_post").value;
                                    //Đổi chữ hoa thành chữ thường
                                    slug = title.toLowerCase();
                                    //Đổi ký tự có dấu thành không dấu
                                    slug = slug.replace(/á|à|ả|ạ|ã|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ/gi, 'a');
                                    slug = slug.replace(/é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ/gi, 'e');
                                    slug = slug.replace(/i|í|ì|ỉ|ĩ|ị/gi, 'i');
                                    slug = slug.replace(/ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ/gi, 'o');
                                    slug = slug.replace(/ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự/gi, 'u');
                                    slug = slug.replace(/ý|ỳ|ỷ|ỹ|ỵ/gi, 'y');
                                    slug = slug.replace(/đ/gi, 'd');
                                    //Xóa các ký tự đặt biệt
                                    slug = slug.replace(
                                        /\`|\~|\!|\@|\#|\||\$|\%|\^|\&|\*|\(|\)|\+|\=|\,|\.|\/|\?|\>|\<|\'|\"|\:|\;|_/gi,
                                        '');
                                    //Đổi khoảng trắng thành ký tự gạch ngang
                                    slug = slug.replace(/ /gi, "-");
                                    //Đổi nhiều ký tự gạch ngang liên tiếp thành 1 ký tự gạch ngang
                                    //Phòng trường hợp người nhập vào quá nhiều ký tự trắng
                                    slug = slug.replace(/\-\-\-\-\-/gi, '-');
                                    slug = slug.replace(/\-\-\-\-/gi, '-');
                                    slug = slug.replace(/\-\-\-/gi, '-');
                                    slug = slug.replace(/\-\-/gi, '-');
                                    //Xóa các ký tự gạch ngang ở đầu và cuối
                                    slug = '@' + slug + '@';
                                    slug = slug.replace(/\@\-|\-\@|\@/gi, '');
                                    //In slug ra textbox có id “url_news”
                                    document.getElementById('url_post').value = slug;
                                    $('.google_url').html(slug);
                                    $('.google_title').html(title);
                                }

                            </script>
                            {{-- noi dung  --}}
                            <div class="form-group mb-3">
                                <label for="">Mô tả</label>
                                <textarea name="des" class="form-control"></textarea>
                            </div>
                            <div class="form-group mb-3">
                                @include('Post::content')
                            </div>

                            @include('Post::IV_seo_post_new')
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
                        <div class="box-body mt-3">
                            <!-- trang thai -->
                            <div class="">
                                <!-- trang thai -->
                                <div class="form-group">
                                    <b>Trạng thái: </b> <br />
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" type="radio" name="status" id="on" value="on" checked
                                            class="custom-control-input">
                                        <label class="custom-control-label" for="on">Công khai</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" type="radio" name="status" id="off" value="off"
                                            class="custom-control-input">
                                        <label class="custom-control-label" for="off">Khóa</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <!-- danh muc -->
                    <div class="box box-danger mt-3">
                        <div class="box-header with-border">
                            <h3 class="box-title">Danh mục</h3>
                        </div>
                        <div class="box-body">
                            <?php F_checkbox_cat_multi_level($cat,'',$post =''); ?>
                        </div>
                    </div>
                    <hr>
                    <!-- group -->
                    <div class="box box-danger mt-3">
                        <div class="box-header with-border">
                            <h3 class="box-title">Nhóm</h3>
                        </div>
                        <div class="box-body">
                            <select name="group_id" class="form-control">
                                <option value="">Trống</option>
                                @foreach($group_list as $val)
                                    <option value="{{$val->id}}">{{$val->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <hr>
                    <!-- tag -->
                    <div class="box box-danger mt-3">
                        <div class="box-header with-border">
                            <h3 class="box-title">Tag</h3>
                        </div>
                        <div class="box-body">
                            @foreach($tag_list as $val)
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input checkbox_tag " id="for-tag-{{$val->id}}" value="{{$val->id}}" name="tag[]">
                                    <label class="form-check-label" for="for-tag-{{$val->id}}" style="font-weight: unset !important;">{{$val->name}}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <hr>
                    <!-- Ảnh đại diện -->
                    <div class="box box-danger mt-3">
                        <div class="box-header with-border">
                            <h3 class="box-title">Ảnh đại diện</h3>
                        </div>
                        <div class="box-body">
                            {{F_input_image('','img','new_news','')}}
                        </div>
                    </div>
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
                <a href="{{asset('admin/post/'.$post_type->url)}}" class="btn btn-danger">Quay lại</a>
            </div>
        </form>

    </section>
    <!-- /.content -->
</div>

@endsection
