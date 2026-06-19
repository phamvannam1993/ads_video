<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
   <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
   <title>{{$title}}</title>

   <script src="{{asset('style/js/jquery-3.3.1.min.js')}}"></script>
   <script src="{{asset('style/js/jquery-ui.js')}}"></script>

   <script src="{{asset('style/js/jquery.nestable.js')}}"></script>
   <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous"> -->
   <link rel="stylesheet" href="{{ asset('style/bootstrap-5-1-3/bootstrap.css') }}">
   {{-- tinymce  --}}
   <script src="{{ asset('tinymce/js/tinymce/tinymce.min.js')}}"></script>
   <link rel="stylesheet" href="{{ asset('style/admin/style.css') }}">
   <link rel="stylesheet" href="{{ asset('style/admin/menu.css') }}">
   <!-- time date data -->
   <link rel="stylesheet" href="{{ asset('style/timepicker/timepicker.css') }}">
   <link rel="stylesheet" href="{{ asset('style/datepicker/datepicker.min.css') }}">
   <link rel="stylesheet" href="{{ asset('style/select_search/bootstrap-select.css') }}">
   {{-- fontawesome --}}
   <link rel="stylesheet" href="{{ asset('style/fontawesome/css/all.css') }}">

   <script src="{{asset('style/datepicker/datepicker.min.js')}}"></script>
   <script src="{{asset('style/timepicker/timepicker.js')}}"></script>
   <script src="{{asset('style/money/simple.money.format.js')}}"></script>

   <style>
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
        .AvoBold {
            font-family: AvoBold;
        }
   </style>
</head>
<body class="">
    <div class="wrapper">
        @include('admin/top')
             @yield('content')
        @include('admin/footer')
     </div>
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script> -->
    <!-- <script src="{{asset('style/bootstrap-5-1-3/bootstrap.bundle.js')}}"></script> -->
    <script src="{{asset('style/bootstrap-5-1-3/bootstrap.js')}}"></script>
    <script src="{{asset('style/select_search/bootstrap-select.js')}}"></script>
    <script src="{{asset('style/fontawesome/js/all.js')}}"></script>
</body>
</html>
