    <!-- Topbar Start -->
    <div class="header">
        <a href="{{route('welcome')}}" class="w-100"><img class="img-fluid w-100" src="{{asset('vendors/site/img/main_banner-01.jpg')}}" alt=""><figcaption>your caption here</figcaption></a>
    </div>
    <!-- Topbar End -->


    <div class="header-bottom @if(Route::currentRouteName()!='welcome') bg-header @endif">
        <!-- Navbar Start -->
        <div class="navbar-main">
            <div class="container-fluid d-flex align-items-center justify-content-between">
        
                <nav id="navbar" class="navbar">
                    <ul>
                        <li><a href="{{route('welcome')}}">Home</a></li>
                        <li><a href="{{route('directory')}}">Directory</a></li>
                        <li><a href="{{route('news')}}">News</a></li>
                        <li><a href="{{route('researches')}}">Researches</a></li>
                        <li><a href="{{route('jobs')}}">Jobs</a></li>
                        <li><a href="{{route('contact')}}">Contact Us</a></li>
                    </ul>
                </nav><!-- .navbar -->
                <div class="input-group ml-autod-lg-flex search-box mt-1">
                    <input type="text" class="form-control border-0" placeholder="search">
                    <div class="input-group-append">
                        <button class="input-group-text bg-none text-dark border-0 px-3"><i
                                class="fa fa-search"></i></button>
                    </div>
                </div>
                
                <i class="mobile-nav-toggle mobile-nav-show fa fa-list"></i>
                <i class="mobile-nav-toggle mobile-nav-hide d-none fa fa-times"></i>
        
        
            </div>
        </div>
        <!-- Navbar End -->
        
        @if(Route::currentRouteName()=='welcome')
        <div class="hero-wrap" >
            <div class="container-fluid">
                <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-start">
                    <div class="col-md-8 ftco-animate mt-5">
                        <h1 class="mb-4">Normal <br> to Normal</h1>
                        <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.
                            It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.
                            It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.
                        </p>
                        <a href="aboutus.html" class="btn btn-primary b-radius mr-3">Read More</a>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
    <div class="welcome py-2">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-4">
                    <span class="date font-weight-bold">{{(new DateTime($now))->format('D')}}, {{(new DateTime($now))->format('M d Y')}}</span>
                </div>
                <div class="col-lg-4">
                    <p class="text-lg-center text-sm-left mb-0">@auth Welcome, {{Auth::user()->name}} @else Welcome, Guest @endauth</p>
                </div>
                @auth
                <div class="col-lg-4 text-lg-right text-sm-left pr-2">
                    <a class="font-weight-bold py-1" href="{{route('signin')}}">Sign In </a>
                    <span class="px-2">|</span>
                    <a class="font-weight-bold py-1" href="{{route('signup')}}">New User Registration </a>
                </div>
                @else
                <div class="col-lg-4 text-lg-right text-sm-left pr-2">
                    <a class="font-weight-bold py-1" href="{{route('sitelogout')}}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Sign Out </a>
                </div>
                <form id="logout-form" action="{{ route('sitelogout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                @endauth
            </div>
        </div>
    </div>