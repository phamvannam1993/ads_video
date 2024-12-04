<div class="modal fade" id="result_Modal" tabindex="-1" aria-labelledby="result_ModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="  p-4">
                            <form class="form-signin" action="{{asset('regis-ads')}}" method="POST" >
                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                                @include('alert')
                            <div>
                           
                                <div class="text-center">
                                    <img src="{{asset('theme/qua.jpg')}}" >
                                </div>
                                <div class=" my-4">
                                    @include('frontend/video/inc_point')   
                                </div>
                                <div class="mess_end text-center my-4">
                                    <?php 
                                        $point_knowledge = Auth::user()->point_knowledge ;
                                        $point_deepview = Auth::user()->point_deepview;
                                        $user_point_total = $point_knowledge+$point_deepview;
                                    ?>
                                    @if($user_point_total >= $tong_diem)
                                        Bạn đã hoàn thành xuất sắc video. <br>
                                        Bạn đã được tặng <span class="text-danger">50,000đ</span> <br>
                                        Đăng ký tài khoản ngay để nhận phần thưởng!<br>
                                    @else 
                                        Bạn gần đạt được phần thưởng.<br>
                                        Hãy chơi lại để nhận<br>
                                        phần thưởng <span class="text-danger">50,000đ</span><br>

                                    @endif
                                </div>
                            </div>
                            <div class="modal-footer row">
                                <div class="row">
                                    <div class="col-6">
                                        <a href="{{asset('')}}" class="btn btn-light">Bỏ qua</a>
                                    </div>
                                    <div class="col-6 text-end">
                                        <a href="{{asset('')}}" class="btn btn-warning">Chơi lại ngay</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
            </div>
        </div>
    </div>