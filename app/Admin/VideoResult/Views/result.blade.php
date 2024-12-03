@extends('admin.index')
@section('content')
<div class="container-fluid">
    <!-- Content Header (Page header) -->

    @include('admin/alert')
    <!-- Main content -->
    <section class="content">
        <a href="{{asset('admin/video_result?course_id='.$course_id)}}" class="btn btn-sm btn-primary">Quay lại</a>

        <div class="text-danger">
             <div class="alert_success"></div>
        </div>
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="box">

                    <div class="box-body table-responsive no-padding">
                        <form action="{{asset('admin/student/action')}}" method="POST">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                            <table class="table table-hover">
                                <tr>
                                    <th>STT</th>
                                    <th>
                                        Loại
                                    </th>
                                    <th>
                                        Câu hỏi
                                    </th>
                                    <th>
                                        Trả lời
                                    </th>
                                   
                                    <th class="text-center">
                                        Điểm
                                    </th>
                                    <th class="text-center">
                                       Ngày
                                    </th>
                                </tr>
                                @if(count($question_list) != 0)
                                @foreach($question_list as $key => $val)
                                <tr>
                                    <td>{{$key+1}}</td>
                                  
                                    <!-- cot tieu de -->
                                    <td class="">
                                         <b>{{$val->type}}</b>
                                    </td>
                                   
                                    <td class="">
                                        <div>{{$val->name}}</div>
                                        
                                        <div>
                                            <?php 
                                                $answer_list = App\Model\M_answer::where('question_id',  $val->id)->get();
                                            ?>
                                            @if($val->question_type == 'choice')
                                                @foreach($answer_list as $an)
                                                    <div>
                                                        - {{$an->name}}
                                                        @if($an->right_answer == 'true')
                                                        (Câu đúng)
                                                        @endif
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                    </td>
                                    <!-- cau tra loi  -->
                                    <td>
                                        
                                            <?php 
                                                $user_point_list = App\Model\M_user_point::where('question_id', $val->id)->get();
                                                foreach($user_point_list as $ky => $upl){
                                                    $answer_name_where =  $answer_list->where('id', $upl->answer_id)->first();
                                                    if(isset($answer_name_where->name)){
                                                    ?>
                                                        <div>
                                                            Lần {{$ky+1}}: {{$answer_name_where->name}}
                                                            
                                                            @if($upl->right_anwser == 'true')
                                                                (Câu đúng)  | 
                                                               
                                                                Điểm: {{$upl->point_knowledge}}
                                                            @endif
                                                        </div>
                                                    <?php
                                                    }
                                                }
                                                
                                            ?>
                                    </td>
                                    <td>
                                      
                                    </td>
                                    
                        
                                    <td class="text-center">
                                         
                                    </td>
                                     <!-- cot ngay dang  -->
                                     <td class="text-center">
                                        <?php
                                            $date = date_create($val -> created_at);
                                            echo date_format($date,'d/m/Y').'<br />';
                                            echo date_format($date,'H:i:s');
                                        ?>
                                    </td>
                                 </tr>

                                @endforeach
                                @else
                                <tr>
                                    <td colspan="11" class="text-center">
                                        <h6>Trống</h6>
                                    </td>
                                </tr>
                                @endif
                            </table>
 
                        </form>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer clearfix">
                        {{$question_list->appends(request()->input()) ->links()}}
                    </div>
                    <script language="JavaScript">
                        function toggle(source) {
                            checkboxes = document.getElementsByName('check[]');
                            for (var i = 0, n = checkboxes.length; i < n; i++) {
                                checkboxes[i].checked = source.checked;
                            }
                        }

                    </script>
                </div>

                <!-- /.box -->
            </div>
        </div>
    </section>
   
</div>
@endsection
