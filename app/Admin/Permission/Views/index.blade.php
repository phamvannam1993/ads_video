@extends('admin.index')
@section('content')
    <div class="container-fluid">
        <!-- Content Header (Page header) -->
        <section class="content-header">
           <div class="row">
            <div class="col-md-6">
                <a href="{{asset('admin/user')}}" class="btn btn-primary btn-sm">Quay lại</a>
                <a href="{{asset('admin/permission/new')}}"   class="btn btn-danger btn-sm">Thêm</a>

            </div>
            <div class="col-md-6 text-end">
                <a href="{{asset('admin/user')}}"   class="btn btn-info btn-sm text-white">Tài khoản</a>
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

                                <th scope="col" width="">Tên</th>
                                <th scope="col" class="text-center" width="">name</th>
                                <th scope="col" width=""></th>
                                <th scope="col" width="">ID</th>
                            </tr>
                            @if(count($permission_list) != 0)
                                @foreach($permission_list as $val)
                                    <tr>

                                        <td class="">
                                                {{$val->title}}
                                        </td>
                                        <td class="text-center">
                                            {{$val -> name}}
                                        </td>

                                        <!-- action -->
                                        <td class="text-center">
                                            {{-- sua  --}}
                                            <a href="{{asset('admin/permission/edit/'.$val->id)}}" data-toggle="modal" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i> Sửa</a>

                                            {{-- Xoa  --}}
                                            <a  href="#" data-bs-toggle="modal" data-bs-target="#del_{{$val -> id}}"  class="btn btn-sm btn-danger">
                                                <i class="fa fa-trash"></i> Xóa
                                            </a>

                                         </td>
                                        <th scope="col" width="1%">{{$val->id}}</th>
                                    </tr>
                                    @include('Permission::modal_del')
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
                </div>
            </div>
        </section>
  </div>
@endsection
