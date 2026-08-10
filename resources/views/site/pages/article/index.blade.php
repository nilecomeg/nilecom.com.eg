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
    <div class="page-tittle my-2 bg-gray py-3">
        <div class="container-fluid">
            <ul class="list-inline m-0">
                <li class="list-inline-item"><a href="{{route('welcome')}}">Home</a></li>
                <li class="list-inline-item"><span>/</span></li>
                <li class="list-inline-item text-black-50">{!! strip_tags($article->translate('en', true)->name) !!}</li>
            </ul>
        </div>
    </div>

    <div class="news-inner-det p-color">
        <div class="container-fluid">
            <nav class="nav nav-tab">
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='news') active @endif" href="{{route('news')}}">News</a></h1>
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='editorial') active @endif" href="{{route('editorial')}}">Editorial</a></h1>
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='reports') active @endif" href="{{route('reports')}}">Reports</a></h1>
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='interviews') active @endif" href="{{route('interviews')}}">Interviews</a></h1>
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='expert') active @endif" href="{{route('expert')}}">Expert's opinion</a></h1>
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='events') active @endif" href="{{route('events')}}">Events</a></h1>
            </nav>
            <div class="row">
                <div class="col-lg-8">
                    <div class="box-white">
                        <div class="position-relative mb-3">
                            <h1 class="h3 mb-4 pt-1 text-secondary font-weight-bold">{!! strip_tags($article->translate('en', true)->name) !!}</h1>
                            <img class="img-fluid img-fluid m-auto" src="{{asset('public/images/articles/'.$article->image)}}" alt="">
                            <figcaption>your caption here</figcaption>
                            <div class="bg-white py-3">
                                <div class="mb-3">
                                    <div class="share-news-det mb-2">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <span class="text-body pt-2 d-block">{{(new DateTime($article->date))->format('M d, Y')}}</span>
                                            </div>
                                            <div class="col-md-8">
                                                <ul class="list-inline">
                                                    <li><a href="{{$about->linkedin}}"><i class="fab fa-linkedin-in"></i></a></li>
                                                    <li><a href="{{$about->instagram}}"><i class="fab fa-instagram"></i></a></li>
                                                    <li><a href="{{$about->twitter}}"><i class="fab fa-twitter"></i></a></li>
                                                    <li><a href="{{$about->facebook}}"><i class="fab fa-facebook"></i></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <p>{!! $article->translate('en', true)->description !!}</p>
                                <p>{!! $article->translate('ar', true)->description !!}</p>
                                <p>{!! $article->translate('en', true)->details !!}</p>
                                <p>{!! $article->translate('ar', true)->details !!}</p>
                            </div>
                        </div>
                    </div>
                    <!-- News Detail End -->
                </div>
                
                <div class="col-lg-4">

                    <!-- Popular News Start -->
                    <div class="mb-3 box-white">
                        <div class="section-title mb-2">
                            <h2 class="m-0 text-capitalize font-weight-bold">Trending Now</h2>
                        </div>
                        <div class="bg-white">
                            @foreach ($trending as $item)
                            @if($loop->index < 10)
                            <div class="news-side border margin-b">
                                <div class="row d-flex align-items-center justify-content-center">
                                    <div class="col-lg-4">
                                        <a href="{{ route('article' , ['id'=>$item->id]) }}"> <img src="{{asset('public/images/articles/'.$item->image)}}" alt="" class="img-fluid"><figcaption>your caption here</figcaption></a>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="mb-2">
                                            <span class="badge badge-primary text-capitalize font-weight-semi-bold p-1 mr-2">Normal</span>
                                            <span class="text-body"><small>{{(new DateTime($item->date))->format('M d, Y')}}</small></span>
                                        </div>
                                        <h3><a class="h6 m-0 text-secondary text-capitalize font-weight-bold" href="{{ route('article' , ['id'=>$item->id]) }}">{!! strip_tags($item->translate('en', true)->name) !!}</a></h3>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endforeach
                        </div>
                        <!-- Popular News End -->
                        <div class="adv pt-1 pb-1">
                            <a href="#">
                                <img src="{{asset('vendors/site/img/ad.jpg')}}" class="img-fluid d-block m-auto" alt="">
                            </a>
                        </div>
                     </div>
                </div>
            </div>
        </div>
    </div>

    <!-- News With Sidebar End -->

    
    <div class="adv adtwo pt-1 pb-1">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6">
                    <div class="mb-2">
                        <a href="#">
                            <img class="img-fluid sm-h-auto" src="{{asset('vendors/site/img/ad-v3.jpg')}}">
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-2">
                        <a href="#">
                            <img class="img-fluid sm-h-auto" src="{{asset('vendors/site/img/ad-v3.jpg')}}">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="interviews Recent pt-1 mb-3">
        <div class="container-fluid">
            <div class="box-white">
                <div class="section-title">
                    <h2 class="m-0 text-capitalize font-weight-bold">Recent News</h2>
                    <a class="text-secondary font-weight-medium text-decoration-none" href="{{route('blog')}}">View All</a>
                </div>
            <div class="row mt-3">
                @foreach ($articles as $item)
                @if($loop->index < 4)
                <div class="col-lg-3">
                    <div class="mb-3 border">
                        <a href="{{ route('article' , ['id'=>$item->id]) }}"><img class="img-fluid " src="{{asset('public/images/articles/'.$item->image)}}" alt=""><figcaption>your caption here</figcaption></a>
                        <div class="bg-white padding-b pb-3"> 
                            <p class="text-body mb-1"><i class="fa fa-calendar-alt pr-2" aria-hidden="true"></i>{{(new DateTime($item->date))->format('M d, Y')}}</p>
                            <h3><a class="h6 d-block color text-secondary text-capitalize font-weight-bold" href="{{route('blog-details')}}">{!! strip_tags($item->translate('en', true)->name) !!}</a></h3>
                        
                        </div> 
                    </div>
                </div>
                @endif
                @endforeach
                </div>
            </div>
       </div>
    </div>
@endsection
@include('site.pages.article.scripts')