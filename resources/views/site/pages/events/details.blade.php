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
                            <li><a href="{{route('welcome')}}">Homepage</a></li>
                            <li><i class="icon-Arrow---Right-2"></i></li>
                            <li><a>Our News</a></li>
                        </ul>
                    </div><!-- /.breadcrumbs -->

                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div><!-- /.page-title -->

    <!-- Event Detail Content -->
    <div class="tf-widget-events">
        <div class="themeflat-container">
            <div class="event-detail-box">
                <h2 class="title-event-detail title-small wow fadeInUp animated ">{{ $event->translate('en', true)->name }}</h2>
                <div class="detail-box-content">
                    <div class="image-event">
                        <img src="{{asset('public/images/articles/'.$event->image)}}" alt="Image Events" class="wow fadeInLeft animated">
                    </div>
                    <div class="event-detail-card">
                        <div class="event-detail-container">
                            <p class="event-title">{{ $event->translate('en', true)->header }}</p>
                            <div class="event-date-time-or-location">
                                <div class="event-date-time">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_6600_3485)">
                                            <path
                                                d="M19.5 3H17.25V2.25C17.25 2.05109 17.171 1.86032 17.0303 1.71967C16.8897 1.57902 16.6989 1.5 16.5 1.5C16.3011 1.5 16.1103 1.57902 15.9697 1.71967C15.829 1.86032 15.75 2.05109 15.75 2.25V3H8.25V2.25C8.25 2.05109 8.17098 1.86032 8.03033 1.71967C7.88968 1.57902 7.69891 1.5 7.5 1.5C7.30109 1.5 7.11032 1.57902 6.96967 1.71967C6.82902 1.86032 6.75 2.05109 6.75 2.25V3H4.5C4.10218 3 3.72064 3.15804 3.43934 3.43934C3.15804 3.72064 3 4.10218 3 4.5V19.5C3 19.8978 3.15804 20.2794 3.43934 20.5607C3.72064 20.842 4.10218 21 4.5 21H19.5C19.8978 21 20.2794 20.842 20.5607 20.5607C20.842 20.2794 21 19.8978 21 19.5V4.5C21 4.10218 20.842 3.72064 20.5607 3.43934C20.2794 3.15804 19.8978 3 19.5 3ZM19.5 7.5H4.5V4.5H6.75V5.25C6.75 5.44891 6.82902 5.63968 6.96967 5.78033C7.11032 5.92098 7.30109 6 7.5 6C7.69891 6 7.88968 5.92098 8.03033 5.78033C8.17098 5.63968 8.25 5.44891 8.25 5.25V4.5H15.75V5.25C15.75 5.44891 15.829 5.63968 15.9697 5.78033C16.1103 5.92098 16.3011 6 16.5 6C16.6989 6 16.8897 5.92098 17.0303 5.78033C17.171 5.63968 17.25 5.44891 17.25 5.25V4.5H19.5V7.5Z"
                                                fill="#C3E92D" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_6600_3485">
                                                <rect width="24" height="24" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                    <p>Start: {{(new DateTime($event->date))->format('M d, Y')}}</p>
                                </div>
                                <div class="event-date-time">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_6600_3485)">
                                            <path
                                                d="M19.5 3H17.25V2.25C17.25 2.05109 17.171 1.86032 17.0303 1.71967C16.8897 1.57902 16.6989 1.5 16.5 1.5C16.3011 1.5 16.1103 1.57902 15.9697 1.71967C15.829 1.86032 15.75 2.05109 15.75 2.25V3H8.25V2.25C8.25 2.05109 8.17098 1.86032 8.03033 1.71967C7.88968 1.57902 7.69891 1.5 7.5 1.5C7.30109 1.5 7.11032 1.57902 6.96967 1.71967C6.82902 1.86032 6.75 2.05109 6.75 2.25V3H4.5C4.10218 3 3.72064 3.15804 3.43934 3.43934C3.15804 3.72064 3 4.10218 3 4.5V19.5C3 19.8978 3.15804 20.2794 3.43934 20.5607C3.72064 20.842 4.10218 21 4.5 21H19.5C19.8978 21 20.2794 20.842 20.5607 20.5607C20.842 20.2794 21 19.8978 21 19.5V4.5C21 4.10218 20.842 3.72064 20.5607 3.43934C20.2794 3.15804 19.8978 3 19.5 3ZM19.5 7.5H4.5V4.5H6.75V5.25C6.75 5.44891 6.82902 5.63968 6.96967 5.78033C7.11032 5.92098 7.30109 6 7.5 6C7.69891 6 7.88968 5.92098 8.03033 5.78033C8.17098 5.63968 8.25 5.44891 8.25 5.25V4.5H15.75V5.25C15.75 5.44891 15.829 5.63968 15.9697 5.78033C16.1103 5.92098 16.3011 6 16.5 6C16.6989 6 16.8897 5.92098 17.0303 5.78033C17.171 5.63968 17.25 5.44891 17.25 5.25V4.5H19.5V7.5Z"
                                                fill="#C3E92D" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_6600_3485">
                                                <rect width="24" height="24" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                    <p>End: {{(new DateTime($event->to))->format('M d, Y')}}</p>
                                </div>
                                <div class="event-date-time">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_6600_3495)">
                                            <path
                                                d="M12 1.5C9.81273 1.50248 7.71575 2.37247 6.16911 3.91911C4.62247 5.46575 3.75248 7.56273 3.75 9.75C3.75 16.8094 11.25 22.1409 11.5697 22.3641C11.6958 22.4524 11.846 22.4998 12 22.4998C12.154 22.4998 12.3042 22.4524 12.4303 22.3641C12.75 22.1409 20.25 16.8094 20.25 9.75C20.2475 7.56273 19.3775 5.46575 17.8309 3.91911C16.2843 2.37247 14.1873 1.50248 12 1.5ZM12 6.75C12.5933 6.75 13.1734 6.92595 13.6667 7.25559C14.1601 7.58524 14.5446 8.05377 14.7716 8.60195C14.9987 9.15013 15.0581 9.75333 14.9424 10.3353C14.8266 10.9172 14.5409 11.4518 14.1213 11.8713C13.7018 12.2909 13.1672 12.5766 12.5853 12.6924C12.0033 12.8081 11.4001 12.7487 10.8519 12.5216C10.3038 12.2946 9.83524 11.9101 9.50559 11.4167C9.17595 10.9234 9 10.3433 9 9.75C9 8.95435 9.31607 8.19129 9.87868 7.62868C10.4413 7.06607 11.2044 6.75 12 6.75Z"
                                                fill="#C3E92D" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_6600_3495">
                                                <rect width="24" height="24" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                    <p>{{$event->location}}</p>
                                </div>
                            </div>
                            <div class="btn-learn-more">
                                <a href="{{route('contact')}}" class="flat-button">Contact Us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="event-detail-content">
                        <h3 class="wow fadeInUp animated">{{ $event->translate('en', true)->header }}</h3>
                        {!! $event->translate('en', true)->description !!}
                        <a href="{{route('contact')}}" class="flat-button wow fadeInUp animated">Contact Us</a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="image-event-content">
                        <img src="{{asset('public/images/articles/'.$event->logo)}}" alt="" class="wow fadeInRight animated">
                    </div>
                </div>
            </div>
        </div>
    </div><!--Event Detail Content -->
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