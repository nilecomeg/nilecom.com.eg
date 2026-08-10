@extends('site.layouts.master')
@section('meta')
    @if(Config::get('app.locale') == 'ar')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="Egypt Official Textile Industry Portal">
    <meta property="og:image" content="{{asset('vendors/site/EN/images/logo.png')}}">
    <meta name="description" content="{{$about->translate('ar', true)->content}}">
    @elseif(Config::get('app.locale') == 'en')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="Egypt Official Textile Industry Portal">
    <meta property="og:image" content="{{asset('vendors/site/EN/images/logo.png')}}">
    <meta name="description" content="{{$about->translate('en', true)->content}}">
    @endif
@endsection
@if(Config::get('app.locale') == 'ar')
    @section('title','Egypt Official Textile Industry Portal')
@elseif(Config::get('app.locale') == 'en')
    @section('title','Egypt Official Textile Industry Portal')
@endif
@section('styles')
    @if(Config::get('app.locale') == 'ar')
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/slick.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/slick-theme.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/m-style.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/home-responsive.css')}}">
        <link href="{{asset('vendors/site/EN/css/swiper.css')}}" rel="stylesheet">
        <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    @elseif(Config::get('app.locale') == 'en')
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/slick.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/slick-theme.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/h8-style.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/home-responsive.css')}}">
        <link href="{{asset('vendors/site/EN/css/swiper.css')}}" rel="stylesheet">
        <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    @endif
