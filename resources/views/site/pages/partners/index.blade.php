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
		
      <!-- Section - Partners Cards Start -->
	    <div class="mxd-section padding-pre-title">
	      <div class="mxd-container grid-container">
			<!-- Block - Section Title Start -->
	        <div class="mxd-block">
	          <div class="mxd-section-title pre-grid">
	            <div class="container-fluid p-0">
	              <div class="row g-0">
	                <div class="col-12 col-xl-6 mxd-grid-item no-margin">
	                  <div class="mxd-section-title__hrtitle">
	                    <h2 class="reveal-type anim-uni-in-up">Our Partners</h2>
	                  </div>
	                </div>
	                <div class="col-12 col-xl-6 mxd-grid-item no-margin">
	                  <div class="mxd-section-title__hrdescr">
	                    <p class="anim-uni-in-up">Inspiring ideas, creative insights, and the latest
	                      in design and tech. Fueling innovation for your digital journey.</p>
	                  </div>
	                </div>
	              </div>
	            </div>
	          </div>
	        </div>
	        <!-- Block - Section Title End -->
	        <!-- Block - Partners Cards Start -->
	        <div class="mxd-block">
	          <div class="mxd-partners-cards">
	            <div class="container-fluid p-0">
	              <div class="row g-0">
	                <!-- item -->
	                <div class="col-12 col-md-6 col-xl-2 mxd-partners-cards__item mxd-grid-item animate-card-4" style="height: 190px;">
	                  <a class="mxd-partners-cards__inner" href="#0">
	                    <div class="mxd-partners-cards__logo">
	                      <img src="{{asset('vendors/site/img/microsoft-logo-300x300.png')}}" alt="Partner Logo" style="height: 190px;">
	                    </div>
	                  </a>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-md-6 col-xl-2 mxd-partners-cards__item mxd-grid-item animate-card-4" style="height: 190px;">
	                  <a class="mxd-partners-cards__inner" href="#0">
	                    <div class="mxd-partners-cards__logo">
	                      <img src="{{asset('vendors/site/img/Dell-Emc-e1588863410145-367x367.png')}}" alt="Partner Logo">
	                    </div>
	                  </a>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-md-6 col-xl-2 mxd-partners-cards__item mxd-grid-item animate-card-4" style="height: 190px;">
	                  <a class="mxd-partners-cards__inner" href="#0">
	                    <div class="mxd-partners-cards__logo">
	                      <img src="{{asset('vendors/site/img/Fortinet-300x300.png')}}" alt="Partner Logo">
	                    </div>
	                  </a>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-md-6 col-xl-2 mxd-partners-cards__item mxd-grid-item animate-card-4" style="height: 190px;">
	                  <a class="mxd-partners-cards__inner" href="#0">
	                    <div class="mxd-partners-cards__logo">
	                      <img src="{{asset('vendors/site/img/Broadcom-367x367.png')}}" alt="Partner Logo">
	                    </div>
	                  </a>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-md-6 col-xl-2 mxd-partners-cards__item mxd-grid-item animate-card-4" style="height: 190px;">
	                  <a class="mxd-partners-cards__inner" href="#0">
	                    <div class="mxd-partners-cards__logo">
	                      <img src="{{asset('vendors/site/img/Vmware-logo-300x300.png')}}" alt="Partner Logo">
	                    </div>
	                  </a>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-md-6 col-xl-2 mxd-partners-cards__item mxd-grid-item animate-card-4" style="height: 190px;">
	                  <a class="mxd-partners-cards__inner" href="#0">
	                    <div class="mxd-partners-cards__logo">
	                      <img src="{{asset('vendors/site/img/brands/ghostgaming.svg')}}" alt="Partner Logo">
	                    </div>
	                  </a>
	                </div>
	              </div>
	            </div>
	          </div>
	        </div>
	        <!-- Block - Partners Cards End -->
	
	      </div>
	    </div>
	    <!-- Section - Partners Cards End -->
 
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
	    <div class="mxd-section mxd-hero-section" style="padding-top:2rem">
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
	                      <h2 class="anim-uni-in-up" style="color: #fff;">Our Partners</h2>
	                    </div>
	                    <div class="mxd-services-cards-s__info width-50">
	                      <!--<div class="mxd-services-cards-s__tags">
	                        <span class="tag tag-default tag-outline anim-uni-in-up">UI/UX</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Web design</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Packaging</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Motion</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">3D models</span>
	                      </div>-->
	                      <p class="anim-uni-in-up" style="color:#ffffff">Inspiring ideas, creative insights, and the latest in design and tech. Fueling innovation for your digital journey.</p>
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
      <!-- Block - Inner Pages Slider Start -->
	          <div class="mxd-block">
	            <!-- Slider main container -->
	            <div class="mxd-demo-swiper mxd-grid-item anim-uni-in-up">
					<!-- navigation buttons -->
	              <div class="swiper-button-prev mxd-slider-btn mxd-slider-btn-round-prev v2">
	                <a class="btn btn-round btn-round-small btn-outline slide-left anim-no-delay" href="#0">
	                  <i class="ph ph-arrow-left"></i>
	                </a> 
	              </div>
	              <div class="swiper-button-next mxd-slider-btn mxd-slider-btn-round-next v2">
	                <a class="btn btn-round btn-round-small btn-outline slide-right anim-no-delay" href="#0">
	                  <i class="ph ph-arrow-right"></i>
	                </a> 
	              </div>
	              <!-- Additional required wrapper -->
	              <div class="swiper-wrapper">
	                <!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/acalvio-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/truecaller-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
	                <!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/acunetix-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
	                <!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/akamai-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
	                <!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/algosec-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
	                <!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/beyondtrust-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
	                <!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/blackberry-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
	                <!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/broadcom-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
	                <!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/citrixonline-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/codetwo-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/commvault-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/dell-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/efficientip-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/elastic-co-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/exagrid-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/forescout-de-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/fortinet-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/fortra-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/greyskiesinc-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/hpe-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/huawei-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/imperva-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/invicti-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/ivanti-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/jethur-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/knowbe4-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/lenovo-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/marcogovoni-it-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/microsoft-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/netscout-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/netwrix-it-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/nexthink-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/nutanix-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/omnissa-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/onespan-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/opentext-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/paloaltonetworks-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/picussecurity-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/purestorage-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/ribboncommunications-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/rsa-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/seclore-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/secpod-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/securityscorecard-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/segura-security-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/socradar-io-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/solarwinds-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/suse-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/symc-tw-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/tenable-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/threatconnect-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/trellix-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/trendmicro-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/fileorbis.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/vmware-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
	              </div>
	            </div>
	          </div>
	        <!-- Block - Inner Pages Slider End -->
 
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