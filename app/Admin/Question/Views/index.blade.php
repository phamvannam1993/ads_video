@extends('admin.index')
@section('content')
    <div class="container-fluid">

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
                            <th>Video</th>
                            <th>Loại</th>
                            <th>Trả lời</th>
                            <th></th>
                            <th>id</th>
                        </tr>
                        @foreach($question_list as $key => $val)
                            <tr>
                                <td><input type="checkbox" value="{{$val->id}}" name="check[]"></td>
                                <td class="">
                                    {{ $val->name}}

                                </td>
                                {{-- video --}}
                                <td>
                                    <?php
                                        if(isset($val -> f_video)){
                                            echo $val -> f_video-> name;
                                        }
                                    ?>
                                </td>

                                <!-- cot ngay dang  -->
                                <td class="text-center">
                                    {{ $val->type}}

                                </td>
                                <td>
                                    <?php
                                        if(isset($val -> f_answer)){
                                            foreach($val -> f_answer as $k => $answer){
                                                if($k > 0){echo ', ';}echo $answer->name;
                                            }
                                        }
                                    ?>
                                </td>
                                <td class="text-center">
                                    <!-- cot  trang thai  -->
                                    @if($val->status != 'on')
                                        <a class="btn btn-sm btn-warning" href="{{asset('/admin/answer/'.$val->id)}}">
                                            <i class="fa fa-exclamation-circle"></i> Trạng thái
                                        </a>
                                    @else
                                        <a class="btn btn-sm btn-success" href="{{asset('/admin/answer/'.$val->id)}}">
                                            <i class="fa fa-check-circle"></i>  Trạng thái
                                        </a>
                                    @endif
                                    <!-- xoa -->
                                    <a  href="#" data-bs-toggle="modal" data-bs-target="#del_user_{{$val -> id}}"  class="btn btn-sm btn-danger">
                                        <i class="fa fa-trash"></i> Xóa
                                    </a>



                                </td>
                                <td class="text-center">{{$val-> id}}</td>
                            </tr>
                            @include('Video::modal_del')
                        @endforeach
                    </table>

            </div>
          <!-- /.box -->
        </div>
      </div>
    </section>
    <!-- /.content -->
  </div>
@endsection
