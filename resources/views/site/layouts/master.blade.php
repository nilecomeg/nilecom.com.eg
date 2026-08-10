<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US">
    <head>
        @yield('meta')
        <!-- Site Title -->
        <title>@yield('title')</title>
		<!-- Template Favicon & Icons Start -->
		<link rel="icon" href="{{asset('vendors/site/img/old-favicon.png')}}" sizes="any">
		<link rel="apple-touch-icon" href="{{asset('vendors/site/img/favicon/apple-touch-icon.png')}}">
		<link rel="manifest" href="{{asset('vendors/site/img/favicon/manifest.webmanifest')}}">

        <!-- Viewport Meta-->
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

        <!-- Facebook Metadata Start -->
        <meta property="og:image:height" content="1200">	
        <meta property="og:image:width" content="1200">
        <meta property="og:title" content="NILE.COM">
        <meta property="og:description" content="NILE.COM has successfully prospered in the rapidly evolving and highly demanding fields of communication and information technology.">
        <meta property="og:url" content="https://www.nilecom.com.eg/">
        <meta property="og:image" content="{{asset('vendors/site/img/old-logo.png')}}">
        <!-- Facebook Metadata End -->
        @yield('styles')
        <!-- Custom Browser Color Start -->
        <meta name="theme-color" media="(prefers-color-scheme: light)" content="#FAF7F6">
        <meta name="theme-color" media="(prefers-color-scheme: dark)" content="#161616">
        <meta name="msapplication-navbutton-color" content="#161616">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <!-- Custom Browser Color End -->
    </head>

    <body @if(Config::get('app.locale') == 'ar') style="direction:rtl;" @endif>
        @include('site.layouts.header')
        @yield('content')
        @include('site.layouts.footer')
        @yield('scripts') 
        <script src="{{asset('vendors/toastr/toastr.min.js')}}"></script>
        <script type="text/javascript">
            $(document).ready(function() {
                $('#subscriber_form').on('submit', function(event){
                    event.preventDefault();
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url:"{{ route('subscriber') }}",
                        method:"POST",
                        data:new FormData(this),
                        dataType:"json",
                        cache: false,
                        contentType : false,
                        processData: false,
                        statusCode: {
                            500: function(data) {
                                toastr.error(data.responseJSON.message, 'Error!', {timeOut: 5000});
                            },
                            
                            422: function(data) {
                                var error = data.responseJSON.errors;
                                $.each(error, function(k, v) {
                                    toastr.error(v, 'Error!', {timeOut: 5000});
                                });
                            },
                            
                            200: function(data) {
                                if(data.original.data.status_code == 200){
                                    toastr.success(data.original.data.message, 'Success!', {timeOut: 5000});
									$('#subscriber_form')[0].reset(); 
                                    //window.location.href = "{{URL::to('/')}}"
                                }
                                
                                if(data.original.data.status_code == 400){
                                    toastr.error(data.original.data.message, 'Error!', {timeOut: 5000});
                                }

                                if(data.original.data.status_code == 422){
                                    toastr.error(data.original.data.message, 'Error!', {timeOut: 5000});
                                }

                                if(data.original.data.status_code == 500){
                                    toastr.error(data.original.data.message, 'Error!', {timeOut: 5000});
                                }
                            },
                        },
                    })
                });

            });
        </script>
        <script type="text/javascript">
            $(document).ready(function() {
                $('#login').on('submit', function(event){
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
                        statusCode: {
                            500: function(data) {
                                toastr.error(data.responseJSON.message, 'Error!', {timeOut: 5000});
                            },
                            
                            422: function(data) {
                                var error = data.responseJSON.errors;
                                $.each(error, function(k, v) {
                                    toastr.error(v, 'Error!', {timeOut: 5000});
                                });
                            },
                            
                            200: function(data) {
                                if(data.original.data.status_code == 200){
                                    toastr.success(data.original.data.message, 'Success!', {timeOut: 5000});
                                    window.location.href = "{{URL::to('/')}}"
                                }
                                
                                if(data.original.data.status_code == 400){
                                    toastr.error(data.original.data.message, 'Error!', {timeOut: 5000});
                                }

                                if(data.original.data.status_code == 422){
                                    toastr.error(data.original.data.message, 'Error!', {timeOut: 5000});
                                }

                                if(data.original.data.status_code == 500){
                                    toastr.error(data.original.data.message, 'Error!', {timeOut: 5000});
                                }
                            },
                        },
                    })
                });

            });
        </script>
    </body>
</html>