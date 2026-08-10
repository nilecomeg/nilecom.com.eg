<!DOCTYPE html>
<html>
  <head>
    <!-- Meta Tags -->
    @yield('mata')
    <!-- Site Title -->
    <title>@yield('title')</title>
    <!-- Favicon -->
    <link rel="icon" href="{{asset('vendors/site/EN/images/favicon.png')}}" type="image/x-icon">
    @yield('styles')
  </head>

  <body>
        @include('admin.layouts.sidebar')
        @include('admin.layouts.header')
        <div class="br-mainpanel @if(Route::currentRouteName()=='admin.profile') br-profile-page @endif">
          @yield('content')
          @include('admin.layouts.footer')
        </div>
      @yield('scripts')
      <script type="text/javascript">
        /* Nice Scroll */
        $(document).ready(function() {
            "use strict";
            $("html").niceScroll({
                scrollspeed: 0.0001,
                mousescrollstep: 35,
                cursorwidth: 5,
                cursorcolor: '#000',
                cursorborder: 'none',
                background: 'rgb(0 0 0 / 21%)',
                cursorborderradius: 3,
                autohidemode: false,
                cursoropacitymin: 0.1,
                cursoropacitymax: 1,
                zindex: "999",
                horizrailenabled: false
            });
        });
    </script>
  </body>

</html>