@extends('admin.index')
@section('content')
    <div class="container-fluid">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <a href="{{asset('admin/tag')}}" class="btn btn-primary btn-sm">Quay lại</a>
         </section>
        @include('admin/alert')
        <section class="content my-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="box-body">
                        <form action="{{asset('admin/tag/edit/'.$tag->id)}}" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">

                            <div class="row">
                                <div class="col-md-6">
                                    <!-- ten danh muc -->
                                    <div class="form-group">
                                        <label for="name_tag">Tên tag</label>
                                        <input type="text" class="form-control" id="name" placeholder="Bạn điền tên tag" name="name"   value="{{$tag->name}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="url_tag">URL tag</label>
                                        <input type="text" class="form-control" id="url" placeholder="URL tag" name="url" value="{{$tag->url}}">
                                    </div>

                                    <div class="form-group">
                                        <label for="name_tag_seo">Mô tả ngắn</label>
                                        <textarea class="form-control" name="des">{{$tag->des}}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="type">Loại</label>
                                        <input type="text" class="form-control"   name="type" value="{{$tag->type}}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <!-- tiêu đề SEO -->
                                    <div class="form-group">
                                        <label for="name_tag_seo">Tiêu đề SEO</label>
                                        <input type="text" class="form-control" id="title_seo" placeholder="Bạn điền tiêu đề SEO" name="title_seo" value="{{$tag->title_seo}}">
                                    </div>
                                    <!-- mô tả tag  -->
                                    <div class="form-group">
                                        <label>Mô tả tag (SEO - Meta Description)</label>
                                        <textarea  class="form-control" id="des_seo" rows="3" name="des_seo" placeholder="Bạn điền mô tả tag (tối đa 325 ký tự)" >{{$tag->des_seo}}</textarea>
                                    </div>
                                    <!-- meta keyword-->
                                    <div class="form-group">
                                        <label for="name_tag">Keyword(SEO - Meta keyword)</label>
                                        <input type="text" class="form-control" id="key_seo" placeholder="Bạn điền keyword, cách nhau dấu phẩy" name="key_seo" value="{{$tag->key_seo}}">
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
