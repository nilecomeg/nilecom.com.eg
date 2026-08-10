@extends('site.layouts.master')
@section('meta')
    @if(Config::get('app.locale') == 'ar')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="EverGreen">
    <meta property="og:image" content="{{asset('vendors/site/images/icon/logo.png')}}">
    <meta name="description" content="Engineer Abdelrahman Ezzeldin founded Evergreen Group in Egypt in 2009. The company’s primary activity is in the construction of stadiums and green spaces, which remains its main specialization. However, the company is also active in several other important fields such as contracting and construction work, including: the development of railway stations; thermal power works; the construction of football fields (natural and artificial); multi-purpose sports courts (basketball and handball); the construction of barriers around stadiums; custom-built grandstands; development of post office buildings; integrated sports cities; hospitals; public schools; sports clubs; gymnasiums, and more. The company is classified and registered with the Egyptian Federation for Construction and Building Contractors. Thanks to the good reputation and trust the company has earned since its founding, most of its projects are either affiliated with or owned by official institutions and entities within Egypt, such as: the National Organization for Military Production, the Ministry of Youth and Sports, the Ministry of Petroleum, and Egyptian Railways. These entities account for more than 90% of the company’s total projects. From the very beginning, Evergreen has focused on building trust and a good reputation in the market. These institutions have extremely strict standards when selecting partner companies, including top technical specifications for products, implementation methods, and rigorous quality testing. Evergreen is considered a unique company in its field in Egypt, relying on internationally certified products and materials from globally recognized organizations such as the World Health Organization (WHO), the International Federation of Association Football (FIFA), and other international accreditation bodies.">
    @elseif(Config::get('app.locale') == 'en')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="EverGreen">
    <meta property="og:image" content="{{asset('vendors/site/images/icon/logo.png')}}">
    <meta name="description" content="Engineer Abdelrahman Ezzeldin founded Evergreen Group in Egypt in 2009. The company’s primary activity is in the construction of stadiums and green spaces, which remains its main specialization. However, the company is also active in several other important fields such as contracting and construction work, including: the development of railway stations; thermal power works; the construction of football fields (natural and artificial); multi-purpose sports courts (basketball and handball); the construction of barriers around stadiums; custom-built grandstands; development of post office buildings; integrated sports cities; hospitals; public schools; sports clubs; gymnasiums, and more. The company is classified and registered with the Egyptian Federation for Construction and Building Contractors. Thanks to the good reputation and trust the company has earned since its founding, most of its projects are either affiliated with or owned by official institutions and entities within Egypt, such as: the National Organization for Military Production, the Ministry of Youth and Sports, the Ministry of Petroleum, and Egyptian Railways. These entities account for more than 90% of the company’s total projects. From the very beginning, Evergreen has focused on building trust and a good reputation in the market. These institutions have extremely strict standards when selecting partner companies, including top technical specifications for products, implementation methods, and rigorous quality testing. Evergreen is considered a unique company in its field in Egypt, relying on internationally certified products and materials from globally recognized organizations such as the World Health Organization (WHO), the International Federation of Association Football (FIFA), and other international accreditation bodies.">
    @endif
@endsection
@if(Config::get('app.locale') == 'ar')
    @section('title','EverGreen')
@elseif(Config::get('app.locale') == 'en')
    @section('title','EverGreen')
@endif
@section('styles')
    <!-- Bootstrap  -->
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/bootstrap.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/bootstrap.rtl.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/bootstrap-grid.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/bootstrap-reboot.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/bootstrap-utilities.rtl.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/bootstrap-utilities.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/bootstrap-reboot.rtl.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/bootstrap-grid.rtl.min.css')}}">

    <!-- Theme Style -->
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/style.css')}}">

    <!-- Responsive -->
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/responsive.css')}}">

    <!-- Colors -->
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/colors/color1.css')}}" id="colors">

    <!-- Carousel -->
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/owl.carousel.css')}}">

    <!-- Animation Style -->
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/animate.css')}}">

    <!-- Wow JS -->
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/animate.min.css')}}">

    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/swiper-bundle.min.css')}}">

    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/magnific-popup.min.css')}}">

    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/map.min.css')}}">

    <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
