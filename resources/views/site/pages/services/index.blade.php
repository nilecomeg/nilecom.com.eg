@extends('site.layouts.master')
@section('meta')
    @if(Config::get('app.locale') == 'ar')
    <!-- Meta Tags -->
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta property="og:title" content="Nile.com">
    <meta property="og:image" content="{{asset('vendors/site/img/logo.png')}}">
    <meta name="description" content="NILE.COM has successfully prospered in the rapidly evolving and highly demanding fields of communication and information technology.">
    <meta name="keywords" content="Nile, agency, digital marketing, web development, marketing strategy, cv, template, one page, responsive, html5, css3, creative, clean">
    <meta name="author" content="Nile.com">
    @elseif(Config::get('app.locale') == 'en')
    <!-- Meta Tags -->
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta property="og:title" content="Nile.com">
    <meta property="og:image" content="{{asset('vendors/site/img/logo.png')}}">
    <meta name="description" content="NILE.COM has successfully prospered in the rapidly evolving and highly demanding fields of communication and information technology.">
    <meta name="keywords" content="Nile, agency, digital marketing, web development, marketing strategy, cv, template, one page, responsive, html5, css3, creative, clean">
    <meta name="author" content="Nile.com">
    @endif
@endsection
@if(Config::get('app.locale') == 'ar')
    @section('title','Nile.com')
@elseif(Config::get('app.locale') == 'en')
    @section('title','Nile.com')
@endif
@section('styles')
    <!-- Template Styles Start -->
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/css/loaders/loader.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/css/plugins.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/css/main.css')}}">
    <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
