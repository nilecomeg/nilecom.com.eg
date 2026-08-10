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
    <meta name="description" content="{{$about->translate('ar', true)->content}}">
    @elseif(Config::get('app.locale') == 'en')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="Butterflies Schools">
    <meta property="og:image" content="{{asset('vendors/site/EN/images/logo.png')}}">
    <meta name="description" content="{{$about->translate('en', true)->content}}">
    @endif
@endsection
@if(Config::get('app.locale') == 'ar')
    @section('title','الالبوم')
@elseif(Config::get('app.locale') == 'en')
    @section('title','Gallery')
@endif
@section('styles')
    @if(Config::get('app.locale') == 'ar')
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/slick.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/slick-theme.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/responsive.css')}}">
        <link href="{{asset('vendors/site/AR/css/swiper.css')}}" rel="stylesheet">
        <link href="{{asset('vendors/toastr-ar/toastr.min.css')}}" rel="stylesheet">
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
                    <h3>الصور</h3>
                    <ul>
                        <li><a href="{{route('welcome')}}" title="">الرئيسية</a></li>
                        <li><span>الصور</span></li>
                    </ul>
                </div>
                <!--pager-sec-details end-->
            </div>
        </section>

        <section class="property-single-pg">
            <div class="container">
                <div class="property-single-page-content">
                    <div class="row">
                        <div class="col-lg-12 pl-0 pr-0 height-fit">
                            <div class="property-pg-left">
                                <div class="property-imgs">
                                    <div class="property-main-img">
                                        @foreach ($images as $image)
                                            <div class="property-img">
                                                <a href="{{asset('public/images/gallery').'/'.$image->image}}" title="" class="html5lightbox">
                                                    <img src="{{asset('public/images/gallery').'/'.$image->image}}" alt="" class="img-fluid">
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                    <!--property-main-img end-->
                                    <div class="property-thumb-imgs">
                                        <div class="row thumb-carous">
                                        @foreach ($images as $image)
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-2">
                                                <div class="property-img">
                                                    <img src="{{asset('public/images/gallery').'/'.$image->image}}" alt="" class="img-fluid">
                                                </div>
                                                <!--property-img end-->
                                            </div>
                                        @endforeach
                                        </div>
                                    </div>
                                    <!--property-thumb-imgs end-->
                                </div>
                            </div>
                            <!--property-pg-left end-->
                        </div>
                    </div>
                </div>
                <!--property-single-page-content end-->
            </div>
        </section>
        @elseif(Config::get('app.locale') == 'en')
        <section class="pager-sec bfr">
            <div class="container">
                <div class="pager-sec-details">
                    <h3>Gallery</h3>
                    <ul>
                        <li><a href="{{route('welcome')}}" title="">Home</a></li>
                        <li><span>Gallery</span></li>
                    </ul>
                </div>
                <!--pager-sec-details end-->
            </div>
        </section>

        <section class="property-single-pg">
            <div class="container">
                <div class="property-single-page-content">
                    <div class="row">
                        <div class="col-lg-12 pl-0 pr-0 height-fit">
                            <div class="property-pg-left">
                                <div class="property-imgs">
                                    <div class="property-main-img">
                                        @foreach ($images as $image)
                                            <div class="property-img">
                                                <a href="{{asset('public/images/gallery').'/'.$image->image}}" title="" class="html5lightbox">
                                                    <img src="{{asset('public/images/gallery').'/'.$image->image}}" alt="" class="img-fluid">
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                    <!--property-main-img end-->
                                    <div class="property-thumb-imgs">
                                        <div class="row thumb-carous">
                                        @foreach ($images as $image)
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-2">
                                                <div class="property-img">
                                                    <img src="{{asset('public/images/gallery').'/'.$image->image}}" alt="" class="img-fluid">
                                                </div>
                                                <!--property-img end-->
                                            </div>
                                        @endforeach
                                        </div>
                                    </div>
                                    <!--property-thumb-imgs end-->
                                </div>
                            </div>
                            <!--property-pg-left end-->
                        </div>
                    </div>
                </div>
                <!--property-single-page-content end-->
            </div>
        </section>
        @endif
@endsection
@include('site.pages.gallery.scripts')