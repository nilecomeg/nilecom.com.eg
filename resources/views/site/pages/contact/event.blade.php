@extends('site.layouts.master')
@section('meta')
    @if(Config::get('app.locale') == 'ar')
    <!-- Meta Tags -->
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta property="og:title" content="IgnITe Egypt 2026">
    <meta property="og:image" content="https://www.nilecom.com.eg/vendors/site/img/Nile.comevent.png">
    <meta name="description" content="You are invited to IgnITe Egypt 2026, an exclusive in-person customer event designed for IT professionals and decision-makers who want to gain deeper visibility across their hybrid IT environments.">
    <meta name="keywords" content="Nile, agency, digital marketing, web development, marketing strategy, cv, template, one page, responsive, html5, css3, creative, clean">
    <meta name="author" content="Nile.com">
    @elseif(Config::get('app.locale') == 'en')
    <!-- Meta Tags -->
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta property="og:title" content="IgnITe Egypt 2026">
    <meta property="og:image" content="https://www.nilecom.com.eg/vendors/site/img/Nile.comevent.png">
    <meta name="description" content="You are invited to IgnITe Egypt 2026, an exclusive in-person customer event designed for IT professionals and decision-makers who want to gain deeper visibility across their hybrid IT environments.">
    <meta name="keywords" content="Nile, agency, digital marketing, web development, marketing strategy, cv, template, one page, responsive, html5, css3, creative, clean">
    <meta name="author" content="Nile.com">
    @endif
@endsection
@if(Config::get('app.locale') == 'ar')
    @section('title','IgnITe Egypt 2026')
@elseif(Config::get('app.locale') == 'en')
    @section('title','IgnITe Egypt 2026')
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
      <div class="mxd-section mxd-section-inner-headline padding-s-text-pre-form overflow-hidden">
        <div class="mxd-container grid-container">
        
          <!-- Block - Inner Page Headline Start -->
          <div class="mxd-block loading-wrap">
            <div class="container-fluid px-0">
              <div class="row gx-0">

                <!-- Inner Headline Name Start -->
                <div class="col-12 col-xl-2 mxd-grid-item no-margin">
                  <div class="mxd-block__name name-inner-headline">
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
                      <span>Contact</span>
                    </p>
                  </div>
                </div>
                <!-- Inner Headline Name Start -->

                <!-- Inner Headline Content Start -->
                <div class="col-12 col-xl-8 mxd-grid-item no-margin">

                  <div class="mxd-block__content">
                    <div class="mxd-block__inner-headline loading__item">
                      <h1 class="inner-headline__title">
                        Let's talk<br>about your project!
                        <!-- <a class="btn btn-line-headline slide-right-up anim-no-delay" href="mailto:example@example.com?subject=Message%20from%20your%20site">
                          <span class="btn-caption">info@nilecom.com.eg</span>
                          <i class="ph-bold ph-arrow-up-right"></i>
                        </a> -->
                      </h1>
                      <a class="btn btn-line-headline slide-right-up anim-no-delay" href="mailto:example@example.com?subject=Message%20from%20your%20site">
                        <span class="btn-caption">info@nilecom.com.eg</span>
                        <i class="ph-bold ph-arrow-up-right"></i>
                      </a>
                      <p class="inner-headline__text t-large t-bright loading__item">Have questions? We've got the answers! 
                        Here, you'll find clear and concise information about our services, process, 
                        and what to expect when working with us. If you need more details, feel free to 
                        reach out!</p>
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

      <!-- Section - Inner Page Form Start -->
      <div class="mxd-section mxd-section-inner-form padding-default">
        <div class="mxd-container grid-container">
        
          <!-- Block - Inner Page Headline Start -->
          <div class="mxd-block">
            <div class="container-fluid px-0">
              <div class="row gx-0">

                <!-- Inner Headline Name Start -->
                <div class="col-12 col-xl-2 mxd-grid-item no-margin"></div>
                <!-- Inner Headline Name Start -->

                <!-- Inner Headline Content Start -->
                <div class="col-12 col-xl-8">

                  <div class="mxd-block__content contact">
                    <div class="mxd-block__inner-form loading__fade">
                      <div class="form-container">

                        <!-- Reply Messages Start -->
                        <div class="form__reply centered text-center">
                          <i class="ph-fill ph-smiley-wink reply__icon"></i>
                          <!-- <i class="ph-fill ph-smiley reply__icon"></i> -->
                          <p class="reply__title">Done!</p>
                          <span class="reply__text">Thanks for your message. We'll get back as soon as possible.</span>
                        </div> 
                        <!-- Reply Messages End -->
          
                        <!-- Contact Form Start -->
                        <form method="post" id="contact-us">
                        {{ csrf_field() }}
                          <!-- END Hidden Required Fields-->
                          <div class="container-fluid p-0">
                            <div class="row gx-0">
                              <div class="col-12 col-md-6 mxd-grid-item anim-uni-in-up">
                                <input type="text" name="name" placeholder="Your name*" required>
                              </div>
                              <div class="col-12 col-md-6 mxd-grid-item anim-uni-in-up">
                                <input type="text" name="company" placeholder="Company name">
                              </div>
                              <div class="col-12 col-md-6 mxd-grid-item anim-uni-in-up">
                                <input type="email" name="email" placeholder="Email*" required>
                              </div>
                              <div class="col-12 col-md-6 mxd-grid-item anim-uni-in-up">
                                <input type="tel" name="phone" placeholder="Phone">
                              </div>
                              <div class="col-12 mxd-grid-item anim-uni-in-up">
                                <textarea name="message" placeholder="A few words about your project*" required></textarea>
                              </div>
                              <div class="col-12 mxd-grid-item anim-uni-in-up">
                                <button class="btn btn-anim btn-default btn-large btn-opposite slide-right-up" type="submit">
                                  <span class="btn-caption">Submit</span>
                                  <i class="ph-bold ph-arrow-up-right"></i>
                                </button>
                              </div>
                            </div>
                          </div>
                        </form>
                        <!-- Contact Form End -->
          
                      </div>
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
      <!-- Section - Inner Page Form End -->
		
    </main>
    <!-- Page Content End -->
