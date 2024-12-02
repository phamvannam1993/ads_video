<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>STT</th>
             <th>Học viên</th>
            @foreach($lesson_list as $key => $b)
                <th class="text-center">Buổi {{$key+1}}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($user_course_list as $key_w => $val)
            @if(isset($val -> f_user))
            <tr>
                <td class="">{{$key_w+1}}</td>
 
                <td class="" >
                    <?php echo $val -> f_user ->name ?>
                </td>
                @foreach($lesson_list as $key_c => $lesson)
                    <td class="text-center">
                        <?php
                            $attendance = App\Model\M_attendance::where('user_id',$val->user_id)->where('course_id',$course->id)->where('learning_roadmap_id',$lesson->learning_roadmap_id )->where('lesson_id',$lesson->id )->first();
                        ?>
                        @if($attendance)
                            <img height="30px" src="{{asset('theme/true.svg')}}" />
                        @else
                            <img height="30px" src="{{asset('theme/false.svg')}}" />
                        @endif
                    </td>
                @endforeach
            </tr>
            @endif

        @endforeach
    </tbody>
</table>
