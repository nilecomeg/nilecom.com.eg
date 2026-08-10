@extends('site.layouts.master')
@section('meta')
    @if(Config::get('app.locale') == 'ar')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="Butterflies School">
    <meta property="og:image" content="{{asset('vendors/site/EN/images/seo.png')}}">
    <meta name="description" content="{{$about->translate('ar', true)->title}}">
    @elseif(Config::get('app.locale') == 'en')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="Butterflies School">
    <meta property="og:image" content="{{asset('vendors/site/EN/images/seo.png')}}">
    <meta name="description" content="{{$about->translate('en', true)->title}}">
    @endif
@endsection
@if(Config::get('app.locale') == 'ar')
    @section('title','Butterflies School')
@elseif(Config::get('app.locale') == 'en')
    @section('title','Butterflies School')
@endif
@section('styles')
    @if(Config::get('app.locale') == 'ar')
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/slick.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/slick-theme.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/responsive.css')}}">
        <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    @elseif(Config::get('app.locale') == 'en')
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/slick.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/slick-theme.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/responsive.css')}}">
        <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    @endif
@endsection
@section('content')
        @if(Config::get('app.locale') == 'ar')
        <section class="pager-sec bfr">
            <div class="container">
                <div class="pager-sec-details">
                    <h3>الطالب</h3>
                    <ul>
                        <li><a href="{{route('welcome')}}" title="">الرئيسية</a></li>
                        <li><span>{{$child->name}}</span></li>
                    </ul>
                </div>
                <!--pager-sec-details end-->
            </div>
        </section>
        <section class="listing-main-sec section-padding2">
            <div class="container">
                <div class="listing-main-sec-details">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="listing-directs">
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="grid-view-tab1" role="tabpanel" aria-labelledby="grid-view-tab1">
                                        <div class="list_products">
                                            <div class="row">
                                            @foreach($documents as $item)
                                                <div class="col-lg-2 col-md-2">
                                                    <div class="card">
                                                        <a target="_blank" href="{{asset('public/documents/'.$item->file)}}" title="">
                                                            <div class="img-block">
                                                                <div class="overlay"></div>
                                                                <img src="{{asset('public/images/documents/'.$item->type->icon)}}" alt="" class="img-fluid">
                                                                <div class="rate-info">
                                                                </div>
                                                            </div>
                                                        </a>
                                                        <div class="card-body">
                                                            <a target="_blank" href="{{asset('public/documents/'.$item->file)}}" title="">
                                                                <h3>{{$item->type->name}}</h3>
                                                            </a>
                                                        </div>
                                                        <div class="card-footer">
                                                        </div>
                                                        <a target="_blank" href="{{asset('public/documents/'.$item->file)}}" title="" class="ext-link"></a>
                                                    </div>
                                                </div>
                                            @endforeach
                                            </div>
                                        </div>
                                        <!--list_products end-->
                                    </div>
                                </div>
                                <!--tab-content end-->
                            </div>
                            <!--listing-directs end-->
                        </div>
                    </div>
                </div>
                <!--listing-main-sec-details end-->
            </div>
        </section>
        @elseif(Config::get('app.locale') == 'en')
        <section class="pager-sec bfr">
            <div class="container">
                <div class="pager-sec-details">
                    <h3>Student</h3>
                    <ul>
                        <li><a href="{{route('welcome')}}" title="">Home</a></li>
                        <li><span>{{$child->name}}</span></li>
                    </ul>
                </div>
                <!--pager-sec-details end-->
            </div>
        </section>
        <section class="listing-main-sec section-padding2">
            <div class="container">
                <div class="listing-main-sec-details">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="listing-directs">
                                <!--list-head end-->
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade active show" id="grid-view-tab1" role="tabpanel" aria-labelledby="grid-view-tab1">
                                        <div class="list_products">
                                            <div class="row">
                                                @foreach($documents as $item)
                                                <div class="col-lg-2 col-md-2">
                                                    <div class="card">
                                                        <a target="_blank" href="{{asset('public/documents/'.$item->file)}}" title="">
                                                            <div class="img-block">
                                                                <div class="overlay"></div>
                                                                <img src="{{asset('public/images/documents/'.$item->type->icon)}}" alt="" class="img-fluid">
                                                                <div class="rate-info">
                                                                </div>
                                                            </div>
                                                        </a>
                                                        <div class="card-body">
                                                            <a target="_blank" href="{{asset('public/documents/'.$item->file)}}" title="">
                                                                <h3>{{$item->type->name}}</h3>
                                                            </a>
                                                        </div>
                                                        <div class="card-footer">
                                                        </div>
                                                        <a target="_blank" href="{{asset('public/documents/'.$item->file)}}" title="" class="ext-link"></a>
                                                    </div>
                                                </div>
                                            @endforeach
                                            </div>
                                        </div>
                                        <!--list_products end-->
                                    </div>
                                </div>
                                <!--tab-content end-->
                            </div>
                            <!--listing-directs end-->
                        </div>
                    </div>
                </div>
                <!--listing-main-sec-details end-->
            </div>
        </section>
        @endif
@endsection
@include('site.pages.student.scripts')