@extends('site.layouts.master')
@section('meta')
    @if(Config::get('app.locale') == 'ar')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="EverGreen">
    <meta property="og:image" content="{{asset('vendors/site/images/icon/logo.png')}}">
    <meta name="description" content="Engineer Abdelrahman Ezzeldin founded Evergreen Group in Egypt in 2009. The company’s primary activity is in the construction of stadiums and green spaces, which remains its main specialization. However, the company is also active in several other important fields such as contracting and construction work, including: the development of railway stations; thermal power works; the construction of football fields (natural and artificial); multi-purpose sports courts (basketball and handball); the construction of barriers around stadiums; custom-built grandstands; development of post office buildings; integrated sports cities; hospitals; public schools; sports clubs; gymnasiums, and more. The company is classified and registered with the Egyptian Federation for Construction and Building Contractors. Thanks to the good reputation and trust the company has earned since its founding, most of its projects are either affiliated with or owned by official institutions and entities within Egypt, such as: the National Organization for Military Production, the Ministry of Youth and Sports, the Ministry of Petroleum, and Egyptian Railways. These entities account for more than 90% of the company’s total projects. From the very beginning, Evergreen has focused on building trust and a good reputation in the market. These institutions have extremely strict standards when selecting partner companies, including top technical specifications for products, implementation methods, and rigorous quality testing. Evergreen is considered a unique company in its field in Egypt, relying on internationally certified products and materials from globally recognized organizations such as the World Health Organization (WHO), the International Federation of Association Football (FIFA), and other international accreditation bodies.">
    @elseif(Config::get('app.locale') == 'en')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="EverGreen">
    <meta property="og:image" content="{{asset('vendors/site/images/icon/logo.png')}}">
    <meta name="description" content="Engineer Abdelrahman Ezzeldin founded Evergreen Group in Egypt in 2009. The company’s primary activity is in the construction of stadiums and green spaces, which remains its main specialization. However, the company is also active in several other important fields such as contracting and construction work, including: the development of railway stations; thermal power works; the construction of football fields (natural and artificial); multi-purpose sports courts (basketball and handball); the construction of barriers around stadiums; custom-built grandstands; development of post office buildings; integrated sports cities; hospitals; public schools; sports clubs; gymnasiums, and more. The company is classified and registered with the Egyptian Federation for Construction and Building Contractors. Thanks to the good reputation and trust the company has earned since its founding, most of its projects are either affiliated with or owned by official institutions and entities within Egypt, such as: the National Organization for Military Production, the Ministry of Youth and Sports, the Ministry of Petroleum, and Egyptian Railways. These entities account for more than 90% of the company’s total projects. From the very beginning, Evergreen has focused on building trust and a good reputation in the market. These institutions have extremely strict standards when selecting partner companies, including top technical specifications for products, implementation methods, and rigorous quality testing. Evergreen is considered a unique company in its field in Egypt, relying on internationally certified products and materials from globally recognized organizations such as the World Health Organization (WHO), the International Federation of Association Football (FIFA), and other international accreditation bodies.">
    @endif
@endsection
@if(Config::get('app.locale') == 'ar')
    @section('title','EverGreen')
@elseif(Config::get('app.locale') == 'en')
    @section('title','EverGreen')
@endif
@section('styles')
    <!-- Bootstrap  -->
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/bootstrap.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/bootstrap.rtl.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/bootstrap-grid.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/bootstrap-reboot.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/bootstrap-utilities.rtl.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/bootstrap-utilities.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/bootstrap-reboot.rtl.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/bootstrap-grid.rtl.min.css')}}">

    <!-- Theme Style -->
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/style.css')}}">

    <!-- Responsive -->
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/responsive.css')}}">

    <!-- Colors -->
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/colors/color1.css')}}" id="colors">

    <!-- Carousel -->
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/owl.carousel.css')}}">

    <!-- Animation Style -->
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/animate.css')}}">

    <!-- Wow JS -->
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/animate.min.css')}}">

    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/swiper-bundle.min.css')}}">

    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/magnific-popup.min.css')}}">

    <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/map.min.css')}}">

    <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
