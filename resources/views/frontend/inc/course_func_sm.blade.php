<?php
$func = [
    [
        "icon" => "c-home.svg",
        "icon-hover" => "ch-home.svg",
        "name" => "Khóa học",
        "url" => asset('khoa-hoc/'.$course->id),
        "target" => "",
        "id" => "f_home_course"
    ],
    [
        "icon" => "c-zoom.svg",
        "icon-hover" => "ch-zoom.svg",
        "name" => "Vào Zoom",
        "url" => asset('khoa-hoc/'.$course->id.'/zoom'),
        "target" => "_blank",
        "id" => "f_link_zoom"
    ],
    [
        "icon" => "c-hv.svg",
        "icon-hover" => "ch-hv.svg ",
        "name" => "Danh sách<br />học viên",
        "url" => asset('khoa-hoc/'.$course->id.'/discipline?type_list=student_list'),
        "target" => "",
        "id" => "f_student_list"
    ],
    [
        "icon" => "c-lo-trinh.svg",
        "icon-hover" => "ch-lo-trinh.svg",
        "name" => "Lộ trình<br />học",
        "url" => asset('khoa-hoc/'.$course->id.'/learning-roadmap'),
        "target" => "",
        "id" => "f_study_roadmap"
    ],
    [
        "icon" => "c-list.svg",
        "icon-hover" => "ch-attendance.svg ",
        "name" => "Điểm danh",
        "url" => asset('khoa-hoc/'.$course->id.'/attendance'),
        "target" => "",
        "id" => "f_attendance"
    ],
    [
        "icon" => "c-file.svg",
        "icon-hover" => "ch-file.svg",
        "name" => "Bài tập<br />ngày",
        "url" => asset('khoa-hoc/'.$course->id.'/exercise?type=exercise'),
        "target" => "",
        "id" => "f_test_day"
    ],
    [
        "icon" => "c-slide.svg",
        "icon-hover" => "ch-slide.svg",
        "name" => "Slide<br />buổi học",
        "url" => asset('khoa-hoc/'.$course->id.'/slide'),
        "target" => "",
        "id" => "f_slide"
    ],
    [
        "icon" => "c-video.svg",
        "icon-hover" => "ch-video.svg",
        "name" => "Video live",
        "url" => asset('khoa-hoc/'.$course->id.'/video-live'),
        "target" => "",
        "id" => "f_video_live"
    ],

    [
        "icon" => "c-sos.svg",
        "icon-hover" => "ch-sos.svg",
        "name" => "Hỗ trợ",
        "url" => asset('khoa-hoc/'.$course->id.'/exercise?type=support'),
        "target" => "",
        "id" => "f_support"
    ],
    [
        "icon" => "c-tut.svg",
        "icon-hover" => "ch-tut.svg",
        "name" => "Hướng dẫn<br />học tập",
        "url" => asset('khoa-hoc/'.$course->id.'/huong-dan'),
        "target" => "",
        "id" => "f_tut"
    ],
    [
        "icon" => "c-chung-nhan.svg",
        "icon-hover" => "ch-chung-nhan.svg",
        "name" => "Chứng nhận",
        "url" => asset(''),
        "target" => "",
        "id" => "f_chung_Nhan"
    ],

];
?>
<!-- desktop  -->
<div class="row justify-content-center fun-desktop">
    <div class="col-md-12">
        <div class="row">

            @foreach($func as $key => $val)
            <?php $count_1 = count($func)-1 ?>
                <div class="col request-login @if($key >= 0 &&  $key <  $count_1) padding-right-1 @endif @if($key > 0 &&  $key <= $count_1) padding-left-1  @endif" >@include('frontend/inc/func_sm_mod')</div>
            @endforeach
        </div>
    </div>
</div>
<script>
$(".func-sm-mod").hover(function(){
    var id = $(this).attr("data-id");
    var icon_hover = $(this).attr("data-icon_hover");
    var url = '{{asset("theme")}}/';
    $('.img_'+id).attr("src", url+icon_hover);
}, function(){
    var id = $(this).attr("data-id");
    var icon = $(this).attr("data-icon");
    var url = '{{asset("theme")}}/';
    $('.img_'+id).attr("src", url+icon);
});
</script>


<!-- mobile  -->
<div class="dropdown fun-mobile">
    <img src="{{asset('theme/fun-mobile.svg')}}" data-bs-toggle="modal" data-bs-target="#funModal">

</div>


<!-- Modal -->
<div class="modal fade" id="funModal" tabindex="-1" aria-labelledby="funModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row  p-3">

                @foreach($func as $key => $val)
                <?php $count_1 = count($func)-1 ?>
                    <div class="col-6 request-login" >@include('frontend/inc/func_mod')</div>
                @endforeach
            </div>
      </div>

    </div>
  </div>
</div>
