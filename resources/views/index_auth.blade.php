<!doctype html>
<html lang="en" style="height: 100%;">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Đăng nhập</title>
    <link rel="stylesheet" href="{{ asset('style/css/style_login.css') }}">
    <script src="{{asset('style/fontend/js/jquery-3.3.1.min.js')}}"></script>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous"> -->
    <link rel="stylesheet" href="{{ asset('style/bootstrap-5-1-3/bootstrap.css') }}">
</head>

<body style="height: 100%;display: flex;-ms-flex-align: center;align-items: center;padding-bottom: 40px; background-color: #f5f5f5; background-color:#1a405a; background-size: 100% 100%;" >
    @yield('content')
 </body>

</html>
