@extends('admin.index')
@section('content')
<div class="container-fluid">
    <!-- Content Header (Page header) -->

    @include('admin/alert')
    <!-- Main content -->
    <section class="content">

        <form action="{{asset('admin/gift/edit/'.$gift->id)}}" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="{{csrf_token()}}">
            <div class="row">
                <!-- left column -->
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label>Tên sách (bắt buộc)</label>
                        <input type="text" class="form-control" value="{{$gift->name}}" placeholder="Bạn điền tên" name="name" maxlength="255" required>
                    </div>
                   

                </div>

                <!-- cot phai -->
                <div class="col-md-6">


                    <div class="form-group mb-3">
                        <label class="fw-bold">Ảnh đại diện</label>
                        {{F_input_image($gift->img,'img','new_news',asset('editor/img/gift/'))}}
                    </div>
                    <div class="form-group mb-3">
                        <b>Trạng thái: </b> <br />
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" type="radio" name="status" id="on" value="on" class="custom-control-input"  @if($gift->status == 'on') checked @endif >
                            <label class="custom-control-label" for="on">Công khai</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" type="radio" name="status" id="off" value="off" class="custom-control-input" @if($gift->status == 'off') checked @endif>
                            <label class="custom-control-label" for="off">Khóa</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="">
                <a href="{{asset('admin/gift')}}" class="btn btn-danger">Quay lại</a>
                <button type="submit" name="save_edit" class="btn btn-primary" value="on">
                    Lưu
                </button>
            </div>
        </form>

    </section>
    <!-- /.content -->
</div>

@endsection