@elseif(Config::get('app.locale') == 'en')
    <!-- Page Content Start -->
    <main id="mxd-page-content" class="mxd-page-content inner-page-content">

      <!-- Section - Inner Page Headline Start -->
      <div class="mxd-section mxd-section-inner-headline padding-s-text-pre-form overflow-hidden">
        <div class="mxd-container grid-container">
        
          <!-- Block - Inner Page Headline Start -->
          <div class="mxd-block loading-wrap">
            <div class="container-fluid px-0">
              <div class="row gx-0">

                <!-- Inner Headline Name Start -->
                <div class="col-12 col-xl-2 mxd-grid-item no-margin">
                  <div class="mxd-block__name name-inner-headline">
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
                      <span>Event</span>
                    </p>
                  </div>
                </div>
                <!-- Inner Headline Name Start -->

                <!-- Inner Headline Content Start -->
                <div class="col-12 col-xl-8 mxd-grid-item no-margin">

                  <div class="mxd-block__content">
                    <div class="mxd-block__inner-headline loading__item">
                      <h1 class="inner-headline__title" style="text-align:center;">
                        IgnITe Egypt 2026 <br><br>
                        <!-- <a class="btn btn-line-headline slide-right-up anim-no-delay" href="mailto:example@example.com?subject=Message%20from%20your%20site">
                          <span class="btn-caption">info@nilecom.com.eg</span>
                          <i class="ph-bold ph-arrow-up-right"></i>
                        </a> -->
                      </h1>
                      <img src="{{asset('vendors/site/img/Nile.comevent.png')}}" class="" alt="Event">
                      <p class="inner-headline__text t-large t-bright loading__item">
						  You are invited to IgnITe Egypt 2026, an exclusive in-person customer event designed for IT professionals and decision-makers who want to gain deeper visibility across their hybrid IT environments. 
						<br><br>
						Join us on 7 September 2026, from 9 AM to 2 PM, at voco® Cairo Arabella Plaza for a focused morning of expert-led sessions, hands-on demos, technical deep dives, and networking. 
						<br><br>
						Whether you're optimizing performance, strengthening resilience, or enhancing service delivery—this event is built for you.
						<br><br>
						Event Highlights :
						<br><br>
						- AI and the future of IT operations. 
						<br><br>
						- Observability that drives better visibility and control. 
						<br><br>
						- Operational resilience and improved service delivery. 
						<br><br>
						- Real-world product demonstrations and customer success stories. 
						<br><br>
						Event Date: 7 September 2026, 9:00 AM – 2:00 PM  
						<br><br>
						Event Venue: <a class="btn btn-line-headline slide-right-up anim-no-delay" href="https://maps.app.goo.gl/bKN1zWJh6M2KYqdK6" style="font-size:30px;">
                        <span class="btn-caption">voco® Cairo Arabella Plaza</span>
                        <i class="ph-bold ph-arrow-up-right" style="font-size:30px;"></i>
                      </a>
						<br><br>
						Seats are limited for this exclusive gathering. 
					  </p>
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

      <!-- Section - Inner Page Form Start -->
      <div class="mxd-section mxd-section-inner-form padding-default">
        <div class="mxd-container grid-container">
        
          <!-- Block - Inner Page Headline Start -->
          <div class="mxd-block">
            <div class="container-fluid px-0">
              <div class="row gx-0">

                <!-- Inner Headline Name Start -->
                <div class="col-12 col-xl-2 mxd-grid-item no-margin"></div>
                <!-- Inner Headline Name Start -->

                <!-- Inner Headline Content Start -->
                <div class="col-12 col-xl-8">

                  <div class="mxd-block__content contact">
                    <div class="mxd-block__inner-form loading__fade">
                      <div class="form-container">

                        <!-- Reply Messages Start -->
                        <div class="form__reply centered text-center">
                          <i class="ph-fill ph-smiley-wink reply__icon"></i>
                          <!-- <i class="ph-fill ph-smiley reply__icon"></i> -->
                          <p class="reply__title">Done!</p>
                          <span class="reply__text">Thanks for your message. We'll get back as soon as possible.</span>
                        </div> 
                        <!-- Reply Messages End -->
          
                        <!-- Contact Form Start -->
                        <form method="post" id="contact-us">
                        {{ csrf_field() }}
                          <!-- END Hidden Required Fields-->
                          <div class="container-fluid p-0">
                            <div class="row gx-0">
                              <div class="col-12 col-md-6 mxd-grid-item anim-uni-in-up">
								<input type="hidden" value="event" name="inquiry">
                                <input type="text" name="name" placeholder="Your name*" required>
                              </div>
                              <div class="col-12 col-md-6 mxd-grid-item anim-uni-in-up">
                                <input type="text" name="company" placeholder="Company name">
                              </div>
                              <div class="col-12 col-md-6 mxd-grid-item anim-uni-in-up">
                                <input type="email" name="email" placeholder="Email*" required>
                              </div>
                              <div class="col-12 col-md-6 mxd-grid-item anim-uni-in-up">
                                <input type="tel" name="phone" placeholder="Phone">
                              </div>
                              <div class="col-12 mxd-grid-item anim-uni-in-up">
                                <textarea name="message" placeholder="Notes"></textarea>
                              </div>
                              <div class="col-12 mxd-grid-item anim-uni-in-up">
                                <button class="btn btn-anim btn-default btn-large btn-opposite slide-right-up" type="submit">
                                  <span class="btn-caption">Submit</span>
                                  <i class="ph-bold ph-arrow-up-right"></i>
                                </button>
                              </div>
                            </div>
                          </div>
                        </form>
                        <!-- Contact Form End -->
          
                      </div>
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
      <!-- Section - Inner Page Form End -->
		
    </main>
    <!-- Page Content End -->
    @endif
@endsection
@include('site.pages.contact.scripts')