<div class="modal fade" id="result_Modal" tabindex="-1" aria-labelledby="result_ModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content" id="bgr">
                <div class="modal-body">
                    <div class="  p-4">
                            <form class="form-signin" action="{{asset('regis-ads')}}" method="POST" >
                            <input type="hidden" name="_token" value="{{csrf_token()}}">

                            <div id="score_table">
                                <div class="text-center SVN-Volte-Rounded-Bold">
                                    Chúc mừng bạn đã tập trung xem xong video
                                </div>
                                <?php
                                    $point_knowledge = Auth::user()->point_knowledge ;
                                    $point_deepview = Auth::user()->point_deepview;
                                    $user_point_total = $point_knowledge+$point_deepview;
                                    $price = 0;
                                    if($user_point_total >= 30 && $user_point_total < 60){
                                        $price = 10000;
                                    }
                                    if($user_point_total >= 60 && $user_point_total < 80){
                                        $price = 20000;
                                    }
                                    if($user_point_total >= 80 && $user_point_total < 100){
                                        $price = 50000;
                                    }
                                    if($user_point_total >= 100 ){
                                        $price = 100000;
                                    }
                                ?>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="text-center bg-yellow-nhat radius-15 SVN-Volte-Rounded-Bold py-1">
                                            <div>Số điểm bạn đạt được:</div>
                                            <div class="score"><span class="text-danger">{{$user_point_total}}</span>/{{$tong_diem}}</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-center bg-yellow-nhat radius-15 SVN-Volte-Rounded-Bold py-1">
                                            <div>Quy đổi thành tiền:</div>
                                            <div class="score"><span class="text-danger">{{number_format($price)}}</span> <span class="dong">đ</span></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mess_end text-center my-2">

                                    @if($user_point_total >= $tong_diem)
                                        Bạn đã hoàn thành xuất sắc video. <br>
                                        Bạn đã được tặng <span class="text-danger">50,000đ</span> <br>
                                     @else
                                        Hãy chơi lại để nhận<br>
                                        phần thưởng <span class="text-danger">50,000đ</span><br>

                                    @endif
                                </div>
                            </div>
                            <div class="modal-footer row">
                                <div class="row">

                                    @if($user_point_total >= 100)
                                        <div class="col-6 text-center">
                                            <a href="{{asset('vq#nhan_thuong_Modal')}}" class="btn text-white"  id="btbg">NHẬN THƯỞNG NGAY</a>
                                        </div>
                                    @elseif($user_point_total < 30)

                                        <div class="col-12 text-center">
                                            <a href="{{asset('vq')}}" class="btn text-white"  id="btbg">XEM LẠI VIDEO</a>
                                        </div>
                                    @else
                                        <div class="col-6">
                                            <a href="{{asset('vq#nhan_thuong_Modal')}}" class="btn text-white"  id="btbg">NHẬN THƯỞNG</a>
                                        </div>
                                        <div class="col-6 text-end">
                                            <a href="{{asset('vq')}}" class="btn text-white"  id="btbg">XEM LẠI VIDEO</a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
