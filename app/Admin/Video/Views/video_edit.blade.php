@extends('admin.index')
@section('content')
<div class="container-fluid">
    <!-- Content Header (Page header) -->

    @include('admin/alert')
    <!-- Main content -->
    <section class="content">

        <form action="{{asset('admin/video/edit/'.$video->id)}}" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="{{csrf_token()}}">
            <div class="row">
                <!-- left column -->
                <div class="col-md-9">
                    <!-- general form elements -->
                    <div class="box box-primary">

                        <!-- /.box-header -->
                        <!-- form start -->
                        <div class="box-body">
                            <!-- tiêu đề -->
                            <div class="form-group mb-3 row">
                                <div class="col-md-8">
                                    <label>Tiêu đề video</label>
                                    <input type="text" class="form-control " id="title_post" placeholder="Bạn điền tiêu đề" name="title" onkeyup="ChangeToSlug();" value="{{$video->title}}" maxlength="255">
                                </div>
                                <div class="col-md-4">
                                    <label for="">Nguồn video</label>
                                    <select name="source" class="form-select source_video">
                                        <option value="youtube" @if($video->source == 'youtube') selected @endif>Link video từ Youtube</option>
                                        <option value="upload" @if($video->source == 'upload') selected @endif>Tải từ máy tính</option>
                                    </select>

                                </div>
                            </div>


                            <!-- Url-->
                            <div class="form-group mb-3 row">
                                <div class="col-md-6">
                                    <div class="source-youtube">
                                        <label for=""><i class="fas fa-video"></i> Đường dẫn video</label>
                                        <input type="text" class="form-control url_youtube" name="url_video" value="{{$video->url_video}}" maxlength="500">
                                        <!-- id video   -->
                                        <input type="hidden" name="id_youtube" class="id_youtube" value="{{$video->id_youtube}}">

                                    </div>
                                    <div class="source-upload" style="display:none">
                                        <label for=""><i class="fas fa-video"></i> Tải video từ máy tính</label>
                                        <input type="file" class="form-control" id="input_video_upload" name="video_upload" maxlength="500">
                                    </div>

                                </div>
                                <div class="col-md-6">
                                    <label>Xem trước video</label>
                                    <div class="preview">
                                        <div class="preview_youtube">
                                            <iframe class="iframe_youtube" width="100%" height="315" src="https://www.youtube.com/embed/{{$video->id_youtube}}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                        </div>
                                        <div class="preview_upload" style="display:none">
                                            <video width="400" controls>
                                                <source src="{{asset('video/'.Auth::user()->id.'/'.$video->name_video)}}" id="video_here">
                                                  Your browser does not support HTML5 video.
                                            </video>
                                        </div>
                                    </div>
                                </div>
                                <script>
                                    // xem video youtube
                                    $('.url_youtube').change(function(){
                                        var url = $('.url_youtube').val();
                                        var video_id = url.split('v=')[1];
                                        var ampersandPosition = video_id.indexOf('&');
                                        if(ampersandPosition != -1) {
                                            video_id = video_id.substring(0, ampersandPosition);
                                        }
                                        $('.id_youtube').val(video_id);
                                        $('.preview_upload').css('display', 'none');
                                        $('.preview_youtube').css('display', 'block');
                                        $('.iframe_youtube').attr('src','https://www.youtube.com/embed/'+video_id);
                                    });


                                    $("#input_video_upload").change (function(){
                                        let file = event.target.files[0];
                                        let blobURL = URL.createObjectURL(file);
                                        document.querySelector("video").src = blobURL;
                                    });

                                    // mo mac dinh input video

                                    $('.id_youtube').change(function(){
                                            var source = $(this).val();
                                            display_preview(source)
                                        });

                                        var source_save = '{{$video->source}}';

                                        display_preview(source_save);
                                        function display_preview(source){
                                            if(source == 'youtube'){
                                                $('.source-youtube').css('display','block')
                                                $('.source-upload').css('display','none')
                                            }else if(source == 'upload'){
                                                $('.source-youtube').css('display','none')
                                                $('.source-upload').css('display','block')
                                            }
                                        }

                                        // an . hie input video
                                        $('.source_video').change(function(){
                                            var source = $(this).val();
                                            display_input_video(source)
                                        });
                                        display_input_video(source_save);

                                        function display_input_video(source){
                                            if(source == 'youtube'){
                                                $('.source-youtube').css('display','block');
                                                $('.source-upload').css('display','none');
                                                $('.preview_upload').css('display', 'none');
                                                $('.preview_youtube').css('display', 'block');
                                            }else if(source == 'upload'){
                                                $('.source-youtube').css('display','none');
                                                $('.source-upload').css('display','block');
                                                $('.preview_upload').css('display', 'block');
                                                $('.preview_youtube').css('display', 'none');
                                            }
                                        }

                                </script>
                            </div>

                            <div>
                                <label>Tổng điểm</label>
                                <input type="number" class="form-control"  name="total_point"  value="{{$video->total_point}}" max="100">
                            </div>
                            <hr>
                            <div class="form-group mt-3 mb-3 ">
                                     <div class="question_list">
                                        <div class="row fw-bold">
                                            <div class="col-6">Câu hỏi</div>

                                            <div class="col-2  text-end">Thể loại</div>
                                            <div class="col-2  text-end">Thời gian hiển thị</div>
                                            <div class="col-2  text-end">Hành động</div>
                                            <div class="col-12 "> <hr></div>

                                        </div>


                                        @foreach($question_list as $key => $question)
                                            <div class="row row-question row-question-{{$key+1}}">
                                                <div class="col-6 question_list_name question_list_name_{{$key+1}}">{{$key+1}}. {{$question->name}}</div>
                                                <div class="col-2 question_list_type question_list_type_{{$key+1}} text-end">{{$question->type}}</div>
                                                <div class="col-2 text-end">{{$question->time_display}} giây</div>
                                                <div class="col-2 text-end">
                                                    <button class="btn btn-sm btn-primary edit_question edit_question_{{$key+1}}"
                                                        data-key="{{$key+1}}"
                                                        data-question_assay="@if(isset($question->F_answer_essay)){{$question->F_answer_essay->name}}@endif"
                                                        data-question_multiple="<?php if(isset($question->F_answer_multiple)){ ?>@foreach($question->F_answer_multiple as $keym => $mul)@if($keym > 0){{' || '}}@endif{{$mul->name}}|{{$mul->right_answer}}@endforeach<?php }?>"
                                                        data-question_type="{{$question->question_type}}"
                                                        data-id="{{$question->id}}"
                                                        data-question="{{$question->name}}"
                                                        data-time_display="{{$question->time_display}}"
                                                        data-answers_incorrectly="{{$question->answers_incorrectly}}"
                                                        data-watch_form_second="{{$question->watch_form_second}}"
                                                        type="button">
                                                        Sửa
                                                    </button>
                                                    <button class="btn btn-sm btn-danger delete_question delete_question_{{$key+1}}" data-key="{{$key+1}}" data-id="{{$question->id}}" type="button" @if($key == 0) style="display:none"@endif> Xóa</button>
                                                </div>
                                                <div class="col-12"><hr></div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="question_list_append">

                                    </div>

                            </div>

                            {{-- danh sach cau hoiu   --}}
                            <div class="form-group my-3 text-end">

                                <button type="button" class="btn btn-danger" id="add_question">
                                    Thêm câu hỏi
                                </button>
                            </div>
                            <div class="form-group mb-3">

                            </div>


                        </div>
                    </div>
                    <!-- seo bai viet -->

                </div>

                <!-- cot phai -->
                <div class="col-md-3">
                    <!-- duyet -->
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <label><b>Ngày: </b></label>
                                <?php $ldate = new DateTime(); echo $ldate->format('d-m-Y H:i'); ?>

                        </div>
                        <div class="box-body mt-3">
                            <!-- trang thai -->
                            <div class="">
                                <!-- trang thai -->
                                <div class="form-group">
                                    <b>Trạng thái: </b> <br />
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" type="radio" name="status" id="on" value="on" checked
                                            class="custom-control-input">
                                        <label class="custom-control-label" for="on">Công khai</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" type="radio" name="status" id="off" value="off"
                                            class="custom-control-input">
                                        <label class="custom-control-label" for="off">Khóa</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <!-- danh muc -->
                    <div class="box box-danger mt-3">
                        <div class="box-header with-border">
                            Danh mục
                        </div>
                        <div class="box-body">
                             <select name="type" class="form-select">
                                <option value="">Trống</option>
                                @foreach($cat_list as $cat)
                                    <option value="{{$cat->id}}">{{$cat->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                      <!-- tag -->
                    <div class="box box-danger mt-3">
                        <div class="box-header with-border">
                            Tag  (mỗi tag cách nhau bằng dấu phẩy )
                        </div>
                        <div class="box-body">
                            <textarea name="tag" class="form-control" >{{$video->name}}</textarea>
                        </div>
                    </div>
                    <hr>

                      <!-- Ảnh đại diện -->
                      <div class="box box-danger mt-3">
                        <div class="box-header with-border">
                            Ảnh đại diện
                        </div>
                        <div class="box-body">
                            {{F_input_image($video->img,'img','new_news',asset('images/video/'.Auth::user()->id))}}
                        </div>
                    </div>


                </div>
            </div>
            <div class="button_action">
                <button type="submit" name="save_list" class="btn btn-primary" value="on">
                    Lưu
                </button>
                <button type="submit" name="save_new" class="btn btn-primary" value="on">
                    Lưu và thêm mới
                </button>
                <button type="submit" name="save_edit" class="btn btn-primary" value="on">
                    Lưu và xem lại
                </button>
                <a href="{{asset('admin/video')}}" class="btn btn-danger">Quay lại</a>
            </div>
        </form>

        @include('Video::add_question')


        <script>
            //sua cau hoi
            $('.edit_question').click(function(event) {
                edit_question.bind($(this))();
            });
            $('.question_list_append').on('click','.edit_question',function(event) {
                edit_question.bind($(this))();
            });

            function edit_question(){
                $('#addQuestionModal').modal('show');
                clear_content_question()
                //add noi dung
                var question_id = $(this).attr('data-id');
                var question_key = $(this).attr('data-key');
                var question = $(this).attr('data-question');
                var question_type = $(this).attr('data-question_type');
                var answer_assay = $(this).attr('data-question_assay');
                var time_display = $(this).attr('data-time_display');
                var question_multiple = $(this).attr('data-question_multiple');
                var answers_incorrectly = $(this).attr('data-answers_incorrectly');
                var watch_form_second = $(this).attr('data-watch_form_second');

                $("input[name=question_id]").val(question_id);
                $("input[name=question_key]").val(question_key);
                $("input[name=question]").val(question);
                $('.question_type').val(question_type);
                $('.time_display').val(time_display);
                $('.answers_incorrectly').val(answers_incorrectly);
                $('.watch_form_second').val(watch_form_second);
                $('.question_type').attr('disabled','disabled');

                if(question_type == 'multiple-choice'){
                    $('.multiple-choice').css('display', 'block');
                    $('.essay').css('display', 'none');

                    // add danh sach cau hoi
                    var qm_split = question_multiple.split(' || ');
                    // go bo input mac dinh
                     $.each(qm_split, function(key, value){
                        // tach gia tri dung
                        value_split = value.split('|');
                        var edit_check = '';
                        if(value_split[1] == 'true'){
                             edit_check = 'checked';
                             edit_check_first = true;
                        }else{
                            edit_check = '';
                            edit_check_first = false;
                        }
                        var key = key+1;
                        if(key == 1){
                            $('.answer_choice_1').val(value_split[0]);
                            $('.answer_right_1').prop('checked', edit_check_first);
                        }else if(key > 1){
                            $( ".append" ).append( '<div class="row row-answer row-'+key+'">'+
                                    '<div class="col-md-10">'+
                                        '<div class="input-group mb-3">'+
                                            '<div class="input-group-text">'+
                                            '<input '+edit_check+' class="form-check-input mt-0 answer_right " data-key="'+key+'" type="checkbox" name="answer_right[]" value="" aria-label="Checkbox for following text input">'+
                                            '</div>'+
                                            '<input type="text" class="form-control answer_choice answer_choice_'+key+'" value="'+value_split[0]+'" data-key="'+key+'" data-right="false" answer_choice[] aria-label="Text input with checkbox" required>'+
                                        '</div>'+
                                ' </div>'+

                                    '<div class="col-md-2">'+
                                        '<button class="btn-delete btn btn-danger w-100" type="button" data-row="row-'+key+'">Xóa</button>'+
                                    '</div>'+
                                '</div>' );
                            }

                    });


                }else if(question_type == 'essay'){
                    $('.multiple-choice').css('display', 'none');
                    $('.essay').css('display', 'block');
                    $("input[name=answer_essay]").val(answer_assay);
                }else if(question_type == 'button'){
                    $('.multiple-choice').css('display', 'none');
                    $('.essay').css('display', 'none');

                }
            }

            //xoa

            $('.delete_question').click(function(event){
                delete_question.bind($(this))();
            });
            $('.question_list_append').on('click','.delete_question',function(event) {
                delete_question.bind($(this))(event);
            });
            function delete_question(){
                var question_id = $(this).attr('data-id');
                var question_key = $(this).attr('data-key');
                var url = '{{asset("admin/question/del/")}}/'+question_id;
                $.get( url ,  function(result) {
                    $('.row-question-'+question_key).remove();
                    $('.question_list_append').on('.row-question-'+question_key).remove();
                });
            }


            // them cau hoi
            $('#add_question').click(function() {
                clear_content_question()

                $('#addQuestionModal').modal('show');

            })

            function clear_content_question(){
                $("input[name=question_id]").val('');
                $("input[name=time_display]").val('');
                $("input[name=question]").val('');
                $(".answer_choice_1").val('');
                $('.append').empty();
            }
        </script>

    </section>
    <!-- /.content -->
</div>

@endsection
