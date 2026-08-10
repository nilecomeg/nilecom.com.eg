@extends('site.layouts.master')
@section('meta')
    @if(Config::get('app.locale') == 'ar')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="Egypt Official Textile Industry Portal">
    <meta property="og:image" content="{{asset('vendors/site/img/logo.png')}}">
    <meta name="description" content="There is no need to mention the vital impact that the Internet has played in every walk of life, and specifically in the business world. Faster, swifter, more efficient are adjectives synopsis with the breading of the Internet in our everyday business.">
    @elseif(Config::get('app.locale') == 'en')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="Egypt Official Textile Industry Portal">
    <meta property="og:image" content="{{asset('vendors/site/img/logo.png')}}">
    <meta name="description" content="There is no need to mention the vital impact that the Internet has played in every walk of life, and specifically in the business world. Faster, swifter, more efficient are adjectives synopsis with the breading of the Internet in our everyday business.">
    @endif
@endsection
@if(Config::get('app.locale') == 'ar')
    @section('title','Egypt Official Textile Industry Portal')
@elseif(Config::get('app.locale') == 'en')
    @section('title','Egypt Official Textile Industry Portal')
@endif
@section('styles')
    <!-- Libraries Stylesheet -->
    <link href="{{asset('vendors/site/lib/fontawesome/css/all.min.css')}}" rel="stylesheet"/>
    <link href="{{asset('vendors/site/lib/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/site/lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{asset('vendors/site/css/style.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
@endsection
@section('content')
    <div class="news news-inner">
        <div class="container-fluid">
            <nav class="nav nav-tab">
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='news') active @endif" href="{{route('news')}}">News</a></h1>
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='editorial') active @endif" href="{{route('editorial')}}">Editorial</a></h1>
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='reports') active @endif" href="{{route('reports')}}">Reports</a></h1>
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='interviews') active @endif" href="{{route('interviews')}}">Interviews</a></h1>
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='expert') active @endif" href="{{route('expert')}}">Expert's opinion</a></h1>
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='events') active @endif" href="{{route('events')}}">Events</a></h1>
            </nav>
            <div class="interviews pt-1">
                <div class="container-fluid">
                    <div class="box-white mb-3">
                        <div class="row mt-3">
                            @foreach ($articles as $item)
                            <div class="col-lg-3">
                                <div class="mb-2 border">
                                    <a href="{{ route('news-details' , ['id'=>$item->id]) }}"><img class="img-fluid img-w4 sm-h-auto" src="{{asset('public/images/articles/'.$item->image)}}" alt="" ><figcaption>your caption here</figcaption></a>
                                    <div class="bg-white padding-b"> 
                                        <div class="mb-2">
                                            @if($item->country != null)<span class="badge badge-primary text-capitalize font-weight-semi-bold p-2 mr-2" >{{$item->country->name}}</span>@endif
                                        </div>
                                        <h3><a class="h6 d-block mb-3 text-secondary text-capitalize font-weight-bold" href="{{ route('news-details' , ['id'=>$item->id]) }}">{{ \Illuminate\Support\Str::limit($item->translate('en', true)->name, 70, $end='...') }}</a></h3>
                                        <!--<p class="m-0">{!! strip_tags($item->translate('en', true)->header) !!}</p>-->
                                            <a href="{{ route('news-details' , ['id'=>$item->id]) }}" class="read-btn">Read More</a>
                                    </div> 
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="row">
                            {{ $articles->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- News With Sidebar End -->

    <div class="adv adthree pt-1">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-4">
                    <div class="mb-3">
                        <a href="#">
                            <img class="img-fluid sm-h-auto" src="{{asset('vendors/site/img/ad-v.jpg')}}">
                        </a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="mb-3">
                        <a href="#">
                            <img class="img-fluid sm-h-auto" src="{{asset('vendors/site/img/ad-v.jpg')}}">
                        </a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="mb-3">
                        <a href="#">
                            <img class="img-fluid sm-h-auto" src="{{asset('vendors/site/img/ad-v.jpg')}}">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@include('site.pages.blog.scripts')