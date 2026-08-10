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
            <div class="row">
                <div class="col-lg-8">
                    <div class="box-white mb-3">
                        <div class="news-div">
                            <div class="row no-gutters">
                                <div class="col-md-2">
                                    <div class="section-title m-0">
                                        <h2 class="text-capitalize font-weight-bold m-0">Latest News:</h2>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="breaking-news">
                                        <div class="owl-carousel tranding-carousel2 position-relative d-inline-flex align-items-center ml-3 break-padding">
                                            @foreach ($articles as $item)
                                            <div class="text-truncate"><a class="text-black" href="{{ route('news-details' , ['id'=>$item->id]) }}">{!! strip_tags($item->translate('en', true)->name) !!}</a></div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    @if(Route::currentRouteName()=='news')
                                    <a class="w-100 d-block text-center p-301 color" href="{{route('news.all')}}">View All</a>
                                    @elseif(Route::currentRouteName()=='editorial')
                                    <a class="w-100 d-block text-center p-301 color" href="{{route('editorials.all')}}">View All</a>
                                    @elseif(Route::currentRouteName()=='reports')
                                    <a class="w-100 d-block text-center p-301 color" href="{{route('reports.all')}}">View All</a>
                                    @elseif(Route::currentRouteName()=='interviews')
                                    <a class="w-100 d-block text-center p-301 color" href="{{route('interviews.all')}}">View All</a>
                                    @elseif(Route::currentRouteName()=='expert')
                                    <a class="w-100 d-block text-center p-301 color" href="{{route('experts.all')}}">View All</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="news-bottom">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="owl-carousel main-carousel2 position-relative">
                                        @foreach ($articles as $item)
                                        @if($item->highlight == 1)
                                        <div class="position-relative overflow-hidden">
                                        <a href="{{ route('news-details' , ['id'=>$item->id]) }}"> <img class="img-fluid" src="{{asset('public/images/articles/'.$item->image)}}" ><figcaption>your caption here</figcaption></a>
                                            <div class="box">
                                                <h3><a class="d-block my-2 text-capitalize font-weight-bold text-black" href="{{ route('news-details' , ['id'=>$item->id]) }}">{!! strip_tags($item->translate('en', true)->name) !!}</a></h3>
                                            </div>
                                        </div>
                                        @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @if(Route::currentRouteName()=='news')
                            <a href="@if(Route::currentRouteName()=='events') {{route('events')}} @else {{route('news.all')}} @endif" class="d-block w-50 text-center m-auto text-white btn btn-read mb-2">View All News<i class="fa fa-arrow-right pl-2"></i></a>
                            @elseif(Route::currentRouteName()=='editorial')
                            <a href="@if(Route::currentRouteName()=='events') {{route('events')}} @else {{route('editorials.all')}} @endif" class="d-block w-50 text-center m-auto text-white btn btn-read mb-2">View All Editorials<i class="fa fa-arrow-right pl-2"></i></a>
                            @elseif(Route::currentRouteName()=='reports')
                            <a href="@if(Route::currentRouteName()=='events') {{route('events')}} @else {{route('reports.all')}} @endif" class="d-block w-50 text-center m-auto text-white btn btn-read mb-2">View All Reports<i class="fa fa-arrow-right pl-2"></i></a>
                            @elseif(Route::currentRouteName()=='interviews')
                            <a href="@if(Route::currentRouteName()=='events') {{route('events')}} @else {{route('interviews.all')}} @endif" class="d-block w-50 text-center m-auto text-white btn btn-read mb-2">View All Interviews<i class="fa fa-arrow-right pl-2"></i></a>
                            @elseif(Route::currentRouteName()=='expert')
                            <a href="@if(Route::currentRouteName()=='events') {{route('events')}} @else {{route('experts.all')}} @endif" class="d-block w-50 text-center m-auto text-white btn btn-read mb-2">View All Expert's opinions<i class="fa fa-arrow-right pl-2"></i></a>
                            @endif
                        </div>
                        <div class="news-bottom">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="owl-carousel main-carousel2 position-relative">
                                        <ul>
                                            @foreach ($articles as $item)
                                            @if($loop->index < 9)
                                            <li>
                                                <a class="d-block my-2 text-capitalize font-weight-bold text-black" href="{{ route('news-details' , ['id'=>$item->id]) }}">• {!! strip_tags($item->translate('en', true)->name) !!} <i class="color">({{(new DateTime($item->date))->format('M d Y')}})</i></a>
                                            </li>
                                            @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">

                    <!-- Popular News Start -->
                    <div class="box-white mb-3">
                        <div class="section-title mb-2">
                            <h2 class="m-0 text-capitalize font-weight-bold">Trending Now</h2>
                            <a href="{{route('news.all')}}">View All</a>
                        </div>
                        <div class="bg-white">
                            @foreach ($trending as $item)
                            @if($loop->index < 9)
                            <div class="news-side border margin-b">
                                <div class="row d-flex align-items-center justify-content-center">
                                    <div class="col-lg-4">
                                       <a href="{{ route('news-details' , ['id'=>$item->id]) }}"><img src="{{asset('public/images/articles/'.$item->image)}}" alt="" class="img-fluid img-side sm-h-auto"><figcaption>your caption here</figcaption></a>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="mb-2">
                                            <span class="text-body"><small>{{(new DateTime($item->date))->format('M d Y')}}</small></span><br>
                                            <span class="h6 m-0 text-secondary text-capitalize">{{ \Illuminate\Support\Str::limit($item->translate('en', true)->name, 70, $end='...') }}</span>
                                        </div>
                                        <h3><a class="h6 m-0 text-secondary text-capitalize" href="{{ route('news-details' , ['id'=>$item->id]) }}">{!! \Illuminate\Support\Str::limit(strip_tags($item->translate('en', true)->header), 70, $end='...') !!}</a></h3>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endforeach
                        </div>
                    </div>
                    <!-- Popular News End -->

                </div>
            </div>
        </div>
    </div>

    <!-- News With Sidebar End -->

    <div class="adv adthree pt-1">
        <div class="container-fluid">
            <div class="row">
                @foreach($ads as $ad)
                @if($ad->size == '600 X 140' && $ad->position == 'Left')
                <div class="col-lg-4">
                    <div class="mb-3">
                        <a href="{{$ad->url}}">
                            <img class="img-fluid sm-h-auto" src="{{asset('public/images/advertising/'.$ad->image)}}">
                        </a>
                    </div>
                </div>
                @endif
                @endforeach
                @foreach($ads as $ad)
                @if($ad->size == '600 X 140' && $ad->position == 'Center')
                <div class="col-lg-4">
                    <div class="mb-3">
                        <a href="{{$ad->url}}">
                            <img class="img-fluid sm-h-auto" src="{{asset('public/images/advertising/'.$ad->image)}}">
                        </a>
                    </div>
                </div>
                @endif
                @endforeach
                @foreach($ads as $ad)
                @if($ad->size == '600 X 140' && $ad->position == 'Right')
                <div class="col-lg-4">
                    <div class="mb-3">
                        <a href="{{$ad->url}}">
                            <img class="img-fluid sm-h-auto" src="{{asset('public/images/advertising/'.$ad->image)}}">
                        </a>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>

    
    <div class="interviews pt-1">
        <div class="container-fluid">
            <div class="box-white mb-3">
                <div class="section-title">
                    <h2 class="m-0 text-capitalize font-weight-bold">Editorial</h2>
                    <a href="{{route('editorials.all')}}">View All</a>
                </div>
                <div class="row mt-3">
                    @foreach ($editorials as $item)
                    <div class="col-lg-3">
                        <div class="mb-2 border">
                            <a href="{{ route('news-details' , ['id'=>$item->id]) }}"><img class="img-fluid img-w4 sm-h-auto" src="{{asset('public/images/articles/'.$item->image)}}" alt="" ><figcaption>your caption here</figcaption></a>
                            <div class="bg-white padding-b"> 
                                <div class="mb-2">
                                    @if($item->country != null)<span class="badge badge-primary text-capitalize font-weight-semi-bold p-2 mr-2" >{{$item->country->name}}</span>@endif
                                </div>
                                <h3><a class="h6 d-block mb-3 text-secondary text-capitalize font-weight-bold" href="{{ route('news-details' , ['id'=>$item->id]) }}">{{ \Illuminate\Support\Str::limit($item->translate('en', true)->name, 70, $end='...') }}</a></h3>
                                    <a href="{{ route('news-details' , ['id'=>$item->id]) }}" class="read-btn">Read More</a>
                            </div> 
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="adv adtwo pt-1 pb-1">
        <div class="container-fluid">
            <div class="row">
                @foreach($ads as $ad)
                @if($ad->size == '800 X 115' && $ad->position == 'Left')
                <div class="col-lg-6">
                    <div class="mb-2">
                        <a href="#">
                            <img class="img-fluid sm-h-auto" src="{{asset('public/images/advertising/'.$ad->image)}}">
                        </a>
                    </div>
                </div>
                @endif
                @if($ad->size == '800 X 115' && $ad->position == 'Right')
                <div class="col-lg-6">
                    <div class="mb-2">
                        <a href="#">
                            <img class="img-fluid sm-h-auto" src="{{asset('public/images/advertising/'.$ad->image)}}">
                        </a>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>

    <div class="interviews pt-1">
        <div class="container-fluid">
            <div class="box-white mb-3">
                <div class="section-title">
                    <h2 class="m-0 text-capitalize font-weight-bold">Reports</h2>
                    <a href="{{route('reports.all')}}">View All</a>
                </div>
                <div class="row mt-3">
                    @foreach ($reports as $item)
                    <div class="col-lg-3">
                        <div class="mb-2 border">
                            <a href="{{ route('news-details' , ['id'=>$item->id]) }}"><img class="img-fluid img-w4 sm-h-auto" src="{{asset('public/images/articles/'.$item->image)}}" alt="" ><figcaption>your caption here</figcaption></a>
                            <div class="bg-white padding-b"> 
                                <div class="mb-2">
                                    @if($item->country != null)<span class="badge badge-primary text-capitalize font-weight-semi-bold p-2 mr-2" >{{$item->country->name}}</span>@endif
                                </div>
                                <h3><a class="h6 d-block mb-3 text-secondary text-capitalize font-weight-bold" href="{{ route('news-details' , ['id'=>$item->id]) }}">{{ \Illuminate\Support\Str::limit($item->translate('en', true)->name, 70, $end='...') }}</a></h3>
                                    <a href="{{ route('news-details' , ['id'=>$item->id]) }}" class="read-btn">Read More</a>
                            </div> 
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>


    <div class="interviews pt-1">
        <div class="container-fluid">
            <div class="box-white mb-3">
                <div class="section-title">
                    <h2 class="m-0 text-capitalize font-weight-bold">Interviews</h2>
                    <a href="{{route('interviews.all')}}">View All</a>
                </div>
                <div class="row mt-3">
                    @foreach ($interviews as $item)
                    <div class="col-lg-3">
                        <div class="mb-2 border">
                            <a href="{{ route('news-details' , ['id'=>$item->id]) }}"><img class="img-fluid img-w4 sm-h-auto" src="{{asset('public/images/articles/'.$item->image)}}" alt="" ><figcaption>your caption here</figcaption></a>
                            <div class="bg-white padding-b"> 
                                <div class="mb-2">
                                    @if($item->country != null)<span class="badge badge-primary text-capitalize font-weight-semi-bold p-2 mr-2" >{{$item->country->name}}</span>@endif
                                </div>
                                <h3><a class="h6 d-block mb-3 text-secondary text-capitalize font-weight-bold" href="{{ route('news-details' , ['id'=>$item->id]) }}">{{ \Illuminate\Support\Str::limit($item->translate('en', true)->name, 70, $end='...') }}</a></h3>
                                    <a href="{{ route('news-details' , ['id'=>$item->id]) }}" class="read-btn">Read More</a>
                            </div> 
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
@include('site.pages.news.scripts')