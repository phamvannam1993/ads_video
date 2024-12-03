@extends('admin.index')
@section('content')
    <div class="content-wrapper p-3">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="mt-3">
                <h1>
                    Thêm danh sách học viên bằng excel
                </h1>
                <a href="{{asset('admin/order')}}" class="btn btn-info btn-sm">Quay lại</a>
                <a href="{{asset('excel_mau/file_import_user.xlsx')}}" class="btn btn-primary btn-sm">Tải file mẫu</a>
            </div>
        </section>
    @include('alert')
    <!-- Main content -->
        <section class="content">
            <!-- /.row -->
            <div class="row">
                <div class="col-md-6">
                    <div class="box">

                        <!-- /.box-header -->
                        <div class="box-body table-responsive no-padding mt-4">

                            <div>
                                <form action="{{asset('admin/student/post_upload_excel')}}" method="post" enctype="multipart/form-data" method="POST">
                                    @csrf
                                    <input type="hidden" name="course_id" value={{$course_id}}>
                                    <div class="form-group">
                                        <label for="">upload file excel</label>
                                        <input type="file" class="form-control" name="file">
                                    </div>
                                    <div class="my-3">
                                        <button class="btn btn-primary" type="submit">Gửi</button>
                                    </div>
                                </form>
                            </div>

                        </div>

                    </div>
                    <!-- /.box -->
                </div>
            </div>
        </section>
        <!-- /.content -->
    </div>
@endsection
