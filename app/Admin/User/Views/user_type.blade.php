@extends('admin.index')
@section('content')
    <div class="container-fluid">
      
        @include('admin/alert')
        <section class="content my-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="box-body">
                        <table class="table table-striped table-hover">
                            <tr>

                                <th scope="col">Tên</th>
                                <th scope="col" class="text-center">Danh sách</th>
                                <th scope="col" class="text-center">Quyền</th>
 
                                <th scope="col">ID</th>
                            </tr>
                            @if(count($user_type_list) != 0)
                                @foreach($user_type_list as $val)
                                    <tr>

                                        <td class="">
                                                {{$val->name}}
                                        </td>
                                        <td class="text-center">
                                           <a href="{{asset('admin/user/?type_id='.$val->id)}}" class="btn btn-sm btn-primary">Thành viên</a>
                                        </td>
                                        
                                    
                                        <td class="text-center">
                                           <a href="{{asset('admin/user/permission/'.$val->id)}}" class="btn btn-sm btn-primary">Phân quyền</a>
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
                </div>
            </div>
        </section>
  </div>
@endsection
