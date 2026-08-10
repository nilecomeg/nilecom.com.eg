@extends('site.layouts.master')
@section('meta')
    @if(Config::get('app.locale') == 'ar')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="Butterflies Schools">
    <meta property="og:image" content="{{asset('vendors/site/EN/images/logo.png')}}">
    <meta name="description" content="{{$about->translate('ar', true)->title}}">
    @elseif(Config::get('app.locale') == 'en')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="Butterflies Schools">
    <meta property="og:image" content="{{asset('vendors/site/EN/images/logo.png')}}">
    <meta name="description" content="{{$about->translate('en', true)->title}}">
    @endif
@endsection
@if(Config::get('app.locale') == 'ar')
    @section('title','الرسائل ')
@elseif(Config::get('app.locale') == 'en')
    @section('title','Messages')
@endif
@section('styles')
    @if(Config::get('app.locale') == 'ar')
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/slick.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/slick-theme.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/responsive.css')}}">
        <link href="{{asset('vendors/site/AR/css/swiper.css')}}" rel="stylesheet">
        <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    @elseif(Config::get('app.locale') == 'en')
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/slick.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/slick-theme.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/responsive.css')}}">
        <link href="{{asset('vendors/site/EN/css/swiper.css')}}" rel="stylesheet">
        <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    @endif
@endsection
@section('content')
        @if(Config::get('app.locale') == 'ar')
            <section class="pager-sec bfr">
                <div class="container">
                    <div class="pager-sec-details">
                        <h3>Messages</h3>
                        <ul>
                            <li><a href="{{route('welcome')}}" title="">Home</a></li>
                            <li><span>Messages</span></li>
                            <li><span>{{Auth::user()->name}}</span></li>
                        </ul>
                    </div>
                    <!--pager-sec-details end-->
                </div>
            </section>
            <div class="contact-sec">
                <div class="container">
                    <div class="contact-details-sec">
                        <div class="row">
                            <div class="col-lg-8 col-md-8 pl-0">
                                <div class="contact_form">
                                    <h3>Contact Us</h3>
                                    <form id="contact_form" method="POST">
                                        {{ csrf_field() }}
                                        <div class="form-fieldss">
                                            <div class="row">
                                                <div class="col-lg-12 col-md-12 pl-0 pr-0">
                                                    <div class="form-field">
                                                        <input type="text" name="subject" placeholder="Subject" id="name">
                                                    </div>
                                                    <!-- form-field end-->
                                                </div>
                                                <div class="col-lg-12 col-md-12 pl-0 pr-0">
                                                    <div class="form-field">
                                                        <textarea name="message" placeholder="Message"></textarea>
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
        @elseif(Config::get('app.locale') == 'en')
            <section class="apartment-sec hp5 pt">
                <img src="{{asset('public/images/MyPIU.png')}}" alt="" class="img-fluid">
            </section>
            <div class="contact-sec">
                <div class="container">
                    <div class="contact-details-sec">
                        <div class="row" style="padding: 20px; text-align:center;">
                            <div class="col-lg-12" style="text-align:center;">
                                <a style="margin: 20px; @if(Route::currentRouteName()=='inbox') background-color:#130078; color:#fff; @endif" href="{{route('inbox')}}" class="btn btn-default pull-left mt-20">
                                    <span>Inbox</span>
                                </a>
                                <a style="margin: 20px; @if(Route::currentRouteName()=='outbox') background-color:#130078; color:#fff; @endif" href="{{route('outbox')}}" class="btn btn-default pull-left mt-20">
                                    <span>Outbox</span>
                                </a>
                                <a style="margin: 20px; @if(Route::currentRouteName()=='messages') background-color:#130078; color:#fff; @endif" href="{{route('messages')}}" class="btn btn-default pull-left mt-20">
                                    <span>Send Message</span>
                                </a>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-8 col-md-8 pl-0">
                                <div class="contact_form">
                                    <h3>Contact Us</h3>
                                    <form id="contact_form" method="POST">
                                        {{ csrf_field() }}
                                        <div class="form-fieldss">
                                            <div class="row">
                                                <div class="col-lg-12 col-md-12 pl-0 pr-0">
                                                    <div class="form-field">
                                                        <input type="text" name="subject" placeholder="Subject" id="name">
                                                    </div>
                                                    <!-- form-field end-->
                                                </div>
                                                <div class="col-lg-12 col-md-12 pl-0 pr-0">
                                                    <div class="form-field">
                                                        <textarea name="message" placeholder="Message"></textarea>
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
@include('site.pages.messages.scripts')