<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
   @include('layouts.back.css')


  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      @include('layouts.back.nav')
      @include('layouts.back.side')
      @yield('content')

    @include('layouts.back.footer')
    </div>
    <!--end::App Wrapper-->
    @include('layouts.back.js')
    @livewireScripts
  </body>
  <!--end::Body-->
</html>
