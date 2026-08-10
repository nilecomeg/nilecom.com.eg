@if(Config::get('app.locale') == 'ar') 
<!-- Loader Start -->
  <div id="loader" class="loader">
    <div class="loader__wrapper">
      <div class="loader__content">
        <div class="loader__count">
          <span class="count__text">0</span>
          <span class="count__percent">%</span>
        </div>
      </div>
    </div>
  </div>
  <!-- Loader End -->

  <!-- Menu & Menu Hamburger Start -->
  <nav class="mxd-nav__wrap" data-lenis-prevent="">

    <!-- Hamburger Start -->
    <div class="mxd-nav__contain loading__fade">
      <a href="#0" class="mxd-nav__hamburger">
        <!-- flip element -->
        <div class="hamburger__base"></div>
        <div class="hamburger__line"></div>
        <div class="hamburger__line"></div>
      </a>
    </div>
    <!-- Hamburger End -->

    <!-- Main Navigation Start -->
    <div class="mxd-menu__wrapper">
      <!-- background active layer -->
      <div class="mxd-menu__base"></div>
      <!-- menu container -->
      <div class="mxd-menu__contain">
        <div class="mxd-menu__inner">
          <!-- left side -->
          <div class="mxd-menu__left">
            <p class="mxd-menu__caption menu-fade-in"> Innovative technologies<br>and cutting-edge development</p>
            <div class="main-menu">
              <nav class="main-menu__content">
                <ul id="main-menu" class="main-menu__accordion">
                  <li class="main-menu__item">
                    <div class="main-menu__toggle">
                      <span class="main-menu__link btn btn-anim">
                          <span class="btn-caption">Company</span>
                      </span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" version="1.1" viewBox="0 0 20 20">
                        <path
                          d="M19.6,9.6h-3.9c-.4,0-1.8-.2-1.8-.2-.6,0-1.1-.2-1.6-.6-.5-.3-.9-.8-1.2-1.2-.3-.4-.4-.9-.5-1.4,0,0,0-1.1-.2-1.5V.4c0-.2-.2-.4-.4-.4s-.4.2-.4.4v4.4c0,.4-.2,1.5-.2,1.5,0,.5-.2,1-.5,1.4-.3.5-.7.9-1.2,1.2s-1,.5-1.6.6c0,0-1.2,0-1.7.2H.4c-.2,0-.4.2-.4.4s.2.4.4.4h4.1c.4,0,1.7.2,1.7.2.6,0,1.1.2,1.6.6.4.3.8.7,1.1,1.1.3.5.5,1,.6,1.6,0,0,0,1.3.2,1.7v4.1c0,.2.2.4.4.4s.4-.2.4-.4v-4.1c0-.4.2-1.7.2-1.7,0-.6.2-1.1.6-1.6.3-.4.7-.8,1.1-1.1.5-.3,1-.5,1.6-.6,0,0,1.3,0,1.8-.2h3.9c.2,0,.4-.2.4-.4s-.2-.4-.4-.4h0Z" />
                      </svg>
                    </div>
                    <ul class="submenu">
                      <li class="submenu__item">
                        <a href="{{route('about')}}">About US</a>
                      </li>
						<li class="submenu__item">
                        <a href="{{route('welcome')}}">Careers</a>
                      </li>
						<li class="submenu__item">
                        <a href="{{route('contact')}}">Contact US</a>
                      </li>
                    </ul>
                  </li>
				  <li class="main-menu__item">
                    <a class="main-menu__link btn btn-anim" href="{{route('partners')}}">
                      <span class="btn-caption">Partners</span>
                    </a>
                  </li>
                  <li class="main-menu__item">
                    <div class="main-menu__toggle">
                      <span class="main-menu__link btn btn-anim">
                          <span class="btn-caption">Services</span>
                      </span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" version="1.1" viewBox="0 0 20 20">
                        <path
                          d="M19.6,9.6h-3.9c-.4,0-1.8-.2-1.8-.2-.6,0-1.1-.2-1.6-.6-.5-.3-.9-.8-1.2-1.2-.3-.4-.4-.9-.5-1.4,0,0,0-1.1-.2-1.5V.4c0-.2-.2-.4-.4-.4s-.4.2-.4.4v4.4c0,.4-.2,1.5-.2,1.5,0,.5-.2,1-.5,1.4-.3.5-.7.9-1.2,1.2s-1,.5-1.6.6c0,0-1.2,0-1.7.2H.4c-.2,0-.4.2-.4.4s.2.4.4.4h4.1c.4,0,1.7.2,1.7.2.6,0,1.1.2,1.6.6.4.3.8.7,1.1,1.1.3.5.5,1,.6,1.6,0,0,0,1.3.2,1.7v4.1c0,.2.2.4.4.4s.4-.2.4-.4v-4.1c0-.4.2-1.7.2-1.7,0-.6.2-1.1.6-1.6.3-.4.7-.8,1.1-1.1.5-.3,1-.5,1.6-.6,0,0,1.3,0,1.8-.2h3.9c.2,0,.4-.2.4-.4s-.2-.4-.4-.4h0Z" />
                      </svg>
                    </div>
                    <ul class="submenu">
                      <li class="submenu__item">
                        <a href="{{route('services')}}">All Services</a>
                      </li>
					  @foreach($services as $s)
                      <li class="submenu__item">
                        <a href="{{ route('service' , ['id'=>$s->id , 'slug'=>$s->translate(Config::get('app.locale'), true)->name]) }}">{{ $s->translate(Config::get('app.locale'), true)->name }}</a>
                      </li>
					  @endforeach
                    </ul>
                  </li>
                  <li class="main-menu__item">
                    <div class="main-menu__toggle">
                      <span class="main-menu__link btn btn-anim">
                          <span class="btn-caption">Solutions</span>
                      </span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" version="1.1" viewBox="0 0 20 20">
                        <path
                          d="M19.6,9.6h-3.9c-.4,0-1.8-.2-1.8-.2-.6,0-1.1-.2-1.6-.6-.5-.3-.9-.8-1.2-1.2-.3-.4-.4-.9-.5-1.4,0,0,0-1.1-.2-1.5V.4c0-.2-.2-.4-.4-.4s-.4.2-.4.4v4.4c0,.4-.2,1.5-.2,1.5,0,.5-.2,1-.5,1.4-.3.5-.7.9-1.2,1.2s-1,.5-1.6.6c0,0-1.2,0-1.7.2H.4c-.2,0-.4.2-.4.4s.2.4.4.4h4.1c.4,0,1.7.2,1.7.2.6,0,1.1.2,1.6.6.4.3.8.7,1.1,1.1.3.5.5,1,.6,1.6,0,0,0,1.3.2,1.7v4.1c0,.2.2.4.4.4s.4-.2.4-.4v-4.1c0-.4.2-1.7.2-1.7,0-.6.2-1.1.6-1.6.3-.4.7-.8,1.1-1.1.5-.3,1-.5,1.6-.6,0,0,1.3,0,1.8-.2h3.9c.2,0,.4-.2.4-.4s-.2-.4-.4-.4h0Z" />
                      </svg>
                    </div>
                    <ul class="submenu">
                      <li class="submenu__item">
                        <a href="{{route('solutions')}}">All Solutions</a>
                      </li>
                      @foreach($solutions as $s)
                      <li class="submenu__item">
                        <a href="{{ route('solution' , ['id'=>$s->id , 'slug'=>$s->translate(Config::get('app.locale'), true)->name]) }}">{{ $s->translate(Config::get('app.locale'), true)->name }}</a>
                      </li>
					  @endforeach
                    </ul>
                  </li>                  
                </ul>
              </nav>
            </div>
          </div>
          <!-- right side -->
          <div class="mxd-menu__right">
            <div class="menu-promo">
              <div class="menu-promo__content">
                <!--<p class="menu-promo__caption menu-fade-in">👋 Nice to see you!<br>I'm Alex Walker, digital 
                    designer and illustrator based in Odesa, Ukraine</p>-->
                <div class="menu-promo__video">
                  <video class="menu-video" id="inner-video" preload="auto" autoplay="autoplay" loop="loop"
                    muted="muted" poster="{{asset('vendors/site/video/poster.jpg')}}">
                    <source type="video/mp4" src="{{asset('vendors/site/video/promo.webm')}}">
                  </video>
                </div>
              </div>
            </div>
          </div>
          <!-- data bottom line -->
          <div class="mxd-menu__data menu-fade-in">
            <p class="t-xsmall">
              Made with
              <i class="ph-fill ph-heart t-additional"></i>
              by
              <a class="no-effect" href="https://nilecom.com.eg" target="_blank">Nile.com</a>
            </p>
            <p class="t-xsmall">
              <i class="ph ph-copyright"></i>
              2025
            </p>
          </div>
        </div>
      </div>
    </div>
    <!-- Main Navigation End -->

  </nav>
  <!-- Menu & Menu Hamburger End -->

  <!-- Header Start -->
  <header id="header" class="mxd-header">
    <!-- header logo -->
    <div class="mxd-header__logo loading__fade" style=" padding: 5px !important;">
      <a href="{{route('welcome')}}" class="mxd-logo">
        <!-- logo icon -->
        <img src="{{asset('vendors/site/img/old-logo.png')}}" alt="Logo Image" style="max-width: 180px; position: fixed;">
      </a>
    </div>
    <!-- header controls -->
    <div class="mxd-header__controls loading__fade">
      <button id="color-switcher" class="mxd-color-switcher" type="button" role="switch" aria-label="light/dark mode" aria-checked="true"></button>
        @if(Auth::check())
	      <a class="btn btn-anim btn-default btn-mobile-icon btn-outline slide-right-up" href="{{route('dashboard')}}">
	        <span class="btn-caption">Dashboard</span>
	        <i class="ph-bold ph-arrow-up-right"></i>
	      </a>
	    @else
		  <a class="btn btn-anim btn-default btn-mobile-icon btn-outline slide-right-up" href="{{route('contact')}}">
	        <span class="btn-caption">Contact Us</span>
	        <i class="ph-bold ph-arrow-up-right"></i>
	      </a>
		@endif
    </div>
  </header>
  <!-- Header End -->
