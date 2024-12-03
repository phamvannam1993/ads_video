@extends('admin.index')
@section('content')
<div class="container-fluid">
    <!-- Content Header (Page header) -->

    @include('admin/alert')
    <!-- Main content -->
    <section class="content">
  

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

                                          Câu hỏi
                                     </th>
                                    <th>
                                        Loại
                                    </th>
                                    <th>
                                        Trả lời
                                    </th>
                                     
                                    <th class="text-center">
                                         Đúng / Sai
                                    </th>
                                    <th class="text-center">
                                        Điểm
                                    </th>
                                </tr>
                                @if(count($student_point) != 0)
                                @foreach($student_point as $key => $val)
                                <tr>
                                    <td>{{$key+1}}</td>

                                    <!-- cot tieu de -->
                                    <td class="">
                                        <?php 
                                            $question = App\Model\M_question::where('id', $val->question_id)->first();
                                            $question_name = '';
                                            if($question){
                                                $question_name = $question->name;
                                            }
                                        ?>
                                        {{$question_name}}
                                    </td>
                                    <td class="">
                                       {{$val->email}}
                                   </td>
                                    <td class="">
                                       {{$val->email_2}}
                                   </td>
                                    
                                    <!-- cot ngay dang  -->
                                    <td class="text-center">
                                        <?php
                                            $date = date_create($val -> created_at);
                                            echo date_format($date,'d/m/Y').'<br />';
                                            echo date_format($date,'H:i:s');
                                        ?>
                                    </td>
                                    <td class="text-center">
                                       <a href="{{asset('admin/video_result/result?user_id='.$val->id)}}">Kết quả</a>
                                    </td>
                                    <td class="text-center">
                                         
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
                        {{$student_point->appends(request()->input()) ->links()}}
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