@endsection
@section('content')
        @if(Config::get('app.locale') == 'ar')
        <section class="apartment-sec hp5 pt">
                <img src="{{asset('public/images/JoinOurTeam-min.png')}}" alt="" class="img-fluid">
        </section>
        <div class="contact-sec pt-0">
            <div class="container">
                <div class="contact-details-sec">
                    <div class="row">
                        <div class="col-lg-8 col-md-8 pl-0">
                            <div class="contact_form">
                                <h3>Join Our Team</h3>
                                <p>
                                    Working alongside Egypt Official Textile Industry Portal (PIU) presents an unparalleled opportunity:

                                    <br>Academic Excellence: Embark on a journey of high-caliber academic pursuits, guided by esteemed faculty, ensuring a transformative educational experience.
                                    
                                    <br>Global Perspective: Diverse environment fostering cross-cultural collaboration.
                                    
                                    <br>Research Opportunities: State-of-the-art facilities and funding for impactful research.
                                    
                                    <br>Professional Development: Continuous learning and growth opportunities.
                                    
                                    <br>Industry Connections: Collaborations with industry partners for applied research.
                                    
                                    <br>Supportive Environment: Inclusive community valuing collaboration and excellence.
                                    
                                    <br>Available vacancies:
                                    
                                    <br>Send your resume:
                                    
                                    <br>If you're interested in becoming part of PIU, kindly submit your resume or complete the form provided : 
                                </p>
                                <form id="contact_form" method="POST">
                                    {{ csrf_field() }}
                                    <div class="form-fieldss">
                                        <div class="row">
                                            <div class="col-lg-4 col-md-4 pl-0">
                                                <div class="form-field">
                                                    <input type="text" name="name" placeholder="Your Name" id="name">
                                                </div>
                                                <!-- form-field end-->
                                            </div>
                                            <div class="col-lg-4 col-md-4">
                                                <div class="form-field">
                                                    <input type="email" name="email" placeholder="Your Email" id="email">
                                                </div>
                                                <!-- form-field end-->
                                            </div>
                                            <div class="col-lg-4 col-md-4 pr-0">
                                                <div class="form-field">
                                                    <input type="text" name="phone" placeholder="Your Phone">
                                                </div>
                                                <!-- form-field end-->
                                            </div>
                                            <div class="col-lg-12 col-md-12 pl-0 pr-0">
                                                <div class="form-field">
                                                    <textarea name="message" placeholder="Your Message"></textarea>
                                                </div>
                                                <!-- form-field end-->
                                            </div>
                                            <div class="col-lg-4 col-md-4 pl-0 pr-0">
                                                <div class="form-field">
                                                    <input type="file" name="cv" placeholder="Your CV" style="border: 0;">
                                                </div>
                                                <!-- form-field end-->
                                            </div>
                                            <div class="col-lg-12 col-md-12 pl-0">
                                                <button type="submit" class="btn-default submit">Send Message</button>
                                            </div>

                                        </div>
                                    </div>
                                    <!--form-fieldss end-->
                                </form>
                            </div>
                            <!--contact_form end-->
                        </div>
                        <div class="col-lg-4 col-md-4 pr-0">
                            <div class="contact_info">
                                <h3>Contact Information</h3>
                                <ul class="cont_info">
                                    <li><i class="la la-map-marker"></i>{{$about->translate('ar', true)->address}}</li>
                                    <li><i class="la la-phone"></i>{{$about->mobile}}</li>
                                    <li><i class="la la-envelope"></i>{{$about->email}}</li>
                                </ul>
                                <ul class="social_links">
                                    <li><a href="{{$about->facebook}}" title=""><i class="fa fa-facebook"></i></a></li>
                                    <li><a href="{{$about->twitter}}" title=""><i class="fa fa-twitter"></i></a></li>
                                    <li><a href="{{$about->instagram}}" title=""><i class="fa fa-instagram"></i></a></li>
                                    <li><a href="{{$about->linkedin}}" title=""><i class="fa fa-linkedin"></i></a></li>
                                </ul>
                            </div>
                            <!--contact_info end-->
                        </div>
                    </div>
                </div>
                <!--contact-details-sec end-->
            </div>
        </div>
        @elseif(Config::get('app.locale') == 'en')
        <div class="contact-sec pt-0">
            <div class="container">
                <div class="contact-details-sec">
                    <div class="row">
                        <div class="col-lg-8 col-md-8 pl-0">
                            <div class="contact_form">
                                <h3>Join Our Team</h3>
                                <p>
                                    Working alongside Egypt Official Textile Industry Portal (PIU) presents an unparalleled opportunity:<br>
                                    Academic Excellence: Embark on a journey of high-caliber academic pursuits, guided by esteemed faculty,<br> 
                                    ensuring a transformative educational experience.<br>
                                    
                                    <br><strong style="font-size:18px;">Send your resume:</strong><br>
                                    
                                    <br>If you're interested in becoming part of PIU, kindly submit your resume or complete the form provided : 
                                </p>
                                <form id="contact_form" method="POST">
                                    {{ csrf_field() }}
                                    <div class="form-fieldss">
                                        <div class="row">
                                            <div class="col-lg-4 col-md-4 pl-0">
                                                <div class="form-field">
                                                    <input type="text" name="name" placeholder="Your Name" id="name">
                                                </div>
                                                <!-- form-field end-->
                                            </div>
                                            <div class="col-lg-4 col-md-4">
                                                <div class="form-field">
                                                    <input type="email" name="email" placeholder="Your Email" id="email">
                                                </div>
                                                <!-- form-field end-->
                                            </div>
                                            <div class="col-lg-4 col-md-4 pr-0">
                                                <div class="form-field">
                                                    <input type="text" name="phone" placeholder="Your Phone">
                                                </div>
                                                <!-- form-field end-->
                                            </div>
                                            <div class="col-lg-12 col-md-12 pl-0 pr-0">
                                                <div class="form-field">
                                                    <textarea name="message" placeholder="Your Message"></textarea>
                                                </div>
                                                <!-- form-field end-->
                                            </div>
                                            <div class="col-lg-4 col-md-4 pl-0 pr-0">
                                                <div class="form-field">
                                                    <input type="file" name="cv" placeholder="Your CV" style="border: 0;">
                                                </div>
                                                <!-- form-field end-->
                                            </div>
                                            <div class="col-lg-12 col-md-12 pl-0">
                                                <button type="submit" class="btn-default submit">Send Message</button>
                                            </div>

                                        </div>
                                    </div>
                                    <!--form-fieldss end-->
                                </form>
                            </div>
                            <!--contact_form end-->
                        </div>
                        <div class="col-lg-4 col-md-4 pr-0">
                            <div class="contact_info">
                                <h3>Contact Information</h3>
                                <ul class="cont_info">
                                    <li><i class="la la-map-marker"></i>{{$about->translate('en', true)->address}}</li>
                                    <li><i class="la la-phone"></i>{{$about->mobile}}</li>
                                    <li><i class="la la-envelope"></i>{{$about->email}}</li>
                                </ul>
                                <ul class="social_links">
                                    <li><a href="{{$about->facebook}}" title=""><i class="fa fa-facebook"></i></a></li>
                                    <li><a href="{{$about->twitter}}" title=""><i class="fa fa-twitter"></i></a></li>
                                    <li><a href="{{$about->instagram}}" title=""><i class="fa fa-instagram"></i></a></li>
                                    <li><a href="{{$about->linkedin}}" title=""><i class="fa fa-linkedin"></i></a></li>
                                </ul>
                            </div>
                            <!--contact_info end-->
                        </div>
                    </div>
                </div>
                <!--contact-details-sec end-->
            </div>
        </div>
        @endif
@endsection
@include('site.pages.contact.scripts')