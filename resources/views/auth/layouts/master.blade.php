<!DOCTYPE html>
<html lang="en">
    <head>
        @yield('meta')
        <!-- Site Title -->
        <title>@yield('title')</title>
        <!-- Favicon -->
        <link rel="icon" href="{{asset('vendors/site/img/icon.png')}}" type="image/x-icon">
        @yield('styles')
    </head>

    <body>
        @include('site.layouts.header')
        @yield('content')
        @include('site.layouts.footer')
        @yield('scripts') 
        <script src="{{asset('vendors/toastr/toastr.min.js')}}"></script>
        <script type="text/javascript">
            $(document).ready(function() {
                $('#login_form').on('submit', function(event){
                    event.preventDefault();
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url:"{{ route('login') }}",
                        method:"POST",
                        data:new FormData(this),
                        dataType:"json",
                        cache: false,
                        contentType : false,
                        processData: false,
                        success:function(data)
                        {
                            toastr.success(data.original.data.message, 'Success!', {timeOut: 5000});
                            window.location.href = "{{URL::to('/')}}";
                        },
                        error: function(data) { 
                            var error = data.responseJSON.errors;
                            $.each(error, function(k, v) {
                                toastr.error(v, 'Error!', {timeOut: 5000});
                            });
                        } 
                    })
                });

            });
        </script>
        <script type="text/javascript">
            $(document).ready(function() {
                $('#register_form').on('submit', function(event){
                    event.preventDefault();
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url:"{{ route('register') }}",
                        method:"POST",
                        data:new FormData(this),
                        dataType:"json",
                        cache: false,
                        contentType : false,
                        processData: false,
                        success:function(data)
                        {
                            toastr.success(data.original.data.message, 'Success!', {timeOut: 5000});
                            window.location.href = "{{URL::to('/')}}";
                        },
                        error: function(data) { 
                            var error = data.responseJSON.errors;
                            $.each(error, function(k, v) {
                                toastr.error(v, 'Error!', {timeOut: 5000});
                            });
                        } 
                    })
                });
            });
        </script>
    </body>
</html>