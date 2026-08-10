<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login</title>
    <link href="{{asset('vendors/login/css/bootstrap.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/login/css/icon.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/login/css/style.css')}}" rel="stylesheet">
    <link rel="icon" href="{{asset('vendors/site/EN/images/favicon.png')}}" type="image/x-icon">
    <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
</head>

<body>

    <div class="container-fluid log-in-main">
        <img src="{{asset('vendors/site/EN/images/011.jpg')}}">
        <div class="container">
            <div class="col-md-5 col-sm-6 col-xs-12 welcome-screen remove-padding">
                <div class="col-xs-12" style="background-color: #00000080; color:#fff; text-align:center;">
                    <h1 style="color:#fff;">Welcome to EgyTex</h1>
                    <p style="color:#fff;">
                                Empowering all students to the highest levels of standardized critical thinking and conceptual academic achievements.
Instilling in them a global perspective and respect for core values of tolerance, excellence, loyalty and honesty.
Providing a learning system based on creativity and innovation.
As there are more signs of distraction than cohesion in the world, we share the urgency for change.Schools cannot remain isolated from this fast moving world. We need to shift the paradigm of education.Education reinforces the students’ positive identity as human beings, learners and community members.
So why is there a need for transfor-mation in the education system? We have been very fortunate to succeed in education outcomes throughout the years in our country, however, one should keep improving and learning constantly. The world is going through a massive change in technology and in society. The education system is strong in Butterflies Schools, but it does not necessarily react quickly to changes in the surrounding world.
                            </p>
                </div>
            </div>
            <div class="col-md-4 col-md-offset-2 col-xs-12 col-sm-6 log-form-main" style="text-align: center;">
                <div class="clearfix"></div>
                <img src="{{asset('vendors/site/EN/images/logo.png')}}" alt="" style="max-width:200px; margin-top: 30px;">
                <h3>Sign in</h3>
                <form method="POST" id="register_form">
                    @csrf
                    <div class="col-3 input-effect">
                        <input type="text" class="effect-16 @error('email') is-invalid @enderror" type="text" placeholder="" id="email" name="email" value="{{ old('email') }}"  autocomplete="off" autofocus>
                        <label for="email">{{ __('Email') }}</label>
                        <span class="focus-border"></span>
                        @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    
                    <div class="col-3 input-effect">
                        <input class="effect-16 @error('password') is-invalid @enderror" type="password" placeholder="" id="password" name="password"  autocomplete="off">
                        <label for="password">{{ __('Password') }}</label>
                        <span class="focus-border"></span>
                        <div class="toggle-password" toggle="#password">Show</div>
                        @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="checkbox-item">
                        <input class="inp-cbx" id="cbx1" type="checkbox" style="display: none;" name="remember" {{ old('remember') ? 'checked' : '' }}/>
                        <label class="cbx" for="cbx1"><span><svg width="12px" height="10px" viewbox="0 0 12 10"><polyline points="1.5 6 4.5 9 10.5 1"></polyline></svg></span><span>{{ __('Remember Me') }}</span></label>
                    </div>
                    @if (Route::has('password.request'))
                        <a class="forgot-pass-link" href="{{ route('password.request') }}">
                            {{ __('Forgot Your Password?') }}
                        </a>
                    @endif
                    <div class="clearfix"></div>
                    <button type="submit">
                        {{ __('Login') }}
                    </button>

                </form>

            </div>

        </div>

    </div>
    
    <script src="{{asset('vendors/login/js/jquery-1.11.2.min.js')}}"></script>
    <script src="{{asset('vendors/login/js/bootstrap.js')}}"></script>
    <script src="{{asset('vendors/toastr/toastr.min.js')}}"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#register_form').on('submit', function(event){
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
                        toastr.success(data.original.data.message, 'Success!', {timeOut: 15000});
                        window.location.href = "{{route('welcome')}}"
                    },
                    error: function(data) { 
                        var error = data.responseJSON.errors;
                        $.each(error, function(k, v) {
                            toastr.error(v, 'Error!', {timeOut: 5000});
                        });
                    } 
                })
            });
            $(window).load(function() {
                $(".col-3 input").val("");

                $(".input-effect input").focusout(function() {
                    if ($(this).val() != "") {
                        $(this).addClass("has-content");
                    } else {
                        $(this).removeClass("has-content");
                    }
                })
            });

            $.fn.toggleText = function(t1, t2) {
                if (this.text() == t1) this.text(t2);
                else this.text(t1);
                return this;
            };

            $(".toggle-password").click(function() {

                $(this).toggleText('Show', 'Hide');
                var input = $($(this).attr("toggle"));
                if (input.attr("type") == "password") {
                    input.attr("type", "text");
                } else {
                    input.attr("type", "password");
                }
            });

        });
    </script>
</body>

</html>