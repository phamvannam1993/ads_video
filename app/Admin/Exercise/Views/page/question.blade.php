@extends('admin.index')
@section('content')
    <div class="container-fluid">

    <a href="{{asset('admin/exercise?course_id='.$course_id.'&type='.$type)}}" class="btn btn-primary">Quay lại</a>
    <!-- Main content -->
    <div>
    <!-- <form clas="form-inline" action="{{url()->current()}}" method="get">
            <div class="row">

                <div class="col-md-2">
                    <select class="form-select mr-2" name="course_id" onchange='this.form.submit()'>
                        @foreach($course_list as $course_list_r)
                            <option value="{{$course_list_r->id}}" @if(isset($course_id)) @if($course_id == $course_list_r->id) selected @endif @endif>{{$course_list_r->name}}</option>
                        @endforeach
                    </select>
                </div>

            </div>
        </form>
    </div> -->
    <section class="content my-8">
      <!-- /.row -->
      <div class="row mt-5">
        <div class="col-md-3">
            <h4>Danh sách page </h4>
            <ul class="list-group">

                @foreach($page_list as $page_list_r)
                    <li class="list-group-item d-flex justify-content-between align-items-center @if($page_list_r->id == $page_id) active @endif">
                        <a class="@if($page_list_r->id == $page_id) text-white @endif" href="{{asset('admin/exercise/page?course_id='.$course_id.'&exercise_id='.$exercise->id.'&page_id='.$page_list_r->id.'&type='.$type)}}">
                        {{$page_list_r->orderby}}. {{$page_list_r->name}}
                        </a>
                        <span class="badge bg-info rounded-pill">
                            <a href="{{asset('admin/exercise/page?course_id='.$course_id.'&exercise_id='.$exercise->id.'&page_id='.$page_list_r->id.'&action_page=edit&type='.$type)}}" class="text-white">Sửa</a>
                        </span>

                    </li>
                @endforeach
            </ul>
            <div class="text-center mt-3">
                <a href="{{asset('admin/exercise/page?course_id='.$course_id.'&exercise_id='.$exercise->id.'&type='.$type)}}" class="btn btn-danger">Thêm page</a>
            </div>
        </div>
        <div class="col-md-9">
            @include('admin/alert')
            <div>
                @if($page_id)
                     @if(isset($_GET['action_page']))
                        @if($_GET['action_page'] == 'edit')
                            @include('Exercise::page/edit_page')
                        @endif
                    @else
                        @include('Exercise::question/question')
                    @endif
                @else
                    @include('Exercise::page/new_page')
                @endif
            </div>

        </div>
      </div>
    </section>
    <!-- /.content -->
  </div>
@endsection
