
<div class="row">
    <div class="col-md-12">
        <h4>Thêm mới page</h4>
        <div class="box-body">
            <form action="{{asset('admin/exercise/page/new')}}" method="post" enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{{csrf_token()}}">
                <input type="hidden" name="course_id" value="{{$course_id}}">
                <input type="hidden" name="exercise_id" value="{{$exercise->id}}">
                <input type="hidden" name="type" value="{{$type}}">
                <input type="hidden" name="source" value="upload">

                <div class="row">
                    <div class="col-md-6">
                        <!-- ten danh muc -->
                        <div class="form-group mb-3">
                            <label class="fw-bold">Tên Page</label>
                            <input type="text" class="form-control"  placeholder="Bạn điền tên page" name="name" value="{{old('name')}}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">Mô tả ngắn</label>
                            <textarea class="form-control" name="des">{{old('des')}}</textarea>
                        </div>

                        <div class="form-group row mb-3">
                            <div class="col-md-6">
                                <label class="fw-bold">Trạng thái</label>
                                <div class="mt-1">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" value="on" id="inlineRadio1"  checked>
                                        <label class="form-check-label" for="status">Công khai</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" value="off" id="inlineRadio2">
                                        <label class="form-check-label" for="status">Tạm khóa</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">Ảnh đại diện</label>
                            {{F_input_image('','img','new_page','')}}
                            </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">Thứ tự page</label>
                            <input type="orderby" class="form-control"  name="orderby" value="{{$page_list_count+1}}" max="1000" required>
                        </div>

                    </div>



                </div>
                <hr>
                <div class="mt-3">
                     <button type="submit" class="btn btn-danger">Lưu page mới</button>
                </div>
            </form>

        </div>
    </div>
</div>
