
<div class="row mb-5">
    <div class="col-md-12">

        <h4>Sửa video: {{$video->title}}</h4>
        <div class="box-body">
            <form action="{{asset('admin/course/video/edit')}}" method="post" enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{{csrf_token()}}">
                <input type="hidden" name="course_id" value="{{$course_id}}">
                <input type="hidden" name="video_id" value="{{$video_id}}">

                <div class="row">
                    <div class="col-md-6">
                        <!-- ten danh muc -->
                        <div class="form-group mb-3">
                            <label class="fw-bold">Tên Video</label>
                            <input type="text" class="form-control" id="name" placeholder="Bạn điền tên Video" name="title" value="{{$video->title}}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">Lộ trình học</label>
                            <select name="lesson_id" class="form-control">
                                @foreach($lesson_list as $val)
                                    <option value="{{$val->id}}" @if($val->id == $video->lesson_id) selected @endif>{{$val->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">Mô tả ngắn</label>
                            <textarea class="form-control" name="des">{{$video->des}}</textarea>
                        </div>

                        {{-- <div class="form-group mb-3">
                            <label class="fw-bold">Tổng điểm</label>
                            <input type="number" class="form-control"  name="total_point"  value="{{$video->total_point}}" max="100">
                        </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">Tag  (mỗi tag cách nhau bằng dấu phẩy )</label>

                            <div class="box-body">
                                <textarea name="tag" class="form-control" >@if(isset($video->f_tag))@foreach($video->f_tag as $keyt =>$tag)@if($keyt>0){{','}}@endif{{$tag->name}}@endforeach @endif</textarea>
                            </div>
                        </div> --}}
                        <div class="form-group row mb-3">
                            <div class="col-md-6">
                                <label class="fw-bold">Trạng thái</label>
                                <div class="mt-1">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" value="on" id="inlineRadio1" @if($video->status == 'on') checked @endif>
                                        <label class="form-check-label" for="inlineRadio1">Công khai</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" value="off" id="inlineRadio2"  @if($video->status == 'off') checked @endif>
                                        <label class="form-check-label" for="inlineRadio2">Tạm khóa</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold">Ảnh đại diện</label>
                                {{F_input_image($video->img,'img','new_news',asset("media/".$video->user_id.'/img/video'))}}
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">Thứ tự video</label>
                            <input type="orderby" class="form-control"  name="orderby" value="{{$video->orderby}}" max="1000" required>
                        </div>
                    </div>



                    <div class="col-md-6">


                        <div class="form-group mb-3">
                            <label class="fw-bold">Tải video</label>
                            <input type="file" class="form-control" id="input_video_upload" name="video_upload" maxlength="500">
                        </div>
                        <div>
                            <div class="preview">
                                <div class="preview_upload">
                                    <video width="100%" controls>
                                        <source src="{{asset('media/'.Auth::user()->id.'/video/course/'.$video->name_video)}}" id="video_here">
                                          Your browser does not support HTML5 video.
                                    </video>
                                </div>
                            </div>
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
                    <div class="row">
                        <div class="col-md-6">
                            <a href="{{asset('admin/course/video?course_id='.$course_id.'&video_id='.$video->id)}}" class="btn btn-primary">Quay lại</a>
                            <button type="submit" class="btn btn-danger">Lưu video</button>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{asset('admin/course/video/del?course_id='.$course_id.'&video_id='.$video->id)}}" class="btn btn-info">Xóa video</a>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
