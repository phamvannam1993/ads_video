<table class="table table-striped table-hover">
    <thead>
    <tr>
        <th>STT</th>
        <th>Học viên</th>
        @foreach($exercise_list as $key => $b)
            <th class="text-center">Ngày <br /> @if($b->deadline){{$b->deadline}}@else{{'Cập nhật'}}@endif</th>
        @endforeach
    </tr>
</thead>
    @foreach($user_course_list as $key_w => $val)
        @if(isset($val -> f_user))
            <tr>
                <td class="">{{$key_w+1}}</td>

                <td class="" >
                    <?php echo $val -> f_user ->name ?>
                </td>
                @foreach($exercise_list as $key_c => $exercise)
                    <td class="text-center">
                        <?php
                            $result = App\Model\M_exercise_result::where('user_id',$val->user_id)->where('course_id',$course->id)->where('exercise_id',$exercise->id)->first();
                        ?>
                        @if($result)
                            <img height="30px" src="{{asset('theme/true.svg')}}" />
                        @else
                            <img height="30px" src="{{asset('theme/false.svg')}}" />
                        @endif
                    </td>
                @endforeach
            </tr>
@endif
    @endforeach
</table>
