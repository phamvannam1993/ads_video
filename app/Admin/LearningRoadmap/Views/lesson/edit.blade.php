@extends('admin.index')
@section('content')
    <div class="container-fluid">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <a href="{{asset('admin/learningRoadmap/lesson?learning_roadmap_id='.$learning_roadmap_id.'&course_id='.$course_id)}}" class="btn btn-primary btn-sm">Quay lại</a>
         </section>
        @include('admin/alert')
        <section class="content my-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="box-body">
                        <form action="{{asset('admin/learningRoadmap/lesson/edit/'.$lesson->id)}}" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                            <input type="hidden" name="learning_roadmap_id" value="{{$learning_roadmap_id}}">
                            <input type="hidden" name="course_id" value="{{$course_id}}">

                            <div class="row">
                                <div class="col-md-4">
                                    <!-- ten danh muc -->
                                    <div class="form-group mb-3">
                                        <label>Tên bài học (Ví dụ Bài 1: Cảm xúc là gì)</label>
                                        <input type="text" class="form-control"  name="name"  value="{{$lesson->name}}">
                                    </div>
                                    
                                    <div class="form-group mb-3">
                                        <label for="name_group_seo">Mô tả ngắn</label>
                                        <textarea class="form-control" name="des">{{$lesson->des}}</textarea>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label >Thứ tự</label>
                                        <input type="text" class="form-control" name="orderby" value="{{$lesson->orderby}}">
                                    </div>

                                </div>
                                <div class="col-md-8">
                                <div class="form-group row mb-3">
                                        <div class="col-12 fw-bold">Thời gian điểm danh</div>
                                        <div class="col-3">
                                            <label for="name_course">Ngày băt đầu</label>
                                            <input value="<?php  if($lesson -> attendance_ds){$date_attendance_ds = date_create($lesson -> attendance_ds); echo date_format($date_attendance_ds,'d-m-Y');} ?>" type="text" class="form-control attendance_ds" name="attendance_ds" required>
                                            <script>
                                                $('.attendance_ds').datepicker({autoclose: true,  format: 'dd-mm-yyyy'})
                                            </script>
                                        </div>
                                        <div class="col-3">
                                            <label for="name_course">Giờ bắt đầu</label>
                                            <input value="<?php  if($lesson -> attendance_ds){$date_attendance_ds = date_create($lesson -> attendance_ds); echo date_format($date_attendance_ds,'h:mm');} ?>" type="text" class="form-control attendance_ts" name="attendance_ts" required>
                                            <script>
                                                $(document).ready(function(){
                                                    $('.attendance_ts').timepicker({ timeFormat: 'h:mm p' });
                                                });
                                            </script>
                                        </div>
                                        <!-- ket thuc  -->
                                        <div class="col-3">
                                            <label for="name_course">Ngày kết thúc</label>
                                            <input value="<?php  if($lesson -> attendance_de){$date_attendance_de = date_create($lesson -> attendance_de); echo date_format($date_attendance_de,'d-m-Y');} ?>" type="text" class="form-control attendance_de" name="attendance_de" required>
                                            <script>
                                                $('.attendance_de').datepicker({autoclose: true,  format: 'dd-mm-yyyy'})
                                            </script>
                                        </div>
                                        <div class="col-3">
                                            <label for="name_course">Giờ kết thúc</label>
                                            <input value="<?php  if($lesson -> attendance_de){$date_attendance_de = date_create($lesson -> attendance_de); echo date_format($date_attendance_de,'h:mm');} ?>" type="text" class="form-control attendance_te" name="attendance_te" required>
                                            <script>
                                                $(document).ready(function(){
                                                    $('.attendance_te').timepicker({ timeFormat: 'h:mm p' });
                                                });
                                            </script>
                                        </div>

                                    </div>

                                    <hr>
                                    <div class="form-group row mb-3">
                                        <div class="col-12 fw-bold">Thời gian làm bài tập</div>
                                        <div class="col-3">
                                            <label for="name_course">Ngày băt đầu</label>
                                            <input value="<?php  if($lesson -> exercise_ds){$date_exercise_ds = date_create($lesson -> exercise_ds); echo date_format($date_exercise_ds,'d-m-Y');} ?>" type="text" class="form-control exercise_ds" name="exercise_ds" required>
                                            <script>
                                                $('.exercise_ds').datepicker({autoclose: true,  format: 'dd-mm-yyyy'})
                                            </script>
                                        </div>
                                        <div class="col-3">
                                            <label for="name_course">Giờ bắt đầu</label>
                                            <input value="<?php  if($lesson -> exercise_ds){$date_exercise_ds = date_create($lesson -> exercise_ds); echo date_format($date_exercise_ds,'h:mm');} ?>" type="text" class="form-control exercise_ts" name="exercise_ts" required>
                                            <script>
                                                $(document).ready(function(){
                                                    $('.exercise_ts').timepicker({ timeFormat: 'h:mm p' });
                                                });
                                            </script>
                                        </div>
                                        <!-- ket thuc  -->
                                        <div class="col-3">
                                            <label for="name_course">Ngày kết thúc</label>
                                            <input value="<?php  if($lesson -> exercise_de){$date_exercise_de = date_create($lesson -> exercise_de); echo date_format($date_exercise_de,'d-m-Y');} ?>" type="text" class="form-control exercise_de" name="exercise_de" required>
                                            <script>
                                                $('.exercise_de').datepicker({autoclose: true,  format: 'dd-mm-yyyy'})
                                            </script>
                                        </div>
                                        <div class="col-3">
                                            <label for="name_course">Giờ kết thúc</label>
                                            <input value="<?php  if($lesson -> exercise_de){$date_exercise_de = date_create($lesson -> exercise_de); echo date_format($date_exercise_de,'h:mm');} ?>" type="text" class="form-control exercise_te" name="exercise_te" required>
                                            <script>
                                                $(document).ready(function(){
                                                    $('.exercise_te').timepicker({ timeFormat: 'h:mm p' });
                                                });
                                            </script>
                                        </div>

                                    </div>
                                    <hr>
                                    <div class="form-group row mb-3">
                                        <div class="col-12 fw-bold">Thời gian đệ nhị thân</div>
                                        <div class="col-3">
                                            <label for="name_course">Ngày băt đầu</label>
                                            <input value="<?php  if($lesson -> de_nhi_than_ds){$date_de_nhi_than_ds = date_create($lesson -> de_nhi_than_ds); echo date_format($date_de_nhi_than_ds,'d-m-Y');} ?>" type="text" class="form-control de_nhi_than_ds" name="de_nhi_than_ds" required>
                                            <script>
                                                $('.de_nhi_than_ds').datepicker({autoclose: true,  format: 'dd-mm-yyyy'})
                                            </script>
                                        </div>
                                        <div class="col-3">
                                            <label for="name_course">Giờ bắt đầu</label>
                                            <input value="<?php  if($lesson -> de_nhi_than_ds){$date_de_nhi_than_ds = date_create($lesson -> de_nhi_than_ds); echo date_format($date_de_nhi_than_ds,'h:mm');} ?>" type="text" class="form-control de_nhi_than_ts" name="de_nhi_than_ts" required>
                                            <script>
                                                $(document).ready(function(){
                                                    $('.de_nhi_than_ts').timepicker({ timeFormat: 'h:mm p' });
                                                });
                                            </script>
                                        </div>
                                        <!-- ket thuc  -->
                                        <div class="col-3">
                                            <label for="name_course">Ngày kết thúc</label>
                                            <input value="<?php  if($lesson -> de_nhi_than_de){$date_de_nhi_than_de = date_create($lesson -> de_nhi_than_de); echo date_format($date_de_nhi_than_de,'d-m-Y');} ?>" type="text" class="form-control de_nhi_than_de" name="de_nhi_than_de" required>
                                            <script>
                                                $('.de_nhi_than_de').datepicker({autoclose: true,  format: 'dd-mm-yyyy'})
                                            </script>
                                        </div>
                                        <div class="col-3">
                                            <label for="name_course">Giờ kết thúc</label>
                                            <input value="<?php  if($lesson -> de_nhi_than_de){$date_de_nhi_than_de = date_create($lesson -> de_nhi_than_de); echo date_format($date_de_nhi_than_de,'h:mm');} ?>" type="text" class="form-control de_nhi_than_te" name="de_nhi_than_te" required>
                                            <script>
                                                $(document).ready(function(){
                                                    $('.de_nhi_than_te').timepicker({ timeFormat: 'h:mm p' });
                                                });
                                            </script>
                                        </div>

                                    </div>

                                </div>
                                </div>

                            </div>

                            <div class="mt-3">
                                 <button type="submit" class="btn btn-primary">Gửi</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </section>
  </div>
@endsection
