<div class="row">
        <div class="col-md-6">
        <a href="{{asset('admin/student?course_id='.$course_id)}}" class="btn btn-primary btn-sm">Quay lại</a>
        <a href="{{asset('admin/student/import?course_id='.$course_id)}}" class="btn btn-danger btn-sm">Thêm học viên</a>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{asset('admin/student?course_id='.$course_id)}}" class="btn btn-danger btn-sm">Danh sách học viên</a>

        <a href="{{asset('admin/student_group?course_id='.$course_id)}}" class="btn btn-primary btn-sm">Danh sách nhóm</a>
        <a href="{{asset('admin/discipline?course_id='.$course_id)}}" class="btn btn-primary btn-sm">Bảng kỷ luật</a>
        <a href="{{asset('admin/learningRoadmap/lesson?course_id='.$course_id)}}" class="btn btn-primary btn-sm">Lộ trình</a>
        <a href="{{asset('admin/slideCourse?course_id='.$course_id)}}" class="btn btn-primary btn-sm">Slide</a>
        <a href="{{asset('admin/student/bao_luu?course_id='.$course_id)}}" class="btn btn-primary btn-sm">Bảo lưu</a>
    </div>

</div>