@endsection
@section('content')
    <!-- Page Title -->
    <div class="page-title">
        <div class="themeflat-container">
            <div class="row">
                <div class="col-md-12">
                    <div class="page-title-heading">
                        <h1 class="title">Our News</h1>
                    </div><!-- /.page-title-captions -->
                    <div class="breadcrumbs">
                        <ul>
                            <li><a href="{{route('welcome')}}">Home</a></li>
                            <li><i class="icon-Arrow---Right-2"></i></li>
                            <li><a>Our News</a></li>
                        </ul>
                    </div><!-- /.breadcrumbs -->

                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div><!-- /.page-title -->

    <!-- Widget event -->
    <div class="tf-widget-events">
        <div class="themeflat-container">
            <!-- header style v1 -->
            <div class="title-box title-medium center-title-box">
                <span class="sub-title wow fadeInUp animated">Our Events</span>
                <h2 class="title-section wow fadeInUp animated">EverGreen's Events Coming Up include</h2>
            </div><!-- header style v1 -->
            <div class="widget-event">
                @foreach ($events as $item)
                <div class="item wow fadeInUp animated">
                    <div class="event-infomation">
                        <div class="info">
                            <h4><a href="{{ route('event' , ['id'=>$item->id]) }}">{{ $item->translate('en', true)->name }}</a></h4>
                            <p>
                                <span>
                                    <svg width="18" height="20" viewBox="0 0 18 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M16.5 2H14.25V1.25C14.25 1.05109 14.171 0.860322 14.0303 0.71967C13.8897 0.579018 13.6989 0.5 13.5 0.5C13.3011 0.5 13.1103 0.579018 12.9697 0.71967C12.829 0.860322 12.75 1.05109 12.75 1.25V2H5.25V1.25C5.25 1.05109 5.17098 0.860322 5.03033 0.71967C4.88968 0.579018 4.69891 0.5 4.5 0.5C4.30109 0.5 4.11032 0.579018 3.96967 0.71967C3.82902 0.860322 3.75 1.05109 3.75 1.25V2H1.5C1.10218 2 0.720644 2.15804 0.43934 2.43934C0.158035 2.72064 0 3.10218 0 3.5V18.5C0 18.8978 0.158035 19.2794 0.43934 19.5607C0.720644 19.842 1.10218 20 1.5 20H16.5C16.8978 20 17.2794 19.842 17.5607 19.5607C17.842 19.2794 18 18.8978 18 18.5V3.5C18 3.10218 17.842 2.72064 17.5607 2.43934C17.2794 2.15804 16.8978 2 16.5 2ZM16.5 6.5H1.5V3.5H3.75V4.25C3.75 4.44891 3.82902 4.63968 3.96967 4.78033C4.11032 4.92098 4.30109 5 4.5 5C4.69891 5 4.88968 4.92098 5.03033 4.78033C5.17098 4.63968 5.25 4.44891 5.25 4.25V3.5H12.75V4.25C12.75 4.44891 12.829 4.63968 12.9697 4.78033C13.1103 4.92098 13.3011 5 13.5 5C13.6989 5 13.8897 4.92098 14.0303 4.78033C14.171 4.63968 14.25 4.44891 14.25 4.25V3.5H16.5V6.5Z"
                                            fill="#C3E92D" />
                                    </svg>
                                </span>
                                Start: {{(new DateTime($item->date))->format('M d, Y')}}
                            </p>
                            <p>
                                <span>
                                    <svg width="18" height="20" viewBox="0 0 18 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M16.5 2H14.25V1.25C14.25 1.05109 14.171 0.860322 14.0303 0.71967C13.8897 0.579018 13.6989 0.5 13.5 0.5C13.3011 0.5 13.1103 0.579018 12.9697 0.71967C12.829 0.860322 12.75 1.05109 12.75 1.25V2H5.25V1.25C5.25 1.05109 5.17098 0.860322 5.03033 0.71967C4.88968 0.579018 4.69891 0.5 4.5 0.5C4.30109 0.5 4.11032 0.579018 3.96967 0.71967C3.82902 0.860322 3.75 1.05109 3.75 1.25V2H1.5C1.10218 2 0.720644 2.15804 0.43934 2.43934C0.158035 2.72064 0 3.10218 0 3.5V18.5C0 18.8978 0.158035 19.2794 0.43934 19.5607C0.720644 19.842 1.10218 20 1.5 20H16.5C16.8978 20 17.2794 19.842 17.5607 19.5607C17.842 19.2794 18 18.8978 18 18.5V3.5C18 3.10218 17.842 2.72064 17.5607 2.43934C17.2794 2.15804 16.8978 2 16.5 2ZM16.5 6.5H1.5V3.5H3.75V4.25C3.75 4.44891 3.82902 4.63968 3.96967 4.78033C4.11032 4.92098 4.30109 5 4.5 5C4.69891 5 4.88968 4.92098 5.03033 4.78033C5.17098 4.63968 5.25 4.44891 5.25 4.25V3.5H12.75V4.25C12.75 4.44891 12.829 4.63968 12.9697 4.78033C13.1103 4.92098 13.3011 5 13.5 5C13.6989 5 13.8897 4.92098 14.0303 4.78033C14.171 4.63968 14.25 4.44891 14.25 4.25V3.5H16.5V6.5Z"
                                            fill="#C3E92D" />
                                    </svg>
                                </span>
                                End: {{(new DateTime($item->to))->format('M d, Y')}}
                            </p>
                            <p>
                                <span>
                                    <svg width="18" height="22" viewBox="0 0 18 22" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M9 0.5C6.81273 0.502481 4.71575 1.37247 3.16911 2.91911C1.62247 4.46575 0.752481 6.56273 0.75 8.75C0.75 15.8094 8.25 21.1409 8.56969 21.3641C8.69579 21.4524 8.84603 21.4998 9 21.4998C9.15397 21.4998 9.30421 21.4524 9.43031 21.3641C9.75 21.1409 17.25 15.8094 17.25 8.75C17.2475 6.56273 16.3775 4.46575 14.8309 2.91911C13.2843 1.37247 11.1873 0.502481 9 0.5ZM9 5.75C9.59334 5.75 10.1734 5.92595 10.6667 6.25559C11.1601 6.58524 11.5446 7.05377 11.7716 7.60195C11.9987 8.15013 12.0581 8.75333 11.9424 9.33527C11.8266 9.91721 11.5409 10.4518 11.1213 10.8713C10.7018 11.2909 10.1672 11.5766 9.58527 11.6924C9.00333 11.8081 8.40013 11.7487 7.85195 11.5216C7.30377 11.2946 6.83524 10.9101 6.50559 10.4167C6.17595 9.92336 6 9.34334 6 8.75C6 7.95435 6.31607 7.19129 6.87868 6.62868C7.44129 6.06607 8.20435 5.75 9 5.75Z"
                                            fill="#C3E92D" />
                                    </svg>
                                </span>
                                {{$item->location}}
                            </p>
                        </div>
                        <img decoding="async" src="{{asset('public/images/articles/'.$item->image)}}" alt="denpasar marathon event 2025">
                    </div>
                    <div class="tf-info-price">
                        <!--<h4>Ticket</h4>
                        <p class="price"><span>$45</span>/ticket</p>-->
                        <a href="{{ route('event' , ['id'=>$item->id]) }}" class="flat-button ">Learn more</a>
                        <div class="item-event-price-bg">
                        </div>
                    </div>
                    <div class="bg-item-event-2"></div>
                </div>
                @endforeach
            </div>
        </div>
        <div class="themeflat-container">
            <div class="row" style="text-align: center; padding-top:50px;">
                <div class="blog-pagination">
                    {{ $events->links() }}
                </div>
            </div>
        </div>
    </div><!-- Widget event -->
    <!-- banner-paralax -->
    <div class="tf-widget-banner">
        <div class="themeflat-container">
            <div class="tf-banne-paralax">
                <h2 class="title-banner wow fadeInUp animated">
                    Get in touch with us now
                </h2><br><br>
                <a href="{{route('contact')}}" class="flat-button wow fadeInUp animated">Contact Us</a>
            </div>
        </div>
    </div><!-- banner-paralax -->
    
@endsection
@include('site.pages.home.scripts')