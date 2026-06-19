@extends('admin.index')
@section('content')
    <div class="container-fluid">
    <!-- Content Header (Page header) -->
    <section class="content-header">

        <small><a href="{{asset('admin/cat/new')}}" class="btn btn-primary btn-sm">Thêm mới</a></small>

    </section>
    @include('admin/alert')
    <!-- Main content -->
    <section class="content my-3">
      <!-- /.row -->
      <div class="row">
        <div class="col-md-12">
            <div class="box">


                    <table class="table table-striped table-hover">
                        <tr>
                            <th>Tên</th>
                            <th>URL</th>
                            <th>Loại</th>
                            <th></th>
                            <th>id</th>
                        </tr>
                            <?php F_cat_multi_level($cat_list); ?>
                    </table>

            </div>
          <!-- /.box -->
        </div>
      </div>
    </section>
    <!-- /.content -->
  </div>
@endsection
