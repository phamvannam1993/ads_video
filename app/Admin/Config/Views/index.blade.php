@extends('admin.index')
@section('content')
<div class="container">
    <!-- Content Header (Page header) -->
    {{-- <section class="content-header mb-3">
        <a href="{{asset(admin/config')}}" class="btn btn-danger btn-sm">Thêm mới</a>
    </section> --}}
    @include('admin/alert')
    <!-- Main content -->
    <section class="content mb-5">
        <!-- /.row -->
        <div>

        <form  action="{{url()->current()}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row mt-3">
                <div class="col-md-12">
                    <h4>Cài đặt hình ảnh</h4>
                </div>
            </div>
            <div class="form-group row  mb-3">
                <div class="col-md-2">
                   Banner trang chủ
                </div>
                <div class="col-md-5">
                    <select name="banner" class="form-select">
                        <option value="">Trống</option>
                        @foreach($slide_list as $slide)
                            <option value="{{$slide->id}}" @if($banner == $slide->id) selected @endif>{{$slide->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group row mb-3">
                <div class="col-md-2">
                   Danh sách logo đối tác
                </div>
                <div class="col-md-5">
                    <select name="partner" class="form-select">
                        <option value="">Trống</option>
                        @foreach($slide_list as $slide)
                            <option value="{{$slide->id}}" @if($partner == $slide->id) selected @endif>{{$slide->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <!-- img footer   -->
            <div class="row mt-3">
                <div class="col-md-12">
                    <h4>Cài đặt footer</h4>
                </div>
            </div>
            <div class="form-group row mb-3">
                <div class="col-md-2">
                    Ảnh logo footer
                </div>
                <div class="col-md-5">
                    <input type="file" name="img_footer" class="form-control">
                </div>
                <div class="col-md-5">
                    @if($img_footer)
                        <img src="{{asset('theme/config/'.$img_footer)}}" height="200px">
                    @endif
                </div>
            </div>
            <div class="form-group row mb-3">
                <div class="col-md-2">
                  Slogan
                </div>
                <div class="col-md-5">
                     <textarea name="slogan" class="form-control" >{{$slogan}}</textarea>
                </div>
            </div>
            <div class="form-group row mb-3">
                <div class="col-md-2">
                   Menu footer 1
                </div>
                <div class="col-md-5">
                    <select name="menu_footer_1" class="form-select">
                        <option value="">Trống</option>
                        @foreach($menu_list as $menu)
                            <option value="{{$menu->id}}" @if($menu_footer_1 == $menu->id) selected @endif>{{$menu->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group row mb-3">
                <div class="col-md-2">
                   Menu footer 2
                </div>
                <div class="col-md-5">
                    <select name="menu_footer_2" class="form-select">
                        <option value="">Trống</option>
                        @foreach($menu_list as $menu)
                            <option value="{{$menu->id}}" @if($menu_footer_2 == $menu->id) selected @endif>{{$menu->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group row mb-3">
                <div class="col-md-2">
                   Menu footer 3
                </div>
                <div class="col-md-5">
                    <select name="menu_footer_3" class="form-select">
                        <option value="">Trống</option>
                        @foreach($menu_list as $menu)
                            <option value="{{$menu->id}}" @if($menu_footer_3 == $menu->id) selected @endif>{{$menu->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group row mb-3">
                <div class="col-md-2">
                   Menu footer 4
                </div>
                <div class="col-md-5">
                    <select name="menu_footer_4" class="form-select">
                        <option value="">Trống</option>
                        @foreach($menu_list as $menu)
                            <option value="{{$menu->id}}" @if($menu_footer_4 == $menu->id) selected @endif>{{$menu->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group row mb-3">
                <div class="col-md-2">
                   Menu footer 5
                </div>
                <div class="col-md-5">
                    <select name="menu_footer_5" class="form-select">
                        <option value="">Trống</option>
                        @foreach($menu_list as $menu)
                            <option value="{{$menu->id}}" @if($menu_footer_5 == $menu->id) selected @endif>{{$menu->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            {{-- dia chi  --}}
            <div class="form-group row mb-3">
                <div class="col-md-2">
                   Địa chỉ
                </div>
                <div class="col-md-5">
                     <textarea name="address" class="form-control" rows="8">{{$address}}</textarea>
                </div>
            </div>
            {{-- phone --}}
            <div class="form-group row mb-3">
                <div class="col-md-2">
                  Điện thoại
                </div>
                <div class="col-md-5">
                     <input name="phone" class="form-control" value="{{$phone}}">
                </div>
            </div>
            {{-- email --}}
            <div class="form-group row mb-3">
                <div class="col-md-2">
                  Email
                </div>
                <div class="col-md-5">
                     <input name="email" class="form-control" value="{{$email}}">
                </div>
            </div>
            <div class="form-group row mb-3">
                <div class="col-md-2">
                  Công ty
                </div>
                <div class="col-md-5">
                     <input name="company" class="form-control" value="{{$company}}">
                </div>
            </div>
            <div class="form-group row mb-3">
                <div class="col-md-2">
                  Mã số thuế
                </div>
                <div class="col-md-5">
                     <input name="mst" class="form-control" value="{{$mst}}">
                </div>
            </div>
            <div class="form-group row mb-3">
                <div class="col-md-2">
                  Website
                </div>
                <div class="col-md-5">
                     <input name="web" class="form-control" value="{{$web}}">
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <hr>
                    <button class="btn btn-primary rounded-pill">Lưu cấu hình</button>
                </div>
            </div>
        </form>

        </div>

    </section>
    <!-- /.content -->
</div>
@endsection
