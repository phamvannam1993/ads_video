
<div class="row mb-5">
    <div class="col-md-12">

        <h4>Sửa trang: {{$page->title}}</h4>
        <div class="box-body">
            <form action="{{asset('admin/exercise/page/edit')}}" method="post" enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{{csrf_token()}}">
                <input type="hidden" name="course_id" value="{{$course_id}}">
                <input type="hidden" name="page_id" value="{{$page_id}}">
                <input type="hidden" name="exercise_id" value="{{$exercise_id}}">
                <input type="hidden" name="type" value="{{$type}}">
                <div class="row">
                    <div class="col-md-6">
                        <!-- ten danh muc -->
                        <div class="form-group mb-3">
                            <label class="fw-bold">Tên Page</label>
                            <input type="text" class="form-control"    name="name" value="{{$page->name}}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">Mô tả ngắn</label>
                            <textarea class="form-control" name="des">{{$page->des}}</textarea>
                        </div>


                        <div class="form-group row mb-3">
                            <div class="col-md-6">
                                <label class="fw-bold">Trạng thái</label>
                                <div class="mt-1">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" value="on" id="inlineRadio1" @if($page->status == 'on') checked @endif>
                                        <label class="form-check-label" for="inlineRadio1">Công khai</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" value="off" id="inlineRadio2"  @if($page->status == 'off') checked @endif>
                                        <label class="form-check-label" for="inlineRadio2">Tạm khóa</label>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">Ảnh đại diện</label>
                            {{F_input_image($page->img,'img','new_page',asset("media/".$page->user_id.'/img/page'))}}
                        </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">Thứ tự page</label>
                            <input type="orderby" class="form-control"  name="orderby" value="{{$page->orderby}}" max="1000" required>
                        </div>
                    </div>


                </div>
                <hr>
                <div class="mt-3">
                    <div class="row">
                        <div class="col-md-6">

                            <a href="{{asset('admin/exercise/page?course_id='.$course_id.'&exercise_id='.$exercise_id.'&page_id='.$page->id)}}" class="btn btn-primary">Quay lại</a>
                            <button type="submit" class="btn btn-danger">Lưu page</button>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{asset('admin/exercise/page/del?course_id='.$course_id.'page_id='.$page->id)}}" class="btn btn-info">Xóa page</a>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
