<table class="table table-striped table-hover">
    <thead>
    <tr>
        <th>STT</th>
        <th>Gia đình</th>
        <th>Mã học viên</th>
        <th>Học viên</th>
        <th>SĐT</th>
        <th>Email</th>
        <th>Giới tính</th>
        <th>Ngày sinh</th>
        <th>Nhóm zalo</th>
    </tr>
</thead>
    @if(count($user_course_list) > 0)
        @foreach($user_course_list as $key_w => $val)
            @if(isset($val -> f_user))
                <tr>
                    <td class="">{{$key_w+1}}</td>
                    <td>
                        <?php
                            $group_name = '';
                            $link_zalo = '';
                            $group_user_name_DB = App\Model\M_user_student_group::where('user_id', $val->user_id)->where('course_id',$course->id)->first();
                
                            if($group_user_name_DB){
                                $group_name_DB = App\Model\M_student_group::where('id', $group_user_name_DB->student_group_id)->first();
                                $group_name = $group_name_DB->group_name;
                                $link_zalo = $group_name_DB -> link_zalo;
                            }
                        ?>
                        {{$group_name}}
                    </td>
                    <td>
                        <?php echo $val -> f_user -> code ?>
                    </td>
                    <td>
                        <?php echo $val -> f_user -> name ?>
                    </td>
                    <td class="" >
                        <?php echo $val -> f_user -> tel ?>
                    </td>
                    <td class="" >
                        <?php echo $val -> f_user ->email ?>
                    </td>
                    <td class="" >
                        @if(isset($val -> f_user ->sex))
                            @if($val -> f_user ->sex  == 'nam')
                                Nam
                            @endif
                            @if($val -> f_user ->sex  == 'nu')
                                Nữ
                            @endif
                        @endif
                    </td>
                
                    <td class="" >
                        <?php 
                        
                            if(isset($val -> f_user->birthday )){
                                $date_birthday = date_create($val -> f_user->birthday);
                                echo date_format($date_birthday,'d-m-Y');
                            }
                        ?>
                    </td>           
                    <td>
                        <?php 
                            echo $link_zalo; 
                        ?>
                    </td>
                </tr>
            @endif
        @endforeach
    @else 
       <tr>
        <td colspan="9">Danh sách trống</td>
       </tr>              
    @endif
</table>
