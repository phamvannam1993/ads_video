<style>
    @media only screen and (max-width: 426px) {
        .social_mod img {
            width: 69%;
        }
        .info-more {
            font-size: 11px;
        }
        .footer-img {
            width: 100px;
            height: auto;
        }
    }
</style>
<div class="social mt-4">
   <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="text-center">
                    <div class="fs-1 title-main">
                        Theo dõi AIWOW trên các mạng xã hội
                    </div>
                    <!-- <div class="mt-3">
                        Cập nhật tin tức - bài học mới nhất, lan tỏa giá trị
                        sống tử tế, kết nối cộng đồng 3 GỐC
                    </div> -->
                </div>

            </div>
            <div class="col-md-12">
                <div class="mt-3">

                        <div class="row justify-content-center my-5">
                            <div class="col-md-8">
                                <div class="row">
                                    @foreach($slide_partner as $so)
                                        <div class="col-md-3 col-6">
                                            <div class="social_mod text-center">
                                               <a href="{{$so->link}}">
                                                <img src="{{asset('theme/slide/'.$so->img)}}">
                                               </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
   </div>
</div>

<footer style="padding: 50px 0px !important">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-5" style="padding-right: 5px">
                <div class="text-center"><img src="{{asset('theme/config/'.$config->where('name','img_footer')->first()->value)}}" class="icon-footer"></div>
                <div class="px-4 mt-2">

                    <div class="text-center">
                        <div> Nơi lan tỏa những khóa học & ấn phẩm giúp bạn</div>
                        <div class="hot-text">Sống Sâu Sắc & Có Ý Nghĩa</div>
                        <div>Đào tạo nguồn nhân lực theo 4 vòng tròn đào tạo...</div>
                    </div>


                    <div class="mt-3">
                        <div>
                            Xem thêm BKE trên
                        </div>
                        <div>
                            @foreach($menu_mxh as $val)
                                <a class="i-f-social p-1 mt-3" href="{{asset($val->url)}}">
                                    <img src="{{asset('theme-bke/'.$val->icon)}}" >
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>


            </div>

            <div class="col-md-2 col-7" style="padding-left: 5px">
                <div>
                    <div class="mt-2  hot-text">
                        Khóa học
                    </div>
                    <div class="info-more"  >
                        <ul>
                            @foreach($menu_khoa_hoc as $val)
                                <li><a href="{{asset($val->url)}}">{{$val->name}}</a></li>
                            @endforeach
                        </ul>
                    </div>

                </div>
            </div>
            <div class="col-md-2 col-7" style="padding-left: 5px">
                <div>
                    <div class="mt-2  hot-text">
                        Ấn phẩm
                    </div>
                    <div class="info-more"  >
                        <ul>
                            @foreach($menu_an_pham as $val)
                                <li><a href="{{asset($val->url)}}">{{$val->name}}</a></li>
                            @endforeach

                        </ul>
                    </div>

                </div>
                <div>
                    <div class="mt-2  hot-text">
                        Giới thiệu
                    </div>
                    <div class="info-more"  >
                        <ul>
                            @foreach($menu_gioi_thieu as $val)
                                <li><a href="{{asset($val->url)}}">{{$val->name}}</a></li>
                            @endforeach
                        </ul>
                    </div>

                </div>
            </div>

            <div class="col-md-2 col-7" style="padding-left: 5px">
                <div>
                    <div class="mt-2  hot-text">
                        Hỗ trợ
                    </div>
                    <div class="info-more"  >
                        <ul>
                            @foreach($menu_ho_tro as $val)
                                <li><a href="{{asset($val->url)}}">{{$val->name}}</a></li>
                            @endforeach
                        </ul>
                    </div>

                </div>
                <div>
                    <div class="mt-2 hot-text">
                        Thư viện
                    </div>
                    <div class="info-more"  >
                        <ul>
                            @foreach($menu_thu_vien as $val)
                                <li><a href="{{asset($val->url)}}">{{$val->name}}</a></li>
                            @endforeach
                        </ul>
                    </div>

                </div>
            </div>
            <!-- lien he  -->
            <div class="col-md-3   info-more" >
                <div class="mt-2 hot-text">
                    Liên hệ
                </div>
                <div class="info-more"  >
                    <ul>
                        @foreach($menu_lien_he as $val)
                            <li>  @if($val->icon)<img src="{{asset('theme-bke/'.$val->icon)}}" >@endif {{$val->name}}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="mt-2  hot-text">
                    Tin tức
                </div>
                <div class="info-more"  >
                    <ul>
                        @foreach($menu_tin_tuc as $val)
                            <li><a href="{{asset($val->url)}}">{{$val->name}}</a></li>
                        @endforeach
                    </ul>
                </div>

            </div>
        </div>
    </div>
</footer>