@elseif(Config::get('app.locale') == 'en')
<!-- Loader Start -->
  <div id="loader" class="loader">
    <div class="loader__wrapper">
      <div class="loader__content">
        <div class="loader__count">
          <span class="count__text">0</span>
          <span class="count__percent">%</span>
        </div>
      </div>
    </div>
  </div>
  <!-- Loader End -->

  <!-- Menu & Menu Hamburger Start -->
  <nav class="mxd-nav__wrap" data-lenis-prevent="">

    <!-- Hamburger Start -->
    <div class="mxd-nav__contain loading__fade">
      <a href="#0" class="mxd-nav__hamburger">
        <!-- flip element -->
        <div class="hamburger__base"></div>
        <div class="hamburger__line"></div>
        <div class="hamburger__line"></div>
      </a>
    </div>
    <!-- Hamburger End -->

    <!-- Main Navigation Start -->
    <div class="mxd-menu__wrapper">
      <!-- background active layer -->
      <div class="mxd-menu__base"></div>
      <!-- menu container -->
      <div class="mxd-menu__contain">
        <div class="mxd-menu__inner">
          <!-- left side -->
          <div class="mxd-menu__left">
            <p class="mxd-menu__caption menu-fade-in"> Innovative technologies<br>and cutting-edge development</p>
            <div class="main-menu">
              <nav class="main-menu__content">
                <ul id="main-menu" class="main-menu__accordion">
                  <li class="main-menu__item">
                    <div class="main-menu__toggle">
                      <span class="main-menu__link btn btn-anim">
                          <span class="btn-caption">Company</span>
                      </span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" version="1.1" viewBox="0 0 20 20">
                        <path
                          d="M19.6,9.6h-3.9c-.4,0-1.8-.2-1.8-.2-.6,0-1.1-.2-1.6-.6-.5-.3-.9-.8-1.2-1.2-.3-.4-.4-.9-.5-1.4,0,0,0-1.1-.2-1.5V.4c0-.2-.2-.4-.4-.4s-.4.2-.4.4v4.4c0,.4-.2,1.5-.2,1.5,0,.5-.2,1-.5,1.4-.3.5-.7.9-1.2,1.2s-1,.5-1.6.6c0,0-1.2,0-1.7.2H.4c-.2,0-.4.2-.4.4s.2.4.4.4h4.1c.4,0,1.7.2,1.7.2.6,0,1.1.2,1.6.6.4.3.8.7,1.1,1.1.3.5.5,1,.6,1.6,0,0,0,1.3.2,1.7v4.1c0,.2.2.4.4.4s.4-.2.4-.4v-4.1c0-.4.2-1.7.2-1.7,0-.6.2-1.1.6-1.6.3-.4.7-.8,1.1-1.1.5-.3,1-.5,1.6-.6,0,0,1.3,0,1.8-.2h3.9c.2,0,.4-.2.4-.4s-.2-.4-.4-.4h0Z" />
                      </svg>
                    </div>
                    <ul class="submenu">
                      <li class="submenu__item">
                        <a href="{{route('about')}}">About US</a>
                      </li>
						<li class="submenu__item">
                        <a href="{{route('welcome')}}">Careers</a>
                      </li>
						<li class="submenu__item">
                        <a href="{{route('contact')}}">Contact US</a>
                      </li>
                    </ul>
                  </li>
				  <li class="main-menu__item">
                    <a class="main-menu__link btn btn-anim" href="{{route('partners')}}">
                      <span class="btn-caption">Partners</span>
                    </a>
                  </li>
                  <li class="main-menu__item">
                    <div class="main-menu__toggle">
                      <span class="main-menu__link btn btn-anim">
                          <span class="btn-caption">Services</span>
                      </span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" version="1.1" viewBox="0 0 20 20">
                        <path
                          d="M19.6,9.6h-3.9c-.4,0-1.8-.2-1.8-.2-.6,0-1.1-.2-1.6-.6-.5-.3-.9-.8-1.2-1.2-.3-.4-.4-.9-.5-1.4,0,0,0-1.1-.2-1.5V.4c0-.2-.2-.4-.4-.4s-.4.2-.4.4v4.4c0,.4-.2,1.5-.2,1.5,0,.5-.2,1-.5,1.4-.3.5-.7.9-1.2,1.2s-1,.5-1.6.6c0,0-1.2,0-1.7.2H.4c-.2,0-.4.2-.4.4s.2.4.4.4h4.1c.4,0,1.7.2,1.7.2.6,0,1.1.2,1.6.6.4.3.8.7,1.1,1.1.3.5.5,1,.6,1.6,0,0,0,1.3.2,1.7v4.1c0,.2.2.4.4.4s.4-.2.4-.4v-4.1c0-.4.2-1.7.2-1.7,0-.6.2-1.1.6-1.6.3-.4.7-.8,1.1-1.1.5-.3,1-.5,1.6-.6,0,0,1.3,0,1.8-.2h3.9c.2,0,.4-.2.4-.4s-.2-.4-.4-.4h0Z" />
                      </svg>
                    </div>
                    <ul class="submenu">
                      <li class="submenu__item">
                        <a href="{{route('services')}}">All Services</a>
                      </li>
					  @foreach($services as $s)
                      <li class="submenu__item">
                        <a href="{{ route('service' , ['id'=>$s->id , 'slug'=>$s->translate(Config::get('app.locale'), true)->name]) }}">{{ $s->translate(Config::get('app.locale'), true)->name }}</a>
                      </li>
					  @endforeach
                    </ul>
                  </li>
                  <li class="main-menu__item">
                    <div class="main-menu__toggle">
                      <span class="main-menu__link btn btn-anim">
                          <span class="btn-caption">Solutions</span>
                      </span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" version="1.1" viewBox="0 0 20 20">
                        <path
                          d="M19.6,9.6h-3.9c-.4,0-1.8-.2-1.8-.2-.6,0-1.1-.2-1.6-.6-.5-.3-.9-.8-1.2-1.2-.3-.4-.4-.9-.5-1.4,0,0,0-1.1-.2-1.5V.4c0-.2-.2-.4-.4-.4s-.4.2-.4.4v4.4c0,.4-.2,1.5-.2,1.5,0,.5-.2,1-.5,1.4-.3.5-.7.9-1.2,1.2s-1,.5-1.6.6c0,0-1.2,0-1.7.2H.4c-.2,0-.4.2-.4.4s.2.4.4.4h4.1c.4,0,1.7.2,1.7.2.6,0,1.1.2,1.6.6.4.3.8.7,1.1,1.1.3.5.5,1,.6,1.6,0,0,0,1.3.2,1.7v4.1c0,.2.2.4.4.4s.4-.2.4-.4v-4.1c0-.4.2-1.7.2-1.7,0-.6.2-1.1.6-1.6.3-.4.7-.8,1.1-1.1.5-.3,1-.5,1.6-.6,0,0,1.3,0,1.8-.2h3.9c.2,0,.4-.2.4-.4s-.2-.4-.4-.4h0Z" />
                      </svg>
                    </div>
                    <ul class="submenu">
                      <li class="submenu__item">
                        <a href="{{route('solutions')}}">All Solutions</a>
                      </li>
                      @foreach($solutions as $s)
                      <li class="submenu__item">
                        <a href="{{ route('solution' , ['id'=>$s->id , 'slug'=>$s->translate(Config::get('app.locale'), true)->name]) }}">{{ $s->translate(Config::get('app.locale'), true)->name }}</a>
                      </li>
					  @endforeach
                    </ul>
                  </li>                  
                </ul>
              </nav>
            </div>
          </div>
          <!-- right side -->
          <div class="mxd-menu__right">
            <div class="menu-promo">
              <div class="menu-promo__content">
                <!--<p class="menu-promo__caption menu-fade-in">👋 Nice to see you!<br>I'm Alex Walker, digital 
                    designer and illustrator based in Odesa, Ukraine</p>-->
                <div class="menu-promo__video">
                  <video class="menu-video" id="inner-video" preload="auto" autoplay="autoplay" loop="loop"
                    muted="muted" poster="{{asset('vendors/site/video/poster.jpg')}}">
                    <source type="video/mp4" src="{{asset('vendors/site/video/1920x1080_video-03.mp4')}}">
                  </video>
                </div>
              </div>
            </div>
          </div>
          <!-- data bottom line -->
          <div class="mxd-menu__data menu-fade-in">
            <p class="t-xsmall">
              Made with
              <i class="ph-fill ph-heart t-additional"></i>
              by
              <a class="no-effect" href="https://nilecom.com.eg" target="_blank">Nile.com</a>
            </p>
            <p class="t-xsmall">
              <i class="ph ph-copyright"></i>
              2025
            </p>
          </div>
        </div>
      </div>
    </div>
    <!-- Main Navigation End -->

  </nav>
  <!-- Menu & Menu Hamburger End -->

  <!-- Header Start -->
  <header id="header" class="mxd-header">
    <!-- header logo -->
    <div class="mxd-header__logo loading__fade" style=" padding: 5px !important;">
      <a href="{{route('welcome')}}" class="mxd-logo">
        <!-- logo icon -->
        <img src="{{asset('vendors/site/img/old-logo.png')}}" alt="Logo Image" style="max-width: 180px; position: fixed;">
      </a>
    </div>
    <!-- header controls -->
    <div class="mxd-header__controls loading__fade">
      <button id="color-switcher" class="mxd-color-switcher" type="button" role="switch" aria-label="light/dark mode" aria-checked="true"></button>
        @if(Auth::check())
	      <a class="btn btn-anim btn-default btn-mobile-icon btn-outline slide-right-up" href="{{route('dashboard')}}">
	        <span class="btn-caption">Dashboard</span>
	        <i class="ph-bold ph-arrow-up-right"></i>
	      </a>
	    @else
		  <a class="btn btn-anim btn-default btn-mobile-icon btn-outline slide-right-up" href="{{route('contact')}}">
	        <span class="btn-caption">Contact Us</span>
	        <i class="ph-bold ph-arrow-up-right"></i>
	      </a>
		@endif
    </div>
  </header>
  <!-- Header End -->
@endif
    