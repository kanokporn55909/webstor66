 <!DOCTYPE html>

<!--
 // WEBSITE: https://themefisher.com
 // TWITTER: https://twitter.com/themefisher
 // FACEBOOK: https://www.facebook.com/themefisher
 // GITHUB: https://github.com/themefisher/
-->

<html lang="en">

<head>
    <meta charset="utf-8">
    <title>NewsBit - News Magazine Newspaper HTML Template</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewp<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'My Website')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('front/plugins/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front/plugins/slick/slick.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front/css/style.css') }}">

    @yield('head') <!-- สำหรับ CSS หรือ meta เพิ่มเติม -->
</head>
<body>

    <!-- Header / Navigation -->
    @include('layouts.front.nav')

    <!-- เนื้อหาหลัก -->
    <div class="container py-5">
        @yield('content')
    </div>

    <!-- Footer -->
    @include('layouts.front.footer')

    <!-- JS -->
    <script src="{{ asset('front/plugins/jquery/jquery.js') }}"></script>
    <script src="{{ asset('front/plugins/bootstrap/bootstrap.min.js') }}"></script>
    <script src="{{ asset('front/plugins/slick/slick.min.js') }}"></script>
    <script src="{{ asset('front/js/script.js') }}"></script>

    @yield('scripts') <!-- JS เฉพาะหน้า -->
</body>
</html>
ort" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- theme meta -->
    <meta name="theme-name" content="newsbit" />
    @include('layouts.front.css')


</head>
<body>

@include('layouts.front.nav')

<div class="py-30"></div>

@yield('content')

<div class="py-40"></div>

@include('layouts.front.footer')


@include('layouts.front.js')

</body>
</html>
