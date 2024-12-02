@extends('admin.index')
@section('content')
    <div class="container-fluid">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <a href="{{asset($back)}}" class="btn btn-primary btn-sm">Quay lại</a>
         </section>
        @include('admin/alert')
        <section class="content my-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="box-body">
                        <form action="{{asset('admin/user/add_course/'.$user->id)}}" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">

                            <div class="row">
                                <div class="col-md-4">
                                    
                                    <div class="form-group mb-3">
                                        <label> Quyền truy cập</label>
                                        <div>
                                            @foreach($course_list as $course_r)
                                                <div class="form-check">
                                                    <input class="form-check-input" name="course_id[]" type="checkbox" value="{{$course_r->id}}" id="course_{{$course_r->id}}">
                                                    <label class="form-check-label" for="course_{{$course_r->id}}">
                                                        {{$course_r->name}} (Id: {{$course_r->id}} )
                                                    </label>
                                                </div>
                                               
                                            @endforeach
                                            @foreach($user_course as $uc)
                                                <script>
                                                    $('#course_{{$uc->course_id}}').prop('checked','checked');
                                                </script>
                                            @endforeach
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