@endsection
@section('content')
    <!-- Page Title -->
    <div class="page-title">
        <div class="themeflat-container">
            <div class="row">
                <div class="col-md-12">
                    <div class="page-title-heading">
                        <h1 class="title">Our News</h1>
                    </div><!-- /.page-title-captions -->
                    <div class="breadcrumbs">
                        <ul>
                            <li><a href="{{route('welcome')}}">Homepage</a></li>
                            <li><i class="icon-Arrow---Right-2"></i></li>
                            <li><a>Our News</a></li>
                        </ul>
                    </div><!-- /.breadcrumbs -->

                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div><!-- /.page-title -->

    <section class="main-content blog-posts">
        <div class="themeflat-container">
            <div class="row">
                <div class="col-md-12 col-lg-9 col-xl-9 col-xxl-9 widget-blog-content">
                    <div class="post-wrap">
                        @foreach ($articles as $item)
                        <article class="entry format-standard wow fadeInUp animated">
                            <div class="feature-post">
                                <img src="{{asset('vendors/site/images/blog/blog1.jpg')}}" alt="image">
                            </div><!-- /.feature-post -->

                            <div class="main-post">
                                <div class="tag">
                                    <ul>
                                        <li>
                                            <a href="#">{{ $item->category->translate('en', true)->name }}</a>
                                        </li>
                                    </ul>
                                </div>
                                <h2 class="entry-title"><a href="#">{{ $item->translate('en', true)->name }}</a>
                                </h2>
                                <div class="entry-meta">by
                                    <span class="author line"><a href="#">{{$item->source}}</a></span>
                                    <span class="date line"><a href="#">{{(new DateTime($item->date))->format('M d, Y')}}</a></span>
                                    <span class="comment">
                                        <svg width="24" height="25" viewBox="0 0 24 25" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_7503_84)">
                                                <path
                                                    d="M6.71063 14.25L3 17.25V5.25C3 5.05109 3.07902 4.86032 3.21967 4.71967C3.36032 4.57902 3.55109 4.5 3.75 4.5H15.75C15.9489 4.5 16.1397 4.57902 16.2803 4.71967C16.421 4.86032 16.5 5.05109 16.5 5.25V13.5C16.5 13.6989 16.421 13.8897 16.2803 14.0303C16.1397 14.171 15.9489 14.25 15.75 14.25H6.71063Z"
                                                    stroke="#121212" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M7.5 14.25V18C7.5 18.1989 7.57902 18.3897 7.71967 18.5303C7.86032 18.671 8.05109 18.75 8.25 18.75H17.2894L21 21.75V9.75C21 9.55109 20.921 9.36032 20.7803 9.21967C20.6397 9.07902 20.4489 9 20.25 9H16.5"
                                                    stroke="#121212" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </g>
                                   
                                        </svg>

                                    </span>
                                </div>
                                <a class="more-link" href="{{ route('article' , ['id'=>$item->id]) }}">Read More</a>
                                <!-- /.entry-meta -->
                            </div><!-- /.main-post -->
                        </article>
                        @endforeach
                        <div class="blog-pagination wow fadeInUp animated">
                            {{ $articles->links() }}
                        </div><!-- /.blog-pagination -->
                    </div>
                </div><!-- /.col-md-9 -->
                <div class="col-md-12 col-lg-3 col-xl-3 col-xxl-3">
                    <div class="sidebar">
                        <div class="widget widget-text widget-aboutme ">
                            <div class="textwidget">
                                <p>Maverick Nguyen is a writer who draws. He’s the Bestselling author of “Number of The
                                    Year”. Donec vitae tortor efficitur</p>
                                <ul class="flat-socials">
                                    <li>
                                        <a href="twitter.com"><i class="icon-twitter"></i></a>
                                    </li>
                                    <li>
                                        <a href="dribbble.com"><i class="icon-dribbble"></i></a>
                                    </li>
                                    <li>
                                        <a href="behance.com"><i class="icon-behance"></i></a>
                                    </li>
                                    <li>
                                        <a href="pinterest.com"><i class="icon-pinterest"></i></a>
                                    </li>
                                </ul>
                            </div><!-- /.textwidget -->
                        </div><!-- /.widget-text -->
                        <div class="widget widget-search">
                            <form action="{{route('news.search')}}" id="searchforms" method="get">
                                <div>
                                    <input type="text" id="ss" class="sss" placeholder="Search">
                                    <button aria-label="Search" class="wp-element-button" type="submit"><i
                                            class="icon-U"></i></button>
                                </div>

                            </form>
                        </div><!-- /.widget-search -->

                        <div class="widget widget-categories">
                            <h5 class="widget-title">Category</h5>
                            <ul>
                                @foreach ($types as $type)
                                <li><a href="{{ route('article.category' , ['id'=>$type->id]) }}"><i class="icon-Arrow---Right-2"></i>{{ $type->category->translate('en', true)->name }}</a></li>
                                @endforeach
                            </ul>
                        </div><!-- /.widget-categories -->
                        <div class="widget widget-tags">
                            <h5 class="widget-title">Popular Tags</h5>
                            <div class="tag">
                                <ul>
                                    @foreach ($types as $type)
                                    <li>
                                        <a href="{{ route('article.category' , ['id'=>$type->id]) }}">{{ $type->category->translate('en', true)->name }}</a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div><!-- /.widget-tags -->

                        <div class="widget widget-popular-news">
                            <h5 class="widget-title">Recent Posts</h5>
                            <ul class="popular-news clearfix">
                                @foreach ($news as $item)
                                <li>
                                    <div class="thumb">
                                        <img src="{{asset('public/images/articles/'.$item->image)}}" alt="image">
                                    </div>
                                    <div class="text">

                                        <h6>
                                            <a href="{{ route('article' , ['id'=>$item->id]) }}">{{ $item->translate('en', true)->name }}</a>
                                        </h6>
                                        <p class="date-popular-news">{{(new DateTime($item->date))->format('M d, Y')}}</p>
                                    </div>
                                </li>
                                @endforeach
                            </ul><!-- /.popular-news -->
                        </div><!-- /.widget-popular-news -->
                    </div><!-- /.sidebar -->
                </div><!-- /.col-md-3 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section>

    <!-- banner-paralax -->
    <div class="tf-widget-banner">
        <div class="themeflat-container">
            <div class="tf-banne-paralax">
                <h2 class="title-banner wow fadeInUp animated">
                    Get in touch with us now
                </h2><br><br>
                <a href="{{route('contact')}}" class="flat-button wow fadeInUp animated">Contact Us</a>
            </div>
        </div>
    </div><!-- banner-paralax -->
    
@endsection
@include('site.pages.home.scripts')