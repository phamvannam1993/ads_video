@extends('admin.index')
@section('content')
 <div class="container-fluid">
   <!-- Content Header (Page header) -->
   <section class="content-header">

            <a href="{{asset('admin/user/user_type')}}" class="btn btn-primary btn-sm">Quay lại</a>

    </section>
      @include('admin/alert')
   <!-- Main content -->
   <section class="content">
        <div class="row mt-4">

            @if($permission_list -> count() != 0)
                @foreach($permission_list as $key => $val)
                    <div class="col-2 ">
                        <div class="row">
                            <div class="col-8">
                                {{$val -> title}} <br>({{$val->name}})
                            </div>
                            <div class="col-4 text-end">
                                <span class="cursor permi_{{$val ->name}}">
                                    <i  class="fa fa-toggle-on"></i>
                                </span>
                            </div>
                        </div>
                        <script>
                            $.get("{{asset('admin/user/get_role/'.$user_type->id)}}?permission={{$val->name}}", function(permission){
                                 $('.permi_'+permission).css('color','#198754');
                            })

                            $('.permi_{{$val ->name}}').click(function(){
                                $.get("{{asset('admin/user/add_permission/'.$user_type->id)}}?permission={{$val->name}}", function(class_p){
                                    $('.permi_{{$val ->name}}').removeClass('text-success').removeClass('text-dark');
                                    $('.permi_{{$val ->name}}').addClass(class_p);
                                })

                            });

                        </script>
                        <hr>
                    </div>
                @endforeach
            @endif

        </div>

   </section>
</div>
@endsection
