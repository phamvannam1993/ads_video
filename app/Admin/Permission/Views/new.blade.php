@extends('admin.index')
@section('content')
    <div class="container-fluid">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <a href="{{asset('admin/permission')}}" class="btn btn-primary btn-sm">Quay lại</a>
         </section>
        @include('admin/alert')
        <section class="content my-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="box-body">
                        <form action="{{asset('admin/permission/new')}}" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">

                            <div class="row">
                                <div class="col-md-6">
                                    <!-- ten dinh dang -->
                                    <div class="form-group">
                                        <label><i class="fa fa-user-secret"></i> <b>Tên quyền (viết liền không dấu)</b></label>
                                        <input type="text" class="form-control" name="name">
                                    </div>
                                    <!-- loai dinh dạng-->
                                    <div class="form-group">
                                        <label> Tiêu đề (tên tiếng việt)</label>
                                        <input type="text" class="form-control" name="title">
                                    </div>

                                 </div>
                            </div>

                            <div>
                                 <button type="submit" class="btn btn-primary">Gửi</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </section>
  </div>
@endsection
