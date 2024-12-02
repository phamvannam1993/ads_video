@extends('admin.index')
@section('content')
<div class="container-fluid">
    <!-- Content Header (Page header) -->

    @include('admin/alert')
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <a href="{{asset('/admin/exercise/result/'.$exercise->id)}}" class="btn btn-primary">Quay lại</a>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-12">
                @if(count($question_list) != 0)
                    @foreach($question_list as $key => $val)
                        <div class="result_view">
                            <div class="">
                                <b>Câu {{$key+1}}: {{$val->name}}</b>
                            </div>
                            <div>
                                Câu trả lời:
                            </div>
                            <div>
                                <?php
                                    $result = '';
                                    $result_db = App\Model\M_exercise_result::where('question_id', $val -> id)->where('user_id', $user_id)->first();
                                    if($result_db){
                                        if($val -> question_type == 'choice'){
                                            $answer = App\Model\M_exercise_answer::where('question_id', $val -> id)->where('id', $result_db->result)->first();
                                            if($answer){
                                                $result = $answer->name;
                                            }

                                        }
                                        if($val -> question_type == 'essay'){
                                            $result = $result_db->result;
                                        }
                                        if($val -> question_type == 'img'){
                                            $url = asset('media/'. $user_id.'/img/exercise_reply/'.$result_db->result);
                                            $result = '<img src="'.$url.'" height="200px" />';
                                        }
                                        if($val -> question_type == 'video'){
                                            $url = asset('media/'. $user_id.'/video/exercise_reply/'.$result_db->result);
                                            $result = '<video width="320" height="240" controls><source src="'.$url.'" type="video/mp4"></video>';
                                        }
                                    }
                                ?>

                                <div class="my-3">
                                    <?php echo html_entity_decode($result) ?>
                                </div>
                            </div>
                            <hr>
                        </div>
                    @endforeach
                @endif

            </div>
        </div>
    </section>
    <!-- /.content -->
</div>
@endsection
