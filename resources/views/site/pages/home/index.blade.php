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
	  <main id="mxd-page-content" class="mxd-page-content">
	    <!--<video preload="auto" autoplay="autoplay" loop="loop" muted="muted" style="right: 0; bottom: 0; width: 100%; height: 100%;">
	        <source type="video/mp4" src="video/1920x1080_video-03.mp4">
	    </video>
	    <!-- Hero Section Start -->
	    <div class="mxd-section mxd-hero-section">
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
	                  <div class="mxd-services-cards-s__inner justify-between radius-l padding-4" style="background-image:url(img/background.png); background-position: center; background-size:cover; background-color: #000000; height:420px;">
	                    <div class="mxd-services-cards-s__title">
	                      <h2 class="anim-uni-in-up" style="color: #fff;">Transform Your<br>Business</h2>
	                    </div>
	                    <div class="mxd-services-cards-s__info width-50">
	                      <!--<div class="mxd-services-cards-s__tags">
	                        <span class="tag tag-default tag-outline anim-uni-in-up">UI/UX</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Web design</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Packaging</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Motion</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">3D models</span>
	                      </div>-->
	                      <p class="anim-uni-in-up" style="color:#ffffff">Empowering enterprises with cutting-edge IT solutions, cybersecurity, and digital transformation services for over 25 years.</p>
	                    </div>
	                  </div>
	                </div>
					  <!-- item -->
	                <div class="col-12 col-xl-3 mxd-services-cards-s__item mxd-grid-item anim-uni-scale-in">
	                  <div class="mxd-services-cards-s__inner bg-base-opp radius-l padding-4" style="background-color:#434242;">
	                    <div class="mxd-services-cards-s__title">
	                      <h6 class="opposite anim-uni-in-up">Cybersecurity</h6>
	                    </div>
	                    <div class="mxd-services-cards-s__info">
	                      <!--<div class="mxd-services-cards-s__tags">
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Brand strategy</span>
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Logo design</span>
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Guidelines</span>
	                      </div>-->
	                      <p class="t-opposite anim-uni-in-up">Extensive diversity of solutions to protect any business from multi-prospect against evolving threats.</p>
	                    </div>
	                    <div class="mxd-services-cards-s__image image-bottom">
	                      <img src="{{asset('vendors/site/img/1200x1200_service-image-04.webp')}}" alt="Illustration" style="opacity: 40%;">
	                    </div>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-3 mxd-services-cards-s__item mxd-grid-item anim-uni-scale-in-left">
	                  <div class="mxd-services-cards-s__inner justify-end bg-accent radius-l padding-4">
	                    <div class="mxd-services-cards-s__title">
	                      <h6 class="opposite anim-uni-in-up">Ai & Automation</h6>
	                    </div>
	                    <div class="mxd-services-cards-s__info">
	                      <!--<div class="mxd-services-cards-s__tags">
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Frontend</span>
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Interactions</span>
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Backend</span>
	                      </div>-->
	                      <p class="t-opposite anim-uni-in-up">Tailored solutions designed to support organizations goals, with focus to achieve smarter execution and less manual work.</p>
	                    </div>
	                    <div class="mxd-services-cards-s__image image-bottom-right">
	                      <img class="mxd-move" src="{{asset('vendors/site/img/cta-img-01.webp')}}" alt="Illustration" style="opacity: 40%;">
	                    </div>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-3 mxd-services-cards-s__item mxd-grid-item anim-uni-scale-in-right">
	                  <div class="mxd-services-cards-s__inner bg-additional radius-l padding-4" style="background-color:#434242;">
	                    <div class="mxd-services-cards-s__title">
	                      <h6 class="opposite anim-uni-in-up">Fintech Solutions</h6>
	                    </div>
	                    <div class="mxd-services-cards-s__info">
	                      <!--<div class="mxd-services-cards-s__tags">
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Strategy</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Social media</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">SEO</span>
	                      </div>-->
	                      <p class="t-opposite anim-uni-in-up">Solutions to support digital transformation of financial services to all levels of organizations with focus to financial sector</p>
	                    </div>
	                    <div class="mxd-services-cards-s__image image-bottom">
	                      <img class="mxd-rotate-slow" src="{{asset('vendors/site/img/1200x1200_service-image-03.webp')}}" alt="Illustration" style="opacity: 40%;">
	                    </div>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-3 mxd-services-cards-s__item mxd-grid-item anim-uni-scale-in-left">
	                  <div class="mxd-services-cards-s__inner justify-end bg-accent radius-l padding-4">
	                    <div class="mxd-services-cards-s__title">
	                      <h6 class="opposite anim-uni-in-up">Managed Services</h6>
	                    </div>
	                    <div class="mxd-services-cards-s__info">
	                      <!--<div class="mxd-services-cards-s__tags">
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Frontend</span>
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Interactions</span>
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Backend</span>
	                      </div>-->
	                      <p class="t-opposite anim-uni-in-up">Various service levels with focus on Keeping your digital infra healthy without adding operational overhead.</p>
	                    </div>
	                    <div class="mxd-services-cards-s__image image-bottom-right">
	                      <img class="mxd-move" src="{{asset('vendors/site/img/1200x1200_service-image-02.webp')}}" alt="Illustration" style="opacity: 40%;">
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
	                <video class="menu-video" id="inner-video" preload="auto" autoplay="autoplay" loop="loop" muted="muted">
	                    <source type="video/mp4" src="{{asset('vendors/site/video/1920x1080_video-03.mp4')}}">
	                </video>
	            </div>
	          </div>
	          <div class="col-lg-6">
	            <div class="mxd-block__content">
	                <div class="mxd-block__name">
	                  <h3 class="reveal-type anim-uni-in-up">Why Nilecom?</h3><br>
	                </div>
	                  <div class="mxd-block__paragraph">
	                    {!! $about->translate(Config::get('app.locale'), true)->content !!}
	                    <div class="mxd-paragraph__controls anim-uni-in-up">
	                      <a class="btn btn-anim btn-default btn-outline slide-right-up" href="{{route('about')}}">
	                        <span class="btn-caption">More About Us</span>
	                        <i class="ph-bold ph-arrow-up-right"></i>
	                      </a>
	                    </div>
	
	                  </div>
	                </div>
	          </div>
	        </div>
		  </div>
	    </div>
	      <!-- Section - Parallax Divider End -->
	    <!-- Section - Services/Features Stacking Cards Start -->
	    <div class="mxd-section padding-stacked-section">
	      <div class="mxd-container grid-container">
	
	        <!-- Block - Services/Features Stacking Cards Start -->
	        <div class="mxd-block mxd-grid-item no-margin">
	          <div class="content__block">
	            <div class="stack-wrapper mxd-hero-02-stack">
	              <div class="stack-offset"></div>
	              <div class="services-stack">
					  <!-- services stack single item -->
	                <div class="stack-item">
	                  <div class="mxd-services-stack__inner radius-dark showcase-inner bg-base-tint">
	                    <div class="mxd-services-stack__title showcase-title">
	                      <h3>Cybersecurity</h3>
	                    </div>
	                    <div class="mxd-services-stack__info showcase-info">
	                      <p>Extensive diversity of solutions to protect any business from multi-prospect against evolving threats.</p>
	                    </div>
	                    <div class="mxd-services-stack__works">
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/security-1.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Identity & Access Security</span>
	                          <span class="tag tag-default tag-permanent">Network & Endpoint Security</span>
	                          <span class="tag tag-default tag-permanent">Data Security</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/security-2.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Web & Application Security</span>
	                          <span class="tag tag-default tag-permanent">Threat Protection & Security Operations</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                    </div>
	                  </div>
	                </div>
	                <!-- services stack single item -->
	                <div class="stack-item">
	                  <div class="mxd-services-stack__inner showcase-inner bg-base-opp">
	                    <div class="mxd-services-stack__container">
	                      <div class="mxd-services-stack__title showcase-title">
	                        <h3 class="opposite">Cloud & Infrastructure</h3>
	                      </div>
	                      <div class="mxd-services-stack__info showcase-info">
	                        <p class="t-opposite">Build a modern, scalable infrastructure foundation—without losing control, resilience, or performance. </p>
	                      </div>
	                      <div class="mxd-services-stack__works">
	                        <a class="mxd-services-stack__work" href="#">
	                          <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/800-400-1.png')}}" alt="Work Preview">
	                          <div class="mxd-services-stack__tags tags-absolute">
	                            <span class="tag tag-default tag-permanent">Datacenter Modernization</span>
	                            <span class="tag tag-default tag-permanent">Virtualization & Consolidation</span>
	                          </div>
	                          <div class="mxd-preview-hover">
	                            <i class="mxd-preview-hover__icon icon-small">
	                                <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                              </i>
	                          </div>
	                        </a>
	                        <a class="mxd-services-stack__work" href="#">
	                          <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/800-400-2.png')}}" alt="Work Preview">
	                          <div class="mxd-services-stack__tags tags-absolute">
	                            <span class="tag tag-default tag-permanent">Hyper-Converged Infrastructure</span>
	                            <span class="tag tag-default tag-permanent">Cloud Platforms</span>
	                          </div>
	                          <div class="mxd-preview-hover">
	                            <i class="mxd-preview-hover__icon icon-small">
	                                <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                              </i>
	                          </div>
	                        </a>
	                      </div>
	                    </div>
	
	                  </div>
	                </div>
	                <!-- services stack single item -->
	                <div class="stack-item">
	                  <div class="mxd-services-stack__inner showcase-inner bg-accent">
	                    <div class="mxd-services-stack__title showcase-title">
	                      <h3 class="opposite">Modern Workplace & Productivity</h3>
	                    </div>
	                    <div class="mxd-services-stack__info showcase-info">
	                      <p class="t-opposite">Empower employees to communicate, collaborate, and work securely from anywhere. </p>
	                    </div>
	                    <div class="mxd-services-stack__works">
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/management-1.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Modern Workplace & Microsoft 365</span>
	                          <span class="tag tag-default tag-permanent">Messaging & Email Platforms</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/management-2.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
							  <span class="tag tag-default tag-permanent">Unified Communications</span>
	                          <span class="tag tag-default tag-permanent">Collaboration & Portals</span>
	                          <span class="tag tag-default tag-permanent">Enterprise Mobility</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                    </div>
	                  </div>
	                </div>
	                <!-- services stack single item -->
	                <div class="stack-item">
	                  <div class="mxd-services-stack__inner radius-dark showcase-inner bg-base-tint">
	                    <div class="mxd-services-stack__title showcase-title">
	                      <h3>Business Continuity & Application Delivery</h3>
	                    </div>
	                    <div class="mxd-services-stack__info showcase-info">
	                      <p>Keep services available, applications responsive, and recovery plans ready when disruption strikes.</p>
	                    </div>
	                    <div class="mxd-services-stack__works">
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/productivity-1.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Network Availability & Load Balancing</span>
	                          <span class="tag tag-default tag-permanent">Application Delivery & Control</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/productivity-2.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Backup & Disaster Recovery & Site Resilience</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                    </div>
	                  </div>
	                </div>
	                <!-- services stack single item -->
	                <div class="stack-item">
	                  <div class="mxd-services-stack__inner showcase-inner bg-base-opp">
	                    <div class="mxd-services-stack__title showcase-title">
	                      <h3 class="opposite">AI & Automation & Business Solutions</h3>
	                    </div>
	                    <div class="mxd-services-stack__info showcase-info">
	                      <p class="t-opposite">Turn manual work into streamlined digital execution with automation, AI, Fintech Solutions, and fit-for-purpose business solutions. </p>
	                    </div>
	                    <div class="mxd-services-stack__works">
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/cloud-1.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Fintech Solutions</span>
	                          <span class="tag tag-default tag-permanent">ERP / CRM</span>
	                          <span class="tag tag-default tag-permanent">Tailored Business Solutions</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/cloud-2.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Business Process Automation</span>
	                          <span class="tag tag-default tag-permanent">Workflow Automation</span>
	                          <span class="tag tag-default tag-permanent">Robotic Process Automation</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                    </div>
	                  </div>
	                </div>
	                <!-- services stack single item -->
	                <div class="stack-item">
	                  <div class="mxd-services-stack__inner showcase-inner bg-accent">
	                    <div class="mxd-services-stack__title showcase-title">
	                      <h3 class="opposite">Digital Operations</h3>
	                    </div>
	                    <div class="mxd-services-stack__info showcase-info">
	                      <p class="t-opposite">Run complex IT environments with more visibility, more intelligence, and less operational friction. </p>
	                    </div>
	                    <div class="mxd-services-stack__works">
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/business-1.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Infrastructure Management</span>
	                          <span class="tag tag-default tag-permanent">Monitoring</span>
	                          <span class="tag tag-default tag-permanent">Patch Management</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/business-2.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Business Intelligence</span>
	                          <span class="tag tag-default tag-permanent">Reporting</span>
	                          <span class="tag tag-default tag-permanent">Dashboards</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                    </div>
	                  </div>
	                </div>
	              </div>
	            </div>
	          </div>
	        </div>
	        <!-- Block - Services/Features Stacking Cards End -->
	
	      </div>
	    </div>
	    <!-- Section - Services/Features Stacking Cards End -->
	
	    <!-- Section - Statistics Cards Start -->
	    <div class="mxd-section overflow-hidden padding-pre-title">
	      <div class="mxd-container grid-container">
	
	        <!-- Block - Statistics Cards Start -->
	        <div class="mxd-block">
	          <div class="mxd-stats-cards">
	            <div class="container-fluid px-0">
	              <div class="row gx-0">
	                <!-- item -->
	                <div class="col-12 col-xl-4 mxd-stats-cards__item mxd-grid-item anim-uni-scale-in-right">
	                  <div class="mxd-stats-cards__inner align-end bg-base-tint radius-m padding-4">
	                    <div class="mxd-counter align-end">
	                      <p id="stats-counter-1" class="mxd-counter__number mxd-stats-number opposite">0</p>
	                      <p class="mxd-counter__descr t-140 t-bright opposite">Happy clients who<br>trust our work</p>
	                    </div>
	                    <div class="mxd-stats-cards__image mxd-stats-cards-image-1">
	                      <img src="{{asset('vendors/site/img/800x800_card-image-01.webp')}}" alt="Illustration">
	                    </div>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-4 mxd-stats-cards__item mxd-grid-item anim-uni-scale-in-left">
	                  <div class="mxd-stats-cards__inner align-end bg-base-tint radius-m padding-4">
	                    <div class="mxd-counter align-end">
	                      <p id="stats-counter-2" class="mxd-counter__number mxd-stats-number">0</p>
	                      <p class="mxd-counter__descr t-140 t-bright">Clients come back for<br>a new projects</p>
	                    </div>
	                    <div class="mxd-stats-cards__image mxd-stats-cards-image-2">
	                      <img src="{{asset('vendors/site/img/customer.png')}}" alt="Illustration">
	                    </div>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-4 mxd-stats-cards__item mxd-grid-item anim-uni-scale-in-right">
	                  <div class="mxd-stats-cards__inner bg-base-tint radius-m padding-4">
	                    <div class="mxd-counter">
	                      <p id="stats-counter-3" class="mxd-counter__number mxd-stats-number">0</p>
	                      <p class="mxd-counter__descr t-140 t-bright">Years of professional experience in designing digital
	                        products</p>
	                    </div>
	                    <div class="mxd-stats-cards__image mxd-stats-cards-image-3">
	                      <img src="{{asset('vendors/site/img/27.png')}}" alt="Illustration">
	                    </div>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-4 mxd-stats-cards__item mxd-grid-item anim-uni-scale-in-left">
	                  <div class="mxd-stats-cards__inner bg-base-tint radius-m padding-4">
	                    <div class="mxd-counter">
	                      <p id="stats-counter-4" class="mxd-counter__number mxd-stats-number">0</p>
	                      <p class="mxd-counter__descr t-140 t-bright">Successfully<br>completed projects</p>
	                    </div>
	                    <div class="mxd-stats-cards__image mxd-stats-cards-image-4">
	                      <img src="{{asset('vendors/site/img/projects.png')}}" alt="Illustration">
	                    </div>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-4 mxd-stats-cards__item mxd-grid-item anim-uni-scale-in-left">
	                  <div class="mxd-stats-cards__inner bg-base-tint radius-m padding-4">
	                    <div class="mxd-counter">
	                      <p id="stats-counter-6" class="mxd-counter__number mxd-stats-number">0</p>
	                      <p class="mxd-counter__descr t-140 t-bright">Our Technologies</p>
	                    </div>
	                    <div class="mxd-stats-cards__image mxd-stats-cards-image-4">
	                      <img src="{{asset('vendors/site/img/cloud22.png')}}" alt="Illustration">
	                    </div>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-4 mxd-stats-cards__item mxd-grid-item anim-uni-scale-in-right">
	                  <div class="mxd-stats-cards__inner bg-base-tint radius-m padding-4">
	                    <div class="mxd-counter">
	                      <p id="stats-counter-5" class="mxd-counter__number mxd-stats-number">0</p>
	                      <p class="mxd-counter__descr t-140 t-bright">Our Partners</p>
	                    </div>
	                    <div class="mxd-stats-cards__image mxd-stats-cards-image-3">
	                      <img src="{{asset('vendors/site/img/partners.png')}}" alt="Illustration">
	                    </div>
	                  </div>
	                </div>
	              </div>
	            </div>
	          </div>
	        </div>
	        <!-- Block - Statistics Cards End -->
	
	      </div>
	    </div>
	    <!-- Section - Statistics Cards End -->
	
	    <!-- Section - Partners Cards Start -->
	    <div class="mxd-section padding-pre-title">
	      <div class="mxd-container grid-container">
	
	        <!-- Block - Partners Cards Start -->
	        <div class="mxd-block">
	          <div class="mxd-partners-cards">
	            <div class="container-fluid p-0">
	              <div class="row g-0">
	                <!-- item -->
	                <div class="col-12 col-md-6 col-xl-3 mxd-partners-cards__item mxd-grid-item animate-card-4">
	                  <a class="mxd-partners-cards__inner" href="#0">
	                    <div class="mxd-partners-cards__logo">
	                      <img src="{{asset('vendors/site/img/microsoft-logo-300x300.png')}}" alt="Partner Logo">
	                    </div>
	                  </a>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-md-6 col-xl-3 mxd-partners-cards__item mxd-grid-item animate-card-4">
	                  <a class="mxd-partners-cards__inner" href="#0">
	                    <div class="mxd-partners-cards__logo">
	                      <img src="{{asset('vendors/site/img/Dell-Emc-e1588863410145-367x367.png')}}" alt="Partner Logo">
	                    </div>
	                  </a>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-md-6 col-xl-3 mxd-partners-cards__item mxd-grid-item animate-card-4">
	                  <a class="mxd-partners-cards__inner" href="#0">
	                    <div class="mxd-partners-cards__logo">
	                      <img src="{{asset('vendors/site/img/Fortinet-300x300.png')}}" alt="Partner Logo">
	                    </div>
	                  </a>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-md-6 col-xl-3 mxd-partners-cards__item mxd-grid-item animate-card-4">
	                  <a class="mxd-partners-cards__inner" href="#0">
	                    <div class="mxd-partners-cards__logo">
	                      <img src="{{asset('vendors/site/img/Broadcom-367x367.png')}}" alt="Partner Logo">
	                    </div>
	                  </a>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-md-6 col-xl-3 mxd-partners-cards__item mxd-grid-item animate-card-4">
	                  <a class="mxd-partners-cards__inner" href="#0">
	                    <div class="mxd-partners-cards__logo">
	                      <img src="{{asset('vendors/site/img/Vmware-logo-300x300.png')}}" alt="Partner Logo">
	                    </div>
	                  </a>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-md-6 col-xl-3 mxd-partners-cards__item mxd-grid-item animate-card-4">
	                  <a class="mxd-partners-cards__inner" href="#0">
	                    <div class="mxd-partners-cards__logo">
	                      <img src="{{asset('vendors/site/img/secpod-2-300x300.png')}}" alt="Partner Logo">
	                    </div>
	                  </a>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-md-6 col-xl-3 mxd-partners-cards__item mxd-grid-item animate-card-4">
	                  <a class="mxd-partners-cards__inner" href="#0">
	                    <div class="mxd-partners-cards__logo">
	                      <img src="{{asset('vendors/site/img/brands/angular.svg')}}" alt="Partner Logo">
	                    </div>
	                  </a>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-md-6 col-xl-3 mxd-partners-cards__item mxd-grid-item animate-card-4">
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
	
	    <!-- Section - Blog Preview Start -->
	    <div class="mxd-section padding-blog">
	      <div class="mxd-container grid-container">
	
	        <!-- Block - Section Title Start -->
	        <div class="mxd-block">
	          <div class="mxd-section-title pre-grid">
	            <div class="container-fluid p-0">
	              <div class="row g-0">
	                <div class="col-12 col-xl-5 mxd-grid-item no-margin">
	                  <div class="mxd-section-title__hrtitle">
	                    <h2 class="reveal-type anim-uni-in-up">Recent insights</h2>
	                  </div>
	                </div>
	                <div class="col-12 col-xl-4 mxd-grid-item no-margin">
	                  <div class="mxd-section-title__hrdescr">
	                    <p class="anim-uni-in-up">Inspiring ideas, creative insights, and the latest
	                      in design and tech. Fueling innovation for your digital journey.</p>
	                  </div>
	                </div>
	                <div class="col-12 col-xl-3 mxd-grid-item no-margin">
	                  <div class="mxd-section-title__hrcontrols anim-uni-in-up">
	                    <a class="btn btn-anim btn-default btn-outline slide-right-up" href="#">
	                      <span class="btn-caption">All Articles</span>
	                      <i class="ph-bold ph-arrow-up-right"></i>
	                    </a>
	                  </div>
	                </div>
	              </div>
	            </div>
	          </div>
	        </div>
	        <!-- Block - Section Title End -->
	
	        <!-- Block - Blog Preview Cards Start -->
	        <div class="mxd-block">
	          <div class="mxd-blog-preview">
	            <div class="container-fluid p-0">
	              <div class="row g-0">
	                <!-- item -->
	                <div class="col-12 col-xl-4 mxd-blog-preview__item mxd-grid-item animate-card-3">
	                  <a class="mxd-blog-preview__media" href="#">
	                    <div class="mxd-blog-preview__image blog-preview-image-1 parallax-img-small">
	                      <img class="parallax-img-small" src="{{asset('vendors/site/img/service-6.jpg')}}" alt="Blog Preview Image">
	                    </div>
	                    <div class="mxd-preview-hover">
	                      <i class="mxd-preview-hover__icon">
	                          <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                        </i>
	                    </div>
	                    <div class="mxd-blog-preview__tags">
	                      <span class="tag tag-default tag-permanent">Concept</span>
	                      <span class="tag tag-default tag-permanent">Editorial</span>
	                    </div>
	                  </a>
	                  <div class="mxd-blog-preview__data">
	                    <a class="anim-uni-in-up" href="#"><span>Frontend innovations</span> and user
	                      journeys</a>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-4 mxd-blog-preview__item mxd-grid-item animate-card-3">
	                  <a class="mxd-blog-preview__media" href="#">
	                    <div class="mxd-blog-preview__image blog-preview-image-2 parallax-img-small">
	                      <img class="parallax-img-small" src="{{asset('vendors/site/img/service-7.jpg')}}" alt="Blog Preview Image">
	                    </div>
	                    <div class="mxd-preview-hover">
	                      <i class="mxd-preview-hover__icon">
	                          <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                        </i>
	                    </div>
	                    <div class="mxd-blog-preview__tags">
	                      <span class="tag tag-default tag-permanent">UI/UX</span>
	                      <span class="tag tag-default tag-permanent">Development</span>
	                    </div>
	                  </a>
	                  <div class="mxd-blog-preview__data">
	                    <a class="anim-uni-in-up" href="#">Branding in creating
	                      <span>digital experiences</span></a>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-4 mxd-blog-preview__item mxd-grid-item animate-card-3">
	                  <a class="mxd-blog-preview__media" href="#">
	                    <div class="mxd-blog-preview__image blog-preview-image-3 parallax-img-small">
	                      <img class="parallax-img-small" src="{{asset('vendors/site/img/service-8.jpg')}}" alt="Blog Preview Image">
	                    </div>
	                    <div class="mxd-preview-hover">
	                      <i class="mxd-preview-hover__icon">
	                          <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                        </i>
	                    </div>
	                    <div class="mxd-blog-preview__tags">
	                      <span class="tag tag-default tag-permanent">News</span>
	                      <span class="tag tag-default tag-permanent">AI</span>
	                    </div>
	                  </a>
	                  <div class="mxd-blog-preview__data">
	                    <a class="anim-uni-in-up" href="#">Elevating <span>digital workshops</span> with
	                      engaging design</a>
	                  </div>
	                </div>
	              </div>
	            </div>
	          </div>
	        </div>
	        <!-- Block - Blog Preview Cards End -->
	
	      </div>
	    </div>
	    <!-- Section - Blog Preview End -->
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
	                <a class="marquee__link" href="#">
	                  <img src="{{asset('vendors/site/img/service-1.jpg')}}" alt="Image">
	                </a>
	              </div>
	              <!-- item -->
	              <div class="marquee__item has-caption padding-4">
	                <p>Inspiring<br>ideas</p>
	              </div>
	              <!-- item -->
	              <div class="marquee__item">
	                <a class="marquee__link" href="#">
	                  <img src="{{asset('vendors/site/img/service-2.jpg')}}" alt="Image">
	                </a>
	              </div>
	              <!-- item -->
	              <div class="marquee__item">
	                <a class="marquee__link" href="#">
	                  <img src="{{asset('vendors/site/img/service-3.jpg')}}" alt="Image">
	                </a>
	              </div>
	              <!-- item -->
	              <div class="marquee__item has-caption padding-4">
	                <p>Creative<br>minds</p>
	              </div>
	              <!-- item -->
	              <div class="marquee__item">
	                <a class="marquee__link" href="#">
	                  <img src="{{asset('vendors/site/img/service-4.jpg')}}" alt="Image">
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
	                <a class="marquee__link" href="#">
	                  <img src="{{asset('vendors/site/img/service-5.jpg')}}" alt="Image">
	                </a>
	              </div>
	              <!-- item -->
	              <div class="marquee__item">
	                <a class="marquee__link" href="#">
	                  <img src="{{asset('vendors/site/img/service-6.jpg')}}" alt="Image">
	                </a>
	              </div>
	              <!-- item -->
	              <div class="marquee__item has-caption padding-4">
	                <p>Creative<br>minds</p>
	              </div>
	              <!-- item -->
	              <div class="marquee__item">
	                <a class="marquee__link" href="#">
	                  <img src="{{asset('vendors/site/img/service-7.jpg')}}" alt="Image">
	                </a>
	              </div>
	              <!-- item -->
	              <div class="marquee__item">
	                <a class="marquee__link" href="#">
	                  <img src="{{asset('vendors/site/img/service-8.jpg')}}" alt="Image">
	                </a>
	              </div>
	            </div>
	          </div>
	        </div>
	        <!-- Block - Marquee Images Two Lines End -->
	    
	      </div>
	    </div>
	    <!-- Section - Marquee Images Two Lines End -->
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
	  <main id="mxd-page-content" class="mxd-page-content">
	    <!--<video preload="auto" autoplay="autoplay" loop="loop" muted="muted" style="right: 0; bottom: 0; width: 100%; height: 100%;">
	        <source type="video/mp4" src="video/promo.mp4">
	    </video>
	    <!-- Hero Section Start -->
	    <div class="mxd-section mxd-hero-section">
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
	                  <div class="mxd-services-cards-s__inner justify-between radius-l padding-4" style="background-image:url(img/background.png); background-position: center; background-size:cover; background-color: #000000; height:420px;">
	                    <div class="mxd-services-cards-s__title">
	                      <h2 class="anim-uni-in-up" style="color: #fff;">Transform Your<br>Business</h2>
	                    </div>
	                    <div class="mxd-services-cards-s__info width-50">
	                      <!--<div class="mxd-services-cards-s__tags">
	                        <span class="tag tag-default tag-outline anim-uni-in-up">UI/UX</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Web design</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Packaging</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Motion</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">3D models</span>
	                      </div>-->
	                      <p class="anim-uni-in-up" style="color:#ffffff">Empowering enterprises with cutting-edge IT solutions, cybersecurity, and digital transformation services for over 25 years.</p>
	                    </div>
	                  </div>
	                </div>
					  <!-- item -->
	                <div class="col-12 col-xl-3 mxd-services-cards-s__item mxd-grid-item anim-uni-scale-in-left">
	                  <div class="mxd-services-cards-s__inner bg-base-opp radius-l padding-4" style="background-color:#434242;">
	                    <div class="mxd-services-cards-s__title">
	                      <h6 class="opposite anim-uni-in-up">Cybersecurity</h6>
	                    </div>
	                    <div class="mxd-services-cards-s__info">
	                      <!--<div class="mxd-services-cards-s__tags">
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Brand strategy</span>
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Logo design</span>
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Guidelines</span>
	                      </div>-->
	                      <p class="t-opposite anim-uni-in-up">Extensive diversity of solutions to protect any business from multi-prospect against evolving threats.</p>
	                    </div>
	                    <div class="mxd-services-cards-s__image image-bottom">
	                      <img class="mxd-move" src="{{asset('vendors/site/img/1200x1200_service-image-04.webp')}}" alt="Illustration" style="opacity: 40%;">
	                    </div>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-3 mxd-services-cards-s__item mxd-grid-item anim-uni-scale-in-left">
	                  <div class="mxd-services-cards-s__inner justify-end bg-accent radius-l padding-4">
	                    <div class="mxd-services-cards-s__title">
	                      <h6 class="opposite anim-uni-in-up">Ai & Automation</h6>
	                    </div>
	                    <div class="mxd-services-cards-s__info">
	                      <!--<div class="mxd-services-cards-s__tags">
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Frontend</span>
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Interactions</span>
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Backend</span>
	                      </div>-->
	                      <p class="t-opposite anim-uni-in-up">Tailored solutions designed to support organizations goals, with focus to achieve smarter execution.</p>
	                    </div>
	                    <div class="mxd-services-cards-s__image image-bottom-right">
	                      <img class="mxd-move" src="{{asset('vendors/site/img/cta-img-01.webp')}}" alt="Illustration" style="opacity: 40%;">
	                    </div>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-3 mxd-services-cards-s__item mxd-grid-item anim-uni-scale-in-right">
	                  <div class="mxd-services-cards-s__inner bg-additional radius-l padding-4" style="background-color:#434242;">
	                    <div class="mxd-services-cards-s__title">
	                      <h6 class="opposite anim-uni-in-up">Fintech Solutions</h6>
	                    </div>
	                    <div class="mxd-services-cards-s__info">
	                      <!--<div class="mxd-services-cards-s__tags">
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Strategy</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">Social media</span>
	                        <span class="tag tag-default tag-outline anim-uni-in-up">SEO</span>
	                      </div>-->
	                      <p class="t-opposite anim-uni-in-up">Solutions to support digital transformation of financial services to all levels of organizations with focus to financial sector</p>
	                    </div>
	                    <div class="mxd-services-cards-s__image image-bottom">
	                      <img class="mxd-rotate-slow" src="{{asset('vendors/site/img/1200x1200_service-image-03.webp')}}" alt="Illustration" style="opacity: 40%;">
	                    </div>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-3 mxd-services-cards-s__item mxd-grid-item anim-uni-scale-in-left">
	                  <div class="mxd-services-cards-s__inner justify-end bg-accent radius-l padding-4">
	                    <div class="mxd-services-cards-s__title">
	                      <h6 class="opposite anim-uni-in-up">Managed Services</h6>
	                    </div>
	                    <div class="mxd-services-cards-s__info">
	                      <!--<div class="mxd-services-cards-s__tags">
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Frontend</span>
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Interactions</span>
	                        <span class="tag tag-default tag-outline-opposite anim-uni-in-up">Backend</span>
	                      </div>-->
	                      <p class="t-opposite anim-uni-in-up">Various service levels with focus on Keeping your digital infra healthy without adding operational overhead.</p>
	                    </div>
	                    <div class="mxd-services-cards-s__image image-bottom-right">
	                      <img class="mxd-move" src="{{asset('vendors/site/img/1200x1200_service-image-02.webp')}}" alt="Illustration" style="opacity: 40%;">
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
	                <video class="menu-video" id="inner-video" preload="auto" autoplay="autoplay" loop="loop" muted="muted">
	                    <source type="video/mp4" src="{{asset('vendors/site/video/1920x1080_video-03.mp4')}}">
	                </video>
	            </div>
	          </div>
	          <div class="col-lg-6">
	            <div class="mxd-block__content">
	                <div class="mxd-block__name">
	                  <h3 class="reveal-type anim-uni-in-up">Why Nilecom?</h3><br>
	                </div>
	                  <div class="mxd-block__paragraph">
	                    {!! $about->translate(Config::get('app.locale'), true)->content !!}
	                    <div class="mxd-paragraph__controls anim-uni-in-up">
	                      <a class="btn btn-anim btn-default btn-outline slide-right-up" href="{{route('about')}}">
	                        <span class="btn-caption">More About Us</span>
	                        <i class="ph-bold ph-arrow-up-right"></i>
	                      </a>
	                    </div>
	
	                  </div>
	                </div>
	          </div>
	        </div>
		  </div>
	    </div>
	      <!-- Section - Parallax Divider End -->
	    <!-- Section - Services/Features Stacking Cards Start -->
	    <div class="mxd-section padding-stacked-section">
	      <div class="mxd-container grid-container">
	
	        <!-- Block - Services/Features Stacking Cards Start -->
	        <div class="mxd-block mxd-grid-item no-margin">
	          <div class="content__block">
	            <div class="stack-wrapper mxd-hero-02-stack">
	              <div class="stack-offset"></div>
	              <div class="services-stack">
					  <!-- services stack single item -->
	                <div class="stack-item">
	                  <div class="mxd-services-stack__inner radius-dark showcase-inner bg-base-tint">
	                    <div class="mxd-services-stack__title showcase-title">
	                      <h3>{{ $category1->translate(Config::get('app.locale'), true)->name }}</h3>
	                    </div>
	                    <div class="mxd-services-stack__info showcase-info">
	                      <p>{{ $category1->translate(Config::get('app.locale'), true)->header }}</p>
	                    </div>
	                    <div class="mxd-services-stack__works">
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/security-1.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Identity & Access Security</span>
	                          <span class="tag tag-default tag-permanent">Network & Endpoint Security</span>
	                          <span class="tag tag-default tag-permanent">Data Security</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/security-2.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Web & Application Security</span>
	                          <span class="tag tag-default tag-permanent">Threat Protection & Security Operations</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                    </div>
	                  </div>
	                </div>
	                <!-- services stack single item -->
	                <div class="stack-item">
	                  <div class="mxd-services-stack__inner showcase-inner bg-base-opp">
	                    <div class="mxd-services-stack__container">
	                      <div class="mxd-services-stack__title showcase-title">
	                        <h3 class="opposite">{{ $category2->translate(Config::get('app.locale'), true)->name }}</h3>
	                      </div>
	                      <div class="mxd-services-stack__info showcase-info">
	                        <p class="t-opposite">{{ $category2->translate(Config::get('app.locale'), true)->header }}</p>
	                      </div>
	                      <div class="mxd-services-stack__works">
	                        <a class="mxd-services-stack__work" href="#">
	                          <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/800-400-1.png')}}" alt="Work Preview">
	                          <div class="mxd-services-stack__tags tags-absolute">
	                            <span class="tag tag-default tag-permanent">Datacenter Modernization</span>
	                            <span class="tag tag-default tag-permanent">Virtualization & Consolidation</span>
	                          </div>
	                          <div class="mxd-preview-hover">
	                            <i class="mxd-preview-hover__icon icon-small">
	                                <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                              </i>
	                          </div>
	                        </a>
	                        <a class="mxd-services-stack__work" href="#">
	                          <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/800-400-2.png')}}" alt="Work Preview">
	                          <div class="mxd-services-stack__tags tags-absolute">
	                            <span class="tag tag-default tag-permanent">Hyper-Converged Infrastructure</span>
	                            <span class="tag tag-default tag-permanent">Cloud Platforms</span>
	                          </div>
	                          <div class="mxd-preview-hover">
	                            <i class="mxd-preview-hover__icon icon-small">
	                                <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                              </i>
	                          </div>
	                        </a>
	                      </div>
	                    </div>
	
	                  </div>
	                </div>
	                <!-- services stack single item -->
	                <div class="stack-item">
	                  <div class="mxd-services-stack__inner showcase-inner bg-accent">
	                    <div class="mxd-services-stack__title showcase-title">
	                      <h3 class="opposite">{{ $category3->translate(Config::get('app.locale'), true)->name }}</h3>
	                    </div>
	                    <div class="mxd-services-stack__info showcase-info">
	                      <p class="t-opposite">{{ $category3->translate(Config::get('app.locale'), true)->header }}</p>
	                    </div>
	                    <div class="mxd-services-stack__works">
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/management-1.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Modern Workplace & Microsoft 365</span>
	                          <span class="tag tag-default tag-permanent">Messaging & Email Platforms</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/management-2.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
							  <span class="tag tag-default tag-permanent">Unified Communications</span>
	                          <span class="tag tag-default tag-permanent">Collaboration & Portals</span>
	                          <span class="tag tag-default tag-permanent">Enterprise Mobility</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                    </div>
	                  </div>
	                </div>
	                <!-- services stack single item -->
	                <div class="stack-item">
	                  <div class="mxd-services-stack__inner radius-dark showcase-inner bg-base-tint">
	                    <div class="mxd-services-stack__title showcase-title">
	                      <h3>{{ $category4->translate(Config::get('app.locale'), true)->name }}</h3>
	                    </div>
	                    <div class="mxd-services-stack__info showcase-info">
	                      <p>{{ $category4->translate(Config::get('app.locale'), true)->header }}</p>
	                    </div>
	                    <div class="mxd-services-stack__works">
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/productivity-1.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Network Availability & Load Balancing</span>
	                          <span class="tag tag-default tag-permanent">Application Delivery & Control</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/productivity-2.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Backup & Disaster Recovery & Site Resilience</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                    </div>
	                  </div>
	                </div>
	                <!-- services stack single item -->
	                <div class="stack-item">
	                  <div class="mxd-services-stack__inner showcase-inner bg-base-opp">
	                    <div class="mxd-services-stack__title showcase-title">
	                      <h3 class="opposite">{{ $category5->translate(Config::get('app.locale'), true)->name }}</h3>
	                    </div>
	                    <div class="mxd-services-stack__info showcase-info">
	                      <p class="t-opposite">{{ $category5->translate(Config::get('app.locale'), true)->header }}</p>
	                    </div>
	                    <div class="mxd-services-stack__works">
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/cloud-1.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Fintech Solutions</span>
	                          <span class="tag tag-default tag-permanent">ERP / CRM</span>
	                          <span class="tag tag-default tag-permanent">Tailored Business Solutions</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/cloud-2.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Business Process Automation</span>
	                          <span class="tag tag-default tag-permanent">Workflow Automation</span>
	                          <span class="tag tag-default tag-permanent">Robotic Process Automation</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                    </div>
	                  </div>
	                </div>
	                <!-- services stack single item -->
	                <div class="stack-item">
	                  <div class="mxd-services-stack__inner showcase-inner bg-accent">
	                    <div class="mxd-services-stack__title showcase-title">
	                      <h3 class="opposite">{{ $category6->translate(Config::get('app.locale'), true)->name }}</h3>
	                    </div>
	                    <div class="mxd-services-stack__info showcase-info">
	                      <p class="t-opposite">{{ $category6->translate(Config::get('app.locale'), true)->header }}</p>
	                    </div>
	                    <div class="mxd-services-stack__works">
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/business-1.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Infrastructure Management</span>
	                          <span class="tag tag-default tag-permanent">Monitoring</span>
	                          <span class="tag tag-default tag-permanent">Patch Management</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                      <a class="mxd-services-stack__work" href="#">
	                        <img class="mxd-services-stack__preview" src="{{asset('vendors/site/img/business-2.png')}}" alt="Work Preview">
	                        <div class="mxd-services-stack__tags tags-absolute">
	                          <span class="tag tag-default tag-permanent">Business Intelligence</span>
	                          <span class="tag tag-default tag-permanent">Reporting</span>
	                          <span class="tag tag-default tag-permanent">Dashboards</span>
	                        </div>
	                        <div class="mxd-preview-hover">
	                          <i class="mxd-preview-hover__icon icon-small">
	                              <img src="{{asset('vendors/site/img/icons/icon-eye.svg')}}" alt="Eye Icon">
	                            </i>
	                        </div>
	                      </a>
	                    </div>
	                  </div>
	                </div>
	              </div>
	            </div>
	          </div>
	        </div>
	        <!-- Block - Services/Features Stacking Cards End -->
	
	      </div>
	    </div>
	    <!-- Section - Services/Features Stacking Cards End -->
	
	    <!-- Section - Statistics Cards Start -->
	    <div class="mxd-section overflow-hidden padding-pre-title">
	      <div class="mxd-container grid-container">
	
	        <!-- Block - Statistics Cards Start -->
	        <div class="mxd-block">
	          <div class="mxd-stats-cards">
	            <div class="container-fluid px-0">
	              <div class="row gx-0">
	                <!-- item -->
	                <div class="col-12 col-xl-4 mxd-stats-cards__item mxd-grid-item anim-uni-scale-in-right">
	                  <div class="mxd-stats-cards__inner align-end bg-base-tint radius-m padding-4">
	                    <div class="mxd-counter align-end">
	                      <p id="stats-counter-1" class="mxd-counter__number mxd-stats-number">0</p>
	                      <p class="mxd-counter__descr t-140 t-bright">Happy clients who<br>trust our work</p>
	                    </div>
	                    <div class="mxd-stats-cards__image mxd-stats-cards-image-1">
	                      <img src="{{asset('vendors/site/img/insights-1.png')}}" alt="Illustration">
	                    </div>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-4 mxd-stats-cards__item mxd-grid-item anim-uni-scale-in-left">
	                  <div class="mxd-stats-cards__inner align-end bg-base-tint radius-m padding-4">
	                    <div class="mxd-counter align-end">
	                      <p id="stats-counter-2" class="mxd-counter__number mxd-stats-number">0</p>
	                      <p class="mxd-counter__descr t-140 t-bright">Clients come back for<br>a new projects</p>
	                    </div>
	                    <div class="mxd-stats-cards__image mxd-stats-cards-image-2">
	                      <img src="{{asset('vendors/site/img/insights-2.png')}}" alt="Illustration">
	                    </div>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-4 mxd-stats-cards__item mxd-grid-item anim-uni-scale-in-right">
	                  <div class="mxd-stats-cards__inner bg-base-tint radius-m padding-4">
	                    <div class="mxd-counter">
	                      <p id="stats-counter-3" class="mxd-counter__number mxd-stats-number">0</p>
	                      <p class="mxd-counter__descr t-140 t-bright">Years of professional <br> experience</p>
	                    </div>
	                    <div class="mxd-stats-cards__image mxd-stats-cards-image-3">
	                      <img src="{{asset('vendors/site/img/insights-3.png')}}" alt="Illustration">
	                    </div>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-4 mxd-stats-cards__item mxd-grid-item anim-uni-scale-in-left">
	                  <div class="mxd-stats-cards__inner bg-base-tint radius-m padding-4">
	                    <div class="mxd-counter">
	                      <p id="stats-counter-4" class="mxd-counter__number mxd-stats-number">0</p>
	                      <p class="mxd-counter__descr t-140 t-bright">Successfully<br>completed projects</p>
	                    </div>
	                    <div class="mxd-stats-cards__image mxd-stats-cards-image-3">
	                      <img src="{{asset('vendors/site/img/insights-4.png')}}" alt="Illustration">
	                    </div>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-4 mxd-stats-cards__item mxd-grid-item anim-uni-scale-in-left">
	                  <div class="mxd-stats-cards__inner bg-base-tint radius-m padding-4">
	                    <div class="mxd-counter">
	                      <p id="stats-counter-6" class="mxd-counter__number mxd-stats-number">0</p>
	                      <p class="mxd-counter__descr t-140 t-bright">Our Technologies</p>
	                    </div>
	                    <div class="mxd-stats-cards__image mxd-stats-cards-image-3">
	                      <img src="{{asset('vendors/site/img/insights-5.png')}}" alt="Illustration">
	                    </div>
	                  </div>
	                </div>
	                <!-- item -->
	                <div class="col-12 col-xl-4 mxd-stats-cards__item mxd-grid-item anim-uni-scale-in-right">
	                  <div class="mxd-stats-cards__inner bg-base-tint radius-m padding-4">
	                    <div class="mxd-counter">
	                      <p id="stats-counter-5" class="mxd-counter__number mxd-stats-number">0</p>
	                      <p class="mxd-counter__descr t-140 t-bright">Our Partners</p>
	                    </div>
	                    <div class="mxd-stats-cards__image mxd-stats-cards-image-3">
	                      <img src="{{asset('vendors/site/img/partners.png')}}" alt="Illustration">
	                    </div>
	                  </div>
	                </div>
	              </div>
	            </div>
	          </div>
	        </div>
	        <!-- Block - Statistics Cards End -->
	
	      </div>
	    </div>
	    <!-- Section - Statistics Cards End -->
		
	    <!-- Section - Partners Cards Start -->
	    <div class="mxd-section padding-pre-title">
	      <div class="mxd-container grid-container">
			<!-- Block - Section Title Start -->
	        <div class="mxd-block">
	          <div class="mxd-section-title pre-grid">
	            <div class="container-fluid p-0">
	              <div class="row g-0">
	                <div class="col-12 col-xl-5 mxd-grid-item no-margin">
	                  <div class="mxd-section-title__hrtitle">
	                    <h2 class="reveal-type anim-uni-in-up">Our Top Partners</h2>
	                  </div>
	                </div>
	                <div class="col-12 col-xl-4 mxd-grid-item no-margin">
	                  <div class="mxd-section-title__hrdescr">
	                    <p class="anim-uni-in-up">Inspiring ideas, creative insights, and the latest
	                      in design and tech. Fueling innovation for your digital journey.</p>
	                  </div>
	                </div>
	                <div class="col-12 col-xl-3 mxd-grid-item no-margin">
	                  <div class="mxd-section-title__hrcontrols anim-uni-in-up">
	                    <a class="btn btn-anim btn-default btn-outline slide-right-up" href="{{route('partners')}}">
	                      <span class="btn-caption">All Partners</span>
	                      <i class="ph-bold ph-arrow-up-right"></i>
	                    </a>
	                  </div>
	                </div>
	              </div>
	            </div>
	          </div>
	        </div>
	        <!-- Block - Section Title End -->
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
	
	      </div>
	    </div>
	    <!-- Section - Partners Cards End -->
		<!-- Section - Testimonials Slider #03 Start -->
      <div class="mxd-section overflow-hidden padding-default">
        <div class="mxd-container grid-container">
			<div class="mxd-block">
	          <div class="mxd-section-title pre-grid">
	            <div class="container-fluid p-0">
	              <div class="row g-0">
	                <div class="col-12 col-xl-5 mxd-grid-item no-margin">
	                  <div class="mxd-section-title__hrtitle">
	                    <h2 class="reveal-type anim-uni-in-up">What Our Clients Say</h2>
	                  </div>
	                </div>
	                <div class="col-12 col-xl-4 mxd-grid-item no-margin">
	                  <div class="mxd-section-title__hrdescr">
	                    <p class="anim-uni-in-up">Don't just take our word for it. Hear from industry leaders who trust NILE.COM for their technology needs.</p>
	                  </div>
	                </div>
	                <div class="col-12 col-xl-3 mxd-grid-item no-margin">
	                  <div class="mxd-section-title__hrcontrols anim-uni-in-up">
	                    <a class="btn btn-anim btn-default btn-outline slide-right-up" href="{{route('contact')}}">
	                      <span class="btn-caption">Contact Us</span>
	                      <i class="ph-bold ph-arrow-up-right"></i>
	                    </a>
	                  </div>
	                </div>
	              </div>
	            </div>
	          </div>
	        </div>
          <!-- Block - Testimonials Slider #03 Start -->
          <div class="mxd-block">
            <div class="testimonials-slider-2 no-padding">
              <!-- slider main container -->
              <div class="swiper-testimonials-2 no-padding">
                <!-- additional required wrapper -->
                <div class="swiper-wrapper">
                  <!-- single slide -->
                  <div class="swiper-slide mxd-fullwidth-slide no-blur">
                    <div class="mxd-testimonials-image">
                      <div class="container-fluid p-0 fullheight-l">
                        <div class="row g-0 d-flex align-items-stretch fullheight-l">
                          <div class="col-12 col-xl-8 mxd-testimonials-image__content mxd-grid-item no-margin">
                            <div class="mxd-testimonials-image__author" data-swiper-parallax-x="-50" data-swiper-parallax-opacity="0">
                              <div class="mxd-testimonials-image__avatar">
                                <img src="{{asset('vendors/site/img/300x300_ava-03.webp')}}" alt="Review Author">
                              </div>
                              <div class="mxd-testimonials-image__info">
                                
                                <h5 class="mxd-testimonials-image__name">Omar Khaled</h5>
                                <p class="mxd-testimonials-image__position t-small"> Management Director
                                </p>
                                <div class="mxd-testimonials-image__rating">
                                  <i class="ph-fill ph-star"></i>
                                  <i class="ph-fill ph-star"></i>
                                  <i class="ph-fill ph-star"></i>
                                  <i class="ph-fill ph-star"></i>
                                  <i class="ph-fill ph-star"></i>
                                </div>
                              </div>
                            </div>
                            <div class="mxd-testimonials-image__text" data-swiper-parallax-x="-100" data-swiper-parallax-opacity="0">
                              <p class="t-large">Their 24/7 support team is phenomenal. Any issue we've had was resolved within hours, not days. True enterprise-grade service.</p>
                            </div>
                          </div>
                          <div class="col-12 col-xl-4 mxd-testimonials-image__img mxd-grid-item no-margin" data-swiper-parallax-x="-50" data-swiper-parallax-opacity="0">
                            <img src="{{asset('vendors/site/img/1400x1400_values-01.webp')}}" alt="" style="width:80%;">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- single slide -->
                  <div class="swiper-slide mxd-fullwidth-slide no-blur">
                    <div class="mxd-testimonials-image">
                      <div class="container-fluid p-0 fullheight-l">
                        <div class="row g-0 d-flex align-items-stretch fullheight-l">
                          <div class="col-12 col-xl-8 mxd-testimonials-image__content mxd-grid-item no-margin">
                            <div class="mxd-testimonials-image__author" data-swiper-parallax-x="-50" data-swiper-parallax-opacity="0">
                              <div class="mxd-testimonials-image__avatar">
                                <img src="{{asset('vendors/site/img/300x300_ava-04.webp')}}" alt="Review Author">
                              </div>
                              <div class="mxd-testimonials-image__info">
                                <h5 class="mxd-testimonials-image__name">Sarah Michael</h5>
                                <p class="mxd-testimonials-image__position t-small">IT Manager 
                                </p>
                                <div class="mxd-testimonials-image__rating">
                                  <i class="ph-fill ph-star"></i>
                                  <i class="ph-fill ph-star"></i>
                                  <i class="ph-fill ph-star"></i>
                                  <i class="ph-fill ph-star"></i>
                                  <i class="ph-fill ph-star"></i>
                                </div>
                              </div>
                            </div>
                            <div class="mxd-testimonials-image__text" data-swiper-parallax-x="-100" data-swiper-parallax-opacity="0">
                              <p class="t-large">The cybersecurity solutions implemented by NILE.COM have been exceptional. We haven't had a single security incident since partnering with them.</p>
                            </div>
                          </div>
                          <div class="col-12 col-xl-4 mxd-testimonials-image__img mxd-grid-item no-margin" data-swiper-parallax-x="-50" data-swiper-parallax-opacity="0">
                            <img src="{{asset('vendors/site/img/1400x1400_values-02.webp')}}" alt="" style="width:80%;">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
              </div>
                <!-- navigation buttons -->
                <div class="swiper-testimonials__controls">
                  <div class="swiper-button-prev mxd-slider-btn mxd-slider-btn-round-prev">
                    <a class="btn btn-round btn-round-small btn-outline slide-left anim-no-delay" href="#0">
                      <i class="ph ph-arrow-left"></i>
                    </a> 
                  </div>
                  <div class="swiper-pagination mxd-swiper-pagination-fraction"></div>
                  <div class="swiper-button-next mxd-slider-btn mxd-slider-btn-round-next">
                    <a class="btn btn-round btn-round-small btn-outline slide-right anim-no-delay" href="#0">
                      <i class="ph ph-arrow-right"></i>
                    </a> 
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Block - Testimonials Slider #03 End -->
        </div>
      </div>
      <!-- Section - Testimonials Slider #03 End -->
		<!-- Section - Partners Cards Start -->
	    <div class="mxd-section padding-pre-title">
	      <div class="mxd-container grid-container">
			<!-- Block - Section Title Start -->
	        <div class="mxd-block">
	          <div class="mxd-section-title pre-grid">
	            <div class="container-fluid p-0">
	              <div class="row g-0">
	                <div class="col-12 col-xl-5 mxd-grid-item no-margin">
	                  <div class="mxd-section-title__hrtitle">
	                    <h2 class="reveal-type anim-uni-in-up">Our Top Customers</h2>
	                  </div>
	                </div>
	                <div class="col-12 col-xl-4 mxd-grid-item no-margin">
	                  <div class="mxd-section-title__hrdescr">
	                    <p class="anim-uni-in-up">Inspiring ideas, creative insights, and the latest
	                      in design and tech. Fueling innovation for your digital journey.</p>
	                  </div>
	                </div>
	                <div class="col-12 col-xl-3 mxd-grid-item no-margin">
	                  <div class="mxd-section-title__hrcontrols anim-uni-in-up">
	                    <a class="btn btn-anim btn-default btn-outline slide-right-up" href="{{route('customers')}}">
	                      <span class="btn-caption">All Customers</span>
	                      <i class="ph-bold ph-arrow-up-right"></i>
	                    </a>
	                  </div>
	                </div>
	              </div>
	            </div>
	          </div>
	        </div>
	        <!-- Block - Section Title End -->
	        <!-- Block - Tech Stack Marquee One Line Start -->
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
	                    <img src="{{asset('vendors/site/img/logos/adcb-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
	                <!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/adib-ae-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
	                <!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/afrexinsure-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
	                <!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/albaraka-com-tr-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
	                <!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/allianz-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
	                <!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/bank-abc-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
	                <!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/banquemisr-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
	                <!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/bdc-com-eg-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/cbe-org-eg-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/credit-agricole-fr-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/ebank-com-eg-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/efghermesone-com-logo.png')}}" alt="Rayo Image">
	                  </a>
	                </div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/egmed-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/eipico-com-eg-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/fawryfinance-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/ghabbourauto-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/globalcorp-fin-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/globalnapi-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/idhcorp-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/iscore-com-eg-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/mansourgroup-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/mbrhe-gov-ae-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/mbrsc-ae-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/misrcapital-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/misrlife-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/modupay-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/nbeuk-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/nbk-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/network-ae-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/paymob-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/qnb-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/saib-com-eg-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/sodic-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/spinneys-egypt-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
					<!-- single slide -->
	                <div class="swiper-slide mxd-demo-swiper__slide">
	                  <a class="demo-swiper-slide__image" href="#">
	                    <img src="{{asset('vendors/site/img/logos/wadigroup-com-logo.png')}}" alt="Rayo Image">
	                  </a>
					</div>
	              </div>
	            </div>
	          </div>
            <!-- Block - Tech Stack Marquee One Line End -->
	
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
@include('site.pages.home.scripts')