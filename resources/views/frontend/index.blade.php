<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
   <meta name="viewport" content="width=device-width, minimum-scale=1, maximum-scale=1">
   <title>{{$title}}</title>
   <meta name="description" content="@if(isset($des)){{$des}}@endif" />
   <meta name="keywords" content="{{$key}}" />

   <meta property="og:title" content="{{$title}}" />
   <meta property="og:description" content="@if(isset($des)){{$des}}@endif" />
   <meta property="og:image" content="" />
   <meta property="og:image:width" content="630"/>
    <meta property="og:image:height" content="315"/>
   <meta content="INDEX, FOLLOW" name="robots" />
   <meta name="copyright" content="" />
   <meta name="author" content="" />
   <meta http-equiv="audience" content="General" />
   <meta name="resource-type" content="Document" />
   <meta name="distribution" content="Global" />
   <meta name="revisit-after" content="1 days" />
   <meta name="generator" content="" />
   <meta property="og:site_name" content="Thiết kế wwebsite" />
   <meta property="og:type" content="website" />


   <script src="{{asset('style/js/jquery-3.3.1.min.js')}}"></script>
    <link rel="stylesheet" href="{{ asset('style/bootstrap-5-1-3/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('style/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('style/fontawesome/css/all.css') }}">
    <link rel="stylesheet" href="{{ asset('style/timepicker/timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('style/datepicker/datepicker.min.css') }}">
    <script src="{{asset('style/datepicker/datepicker.min.js')}}"></script>


    <style>
        @font-face {
            font-family: SVN-Volte-Rounded-Regular;
            src: url('{{asset("style/font/SVN-Volte-Rounded-Regular.ttf")}}');
        }
        @font-face {
            font-family: SVN-Volte-Rounded-Bold;
            src: url('{{asset("style/font/SVN-Volte-Rounded-Bold.ttf")}}');
        }
        @font-face {
            font-family: SVN-Volte-Rounded-SemiBold;
            src: url('{{asset("style/font/SVN-Volte-Rounded-SemiBold.ttf")}}');
        }
        @font-face {
            font-family: Avo;
            src: url('{{asset("style/font/Avo.ttf")}}');
        }
        @font-face {
            font-family: AvoBold;
            src: url('{{asset("style/font/AvoBold.ttf")}}');
        }
        @font-face {
            font-family: AvoBold_Italic;
            src: url('{{asset("style/font/AvoBold_Italic.ttf")}}');
        }
        @font-face {
            font-family: AvoItalic;
            src: url('{{asset("style/font/AvoItalic.ttf")}}');
        }
    </style>
    <!-- fb share  -->
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v21.0&appId=3322127544688365"></script>
     <!-- fb share  -->

     <style>
        #bgr {
            background-image: url({{asset('/theme/bg-r.png')}});

        }
        #btbg {
            background-image: url({{asset('/theme/bg-n.png')}});

        }
        #btbg2 {
            background-image: url({{asset('/theme/bg-n2.png')}});

        }
    </style>
</head>
<body class="  " >

    <div class="main " >
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="body-video radius-20">
                        <div class="row justify-content-center">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <div><a href="{{asset('')}}"><img src="{{asset('theme/logo.png')}}" height="60px"></a></div>

                                </div>
                            </div>
                        </div>

                        @yield('content')

                        <div class="footer2454" @if(isset($hide_footer)) style="display: none" @endif>
                            <div class="row justify-content-center text-white">
                                <div class="col-auto" style="padding-right: 3px">
                                    <div><a href="{{asset('')}}"><img src="{{asset('theme/logo.png')}}" height="50px"></a></div>
                                </div>
                                <div class="col-auto text-center" style="padding-left: 3px">
                                    Công ty Cổ phần Tập đoàn Cung ứng nguồn nhân lực JHL Việt Nam <br>
                                    41 Lê Hồng Phong, Điện Biên, Ba Đình, Hà Nội.
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>


        </div>




    </div>


        <script>

            $(function(){
                if(window.location.hash) {
                    var hash = window.location.hash;
                    $(hash).modal('toggle');
                }
            });


        </script>


      <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script> -->
      <script src="{{asset('style/bootstrap-5-1-3/bootstrap.js')}}"></script>
      <script src="{{asset('style/fontawesome/js/all.js')}}"></script>
</body>
</html>

