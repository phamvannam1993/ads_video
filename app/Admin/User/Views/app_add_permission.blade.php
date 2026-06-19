@extends('admin.index')
@section('content')
 <div class="container-fluid">
   <!-- Content Header (Page header) -->
   <section class="content-header">

            <a href="{{asset('admin/user?type_id='.$type_id)}}" class="btn btn-primary btn-sm">Quay lại</a>

    </section>
      @include('admin/alert')
   <!-- Main content -->
   <section class="content">
        <div class="row mt-4">

            @if($app_permission_list -> count() != 0)
                @foreach($app_permission_list as $key => $val)
                    <div class="col-4">
                        <div class="row">
                            <div class="col-8">
                                {{$val -> name}} <br>Mã: {{$val->url}}
                            </div>
                            <div class="col-4 text-end">
                                <span class="cursor permi_{{$val->url}}">
                                    <i  class="fa fa-toggle-on"></i>
                                </span>
                            </div>
                        </div>
                        <script>
                            $.get("{{asset('admin/user/app_get_role/'.$user_id)}}?permission={{$val->url}}", function(permission){
                                 $('.permi_'+permission).css('color','#198754');
                            })

                            $('.permi_{{$val->url}}').click(function(){
                                $.get("{{asset('admin/user/app_add_permission/'.$user_id)}}?permission={{$val->url}}", function(class_p){
                                    $('.permi_{{$val->url}}').removeClass('text-success').removeClass('text-dark');
                                    $('.permi_{{$val->url}}').addClass(class_p);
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
