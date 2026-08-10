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

      <!-- Section - Inner Page Headline Start -->
      <div class="mxd-section mxd-section-inner-headline padding-headline-pre-block">
        <div class="mxd-container grid-container">
        
          <!-- Block - Inner Page Headline Start -->
          <div class="mxd-block loading-wrap">
            <div class="container-fluid px-0">
              <div class="row gx-0">

                <!-- Inner Headline Name Start -->
                <div class="col-12 col-xl-2 mxd-grid-item no-margin">
                  <div class="mxd-block__name name-inner-headline loading__item">
                    <p class="mxd-point-subtitle">
                      <svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="20px" height="20px" viewBox="0 0 20 20" fill="currentColor">
                        <path fill="currentColor" d="M19.6,9.6c0,0-3,0-4,0c-0.4,0-1.8-0.2-1.8-0.2c-0.6-0.1-1.1-0.2-1.6-0.6c-0.5-0.3-0.9-0.8-1.2-1.2
                          c-0.3-0.4-0.4-0.9-0.5-1.4c0,0-0.1-1.1-0.2-1.5c-0.1-1.1,0-4.4,0-4.4C10.4,0.2,10.2,0,10,0S9.6,0.2,9.6,0.4c0,0,0.1,3.3,0,4.4
                          c0,0.4-0.2,1.5-0.2,1.5C9.4,6.7,9.2,7.2,9,7.6C8.7,8.1,8.2,8.5,7.8,8.9c-0.5,0.3-1,0.5-1.6,0.6c0,0-1.2,0.1-1.7,0.2
                          c-1,0.1-4.2,0-4.2,0C0.2,9.6,0,9.8,0,10c0,0.2,0.2,0.4,0.4,0.4c0,0,3.1-0.1,4.2,0c0.4,0,1.7,0.2,1.7,0.2c0.6,0.1,1.1,0.2,1.6,0.6
                          c0.4,0.3,0.8,0.7,1.1,1.1c0.3,0.5,0.5,1,0.6,1.6c0,0,0.1,1.3,0.2,1.7c0,1,0,4.1,0,4.1c0,0.2,0.2,0.4,0.4,0.4s0.4-0.2,0.4-0.4
                          c0,0,0-3.1,0-4.1c0-0.4,0.2-1.7,0.2-1.7c0.1-0.6,0.2-1.1,0.6-1.6c0.3-0.4,0.7-0.8,1.1-1.1c0.5-0.3,1-0.5,1.6-0.6
                          c0,0,1.3-0.1,1.8-0.2c1,0,4,0,4,0c0.2,0,0.4-0.2,0.4-0.4C20,9.8,19.8,9.6,19.6,9.6L19.6,9.6z"/>
                      </svg>
                      <span>About Us</span>
                    </p>
                  </div>
                </div>
                <!-- Inner Headline Name Start -->

                <!-- Inner Headline Content Start -->
                <div class="col-12 col-xl-10 mxd-grid-item no-margin">

                  <div class="mxd-block__content">
                    <div class="mxd-block__inner-headline">
                      <h1 class="inner-headline__title headline-img-before headline-img-06 loading__item">Driven by ideas and innovation</h1>
                      <!-- <p class="inner-headline__text t-large t-bright">Our team is a blend of creative 
                        thinkers, problem-solvers, and tech enthusiasts dedicated to bringing your ideas 
                        to life. Together, we craft innovative solutions that inspire and deliver results.</p> -->
                    </div>
                  </div>

                </div>
                <!-- Inner Headline Content End -->

              </div>
            </div>
          </div>
          <!-- Block - Inner Page Headline End -->

        </div>
      </div>
      <!-- Section - Inner Page Headline End -->

      <!-- Section - Culture & Values Start -->
      <div class="mxd-section padding-grid-pre-mtext">
        <div class="mxd-container grid-container">
          
          <!-- Block - Culture & Values Start -->
          <div class="mxd-block">
            <div class="mxd-values loading__fade">
              <div class="container-fluid p-0">
                <div class="row g-0 d-flex">
                  <div class="col-12 col-xl-2 mxd-values__item order-2 order-xl-1 mxd-grid-item no-margin animate-card-2">
                    <div class="mxd-values__lists fullheight-xl">
                      <div class="container-fluid p-0 fullheight-xl">
                        <div class="row g-0 fullheight-xl d-xl-flex flex-xl-column justify-content-xl-between">
                          <div class="col-12 col-sm-6 col-xl-12 mxd-values__lists-item">
                            <ul>
                                <li>
                                  <p class="t-small anim-uni-in-up">Innovations</p>
                                </li>
                                <li>
                                  <p class="t-small anim-uni-in-up">Excellence</p>
                                </li>
                                <li>
                                  <p class="t-small anim-uni-in-up">Creativity</p>
                                </li>
                                <li>
                                  <p class="t-small anim-uni-in-up">Experience</p>
                                </li>
                                <li>
                                  <p class="t-small anim-uni-in-up">Competence</p>
                                </li>
                                <li>
                                  <p class="t-small anim-uni-in-up">Passion</p>
                                </li>
                              </ul>
                          </div>
                          <div class="col-12 col-sm-6 col-xl-12 mxd-values__lists-item">
                            <ul>
                              <li>
                                <p class="t-small anim-uni-in-up">Web design</p>
                              </li>
                              <li>
                                <p class="t-small anim-uni-in-up">IU/UX</p>
                              </li>
                              <li>
                                <p class="t-small anim-uni-in-up">App design</p>
                              </li>
                              <li>
                                <p class="t-small anim-uni-in-up">Development</p>
                              </li>
                              <li>
                                <p class="t-small anim-uni-in-up">Branding</p>
                              </li>
                              <li>
                                <p class="t-small anim-uni-in-up">Motion</p>
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-xl-4 mxd-values__item order-1 order-xl-2 mxd-grid-item no-margin animate-card-2">
                    <div class="mxd-values__image image-large-desktop image-values-1 parallax-img-small"></div>
                  </div>
                  <div class="col-12 col-xl-6 mxd-values__item order-3 order-xl-3 mobile-reverse mxd-grid-item no-margin animate-card-2">
                    <div class="mxd-values__image image-small-desktop image-values-2 parallax-img-small"></div>
                    <div class="mxd-values__descr has-top-list anim-uni-in-up">
                      <p class="t-bright t-large reveal-type">For over 25 years, we have been Egypt's trusted partner in digital transformation, delivering innovative IT solutions that drive business success.</p>
						<br>
						<p class="t-bright t-large reveal-type">Founded in 1999, NILE.COM began with a simple mission: to help Egyptian businesses harness the power of technology for growth and success.</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Block - Culture & Values Start -->
          
        </div>
      </div>
      <!-- Section - Culture & Values End -->

      <!-- Section - Marquee Text One Line Start -->
      <div class="mxd-section padding-mtext">
        <div class="mxd-container fullwidth-container">

          <!-- Block - Marquee Text One Line Start -->
          <div class="mxd-block">
            <div class="marquee marquee-right--gsap muted-extra">
              <div class="marquee__toright">
                <!-- single item -->
                <div class="marquee__item one-line item-regular text">
                  <p class="marquee__text">Design</p>
                  <div class="marquee__image">
                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" fill="currentColor">
                      <path fill="currentColor" d="M78.4,38.4c0,0-11.8,0-15.8,0c-1.6,0-4.8-0.2-7.1-0.8c-2.3-0.6-4.3-0.8-6.3-2.4c-2-1.2-3.5-3.2-4.7-4.8
                        c-1.2-1.6-1.6-3.6-2-5.5c-0.3-1.5-0.7-4.3-0.8-5.9c-0.2-4.3,0-17.4,0-17.4C41.8,0.8,41,0,40.2,0s-1.6,0.8-1.6,1.6c0,0,0,13.1,0,17.4
                        c0,1.6-0.6,4.3-0.8,5.9c-0.3,2-0.8,4-2,5.5c-1.2,2-2.8,3.6-4.7,4.8s-4,1.8-6.3,2.4c-1.9,0.5-4.7,0.6-6.7,0.8c-3.9,0.4-16.6,0-16.6,0
                        C0.8,38.4,0,39.2,0,40c0,0.8,0.8,1.6,1.6,1.6c0,0,12.2,0,16.6,0c1.6,0,4.8,0.3,6.7,0.8c2.3,0.6,4.3,0.8,6.3,2.4
                        c1.6,1.2,3.2,2.8,4.3,4.4c1.2,2,2.1,3.9,2.4,6.3c0.2,1.7,0.7,4.7,0.8,6.7c0.2,4,0,16.2,0,16.2c0,0.8,0.8,1.6,1.6,1.6
                        s1.6-0.8,1.6-1.6c0,0,0-12.3,0-16.2c0-1.6,0.5-5.1,0.8-6.7c0.5-2.3,0.8-4.4,2.4-6.3c1.2-1.6,2.8-3.2,4.3-4.4c2-1.2,3.9-2,6.3-2.4
                        c1.8-0.3,5.1-0.7,7.1-0.8c3.5-0.2,15.8,0,15.8,0c0.8,0,1.6-0.8,1.6-1.6C80,39.2,79.2,38.4,78.4,38.4C78.4,38.4,78.4,38.4,78.4,38.4z
                        "/>
                    </svg>
                  </div>
                </div>
                <!-- single item -->
                <div class="marquee__item one-line item-regular text">
                  <p class="marquee__text">Development</p>
                  <div class="marquee__image">
                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" fill="currentColor">
                      <path fill="currentColor" d="M78.4,38.4c0,0-11.8,0-15.8,0c-1.6,0-4.8-0.2-7.1-0.8c-2.3-0.6-4.3-0.8-6.3-2.4c-2-1.2-3.5-3.2-4.7-4.8
                        c-1.2-1.6-1.6-3.6-2-5.5c-0.3-1.5-0.7-4.3-0.8-5.9c-0.2-4.3,0-17.4,0-17.4C41.8,0.8,41,0,40.2,0s-1.6,0.8-1.6,1.6c0,0,0,13.1,0,17.4
                        c0,1.6-0.6,4.3-0.8,5.9c-0.3,2-0.8,4-2,5.5c-1.2,2-2.8,3.6-4.7,4.8s-4,1.8-6.3,2.4c-1.9,0.5-4.7,0.6-6.7,0.8c-3.9,0.4-16.6,0-16.6,0
                        C0.8,38.4,0,39.2,0,40c0,0.8,0.8,1.6,1.6,1.6c0,0,12.2,0,16.6,0c1.6,0,4.8,0.3,6.7,0.8c2.3,0.6,4.3,0.8,6.3,2.4
                        c1.6,1.2,3.2,2.8,4.3,4.4c1.2,2,2.1,3.9,2.4,6.3c0.2,1.7,0.7,4.7,0.8,6.7c0.2,4,0,16.2,0,16.2c0,0.8,0.8,1.6,1.6,1.6
                        s1.6-0.8,1.6-1.6c0,0,0-12.3,0-16.2c0-1.6,0.5-5.1,0.8-6.7c0.5-2.3,0.8-4.4,2.4-6.3c1.2-1.6,2.8-3.2,4.3-4.4c2-1.2,3.9-2,6.3-2.4
                        c1.8-0.3,5.1-0.7,7.1-0.8c3.5-0.2,15.8,0,15.8,0c0.8,0,1.6-0.8,1.6-1.6C80,39.2,79.2,38.4,78.4,38.4C78.4,38.4,78.4,38.4,78.4,38.4z
                        "/>
                    </svg>
                  </div>
                </div>
                <!-- single item -->
                <div class="marquee__item one-line item-regular text">
                  <p class="marquee__text">Branding</p>
                  <div class="marquee__image">
                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" fill="currentColor">
                      <path fill="currentColor" d="M78.4,38.4c0,0-11.8,0-15.8,0c-1.6,0-4.8-0.2-7.1-0.8c-2.3-0.6-4.3-0.8-6.3-2.4c-2-1.2-3.5-3.2-4.7-4.8
                        c-1.2-1.6-1.6-3.6-2-5.5c-0.3-1.5-0.7-4.3-0.8-5.9c-0.2-4.3,0-17.4,0-17.4C41.8,0.8,41,0,40.2,0s-1.6,0.8-1.6,1.6c0,0,0,13.1,0,17.4
                        c0,1.6-0.6,4.3-0.8,5.9c-0.3,2-0.8,4-2,5.5c-1.2,2-2.8,3.6-4.7,4.8s-4,1.8-6.3,2.4c-1.9,0.5-4.7,0.6-6.7,0.8c-3.9,0.4-16.6,0-16.6,0
                        C0.8,38.4,0,39.2,0,40c0,0.8,0.8,1.6,1.6,1.6c0,0,12.2,0,16.6,0c1.6,0,4.8,0.3,6.7,0.8c2.3,0.6,4.3,0.8,6.3,2.4
                        c1.6,1.2,3.2,2.8,4.3,4.4c1.2,2,2.1,3.9,2.4,6.3c0.2,1.7,0.7,4.7,0.8,6.7c0.2,4,0,16.2,0,16.2c0,0.8,0.8,1.6,1.6,1.6
                        s1.6-0.8,1.6-1.6c0,0,0-12.3,0-16.2c0-1.6,0.5-5.1,0.8-6.7c0.5-2.3,0.8-4.4,2.4-6.3c1.2-1.6,2.8-3.2,4.3-4.4c2-1.2,3.9-2,6.3-2.4
                        c1.8-0.3,5.1-0.7,7.1-0.8c3.5-0.2,15.8,0,15.8,0c0.8,0,1.6-0.8,1.6-1.6C80,39.2,79.2,38.4,78.4,38.4C78.4,38.4,78.4,38.4,78.4,38.4z
                        "/>
                    </svg>
                  </div>
                </div>
                <!-- single item -->
                <div class="marquee__item one-line item-regular text">
                  <p class="marquee__text">eCommerce</p>
                  <div class="marquee__image">
                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" fill="currentColor">
                      <path fill="currentColor" d="M78.4,38.4c0,0-11.8,0-15.8,0c-1.6,0-4.8-0.2-7.1-0.8c-2.3-0.6-4.3-0.8-6.3-2.4c-2-1.2-3.5-3.2-4.7-4.8
                        c-1.2-1.6-1.6-3.6-2-5.5c-0.3-1.5-0.7-4.3-0.8-5.9c-0.2-4.3,0-17.4,0-17.4C41.8,0.8,41,0,40.2,0s-1.6,0.8-1.6,1.6c0,0,0,13.1,0,17.4
                        c0,1.6-0.6,4.3-0.8,5.9c-0.3,2-0.8,4-2,5.5c-1.2,2-2.8,3.6-4.7,4.8s-4,1.8-6.3,2.4c-1.9,0.5-4.7,0.6-6.7,0.8c-3.9,0.4-16.6,0-16.6,0
                        C0.8,38.4,0,39.2,0,40c0,0.8,0.8,1.6,1.6,1.6c0,0,12.2,0,16.6,0c1.6,0,4.8,0.3,6.7,0.8c2.3,0.6,4.3,0.8,6.3,2.4
                        c1.6,1.2,3.2,2.8,4.3,4.4c1.2,2,2.1,3.9,2.4,6.3c0.2,1.7,0.7,4.7,0.8,6.7c0.2,4,0,16.2,0,16.2c0,0.8,0.8,1.6,1.6,1.6
                        s1.6-0.8,1.6-1.6c0,0,0-12.3,0-16.2c0-1.6,0.5-5.1,0.8-6.7c0.5-2.3,0.8-4.4,2.4-6.3c1.2-1.6,2.8-3.2,4.3-4.4c2-1.2,3.9-2,6.3-2.4
                        c1.8-0.3,5.1-0.7,7.1-0.8c3.5-0.2,15.8,0,15.8,0c0.8,0,1.6-0.8,1.6-1.6C80,39.2,79.2,38.4,78.4,38.4C78.4,38.4,78.4,38.4,78.4,38.4z
                        "/>
                    </svg>
                  </div>
                </div>
                <!-- single item -->
                <div class="marquee__item one-line item-regular text">
                  <p class="marquee__text">Mobile Apps</p>
                  <div class="marquee__image">
                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" fill="currentColor">
                      <path fill="currentColor" d="M78.4,38.4c0,0-11.8,0-15.8,0c-1.6,0-4.8-0.2-7.1-0.8c-2.3-0.6-4.3-0.8-6.3-2.4c-2-1.2-3.5-3.2-4.7-4.8
                        c-1.2-1.6-1.6-3.6-2-5.5c-0.3-1.5-0.7-4.3-0.8-5.9c-0.2-4.3,0-17.4,0-17.4C41.8,0.8,41,0,40.2,0s-1.6,0.8-1.6,1.6c0,0,0,13.1,0,17.4
                        c0,1.6-0.6,4.3-0.8,5.9c-0.3,2-0.8,4-2,5.5c-1.2,2-2.8,3.6-4.7,4.8s-4,1.8-6.3,2.4c-1.9,0.5-4.7,0.6-6.7,0.8c-3.9,0.4-16.6,0-16.6,0
                        C0.8,38.4,0,39.2,0,40c0,0.8,0.8,1.6,1.6,1.6c0,0,12.2,0,16.6,0c1.6,0,4.8,0.3,6.7,0.8c2.3,0.6,4.3,0.8,6.3,2.4
                        c1.6,1.2,3.2,2.8,4.3,4.4c1.2,2,2.1,3.9,2.4,6.3c0.2,1.7,0.7,4.7,0.8,6.7c0.2,4,0,16.2,0,16.2c0,0.8,0.8,1.6,1.6,1.6
                        s1.6-0.8,1.6-1.6c0,0,0-12.3,0-16.2c0-1.6,0.5-5.1,0.8-6.7c0.5-2.3,0.8-4.4,2.4-6.3c1.2-1.6,2.8-3.2,4.3-4.4c2-1.2,3.9-2,6.3-2.4
                        c1.8-0.3,5.1-0.7,7.1-0.8c3.5-0.2,15.8,0,15.8,0c0.8,0,1.6-0.8,1.6-1.6C80,39.2,79.2,38.4,78.4,38.4C78.4,38.4,78.4,38.4,78.4,38.4z
                        "/>
                    </svg>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Block - Marquee Text One Line End -->

        </div>
      </div>
      <!-- Section - Marquee Text One Line End -->

      <!-- Section - Parallax Divider Start -->
      <div class="mxd-section padding-pre-title">
        <div class="mxd-container">
          <div class="mxd-divider">
            <div class="mxd-divider__image divider-image-8 parallax-img"></div>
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
                      <h2 class="reveal-type">Awards &<br>publications</h2>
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
              <!-- item -->
              <a class="mxd-awards-list__item hover-reveal__item" href="https://medium.com/" target="_blank">
                <div class="mxd-awards-list__border anim-uni-in-up"></div>
                <div class="hover-reveal__content overflow-visible hover-reveal-260x260">
                  <img class="hover-reveal__image" src="{{asset('vendors/site/img/600x600_prv-01.webp')}}" alt="Project Preview">
                </div>
                <div class="mxd-awards-list__inner">
                  <div class="container-fluid px-0">
                    <div class="row gx-0">
                      <div class="col-12 col-xl-8 mxd-grid-item no-margin">
                        <div class="mxd-awards-list__title anim-uni-in-up">
                          <div class="mxd-awards-list__icon">
                            <i class="ph ph-arrow-right"></i>
                          </div>
                          <p>Some article on Medium</p>
                        </div>
                      </div>
                      <div class="col-6 col-md-6 col-xl-2 mxd-grid-item no-margin">
                        <div class="mxd-awards-list__tagslist">
                          <ul>
                            <li class="anim-uni-in-up">
                              <p class="t-small">UI/UX design</p>
                            </li>
                            <li class="anim-uni-in-up">
                              <p class="t-small">Development</p>
                            </li>
                          </ul>
                        </div>
                        
                      </div>
                      <div class="col-6 col-md-6 col-xl-2 mxd-grid-item no-margin">
                        <div class="mxd-awards-list__date anim-uni-in-up">
                          <p class="t-small">2025</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="mxd-awards-list__border anim-uni-in-up"></div>
              </a>
              <!-- item -->
              <a class="mxd-awards-list__item hover-reveal__item" href="https://www.awwwards.com/" target="_blank">
                <div class="mxd-awards-list__border anim-uni-in-up"></div>
                <div class="hover-reveal__content overflow-visible hover-reveal-260x260">
                  <img class="hover-reveal__image" src="{{asset('vendors/site/img/600x600_prv-02.webp')}}" alt="Project Preview">
                </div>
                <div class="mxd-awards-list__inner">
                  <div class="container-fluid px-0">
                    <div class="row gx-0">
                      <div class="col-12 col-xl-8 mxd-grid-item no-margin">
                        <div class="mxd-awards-list__title anim-uni-in-up">
                          <div class="mxd-awards-list__icon">
                            <i class="ph ph-arrow-right"></i>
                          </div>
                          <p>Awwwards nomination</p>
                        </div>
                      </div>
                      <div class="col-6 col-md-6 col-xl-2 mxd-grid-item no-margin">
                        <div class="mxd-awards-list__tagslist">
                          <ul>
                            <li class="anim-uni-in-up">
                              <p class="t-small">UI/UX</p>
                            </li>
                            <li class="anim-uni-in-up">
                              <p class="t-small">Frontend</p>
                            </li>
                          </ul>
                        </div>
                        
                      </div>
                      <div class="col-6 col-md-6 col-xl-2 mxd-grid-item no-margin">
                        <div class="mxd-awards-list__date anim-uni-in-up">
                          <p class="t-small">2024</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="mxd-awards-list__border anim-uni-in-up"></div>
              </a>
              <!-- item -->
              <a class="mxd-awards-list__item hover-reveal__item" href="https://www.behance.net/" target="_blank">
                <div class="mxd-awards-list__border anim-uni-in-up"></div>
                <div class="hover-reveal__content overflow-visible hover-reveal-260x260">
                  <img class="hover-reveal__image" src="{{asset('vendors/site/img/600x600_prv-03.webp')}}" alt="Project Preview">
                </div>
                <div class="mxd-awards-list__inner">
                  <div class="container-fluid px-0">
                    <div class="row gx-0">
                      <div class="col-12 col-xl-8 mxd-grid-item no-margin">
                        <div class="mxd-awards-list__title anim-uni-in-up">
                          <div class="mxd-awards-list__icon">
                            <i class="ph ph-arrow-right"></i>
                          </div>
                          <p>Behance curated work</p>
                        </div>
                      </div>
                      <div class="col-6 col-md-6 col-xl-2 mxd-grid-item no-margin">
                        <div class="mxd-awards-list__tagslist">
                          <ul>
                            <li class="anim-uni-in-up">
                              <p class="t-small">Illustrations</p>
                            </li>
                            <li class="anim-uni-in-up">
                              <p class="t-small">Graphic design</p>
                            </li>
                          </ul>
                        </div>
                      </div>
                      <div class="col-6 col-md-6 col-xl-2 mxd-grid-item no-margin">
                        <div class="mxd-awards-list__date anim-uni-in-up">
                          <p class="t-small">2024</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="mxd-awards-list__border anim-uni-in-up"></div>
              </a>
              <!-- item -->
              <a class="mxd-awards-list__item hover-reveal__item" href="https://medium.com/" target="_blank">
                <div class="mxd-awards-list__border anim-uni-in-up"></div>
                <div class="hover-reveal__content overflow-visible hover-reveal-260x260">
                  <img class="hover-reveal__image" src="{{asset('vendors/site/img/600x600_prv-04.webp')}}" alt="Project Preview">
                </div>
                <div class="mxd-awards-list__inner">
                  <div class="container-fluid px-0">
                    <div class="row gx-0">
                      <div class="col-12 col-xl-8 mxd-grid-item no-margin">
                        <div class="mxd-awards-list__title anim-uni-in-up">
                          <div class="mxd-awards-list__icon">
                            <i class="ph ph-arrow-right"></i>
                          </div>
                          <p>Article on Medium</p>
                        </div>
                      </div>
                      <div class="col-6 col-md-6 col-xl-2 mxd-grid-item no-margin">
                        <div class="mxd-awards-list__tagslist">
                          <ul>
                            <li class="anim-uni-in-up">
                              <p class="t-small">UI/UX</p>
                            </li>
                            <li class="anim-uni-in-up">
                              <p class="t-small">Frontend</p>
                            </li>
                          </ul>
                        </div>
                        
                      </div>
                      <div class="col-6 col-md-6 col-xl-2 mxd-grid-item no-margin">
                        <div class="mxd-awards-list__date anim-uni-in-up">
                          <p class="t-small">2024</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="mxd-awards-list__border anim-uni-in-up"></div>
              </a>
            </div>
          </div>
          <!-- Block - Approach and Philosophy List Start -->

        </div>
      </div>
      <!-- Section - Awards & Publications List End -->

      <!-- Section - Marquee Images Two Lines Start -->
      <div class="mxd-section padding-default mobile-title">
        <div class="mxd-container fullwidth-container">

          <!-- Block - Marquee Images Two Lines Start -->
          <div class="mxd-block">
            <div class="marquee marquee--gsap">
              <!-- top line -->
              <div class="marquee__top">
                <!-- item -->
                <div class="marquee__item image">
                  <a class="marquee__link" href="project-details.html">
                    <img src="{{asset('vendors/site/img/1200x1000_marquee-01.webp')}}" alt="Image">
                  </a>
                </div>
                <!-- item -->
                <div class="marquee__item has-caption padding-4">
                  <p>Inspiring<br>ideas</p>
                </div>
                <!-- item -->
                <div class="marquee__item">
                  <a class="marquee__link" href="project-details.html">
                    <img src="{{asset('vendors/site/img/1200x1000_marquee-02.webp')}}" alt="Image">
                  </a>
                </div>
                <!-- item -->
                <div class="marquee__item">
                  <a class="marquee__link" href="project-details.html">
                    <img src="{{asset('vendors/site/img/1200x1000_marquee-03.webp')}}" alt="Image">
                  </a>
                </div>
                <!-- item -->
                <div class="marquee__item has-caption padding-4">
                  <p>Creative<br>minds</p>
                </div>
                <!-- item -->
                <div class="marquee__item">
                  <a class="marquee__link" href="project-details.html">
                    <img src="{{asset('vendors/site/img/1200x1000_marquee-04.webp')}}" alt="Image">
                  </a>
                </div>
              </div>
              <!-- bottom line -->
              <div class="marquee__bottom">
                <!-- item -->
                <div class="marquee__item has-caption padding-4">
                  <p>Inspiring<br>ideas</p>
                </div>
                <!-- item -->
                <div class="marquee__item">
                  <a class="marquee__link" href="project-details.html">
                    <img src="{{asset('vendors/site/img/1200x1000_marquee-05.webp')}}" alt="Image">
                  </a>
                </div>
                <!-- item -->
                <div class="marquee__item">
                  <a class="marquee__link" href="project-details.html">
                    <img src="{{asset('vendors/site/img/1200x1000_marquee-06.webp')}}" alt="Image">
                  </a>
                </div>
                <!-- item -->
                <div class="marquee__item has-caption padding-4">
                  <p>Creative<br>minds</p>
                </div>
                <!-- item -->
                <div class="marquee__item">
                  <a class="marquee__link" href="project-details.html">
                    <img src="{{asset('vendors/site/img/1200x1000_marquee-07.webp')}}" alt="Image">
                  </a>
                </div>
                <!-- item -->
                <div class="marquee__item">
                  <a class="marquee__link" href="project-details.html">
                    <img src="{{asset('vendors/site/img/1200x1000_marquee-08.webp')}}" alt="Image">
                  </a>
                </div>
              </div>
            </div>
          </div>
          <!-- Block - Marquee Images Two Lines End -->

        </div>
      </div>
      <!-- Section - Marquee Images Two Lines End -->

      <!-- Section - Team Leaders Start -->
      <div class="mxd-section padding-pre-grid">
        <div class="mxd-container grid-container">

          <!-- Block - Team Leaders Start -->
          <div class="mxd-block">
            <div class="mxd-team-cards">
              <div class="container-fluid p-0">
                <div class="row g-0 flex-column-reverse flex-xl-row">
    
                  <!-- item cards -->
                  <div class="col-12 col-xl-8">
                    <div class="container-fluid p-0">
                      <div class="row g-0">
                        <!-- single card -->
                        <div class="col-12 col-md-6 mxd-team-cards__item mxd-grid-item no-margin-desktop animate-card-3">
                          <div class="mxd-team-cards__media anim-uni-in-up">
                            <div class="mxd-team-cards__photo">
                              <img src="{{asset('vendors/site/img/800x920_team-06.webp')}}" alt="">
                            </div>
                            <div class="mxd-team-cards__socials">
                              <a class="btn btn-anim tag tag-default tag-permanent" href="https://www.linkedin.com/" target="_blank">
                                <span class="btn-caption">Linkedin</span>
                              </a>
                              <a class="btn btn-anim tag tag-default tag-permanent" href="https://www.behance.net/" target="_blank">
                                <span class="btn-caption">Behance</span>
                              </a>
                            </div>
                          </div>
                          <div class="mxd-team-cards__info">
                            <p class="mxd-team-cards__name t-large t-bright t-caption">Helen Pineapple</p>
                            <p class="mxd-team-cards__position t-small t-medium t-140">Founder, SEO</p>
                          </div>
                        </div>
                        <!-- single card -->
                        <div class="col-12 col-md-6 mxd-team-cards__item mxd-grid-item no-margin-desktop animate-card-3">
                          <div class="mxd-team-cards__media anim-uni-in-up">
                            <div class="mxd-team-cards__photo">
                              <img src="{{asset('vendors/site/img/800x920_team-05.webp')}}" alt="">
                            </div>
                            <div class="mxd-team-cards__socials">
                              <a class="btn btn-anim tag tag-default tag-permanent" href="https://www.linkedin.com/" target="_blank">
                                <span class="btn-caption">Linkedin</span>
                              </a>
                              <a class="btn btn-anim tag tag-default tag-permanent" href="https://www.figma.com/community" target="_blank">
                                <span class="btn-caption">Figma Community</span>
                              </a>
                            </div>
                          </div>
                          <div class="mxd-team-cards__info">
                            <p class="mxd-team-cards__name t-large t-bright t-caption">Alex Tomato</p>
                            <p class="mxd-team-cards__position t-small t-medium t-140">SEO, Brand manager</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- item title -->
                  <div class="col-12 col-xl-4 mxd-team-cards__item mxd-grid-item no-margin animate-card-3">
                    <div class="mxd-team-cards__h2-block right-block">
    
                      <!-- Section Title Start -->
                      <div class="mxd-section-title pre-grid">
                        <div class="container-fluid p-0">
                          <div class="row g-0">
                            <div class="col-12">
                              <div class="mxd-section-title__title">
                                <h2 class="reveal-type">Creative leaders</h2>
                              </div>
                            </div>
                            <div class="col-12">
                              <div class="mxd-section-title__descr">
                                <p class="anim-uni-in-up">Technical experts dedicated to delivering flawless, 
                                  high-performing digital experiences.</p>
                              </div>
                            </div>
                            <div class="col-12">
                              <div class="mxd-section-title__controls anim-uni-in-up">
                                <a class="btn btn-anim btn-default btn-outline slide-right-up" href="team.html">
                                  <span class="btn-caption">Meet our team</span>
                                  <i class="ph-bold ph-arrow-up-right"></i>
                                </a>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Section Title End -->
    
                    </div>
                  </div>
                </div>
    
              </div>
            </div>
          </div>
          <!-- Block - Team Leaders End -->

        </div>
      </div>
      <!-- Section - Team Leaders End -->
 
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
                    <a class="btn btn-anim btn-default btn-large btn-additional slide-right-up" href="{{route('contact')}}">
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
	                      <h2 class="anim-uni-in-up" style="color: #fff;">Nile Services</h2>
	                    </div>
	                    <div class="mxd-services-cards-s__info width-50">
	                      <!--<div class="mxd-services-cards-s__tags">
	                        <span class="tag tag-default tag-outline anim-uni-in-up">UI/UX</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Web design</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Packaging</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Motion</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">3D models</span>
	                      </div>-->
	                      <p class="anim-uni-in-up" style="color:#ffffff">Ongoing creative services to maintain, enhance, and grow your business's visual identity.</p>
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
		
	  <!-- Section - Pricing Cards Start -->
      <div class="mxd-section padding-grid-pre-mtext">
        <div class="mxd-container grid-container">

          <!-- Block - Pricing Cards Start -->
          <div class="mxd-block">
            <div class="mxd-pricing-table loading__fade">
              <div class="container-fluid p-0">
                <div class="row g-0">
                  <div class="col-12 col-xl-4 mxd-pricing-table__item mxd-grid-item animate-card-3">
                    <div class="mxd-pricing-table__inner">
                      <div class="mxd-pricing-table__tag">
                        <span class="tag tag-default tag-accent">🦄 Special Offer</span>
                      </div>
                      <div class="mxd-pricing-table__data">
                        <div class="pricing-data__header">
                          <h4 class="pricing-header__title anim-uni-in-up">TaxBridge </h4>
                          <p class="pricing-header__descr anim-uni-in-up">Automate Your ETA Compliance Seamlessly. <br> ETA e-Receipt Ready | Saves 20+ hrs/month <br> The ultimate offline-first middleware bridging your Point of Sale (POS) with the Egyptian Tax Authority. Zero manual data entry. Zero USB tokens. Keep your POS running flawlessly, even without internet.</p>
                        </div>
                        <div class="pricing-data__info">
                          <div class="pricing-data__price">
                            <div class="pricing-data__num anim-uni-in-up">
                              <span class="pricing-data__currency">$</span>
                              <span class="pricing-data__amount">8000</span>
                              <span class="pricing-data__period">/once</span>
                            </div>
                            <p class="t-small t-muted t-140 anim-uni-in-up">Timeline: from 2 weeks to 1 month</p>
                          </div>
                          <div class="pricing-data__btnholder anim-uni-in-up">
                            <a class="btn btn-anim btn-default btn-opposite btn-fullwidth slide-right-up" href="{{route('contact')}}">
                              <span class="btn-caption">Purchase Now</span>
                              <i class="ph-bold ph-arrow-up-right"></i>
                            </a>
                          </div>
                          <div class="pricing-data__divider anim-uni-in-up"></div>
                        </div>
                      </div>
                      <div class="mxd-pricing-table__plan">
                        <p class="pricing-plan__caption t-semibold t-bright anim-uni-in-up">What's included:</p>
                        <div class="pricing-plan__list">
                          <ul class="mxd-check-list">
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Token-Free Auto Sync</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Unstoppable Offline Mode</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Zero Manual Data Entry</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>1-Click Accounting Exports</span>
                            </li>
                          </ul>
                        </div>
                      </div>
                      <div class="mxd-pricing-table__link anim-uni-in-up">
                        <a href="{{route('contact')}}">Need more info? Let's talk.</a>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-xl-4 mxd-pricing-table__item mxd-grid-item animate-card-3">
                    <div class="mxd-pricing-table__inner best-choice">
                      <div class="mxd-pricing-table__tag">
                        <span class="tag tag-default tag-additional">🔥 Best Choice</span>
                      </div>
                      <div class="mxd-pricing-table__data">
                        <div class="pricing-data__header">
                          <h4 class="pricing-header__title anim-uni-in-up">EI-Adaptec</h4>
                          <p class="pricing-header__descr anim-uni-in-up">The #1 Best Seller B2B e-Invoicing Middleware. <br> ERP Agnostic | Universal Database Integration. <br> Connect your existing ERP system directly to the Egyptian Tax Authority with zero manual intervention. EI-Adaptec is the ultimate bridge for enterprise e-Invoicing compliance.</p>
                        </div>
                        <div class="pricing-data__info">
                          <div class="pricing-data__price">
                            <div class="pricing-data__num anim-uni-in-up">
                              <span class="pricing-data__currency">$</span>
                              <span class="pricing-data__amount">399</span>
                              <span class="pricing-data__period">/month</span>
                            </div>
                            <p class="t-small t-muted t-140 anim-uni-in-up">Timeline: monthly subscription</p>
                          </div>
                          <div class="pricing-data__btnholder anim-uni-in-up">
                            <a class="btn btn-anim btn-default btn-opposite btn-fullwidth slide-right-up" href="{{route('contact')}}">
                              <span class="btn-caption">Purchase Now</span>
                              <i class="ph-bold ph-arrow-up-right"></i>
                            </a>
                          </div>
                          <div class="pricing-data__divider anim-uni-in-up"></div>
                        </div>
                      </div>
                      <div class="mxd-pricing-table__plan">
                        <p class="pricing-plan__caption t-semibold t-bright anim-uni-in-up">What's included:</p>
                        <div class="pricing-plan__list">
                          <ul class="mxd-check-list">
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Digital and print design</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Universal ERP Integration</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Automated Background Sync</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Native Token E-Sealing</span>
                            </li>
                          </ul>
                        </div>
                      </div>
                      <div class="mxd-pricing-table__link anim-uni-in-up">
                        <a href="{{route('contact')}}">Need more info? Let's talk.</a>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-xl-4 mxd-pricing-table__item mxd-grid-item animate-card-3">
                    <div class="mxd-pricing-table__inner">
                      <div class="mxd-pricing-table__data">
                        <div class="pricing-data__header">
                          <h4 class="pricing-header__title anim-uni-in-up">TRUECALLER </h4>
                          <p class="pricing-header__descr anim-uni-in-up">Automate Your ETA Compliance Seamlessly. <br> ETA e-Receipt Ready | Saves 20+ hrs/month <br> The ultimate offline-first middleware bridging your Point of Sale (POS) with the Egyptian Tax Authority. Zero manual data entry. Zero USB tokens. Keep your POS running flawlessly, even without internet.</p>
                        </div>
                        <div class="pricing-data__info">
                          <div class="pricing-data__price">
                            <div class="pricing-data__num anim-uni-in-up">
                              <span class="pricing-data__currency">$</span>
                              <span class="pricing-data__amount">8000</span>
                              <span class="pricing-data__period">/once</span>
                            </div>
                            <p class="t-small t-muted t-140 anim-uni-in-up">Timeline: from 2 weeks to 1 month</p>
                          </div>
                          <div class="pricing-data__btnholder anim-uni-in-up">
                            <a class="btn btn-anim btn-default btn-opposite btn-fullwidth slide-right-up" href="{{route('contact')}}">
                              <span class="btn-caption">Purchase Now</span>
                              <i class="ph-bold ph-arrow-up-right"></i>
                            </a>
                          </div>
                          <div class="pricing-data__divider anim-uni-in-up"></div>
                        </div>
                      </div>
                      <div class="mxd-pricing-table__plan">
                        <p class="pricing-plan__caption t-semibold t-bright anim-uni-in-up">What's included:</p>
                        <div class="pricing-plan__list">
                          <ul class="mxd-check-list">
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Token-Free Auto Sync</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Unstoppable Offline Mode</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Zero Manual Data Entry</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>1-Click Accounting Exports</span>
                            </li>
                          </ul>
                        </div>
                      </div>
                      <div class="mxd-pricing-table__link anim-uni-in-up">
                        <a href="{{route('contact')}}">Need more info? Let's talk.</a>
                      </div>
                    </div>
                  </div>
				  <div class="col-12 col-xl-4 mxd-pricing-table__item mxd-grid-item animate-card-3">
                    <div class="mxd-pricing-table__inner">
                      <div class="mxd-pricing-table__data">
                        <div class="pricing-data__header">
                          <h4 class="pricing-header__title anim-uni-in-up">HR Portal </h4>
                          <p class="pricing-header__descr anim-uni-in-up">A centralized, web-based digital workspace designed to streamline workplace operations. It serves as a secure, self-service hub where employees and managers can easily access company resources, manage personnel information, and handle administrative tasks without relying on direct HR intervention.</p>
                        </div>
                        <div class="pricing-data__info">
                          <div class="pricing-data__price">
                            <div class="pricing-data__num anim-uni-in-up">
                              <span class="pricing-data__currency">$</span>
                              <span class="pricing-data__amount">10000</span>
                              <span class="pricing-data__period">/once</span>
                            </div>
                            <p class="t-small t-muted t-140 anim-uni-in-up">Timeline: from 2 weeks to 1 month</p>
                          </div>
                          <div class="pricing-data__btnholder anim-uni-in-up">
                            <a class="btn btn-anim btn-default btn-opposite btn-fullwidth slide-right-up" href="{{route('contact')}}">
                              <span class="btn-caption">Purchase Now</span>
                              <i class="ph-bold ph-arrow-up-right"></i>
                            </a>
                          </div>
                          <div class="pricing-data__divider anim-uni-in-up"></div>
                        </div>
                      </div>
                      <div class="mxd-pricing-table__plan">
                        <p class="pricing-plan__caption t-semibold t-bright anim-uni-in-up">What's included:</p>
                        <div class="pricing-plan__list">
                          <ul class="mxd-check-list">
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Employee Self-Service (ESS)</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Document and Payroll Management</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Benefits Administration</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Onboarding & Training</span>
                            </li>
							<li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Company Communications & Help Desk</span>
                            </li>
                          </ul>
                        </div>
                      </div>
                      <div class="mxd-pricing-table__link anim-uni-in-up">
                        <a href="{{route('contact')}}">Need more info? Let's talk.</a>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-xl-4 mxd-pricing-table__item mxd-grid-item animate-card-3">
                    <div class="mxd-pricing-table__inner best-choice">
                      <div class="mxd-pricing-table__data">
                        <div class="pricing-data__header">
                          <h4 class="pricing-header__title anim-uni-in-up">Ticketing System</h4>
                          <p class="pricing-header__descr anim-uni-in-up">A centralized digital hub that allows users to submit, track, and manage service requests, IT incidents, or customer support inquiries. It eliminates scattered email threads by organizing conversations into trackable "tickets" and providing a transparent way for both users and support agents to monitor progress.</p>
                        </div>
                        <div class="pricing-data__info">
                          <div class="pricing-data__price">
                            <div class="pricing-data__num anim-uni-in-up">
                              <span class="pricing-data__currency">$</span>
                              <span class="pricing-data__amount">300</span>
                              <span class="pricing-data__period">/month</span>
                            </div>
                            <p class="t-small t-muted t-140 anim-uni-in-up">Timeline: monthly subscription</p>
                          </div>
                          <div class="pricing-data__btnholder anim-uni-in-up">
                            <a class="btn btn-anim btn-default btn-opposite btn-fullwidth slide-right-up" href="{{route('contact')}}">
                              <span class="btn-caption">Purchase Now</span>
                              <i class="ph-bold ph-arrow-up-right"></i>
                            </a>
                          </div>
                          <div class="pricing-data__divider anim-uni-in-up"></div>
                        </div>
                      </div>
                      <div class="mxd-pricing-table__plan">
                        <p class="pricing-plan__caption t-semibold t-bright anim-uni-in-up">What's included:</p>
                        <div class="pricing-plan__list">
                          <ul class="mxd-check-list">
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Self-Service Ticketing</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Knowledge Base Integration</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Centralized Tracking</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Multi-Channel Access</span>
                            </li>
                          </ul>
                        </div>
                      </div>
                      <div class="mxd-pricing-table__link anim-uni-in-up">
                        <a href="{{route('contact')}}">Need more info? Let's talk.</a>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-xl-4 mxd-pricing-table__item mxd-grid-item animate-card-3">
                    <div class="mxd-pricing-table__inner">
                      <div class="mxd-pricing-table__data">
                        <div class="pricing-data__header">
                          <h4 class="pricing-header__title anim-uni-in-up">Nile CRM </h4>
                          <p class="pricing-header__descr anim-uni-in-up">A Customer Relationship Management (CRM) platform centralizes customer data, automates repetitive tasks, and tracks interactions to streamline sales, marketing, and customer service. Essential functionalities range from basic contact management and email tracking to advanced AI-driven workflow automation and forecasting.</p>
                        </div>
                        <div class="pricing-data__info">
                          <div class="pricing-data__price">
                            <div class="pricing-data__num anim-uni-in-up">
                              <span class="pricing-data__currency">$</span>
                              <span class="pricing-data__amount">9000</span>
                              <span class="pricing-data__period">/once</span>
                            </div>
                            <p class="t-small t-muted t-140 anim-uni-in-up">Timeline: from 2 weeks to 1 month</p>
                          </div>
                          <div class="pricing-data__btnholder anim-uni-in-up">
                            <a class="btn btn-anim btn-default btn-opposite btn-fullwidth slide-right-up" href="{{route('contact')}}">
                              <span class="btn-caption">Purchase Now</span>
                              <i class="ph-bold ph-arrow-up-right"></i>
                            </a>
                          </div>
                          <div class="pricing-data__divider anim-uni-in-up"></div>
                        </div>
                      </div>
                      <div class="mxd-pricing-table__plan">
                        <p class="pricing-plan__caption t-semibold t-bright anim-uni-in-up">What's included:</p>
                        <div class="pricing-plan__list">
                          <ul class="mxd-check-list">
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Centralized Database</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Pipeline Management</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Lead Scoring & Routing</span>
                            </li>
                            <li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Sales Force Automation</span>
                            </li>
							<li class="anim-uni-in-up">
                              <i class="ph ph-check"></i>
                              <span>Marketing Automation</span>
                            </li>
                          </ul>
                        </div>
                      </div>
                      <div class="mxd-pricing-table__link anim-uni-in-up">
                        <a href="{{route('contact')}}">Need more info? Let's talk.</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Block - Pricing Cards End -->

        </div>
      </div>
      <!-- Section - Pricing Cards End -->
 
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
                    <a class="btn btn-anim btn-default btn-large btn-additional slide-right-up" href="{{route('contact')}}">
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