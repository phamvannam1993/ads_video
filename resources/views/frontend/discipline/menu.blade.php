<ul class="nav nav-pills">
    <li class="nav-item me-2">
        <a class=" @if($type_list == 'student_list') button-yellow @else button-blue @endif" aria-current="page" href="{{asset('khoa-hoc/'.$course->id.'/discipline?type_list=student_list')}}">Danh sách học viên</a>
    </li>
    <li class="nav-item me-2">
        <a class="@if($type_list == 'attendance')  button-yellow @else button-blue @endif" aria-current="page" href="{{asset('khoa-hoc/'.$course->id.'/discipline?type_list=attendance')}}">Điểm danh</a>
    </li>
    <li class="nav-item me-2">
        <a class="@if($type_list == 'exercise')  button-yellow @else button-blue @endif" aria-current="page" href="{{asset('khoa-hoc/'.$course->id.'/discipline?type_list=exercise')}}">Bài tập ngày</a>
    </li>
    <li class="nav-item me-2">
        <a class="@if($type_list == 'challenge')  button-yellow @else button-blue @endif" aria-current="page" href="{{asset('khoa-hoc/'.$course->id.'/discipline?type_list=challenge')}}">Thử thách tuần</a>
    </li>
    <li class="nav-item me-2">
        <a class="@if($type_list == 'de_nhi_phan')  button-yellow @else button-blue @endif" aria-current="page" href="#">Đệ nhị phân</a>
    </li>
</ul>
