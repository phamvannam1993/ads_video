@extends('admin.index')
@section('content')
    <div class="container-fluid">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <a href="{{asset('admin/cat')}}" class="btn btn-primary btn-sm">Quay lại</a>
         </section>
        @include('admin/alert')
        <section class="content my-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="box-body">
                        <form action="{{asset('admin/cat/edit/'.$cat->id)}}" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">

                            <div class="row">
                                <div class="col-md-6">
                                    <!-- ten danh muc -->
                                    <div class="form-group">
                                        <label for="name_cat">Tên danh mục</label>
                                        <input type="text" class="form-control" id="name" placeholder="Bạn điền tên danh mục" name="name"   value="{{$cat->name}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="url_cat">URL danh mục</label>
                                        <input type="text" class="form-control" id="url" placeholder="URL danh mục" name="url" value="{{$cat->url}}">
                                    </div>

                                    <div class="form-group">
                                        <label for="name_cat_seo">Mô tả ngắn</label>
                                        <textarea class="form-control" name="des">{{$cat->des}}</textarea>
                                    </div>
                                    <!-- danh mục cha -->
                                    <div class="form-group">
                                        <label for="parent_cat">Danh mục cha</label>
                                        <select class="form-control" name="parent_id">
                                        <option selected value="0">Chọn danh mục cha</option>
                                            {{F_select_cat_multi_level_EDIT($cat_list,$cat->parent_id,$cat)}}
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="type">Loại</label>
                                        <select name="type" class="form-control">
                                             <option value="">Trống</option>
                                             <option value="video" @if($cat->type == 'video') selected @endif>Video</option>
                                             <option value="post" @if($cat->type == 'post') selected @endif>Bài viết</option>
                                            <option value="course" @if($cat->type == 'course') selected @endif>Khóa học</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <!-- tiêu đề SEO -->
                                    <div class="form-group">
                                        <label for="name_cat_seo">Tiêu đề SEO</label>
                                        <input type="text" class="form-control" id="title_seo" placeholder="Bạn điền tiêu đề SEO" name="title_seo" value="{{$cat->title_seo}}">
                                    </div>
                                    <!-- mô tả danh mục  -->
                                    <div class="form-group">
                                        <label>Mô tả danh mục (SEO - Meta Description)</label>
                                        <textarea  class="form-control" id="des_seo" rows="3" name="des_seo" placeholder="Bạn điền mô tả danh mục (tối đa 325 ký tự)" >{{$cat->des_seo}}</textarea>
                                    </div>
                                    <!-- meta keyword-->
                                    <div class="form-group">
                                        <label for="name_cat">Keyword(SEO - Meta keyword)</label>
                                        <input type="text" class="form-control" id="key_seo" placeholder="Bạn điền keyword, cách nhau dấu phẩy" name="key_seo" value="{{$cat->key_seo}}">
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
