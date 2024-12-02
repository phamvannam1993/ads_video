@extends('admin.index')
@section('content')
    <div class="container-fluid">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="row">
                <div class="col-md-12">
                     <a href="{{asset('admin/user/user_type')}}"   class="btn btn-primary btn-sm">Quay lại</a>
                     <a href="{{asset('admin/user/new?type_id='.$type_id)}}"   class="btn btn-danger btn-sm">Thêm tài khoản</a>

                </div>
                
            </div>
         </section>
        @include('admin/alert')
        <section class="content my-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="box-body">
                        <table class="table table-striped table-hover">
                            <tr>

                                <th scope="col" width="">Email</th>
                                <th scope="col" class="text-center" width="">SĐT</th>
                                <th scope="col" class="text-center">Họ tên</th>
                                <th scope="col" class="text-center"><i class="fa fa-calendar-alt"></i></th>
                                <th scope="col" class="text-center"><i class="fa fa-edit"></i></th>
                                <th scope="col" width="">ID</th>
                            </tr>
                            @if(count($user_list) != 0)
                                @foreach($user_list as $val)
                                    <tr>

                                        <td class="">
                                            @if($val->email != ''){{$val->email}}@else Tài khoản app @endif
                                        </td>

                                        {{-- dien thoai  --}}
                                        <td class="text-center">
                                            {{$val -> tel}}
                                        </td>
                                        <!-- ho ten thanh vien -->
                                        <td class="text-center">
                                            {{$val -> name}}
                                        </td>

                                        <!-- ngay tham gia  -->
                                        <td class="text-center">
                                            {{$val -> created_at -> format('d/m/Y')}}
                                        </td>

                                        <!-- action -->
                                        <td class="text-center">

                                            @if($val ->id != '1')
                                                @if($val->status != 'on')
                                                    <a class="btn btn-sm btn-warning" href="{{asset('/admin/user/status/'.$val->id)}}">
                                                        <i class="fa fa-exclamation-circle"></i> Trạng thái
                                                    </a>
                                                @else
                                                    <a class="btn btn-sm btn-success" href="{{asset('/admin/user/status/'.$val->id)}}">
                                                        <i class="fa fa-check-circle"></i>  Trạng thái
                                                    </a>
                                                @endif
                                            @endif
                                            {{-- sua  --}}
                                            <a href="{{asset('admin/user/edit/'.$val->id.'?type_id='.$type_id)}}" data-toggle="modal" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i> Sửa</a>

                                            {{-- Xoa  --}}
                                            <a  href="#" data-bs-toggle="modal" data-bs-target="#del_user_{{$val -> id}}"  class="btn btn-sm btn-danger">
                                                <i class="fa fa-trash"></i> Xóa
                                            </a>
                                            <!-- <a  href="{{asset('admin/user/app_permission/'.$val->id.'?type_id='.$type_id)}}" class="btn btn-sm btn-info">
                                                 Cấp quyền app
                                            </a> -->
                                            <a  href="{{asset('admin/user/add_course/'.$val->id.'?type_id='.$type_id)}}" class="btn btn-sm btn-info">
                                                Thêm khóa học
                                            </a>

                                         </td>
                                        <th scope="col" width="1%">{{$val->id}}</th>
                                    </tr>
                                    @include('User::modal_del')
                                @endforeach
                            @else
                                <tr>
                                <td colspan="9" class="text-center">
                                    <h6>Trống</h6>
                                </td>
                                </tr>
                            @endif
                        </table>

                    </div>
                    <div>
                    {{$user_list->appends(request()->input()) ->links()}}
                    </div>
                </div>
            </div>
        </section>
  </div>
@endsection
