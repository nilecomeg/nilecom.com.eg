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
                <li class="list-inline-item text-black-50">Researches</li>
            </ul>
        </div>
    </div>

    <div class="researches-inner">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8">
                    <div class="box-white mb-3">
                        <div class="mb-3 bg-city">
                            <div class="section-title mb-0">
                                <h1 class="h2 m-0 text-capitalize ">
                                    Browse Research Categories</h1>
                            </div>
                            <div class="bg-white border border-top-0 p-3">
                                <div class="row">
                                    @foreach ($categories as $item)
                                    <div class="col-lg-3">
                                        <p class="mb-0"><a href="{{ route('research.category' , ['id'=>$item->id]) }}" class="btn btn-outline-secondary w-100  m-1 text-left @if($item->id == $cat_id) active @endif"><i class="fa fa-star color pr-2 f-12"></i>{{ $item->translate('en', true)->name }}</a></p>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            @foreach ($articles as $item)
                                    <div class="col-lg-4">
                                        <div class="mb-3 border">
                                            <a href="{{ route('research' , ['id'=>$item->id]) }}"><img class="img-fluid img-re sm-h-auto" src="{{asset('vendors/site/img/news-700x435-1.jpg')}}" alt="" ><figcaption>your caption here</figcaption></a>
                                            <div class="bg-white padding-b"> 
                                                <p><a class=" h6 d-block mb-0 text-secondary text-capitalize " href="{{ route('research' , ['id'=>$item->id]) }}">{!! \Illuminate\Support\Str::limit(strip_tags($item->translate('en', true)->name), 60, $end='...') !!}</a></p>
                                                <p><a class=" h6 d-block mb-0 text-secondary text-capitalize " href="{{ route('research' , ['id'=>$item->id]) }}">{!! \Illuminate\Support\Str::limit(strip_tags($item->translate('en', true)->header), 60, $end='...') !!}</a></p>
                                                <a href="{{ route('research' , ['id'=>$item->id]) }}" class="read-btn">Read More</a>
                                            </div> 
                                        </div>
                                    </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <!-- Popular News Start -->
                     <div class="box-white mb-3">
                        <div class="section-title mb-2">
                            <h2 class="m-0 text-capitalize ">Added Recently</h2>
                        </div>
                        <div class="bg-white">
                            @foreach ($researches as $item)
                            @if($loop->index < 8)
                                    <div class="news-side border margin-b">
                                        <div class="row d-flex align-items-center justify-content-center">
                                            <div class="col-lg-4">
                                                <a href="{{ route('research' , ['id'=>$item->id]) }}"><img src="{{asset('vendors/site/img/news-700x435-1.jpg')}}" alt="" class="img-fluid img-side sm-h-auto"><figcaption>your caption here</figcaption></a>
                                            </div>
                                            <div class="col-lg-8">
                                                <p><a class="h6 m-0 text-secondary text-capitalize " href="{{ route('research' , ['id'=>$item->id]) }}">{!! \Illuminate\Support\Str::limit(strip_tags($item->translate('en', true)->name), 60, $end='...') !!}</a></p>
                                                <p><a class="h6 m-0 text-secondary text-capitalize " href="{{ route('research' , ['id'=>$item->id]) }}">{!! \Illuminate\Support\Str::limit(strip_tags($item->translate('en', true)->header), 60, $end='...') !!}</a></p>
                                            </div>
                                        </div>
                                    </div>
                            @endif
                            @endforeach
                            
                           <div class="adv pt-1">
                               <a href="#"> <img src="{{asset('vendors/site/img/ad-research.jpg')}}" class="img-fluid d-block mb-3 ad-research sm-h-auto" alt=""></a>
                               <a href="#"> <img src="{{asset('vendors/site/img/ad-research.jpg')}}" class="img-fluid d-block mb-3 ad-research sm-h-auto" alt=""></a>
                           </div>
                        </div>
                    </div>
                    <!-- Popular News End -->

                </div>
                <div class="col-lg-12">
                {{ $articles->links() }}
                <br><br>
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
@include('site.pages.researches.scripts')