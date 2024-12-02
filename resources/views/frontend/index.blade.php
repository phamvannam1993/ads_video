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
</head>
<body class="  " >

      @include('frontend/layout/menu')
      @yield('content')
      @include('frontend/layout/footer')
      @if(!Auth::user())
        <script>
            $('.request-login').click(function(event) {
                let text = "Bạn vui lòng đăng nhập để xem video";
                if (confirm(text) == true) {
                    event.preventDefault();
                    var back = $(this).attr("data-link");
                    window.location.href = "{{asset('auth/login')}}?back="+back;
                } else {
                    event.preventDefault();
                 }

            });
        </script>
      @endif

      <!-- thong bao -->
      <div class="modal fade" id="noti_Modal" tabindex="-1" aria-labelledby="noti_ModalLabel" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-body">
                        @if(session('alert'))
                            <div class="text-center px-3">
                                <div class="text-success" style="font-size:80px"><i class="fa-solid fa-circle-check"></i></div>
                                <div class="title-main fs-4">Thành công</div>
                            </div>
                            <div class="text-center p-3 title-main">
                                {{session('alert')}}
                            </div>
                        @endif
                        @if(session('alert_error'))
                            <div class="text-danger text-center fs-4">
                                <div class="text-danger" style="font-size:80px"><i class="fa-solid fa-circle-xmark"></i></div>
                                <div class="text-center p-3">
                                    {{session('alert_error')}}
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer text-center">
                        <a href="{{url()->current()}}" class="btn btn-secondary" >Ok</a>
                    </div>
                </div>
            </div>
        </div>
        @if(session('alert') or session('alert_error'))
            <script>

                $(function(){
                    if(window.location.hash) {
                        var hash = window.location.hash;
                        $(hash).modal('toggle');
                    }
                });


            </script>
        @endif

      <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script> -->
      <script src="{{asset('style/bootstrap-5-1-3/bootstrap.js')}}"></script>
      <script src="{{asset('style/fontawesome/js/all.js')}}"></script>
</body>
</html>
