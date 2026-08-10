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
                        <h3>الرسائل</h3>
                        <ul>
                            <li><a href="{{route('welcome')}}" title="">الرئيسية</a></li>
                            <li><span>الرسائل</span></li>
                            <li><span>{{Auth::user()->name}}</span></li>
                        </ul>
                    </div>
                    <!--pager-sec-details end-->
                </div>
            </section>
            <section class="page-main-content section-padding" dir="rtl">
                <div class="container">
                    <div class="agent-profile-sec">
                        <div class="row" style="padding: 20px; text-align:center;">
                            <div class="col-lg-12" style="text-align:center;">
                                <a style="margin: 20px; @if(Route::currentRouteName()=='inbox') background-color:#130078; color:#fff; @endif" href="{{route('inbox')}}" class="btn btn-default pull-left mt-20">
                                    <span>الوارد</span>
                                </a>
                                <a style="margin: 20px; @if(Route::currentRouteName()=='outbox') background-color:#130078; color:#fff; @endif" href="{{route('outbox')}}" class="btn btn-default pull-left mt-20">
                                    <span>الصادر</span>
                                </a>
                                <a style="margin: 20px; @if(Route::currentRouteName()=='messages') background-color:#130078; color:#fff; @endif" href="{{route('messages')}}" class="btn btn-default pull-left mt-20">
                                    <span>ارسل رسالة</span>
                                </a>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-3">
                                <div class="tab">
                                    @foreach($messages as $message)
                                        <button class="tablinks @if($loop->index == 0) active @endif" onclick="openCity(event, 'London{{$loop->index}}')" id="defaultOpen">{{$message->subject}} <br> {{(new DateTime($message->created_at))->format('j-m-Y')}} {{(new DateTime($message->created_at))->format('h:i A')}}</button>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-lg-9">
                                @foreach($messages as $message)
                                <div id="London{{$loop->index}}" class="tabcontent" style="@if($loop->index == 0) display: block; @elseif($loop->index > 0) display: none; @endif">
                                    <div class="agent-info">
                                        <p>
                                            <h5> الموضوع : {{$message->subject}} <hr> </h5>
                                            <h5> الطالب : {{$message->about}} <hr> </h5>
                                            <h5> الراسل : {{$message->user->name}} <hr> </h5>
                                            <h5> الرسالة : {{$message->message}} </h5>
                                        </p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <!--agent-profile-sec end-->
                </div>
            </section>
        @elseif(Config::get('app.locale') == 'en')
            <section class="apartment-sec hp5 pt">
                <img src="{{asset('public/images/MyPIU.png')}}" alt="" class="img-fluid">
            </section>
            <section class="page-main-content section-padding">
                <div class="container">
                    <div class="agent-profile-sec">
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
                            <div class="col-lg-3">
                                <div class="tab">
                                    @foreach($messages as $message)
                                        <button class="tablinks @if($loop->index == 0) active @endif" onclick="openCity(event, 'London{{$loop->index}}')" id="defaultOpen">{{$message->subject}} <br> {{(new DateTime($message->created_at))->format('j-m-Y')}} {{(new DateTime($message->created_at))->format('h:i A')}}</button>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-lg-9">
                                @foreach($messages as $message)
                                <div id="London{{$loop->index}}" class="tabcontent" style="@if($loop->index == 0) display: block; @elseif($loop->index > 0) display: none; @endif">
                                    <div class="agent-info">
                                        <p>
                                            <h5> Subject : {{$message->subject}} <hr> </h5>
                                            <h5> Student : {{$message->user->name}} <hr> </h5>
                                            <h5> Sender : {{$message->sender->name}} <hr> </h5>
                                            <h5> Message : {{$message->message}} </h5>
                                        </p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <!--agent-profile-sec end-->
                </div>
            </section>
        @endif
@endsection
@include('site.pages.messages.inbox.scripts')