@endsection
@section('content')
	@if(Config::get('app.locale') == 'ar')
    <!-- Page Content Start -->
    <main id="mxd-page-content" class="mxd-page-content inner-page-content">

      <!-- Section - Projects Masonry & Headline #01 Start -->
      <div class="mxd-section mxd-section-inner-headline grid-headline padding-default">
        <div class="mxd-container grid-l-container">

          <!-- Block - Projects Masonry #01 with Section Title Start -->
          <div class="mxd-block loading-wrap">
            <div class="mxd-projects-masonry loading__item">
              <div class="container-fluid p-0">
    
                <!-- Portfolio Gallery Start -->
                <div class="row g-0 mxd-projects-masonry__gallery" data-masonry='{"percentPosition": true }'>
                  <!-- portfolio gallery title -->
                  <div class="col-12 col-xl-6 mxd-projects-masonry__title headline-title">
                    <div class="mxd-block__inner-headline">
                      <h1 class="inner-headline__title headline-img-before headline-img-07">Our Services</h1>
                    </div>
                  </div>
                  @foreach($categories as $category)
                  <!-- portfolio gallery single item -->
                  <div class="col-12 col-xl-6 mxd-project-item mxd-projects-masonry__item">
                    <a class="mxd-project-item__media masonry-media" href="{{ route('service' , ['id'=>$category->id , 'slug'=>$category->translate(Config::get('app.locale'), true)->name]) }}">
                      <div class="mxd-project-item__preview masonry-preview preview-image-2 parallax-img-small">
                        <img src="{{asset('public/images/categories/'.$category->image)}}" alt="Image">
                      </div>
                      <div class="mxd-project-item__tags">
                        @foreach($category->services as $s)
                        <span class="tag tag-default tag-permanent">{{ $s->translate(Config::get('app.locale'), true)->name }}</span>
                        @endforeach
                      </div>
                    </a>
                    <div class="mxd-project-item__promo masonry-promo">
                      <div class="mxd-project-item__name">
                        <a href="{{ route('service' , ['id'=>$category->id , 'slug'=>$category->translate(Config::get('app.locale'), true)->name]) }}"><span>{{ $category->translate(Config::get('app.locale'), true)->name }}</span></a>
                      </div>
                    </div>
                  </div>
                  @endforeach
                  <!-- portfolio gallery single item -->
                </div>
                <!-- Portfolio Gallery End -->
              </div>
            </div>
          </div>
          <!-- Block - Projects Masonry #01 with Section Title Start -->

        </div>
      </div>
      <!-- Section - Projects Masonry & Headline #01 End -->
 
      <!-- Section - CTA Start -->
      <div class="mxd-section overflow-hidden">
        <div class="mxd-container">

          <!-- Block - CTA Start -->
          <div class="mxd-block">
            <div class="mxd-promo">
              <div class="mxd-promo__inner anim-zoom-out-container">
                <!-- background -->
                <div class="mxd-promo__bg"></div>
                <!-- caption -->
                <div class="mxd-promo__content">
                  <p class="mxd-promo__title anim-uni-in-up">
                    <span class="mxd-promo__icon">
                      <img src="{{asset('vendors/site/img/300x300_obj-cta-01.webp')}}" alt="Icon">
                    </span>
                    <span class="mxd-promo__caption reveal-type">Let's talk about your project!</span>
                  </p>
                  <div class="mxd-promo__controls anim-uni-in-up">
                    <a class="btn btn-anim btn-default btn-large btn-additional slide-right-up" href="contact.html">
                      <span class="btn-caption">Contact Us</span>
                      <i class="ph-bold ph-arrow-up-right"></i>
                    </a>
                  </div>
                </div>
                <!-- parallax images -->
                <div class="mxd-promo__images">
                  <img class="promo-image promo-image-1" src="{{asset('vendors/site/img/cta-img-01.webp')}}" alt="Image">
                  <img class="promo-image promo-image-2" src="{{asset('vendors/site/img/cta-img-02.webp')}}" alt="Image">
                </div>
              </div>
            </div>
          </div>
          <!-- Block - CTA End -->

        </div>
      </div>
      <!-- Section - CTA End -->

    </main>
    <!-- Page Content End -->
	@elseif(Config::get('app.locale') == 'en')
    <!-- Page Content Start -->
    <main id="mxd-page-content" class="mxd-page-content inner-page-content">

      <!-- Section - Projects Masonry & Headline #01 Start -->
      <div class="mxd-section mxd-section-inner-headline grid-headline padding-default">
        <div class="mxd-container grid-l-container">

          <!-- Block - Projects Masonry #01 with Section Title Start -->
          <div class="mxd-block loading-wrap">
            <div class="mxd-projects-masonry loading__item">
              <div class="container-fluid p-0">
    
                <!-- Portfolio Gallery Start -->
                <div class="row g-0 mxd-projects-masonry__gallery" data-masonry='{"percentPosition": true }'>
                  <!-- portfolio gallery title -->
                  <div class="col-12 col-xl-6 mxd-projects-masonry__title headline-title">
                    <div class="mxd-block__inner-headline">
                      <h1 class="inner-headline__title headline-img-before headline-img-07">Our Services</h1>
                    </div>
                  </div>
                  @foreach($categories as $category)
                  <!-- portfolio gallery single item -->
                  <div class="col-12 col-xl-6 mxd-project-item mxd-projects-masonry__item">
                    <a class="mxd-project-item__media masonry-media" href="{{ route('service' , ['id'=>$category->id , 'slug'=>$category->translate(Config::get('app.locale'), true)->name]) }}">
                      <div class="mxd-project-item__preview masonry-preview preview-image-2 parallax-img-small">
                        <img src="{{asset('public/images/categories/'.$category->image)}}" alt="Image">
                      </div>
                      <div class="mxd-project-item__tags">
                        @foreach($category->services as $s)
                        <span class="tag tag-default tag-permanent">{{ $s->translate(Config::get('app.locale'), true)->name }}</span>
                        @endforeach
                      </div>
                    </a>
                    <div class="mxd-project-item__promo masonry-promo">
                      <div class="mxd-project-item__name">
                        <a href="{{ route('service' , ['id'=>$category->id , 'slug'=>$category->translate(Config::get('app.locale'), true)->name]) }}"><span>{{ $category->translate(Config::get('app.locale'), true)->name }}</span></a>
                      </div>
                    </div>
                  </div>
                  @endforeach
                  <!-- portfolio gallery single item -->
                </div>
                <!-- Portfolio Gallery End -->
              </div>
            </div>
          </div>
          <!-- Block - Projects Masonry #01 with Section Title Start -->

        </div>
      </div>
      <!-- Section - Projects Masonry & Headline #01 End -->
 
      <!-- Section - CTA Start -->
      <div class="mxd-section overflow-hidden">
        <div class="mxd-container">

          <!-- Block - CTA Start -->
          <div class="mxd-block">
            <div class="mxd-promo">
              <div class="mxd-promo__inner anim-zoom-out-container">
                <!-- background -->
                <div class="mxd-promo__bg"></div>
                <!-- caption -->
                <div class="mxd-promo__content">
                  <p class="mxd-promo__title anim-uni-in-up">
                    <span class="mxd-promo__icon">
                      <img src="{{asset('vendors/site/img/300x300_obj-cta-01.webp')}}" alt="Icon">
                    </span>
                    <span class="mxd-promo__caption reveal-type">Let's talk about your project!</span>
                  </p>
                  <div class="mxd-promo__controls anim-uni-in-up">
                    <a class="btn btn-anim btn-default btn-large btn-additional slide-right-up" href="contact.html">
                      <span class="btn-caption">Contact Us</span>
                      <i class="ph-bold ph-arrow-up-right"></i>
                    </a>
                  </div>
                </div>
                <!-- parallax images -->
                <div class="mxd-promo__images">
                  <img class="promo-image promo-image-1" src="{{asset('vendors/site/img/cta-img-01.webp')}}" alt="Image">
                  <img class="promo-image promo-image-2" src="{{asset('vendors/site/img/cta-img-02.webp')}}" alt="Image">
                </div>
              </div>
            </div>
          </div>
          <!-- Block - CTA End -->

        </div>
      </div>
      <!-- Section - CTA End -->

    </main>
    <!-- Page Content End -->
    @endif
@endsection
@include('site.pages.about.scripts')