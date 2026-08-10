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
		<!-- Hero Section Start -->
	    <div class="mxd-section mxd-hero-section" style="padding-top:1rem">
	      <div class="mxd-hero-00">
	        <div class="mxd-hero-00__wrap">
	          <!-- top group -->
	          <div class="mxd-hero-00__top" style="padding-top:10px; padding-bottom:0;">
	            <div class="mxd-hero-00__title-wrap loading-wrap">
	                
	            </div>
	          </div>
	          <div class="mxd-hero-00__bottom">
	            <div class="hero-00-manifest loading__fade">
	              
	            </div>
	          </div>
	        </div>
	      </div>
	    </div>
	    <!-- Hero Section End -->
      <!-- Section - Services Cards Start -->
	    <div class="mxd-section overflow-hidden padding-pre-title">
	      <div class="mxd-container grid-container">
	
	        <!-- Block - Services Cards #02 Start -->
	        <div class="mxd-block">
	          <div class="mxd-services-cards-s">
	            <div class="container-fluid px-0">
	              <div class="row gx-0">
	                <!-- item -->
	                <div class="col-12 col-xl-12 mxd-grid-item mxd-services-cards-s__item anim-uni-scale-in-right" style="height:420px;">
	                  <div class="mxd-services-cards-s__inner justify-between radius-l padding-4" style="background-image:url('https://dev.evergreen-egp.com/img/background.png'); background-position: center; background-size:cover; background-color: #000000; height:420px;">
	                    <div class="mxd-services-cards-s__title">
	                      <h2 class="anim-uni-in-up" style="color: #fff;">{{ $category->translate(Config::get('app.locale'), true)->name }}</h2>
	                    </div>
	                    <div class="mxd-services-cards-s__info width-50">
	                      <!--<div class="mxd-services-cards-s__tags">
	                        <span class="tag tag-default tag-outline anim-uni-in-up">UI/UX</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Web design</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Packaging</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Motion</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">3D models</span>
	                      </div>-->
	                      <p class="anim-uni-in-up" style="color:#ffffff">{{ $category->translate(Config::get('app.locale'), true)->header }}</p>
	                    </div>
	                  </div>
	                </div>
	              </div>
	            </div>
	          </div>
	        </div>
	        <!-- Block - Services Cards #02 End -->
	
	      </div>
	    </div>
	    <!-- Section - Services Cards End -->

		<!-- Section - Parallax Divider Start -->
	    <div class="mxd-section padding-stacked-section">
		  <div class="mxd-container">
	        <div class="row">
	          <div class="col-lg-6">
	            <div class="mxd-divider__video">
	                <img src="{{asset('public/images/categories/'.$category->image)}}" alt="Image">
	            </div>
	          </div>
	          <div class="col-lg-6">
	            <div class="mxd-block__content">
	                <div class="mxd-block__name">
	                  <h3 class="reveal-type anim-uni-in-up">{{ $category->translate(Config::get('app.locale'), true)->name }}</h3><br>
	                </div>
	                  <div class="mxd-block__paragraph">
	                    {!! $category->translate(Config::get('app.locale'), true)->description !!}
	                  </div>
	                </div>
	          </div>
	        </div>
		  </div>
	    </div>
	      <!-- Section - Parallax Divider End -->
 	  <!-- Section - Awards & Publications List Start -->
      <div class="mxd-section overflow-hidden padding-pre-grid mobile-grid-s">
        <div class="mxd-container grid-container">

          <!-- Block - Section Title Start -->
          <div class="mxd-block">
            <div class="mxd-section-title">
              <div class="container-fluid p-0">
                <div class="row g-0">
                  <div class="col-12 col-xl-6 mxd-grid-item no-margin">
                    <div class="mxd-section-title__hrtitle">
                      <h2 class="reveal-type">Related Services</h2>
                    </div>
                  </div>
                  <div class="col-12 col-xl-3 mxd-grid-item no-margin"></div>
                  <div class="col-12 col-xl-3 mxd-grid-item no-margin">
                    <div class="mxd-section-title__hrcontrols pre-title anim-uni-in-up">
                      <a class="btn btn-anim btn-default btn-outline slide-right-up" href="blog-standard.html">
                        <span class="btn-caption">View More</span>
                        <i class="ph-bold ph-arrow-up-right"></i>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Block - Section Title End -->

          <!-- Block - Approach and Philosophy List Start -->
          <div class="mxd-block">
            <div class="mxd-awards-list hover-reveal">
				@foreach($category->services as $s)
              <!-- item -->
              <a class="mxd-awards-list__item hover-reveal__item" href="https://medium.com/" target="_blank">
                <div class="mxd-awards-list__border anim-uni-in-up"></div>
                <!--<div class="hover-reveal__content overflow-visible hover-reveal-260x260">
                  <img class="hover-reveal__image" src="{{asset('public/images/services/'.$s->image)}}" alt="Project Preview">
                </div>-->
                <div class="mxd-awards-list__inner">
                  <div class="container-fluid px-0">
                    <div class="row gx-0">
                      <div class="col-12 col-xl-8 mxd-grid-item no-margin">
                        <div class="mxd-awards-list__title anim-uni-in-up">
                          <div class="mxd-awards-list__icon">
                            <i class="ph ph-arrow-right"></i>
                          </div>
                          <p>{{ $s->translate(Config::get('app.locale'), true)->name }}</p>
                        </div>
                      </div>
                      <div class="col-6 col-md-6 col-xl-2 mxd-grid-item no-margin">
                        <div class="mxd-awards-list__tagslist">
                          <p class="t-small">{{ $s->translate(Config::get('app.locale'), true)->header }}</p>
                        </div>
                        
                      </div>
                    </div>
                  </div>
                </div>
                <div class="mxd-awards-list__border anim-uni-in-up"></div>
              </a>
              <!-- item -->
			  @endforeach
            </div>
          </div>
          <!-- Block - Approach and Philosophy List Start -->

        </div>
      </div>
      <!-- Section - Awards & Publications List End -->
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
		<!-- Hero Section Start -->
	    <div class="mxd-section mxd-hero-section" style="padding-top:1rem">
	      <div class="mxd-hero-00">
	        <div class="mxd-hero-00__wrap">
	          <!-- top group -->
	          <div class="mxd-hero-00__top" style="padding-top:10px; padding-bottom:0;">
	            <div class="mxd-hero-00__title-wrap loading-wrap">
	                
	            </div>
	          </div>
	          <div class="mxd-hero-00__bottom">
	            <div class="hero-00-manifest loading__fade">
	              
	            </div>
	          </div>
	        </div>
	      </div>
	    </div>
	    <!-- Hero Section End -->
      <!-- Section - Services Cards Start -->
	    <div class="mxd-section overflow-hidden padding-pre-title" style="padding-bottom:2rem">
	      <div class="mxd-container grid-container">
	
	        <!-- Block - Services Cards #02 Start -->
	        <div class="mxd-block">
	          <div class="mxd-services-cards-s">
	            <div class="container-fluid px-0">
	              <div class="row gx-0">
	                <!-- item -->
	                <div class="col-12 col-xl-12 mxd-grid-item mxd-services-cards-s__item anim-uni-scale-in-right" style="height:420px;">
	                  <div class="mxd-services-cards-s__inner justify-between radius-l padding-4" style="background-image:url('https://dev.evergreen-egp.com/img/background.png'); background-position: center; background-size:cover; background-color: #000000; height:420px; text-align: center;">
	                    <div class="mxd-services-cards-s__title">
	                      <h2 class="anim-uni-in-up" style="color: #fff;">{{ $category->translate(Config::get('app.locale'), true)->name }}</h2>
	                    </div>
	                    <div class="mxd-services-cards-s__info width-50">
	                      <!--<div class="mxd-services-cards-s__tags">
	                        <span class="tag tag-default tag-outline anim-uni-in-up">UI/UX</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Web design</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Packaging</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Motion</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">3D models</span>
	                      </div>-->
	                      <p class="anim-uni-in-up" style="color:#ffffff">{{ $category->translate(Config::get('app.locale'), true)->header }}</p>
	                    </div>
	                  </div>
	                </div>
	              </div>
	            </div>
	          </div>
	        </div>
	        <!-- Block - Services Cards #02 End -->
	
	      </div>
	    </div>
	    <!-- Section - Services Cards End -->

		<!-- Section - Parallax Divider Start -->
	    <div class="mxd-section padding-stacked-section">
		  <div class="mxd-container">
	        <div class="row">
	          <!--<div class="col-lg-6">
	            <div class="mxd-divider__video">
	                <img src="{{asset('public/images/categories/'.$category->image)}}" alt="Image">
	            </div>
	          </div>-->
	          <div class="col-lg-12">
	            <div class="mxd-block__content">
	                <div class="mxd-block__name">
	                  <h3 class="reveal-type anim-uni-in-up">Overview</h3><br>
	                </div>
	                  <div class="mxd-block__paragraph">
	                    {!! $category->translate(Config::get('app.locale'), true)->description !!}
	                  </div>
	                </div>
	          </div>
	        </div>
		  </div>
	    </div>
	      <!-- Section - Parallax Divider End -->
 	  <!-- Section - Awards & Publications List Start -->
      <div class="mxd-section overflow-hidden padding-pre-grid mobile-grid-s">
        <div class="mxd-container grid-container">

          <!-- Block - Section Title Start -->
          <div class="mxd-block">
            <div class="mxd-section-title">
              <div class="container-fluid p-0">
                <div class="row g-0">
                  <div class="col-12 col-xl-6 mxd-grid-item no-margin">
                    <div class="mxd-section-title__hrtitle">
                      <h2 class="reveal-type">Related Services</h2>
                    </div>
                  </div>
                  <div class="col-12 col-xl-3 mxd-grid-item no-margin"></div>
                  <div class="col-12 col-xl-3 mxd-grid-item no-margin">
                    <div class="mxd-section-title__hrcontrols pre-title anim-uni-in-up">
                      <a class="btn btn-anim btn-default btn-outline slide-right-up" href="blog-standard.html">
                        <span class="btn-caption">View More</span>
                        <i class="ph-bold ph-arrow-up-right"></i>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Block - Section Title End -->

          <!-- Block - Approach and Philosophy List Start -->
          <div class="mxd-block">
            <div class="mxd-awards-list hover-reveal">
				@foreach($category->services as $s)
              <!-- item -->
              <a class="mxd-awards-list__item hover-reveal__item" href="{{ route('service.details' , ['id'=>$s->id , 'slug'=>$s->translate(Config::get('app.locale'), true)->name]) }}">
                <div class="mxd-awards-list__border anim-uni-in-up"></div>
                <!--<div class="hover-reveal__content overflow-visible hover-reveal-260x260">
                  <img class="hover-reveal__image" src="{{asset('public/images/services/'.$s->image)}}" alt="Project Preview">
                </div>-->
                <div class="mxd-awards-list__inner">
                  <div class="container-fluid px-0">
                    <div class="row gx-0">
                      <div class="col-12 col-xl-4 mxd-grid-item no-margin">
                        <div class="mxd-awards-list__title anim-uni-in-up">
                          <div class="mxd-awards-list__icon">
                            <i class="ph ph-arrow-right"></i>
                          </div>
                          <p>{{ $s->translate(Config::get('app.locale'), true)->name }}</p>
                        </div>
                      </div>
                      <div class="col-6 col-md-6 col-xl-8 mxd-grid-item no-margin">
                        <div class="mxd-awards-list__tagslist">
                          <p class="t-small">{!! $s->translate(Config::get('app.locale'), true)->description !!}</p>
                        </div>
                        
                      </div>
                    </div>
                  </div>
                </div>
                <div class="mxd-awards-list__border anim-uni-in-up"></div>
              </a>
              <!-- item -->
			  @endforeach
            </div>
          </div>
          <!-- Block - Approach and Philosophy List Start -->

        </div>
      </div>
      <!-- Section - Awards & Publications List End -->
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