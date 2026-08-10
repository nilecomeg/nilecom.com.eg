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
    @section('title','Butterflies Schools')
@elseif(Config::get('app.locale') == 'en')
    @section('title','Butterflies Schools')
@endif
@section('styles')
    @if(Config::get('app.locale') == 'ar')
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/slick.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/slick-theme.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/home-responsive.css')}}">
        <link href="{{asset('vendors/site/AR/css/swiper.css')}}" rel="stylesheet">
        <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    @elseif(Config::get('app.locale') == 'en')
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/slick.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/slick-theme.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/home-responsive.css')}}">
        <link href="{{asset('vendors/site/EN/css/swiper.css')}}" rel="stylesheet">
        <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    @endif
@endsection
@section('content')
    @if(Config::get('app.locale') == 'en')
        <section class="main-banner-sec">
            <!--<div class="swiper-container slideshow">
                <div class="swiper-wrapper" id="gallery_wrapper">
                @foreach ($sliders as $item)
                  <div class="swiper-slide">
                    <img class="swiper-img" src="{{asset('public/images/sliders/'.$item->image)}}" alt="">
                  </div>
                @endforeach
                </div>
                <div class="swiper-button-next"></div>  
                <div class="swiper-button-prev"></div>  
            </div>-->
            <div style="width:50%;position:relative;"><video  style="height: inherit;width: 200%;" muted="" autoplay="" playsinline="" loop="" id="video-banner" class="video-banner"><source _ngcontent-uvs-c37="" type="video/mp4" src="https://butterfliesschools.com/public/videos/butterfliesschools.mp4"></video></div>
        </section>
        <!--main-banner-sec end-->

        <section class="banner hp7">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="banner-content">
                            <h1> <br><br> </h1>
                        </div>
                        <div class="widget-property-search">
                            <form action="{{route('products')}}" class="row banner-search">
                                <div class="form_field full">
                                    <input type="text" class="form-control" placeholder="Search here...">
                                </div>
                                <div class="feat-srch">
                                    <!--more-feat end-->
                                    <div class="form_field">
                                        <a href="{{route('products')}}" class="btn btn-outline-primary ">
                                            <span>Search</span>
                                        </a>
                                    </div>
                                </div>
                                <!--more-feat end-->
                                <!--features_list end-->
                            </form>
                            <!--baner-form end-->
                        </div>
                        <!--widget-property-search end-->
                    </div>
                </div>
            </div>
        </section>

        <section class="apartment-sec hp5 section-padding">
            <div class="container">
                <div class="card">
                    <a href="{{route('about')}}" title="">
                        <div class="img-block">
                            <div class="overlay"></div>
                            <img src="{{asset('public/images/about/'.$about->image)}}" alt="" class="img-fluid">
                        </div>
                    </a>
                    <div class="card_bod_full">
                        <div class="card-body">
                            <a href="{{route('about')}}" title="">
                                <h3>{{$about->translate('en', true)->title}}
                                    <hr>
                                </h3>

                            </a>
                            <p>
                                {{$about->translate('en', true)->content}}
                            </p>
                        </div>
                    </div>
                    <!--card_bod_full end-->
                    <a href="{{route('about')}}" title="" class="ext-link"></a>
                </div>
            </div>
        </section>
        <!--apartment-sec end-->

        <!--<section class="popular-listing hp5 section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-heading">
                            <span>Discover</span>
                            <h3>Populer Listing</h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                @foreach($products as $item)
                @if($loop->index < 3)
                    <div class="col-lg-4 col-md-6">
                        <div class="card">
                            <a href="{{ route('product' , ['id' => $item->id]) }}" title="">
                                <div class="img-block">
                                    <div class="overlay"></div>
                                    <img src="{{asset('public/images/products/'.$item->image)}}" alt="" class="img-fluid">
                                    <!--<div class="rate-info">
                                        @if($item->discount > 0)
                                            <h5>{{(integer)((integer)$item->price * ((100 - $item->discount)/100))}} EGP</h5>
                                            <span style="text-decoration: line-through;">{{(integer)$item->price}} EGP</span>
                                        @elseif($item->discount == 0 || $item->discount == null)
                                            <h5>{{(integer)$item->price}} EGP</h5>
                                        @endif
                                    </div>
                                </div>
                            </a>
                            <div class="card-body">
                                <a href="{{ route('product' , ['id' => $item->id]) }}" title="">
                                    <h3>{{$item->translate('en', true)->name}}</h3>
                                </a>
                            </div>
                            <div class="card-footer">
                                <ul>
                                @foreach($item->features as $f)
                                    <li>{{$f->translate('en', true)->name}}</li>
                                @endforeach
                                </ul>
                            </div>
                            <!--<div class="card-footer">
                                @if($item->stock <= 0)
                                <p>out of stock</p>
                                @elseif($item->stock > 0)
                                <form method="post" id="wishlist_product_{{$item->id}}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{$item->id}}">
                                    <button type="submit" class="pull-left">
                                        <i class="la la-heart-o"></i>
                                    </button>
                                </form>
                                <form method="post" id="product_{{$item->id}}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{$item->id}}">
                                    <button type="submit" class="pull-left">
                                        <i class="la la-shopping-cart"></i>
                                    </button>
                                    @foreach($item->colors as $p) 
                                        <button onclick="window.location='{{ route('product' , ['id' => $p->product_id]) }}';" class="pull-right">
                                            <i class="la la-shopping-cart" style="color: {{$p->color}}; background-color: {{$p->color}}; border: 1px solid #000;"></i>
                                        </button>
                                    @endforeach
                                </form>
                                @endif
                            </div>
                            <a href="{{ route('product' , ['id' => $item->id]) }}" title="" class="ext-link"></a>
                        </div>
                    </div>
                @endif
                @endforeach
                    <div class="col-lg-12">
                        <div class="load-more-posts">
                            <a href="{{route('products')}}" title="" class="btn2">Load More</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>-->
        <!--<section class="blog-grid hp6 section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-heading">
                            <h3>Categories</h3>
                        </div>
                    </div>
                </div>
                <div class="blog-grid-posts mg">
                    <div class="row">
                        @foreach($categories as $category)
                        @if($loop->index > 3)
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="blog-img">
                                    <a href="{{ route('product.category' , ['id' => $category->id]) }}" title="">
                                        <img src="{{asset('public/images/categories/'.$category->image)}}" alt="">
                                    </a>
                                    <div class="view-post">
                                        <a href="{{ route('product.category' , ['id' => $category->id]) }}" title="" class="view-posts">Show More</a>
                                    </div>
                                </div>
                                <div class="post_info">
                                    <h3><a href="{{ route('product.category' , ['id' => $category->id]) }}" title="">{{$category->translate('en', true)->name}}</a></h3>
                                </div>
                                <a href="{{ route('product.category' , ['id' => $category->id]) }}" title="" class="ext-link"></a>
                            </div>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </section>-->
        <section class="popular-cities hp6 section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-heading">
                            <span>Categories</span>
                            <h3>Find Perfect Services</h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <a href="#">
                            <div class="card">
                                <div class="overlay"></div>
                                <div class="overlay-stick"></div>
                                <img src="{{asset('public/images/categories/'.$category1->image)}}" alt="" class="img-fluid">
                                <div class="card-body">
                                    <h4>{{$category1->translate('en', true)->name}}</h4>
                                    <i class="fa fa-angle-right"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <div class="row">
                            <div class="col-lg-6">
                                <a href="#">
                                    <div class="card mgb-30">
                                        <div class="overlay"></div>
                                        <div class="overlay-stick"></div>
                                        <img src="{{asset('public/images/categories/'.$category2->image)}}" alt="" class="img-fluid">
                                        <div class="card-body">
                                            <h4>{{$category2->translate('en', true)->name}}</h4>
                                            <i class="fa fa-angle-right"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-6">
                                <a href="#">
                                    <div class="card mgb-30">
                                        <div class="overlay"></div>
                                        <div class="overlay-stick"></div>
                                        <img src="{{asset('public/images/categories/'.$category3->image)}}" alt="" class="img-fluid">
                                        <div class="card-body">
                                            <h4>{{$category3->translate('en', true)->name}}</h4>
                                            <i class="fa fa-angle-right"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-6">
                                <a href="#">
                                    <div class="card">
                                        <div class="overlay"></div>
                                        <div class="overlay-stick"></div>
                                        <img src="{{asset('public/images/categories/'.$category4->image)}}" alt="" class="img-fluid">
                                        <div class="card-body">
                                            <h4>{{$category4->translate('en', true)->name}}</h4>
                                            <i class="fa fa-angle-right"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-6">
                                <a href="#">
                                    <div class="card">
                                        <div class="overlay"></div>
                                        <div class="overlay-stick"></div>
                                        <img src="{{asset('public/images/categories/'.$category5->image)}}" alt="" class="img-fluid">
                                        <div class="card-body">
                                            <h4>{{$category5->translate('en', true)->name}}</h4>
                                            <i class="fa fa-angle-right"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="blog-grid hp6 section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-heading">
                            <span>Our News</span>
                            <h3>Recent News</h3>
                        </div>
                    </div>
                </div>
                <div class="blog-grid-posts mg">
                    <div class="row">
                        @foreach($articles as $article)
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="blog-img">
                                    <a href="{{ route('article' , ['id' => $article->id]) }}" title="">
                                        <img src="{{asset('public/images/articles/'.$article->image)}}" alt="" class="img-fluid">
                                    </a>
                                    <div class="view-post">
                                        <a href="{{ route('article' , ['id' => $article->id]) }}" title="" class="view-posts">View Post</a>
                                    </div>
                                </div>
                                <!--blog-img end-->
                                <div class="post_info">
                                    <ul class="post-nfo">
                                        <li><i class="la la-calendar"></i>{{(new DateTime($article->created_at))->format('j-m-Y')}} {{(new DateTime($article->created_at))->format('h:i A')}}</li>
                                    </ul>
                                    <h3><a href="{{ route('article' , ['id' => $article->id]) }}" title="">{{$article->translate('en', true)->name}}</a></h3>
                                    <p>{{$article->translate('en', true)->header}}</p>
                                    <a href="{{ route('article' , ['id' => $article->id]) }}" title="">Read More<i class="la la-long-arrow-right"></i></a>
                                </div>
                                <a href="{{ route('article' , ['id' => $article->id]) }}" title="" class="ext-link"></a>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                        @endforeach
                    </div>
                </div>
                <!--blog-grid-posts end-->
            </div>
        </section>
        <!--<section class="explore-feature hp6 section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-heading">
                            <span>Explore Features</span>
                            <h3>Service You Need</h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-sm-6 col-md-6 col-lg-4">
                        <a href="#" title="">
                            <div class="card">
                                <div class="card-body">
                                    <i class="icon-home"></i>
                                    <h3>Perfect Tools</h3>
                                    <p>Aenean sollicitudin, lorem quis bibendum auctor, nisi elit conseat ipsum, nec sagittis sem nibh.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-4 col-sm-6 col-md-6 col-lg-4">
                        <a href="#" title="">
                            <div class="card">
                                <div class="card-body">
                                    <i class="icon-cursor"></i>
                                    <h3>Search in Click</h3>
                                    <p>Aenean sollicitudin, lorem quis bibendum auctor, nisi elit conseat ipsum, nec sagittis sem nibh.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-4 col-sm-6 col-md-6 col-lg-4">
                        <a href="#" title="">
                            <div class="card">
                                <div class="card-body">
                                    <i class="icon-lock"></i>
                                    <h3>User Control</h3>
                                    <p>Aenean sollicitudin, lorem quis bibendum auctor, nisi elit conseat ipsum, nec sagittis sem nibh.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>-->

        
    @elseif(Config::get('app.locale') == 'ar')
        <section class="main-banner-sec">
            <!--<div class="swiper-container slideshow">
                <div class="swiper-wrapper" id="gallery_wrapper">
                @foreach ($sliders as $item)
                  <div class="swiper-slide">
                    <img class="swiper-img" src="{{asset('public/images/sliders/'.$item->image)}}" alt="">
                  </div>
                @endforeach
                </div>
                <div class="swiper-button-next"></div>  
                <div class="swiper-button-prev"></div>  
            </div>-->
            <div style="width:50%;position:relative;"><video  style="height: inherit;width: 200%;" muted="" autoplay="" playsinline="" loop="" id="video-banner" class="video-banner"><source _ngcontent-uvs-c37="" type="video/mp4" src="https://butterfliesschools.com/public/videos/butterfliesschools.mp4"></video></div>
        </section>
        <!--main-banner-sec end-->

        <section class="banner hp7">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="banner-content">
                            <h1> <br><br><br><br><br> </h1>
                        </div>
                        <div class="widget-property-search">
                            <form action="{{route('products')}}" class="row banner-search">
                                <div class="form_field full">
                                    <input type="text" class="form-control" placeholder="ابحث هنا...">
                                </div>
                                <div class="feat-srch">
                                    <!--more-feat end-->
                                    <div class="form_field">
                                        <a href="{{route('products')}}" class="btn btn-outline-primary ">
                                            <span>ابحث</span>
                                        </a>
                                    </div>
                                </div>
                                <!--more-feat end-->
                                <!--features_list end-->
                            </form>
                            <!--baner-form end-->
                        </div>
                        <!--widget-property-search end-->
                    </div>
                </div>
            </div>
        </section>

        <section class="apartment-sec hp5 section-padding">
            <div class="container">
                <div class="card">
                    <a href="{{route('about')}}" title="">
                        <div class="img-block">
                            <div class="overlay"></div>
                            <img src="{{asset('public/images/about/'.$about->image)}}" alt="" class="img-fluid">
                        </div>
                    </a>
                    <div class="card_bod_full">
                        <div class="card-body">
                            <a href="{{route('about')}}" title="">
                                <h3>{{$about->translate('ar', true)->title}}
                                    <hr>
                                </h3>

                            </a>
                            <p>
                                {{$about->translate('ar', true)->content}}
                            </p>
                        </div>
                    </div>
                    <!--card_bod_full end-->
                    <a href="{{route('about')}}" title="" class="ext-link"></a>
                </div>
            </div>
        </section>
        <!--apartment-sec end-->

        <section class="popular-listing hp5 section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-heading">
                            <span>اكتشف</span>
                            <h3>اشهر الفنادق</h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                @foreach($products as $item)
                @if($loop->index < 3)
                    <div class="col-lg-4 col-md-6">
                        <div class="card">
                            <a href="{{ route('product' , ['id' => $item->id]) }}" title="">
                                <div class="img-block">
                                    <div class="overlay"></div>
                                    <img src="{{asset('public/images/products/'.$item->image)}}" alt="" class="img-fluid">
                                    <!--<div class="rate-info">
                                        @if($item->discount > 0)
                                            <h5>{{(integer)((integer)$item->price * ((100 - $item->discount)/100))}} ج.م</h5>
                                            <span style="text-decoration: line-through;">{{(integer)$item->price}} ج.م</span>
                                        @elseif($item->discount == 0 || $item->discount == null)
                                            <h5>{{(integer)$item->price}} ج.م</h5>
                                        @endif
                                    </div>-->
                                </div>
                            </a>
                            <div class="card-body">
                                <a href="{{ route('product' , ['id' => $item->id]) }}" title="">
                                    <h3>{{$item->translate('ar', true)->name}}</h3>
                                </a>
                            </div>
                            <div class="card-footer">
                                <ul>
                                @foreach($item->features as $f)
                                    <li>{{$f->translate('ar', true)->name}}</li>
                                @endforeach
                                </ul>
                            </div>
                            <!--<div class="card-footer">
                                @if($item->stock <= 0)
                                <p>out of stock</p>
                                @elseif($item->stock > 0)
                                <form method="post" id="wishlist_product_{{$item->id}}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{$item->id}}">
                                    <button type="submit" class="pull-left">
                                        <i class="la la-heart-o"></i>
                                    </button>
                                </form>
                                <form method="post" id="product_{{$item->id}}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{$item->id}}">
                                    <button type="submit" class="pull-left">
                                        <i class="la la-shopping-cart"></i>
                                    </button>
                                    @foreach($item->colors as $p) 
                                        <button onclick="window.location='{{ route('product' , ['id' => $p->product_id]) }}';" class="pull-right">
                                            <i class="la la-shopping-cart" style="color: {{$p->color}}; background-color: {{$p->color}}; border: 1px solid #000;"></i>
                                        </button>
                                    @endforeach
                                </form>
                                @endif
                            </div>-->
                            <a href="{{ route('product' , ['id' => $item->id]) }}" title="" class="ext-link"></a>
                        </div>
                    </div>
                @endif
                @endforeach
                    <div class="col-lg-12">
                        <div class="load-more-posts">
                            <a href="{{route('products')}}" title="" class="btn2">عرض المزيد</a>
                        </div>
                        <!--load-more end-->
                    </div>
                </div>
            </div>
        </section>
        <!--<section class="blog-grid hp6 section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-heading">
                            <h3>االفئات</h3>
                        </div>
                    </div>
                </div>
                <div class="blog-grid-posts mg">
                    <div class="row">
                        @foreach($categories as $category)
                        @if($loop->index > 3)
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="blog-img">
                                    <a href="{{ route('product.category' , ['id' => $category->id]) }}" title="">
                                        <img src="{{asset('public/images/categories/'.$category->image)}}" alt="">
                                    </a>
                                    <div class="view-post">
                                        <a href="{{ route('product.category' , ['id' => $category->id]) }}" title="" class="view-posts">عرض المقال</a>
                                    </div>
                                </div>
                                <div class="post_info">
                                    <h3><a href="{{ route('product.category' , ['id' => $category->id]) }}" title="">{{$category->translate('ar', true)->name}}</a></h3>
                                </div>
                                <a href="{{ route('product.category' , ['id' => $category->id]) }}" title="" class="ext-link"></a>
                            </div>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </section>-->
        <section class="popular-cities hp6 section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-heading">
                            <span>الفئات</span>
                            <h3>اكتشف اروع الخدمات</h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <a href="#">
                            <div class="card">
                                <div class="overlay"></div>
                                <div class="overlay-stick"></div>
                                <img src="{{asset('public/images/categories/'.$category1->image)}}" alt="" class="img-fluid">
                                <div class="card-body">
                                    <h4>{{$category1->translate('ar', true)->name}}</h4>
                                    <i class="fa fa-angle-right"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <div class="row">
                            <div class="col-lg-6">
                                <a href="#">
                                    <div class="card mgb-30">
                                        <div class="overlay"></div>
                                        <div class="overlay-stick"></div>
                                        <img src="{{asset('public/images/categories/'.$category2->image)}}" alt="" class="img-fluid">
                                        <div class="card-body">
                                            <h4>{{$category2->translate('ar', true)->name}}</h4>
                                            <i class="fa fa-angle-right"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-6">
                                <a href="#">
                                    <div class="card mgb-30">
                                        <div class="overlay"></div>
                                        <div class="overlay-stick"></div>
                                        <img src="{{asset('public/images/categories/'.$category3->image)}}" alt="" class="img-fluid">
                                        <div class="card-body">
                                            <h4>{{$category3->translate('ar', true)->name}}</h4>
                                            <i class="fa fa-angle-right"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-6">
                                <a href="#">
                                    <div class="card">
                                        <div class="overlay"></div>
                                        <div class="overlay-stick"></div>
                                        <img src="{{asset('public/images/categories/'.$category4->image)}}" alt="" class="img-fluid">
                                        <div class="card-body">
                                            <h4>{{$category4->translate('ar', true)->name}}</h4>
                                            <i class="fa fa-angle-right"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-6">
                                <a href="#">
                                    <div class="card">
                                        <div class="overlay"></div>
                                        <div class="overlay-stick"></div>
                                        <img src="{{asset('public/images/categories/'.$category5->image)}}" alt="" class="img-fluid">
                                        <div class="card-body">
                                            <h4>{{$category5->translate('ar', true)->name}}</h4>
                                            <i class="fa fa-angle-right"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="blog-grid hp6 section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-heading">
                            <span>الأخبار</span>
                            <h3>احدث الأخبار</h3>
                        </div>
                    </div>
                </div>
                <div class="blog-grid-posts mg">
                    <div class="row">
                        @foreach($articles as $article)
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="blog-img">
                                    <a href="{{ route('article' , ['id' => $article->id]) }}" title="">
                                        <img src="{{asset('public/images/articles/'.$article->image)}}" alt="" class="img-fluid">
                                    </a>
                                    <div class="view-post">
                                        <a href="{{ route('article' , ['id' => $article->id]) }}" title="" class="view-posts">عرض المقال</a>
                                    </div>
                                </div>
                                <!--blog-img end-->
                                <div class="post_info">
                                    <ul class="post-nfo">
                                        <li><i class="la la-calendar"></i>{{(new DateTime($article->created_at))->format('j-m-Y')}} {{(new DateTime($article->created_at))->format('h:i A')}}</li>
                                    </ul>
                                    <h3><a href="{{ route('article' , ['id' => $article->id]) }}" title="">{{$article->translate('ar', true)->name}}</a></h3>
                                    <p>{{$article->translate('ar', true)->header}}</p>
                                    <a href="{{ route('article' , ['id' => $article->id]) }}" title="">اقرأ المزيد <i class="la la-long-arrow-right"></i></a>
                                </div>
                                <a href="{{ route('article' , ['id' => $article->id]) }}" title="" class="ext-link"></a>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                        @endforeach
                    </div>
                </div>
                <!--blog-grid-posts end-->
            </div>
        </section>
        <!--<section class="explore-feature hp6 section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-heading">
                            <span>اكتشف المزايا</span>
                            <h3>الخدمة التي تبحث عنها</h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-sm-6 col-md-6 col-lg-4">
                        <a href="#" title="">
                            <div class="card">
                                <div class="card-body">
                                    <i class="icon-home"></i>
                                    <h3>Perfect Tools</h3>
                                    <p>Aenean sollicitudin, lorem quis bibendum auctor, nisi elit conseat ipsum, nec sagittis sem nibh.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-4 col-sm-6 col-md-6 col-lg-4">
                        <a href="#" title="">
                            <div class="card">
                                <div class="card-body">
                                    <i class="icon-cursor"></i>
                                    <h3>Search in Click</h3>
                                    <p>Aenean sollicitudin, lorem quis bibendum auctor, nisi elit conseat ipsum, nec sagittis sem nibh.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-4 col-sm-6 col-md-6 col-lg-4">
                        <a href="#" title="">
                            <div class="card">
                                <div class="card-body">
                                    <i class="icon-lock"></i>
                                    <h3>User Control</h3>
                                    <p>Aenean sollicitudin, lorem quis bibendum auctor, nisi elit conseat ipsum, nec sagittis sem nibh.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>-->

        
    @endif
@endsection
@include('site.pages.home.scripts')