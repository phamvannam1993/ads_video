
<div class="row">
    <div class="col-md-12">
        <h4>Thêm mới video</h4>
        <div class="box-body">
            <form action="{{asset('admin/course/video/new')}}" method="post" enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{{csrf_token()}}">
                <input type="hidden" name="course_id" value="{{$course_id}}">
                <input type="hidden" name="source" value="upload">

                <div class="row">
                    <div class="col-md-6">
                        <!-- ten danh muc -->
                        <div class="form-group mb-3">
                            <label class="fw-bold">Tên Video</label>
                            <input type="text" class="form-control" id="name" placeholder="Bạn điền tên Video" name="title" value="{{old('title')}}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">Lộ trình học</label>
                            <select name="lesson_id" class="form-control">
                                @foreach($lesson_list as $val)
                                    <option value="{{$val->id}}">{{$val->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">Mô tả ngắn</label>
                            <textarea class="form-control" name="des">{{old('des')}}</textarea>
                        </div>

                        {{-- <div class="form-group mb-3">
                            <label class="fw-bold">Tổng điểm</label>
                            <input type="number" class="form-control"  name="total_point"  value="" max="100">
                        </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">Tag  (mỗi tag cách nhau bằng dấu phẩy )</label>
                            <textarea name="tag" class="form-control" ></textarea>
                        </div> --}}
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
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="fw-bold">Ảnh đại diện</label>
                                    {{F_input_image('','img','new_news','')}}
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">Thứ tự video</label>
                            <input type="orderby" class="form-control"  name="orderby" value="{{$video_list_count+1}}" max="1000" required>
                        </div>

                    </div>



                    <div class="col-md-6">



                        <div class="form-group mb-3">
                            <label class="fw-bold">Tải video</label>
                            <input type="file" class="form-control" id="input_video_upload" name="video_upload" maxlength="500">
                        </div>
                        <div class="form-group mb-3">
                             <video width="100%" controls>
                                <source src="" id="video_here">
                                    Your browser does not support HTML5 video.
                            </video>
                        </div>
                        <script>
                            $("#input_video_upload").change (function(){
                                let file = event.target.files[0];
                                let blobURL = URL.createObjectURL(file);
                                console.log(blobURL);
                                document.querySelector("video").src = blobURL;
                            });

                        </script>

                    </div>
                </div>
                <hr>
                <div class="mt-3">
                     <button type="submit" class="btn btn-danger">Lưu video mới</button>
                </div>
            </form>

        </div>
    </div>
</div>
