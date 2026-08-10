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

    <section class="main-content blog-content-single">
        <div class="themeflat-container">
            <div class="row">
                <div class="col-md-12 col-lg-9 col-xl-9 col-xxl-9 widget-blog-content">
                    <div class="post-wrap">
                        <article class="entry format-standard">
                            <div class="main-post">
                                <div class="tag">
                                    <ul>
                                        <li>
                                            <a href="#">{{ $article->category->translate('en', true)->name }}</a>
                                        </li>
                                    </ul>
                                </div>
                                <h2 class="entry-title-single">
                                    {{ $article->translate('en', true)->header }}
                                </h2>
                                <div class="entry-meta">
                                    <span class="author line"><a href="#">by
                                            {{$article->source}} </a></span>
                                    <span class="date line"><a href="#">{{(new DateTime($article->date))->format('M d, Y')}}</a></span>
                                </div><!-- /.entry-meta -->

                                <div class="feature-post">
                                    <div class="entry-image">
                                        <img src="{{asset('public/images/articles/'.$article->image)}}" alt="image">
                                    </div><!-- /.entry-image -->
                                </div><!-- /.feature-post -->
                                <div class="content-post-single">
                                    <h4 class="title-single">{{ $article->translate('en', true)->name }}</h4>
                                    <p class="post">
                                        {!! $article->translate('en', true)->description !!}
                                    </p>
                                </div>
                                <div class="wrap-share">
                                    <div class="tag">
                                        <span>Tags:</span>
                                        <ul>
                                        @foreach ($types as $type)
                                            <li>
                                                <a href="{{ route('article.category' , ['id'=>$type->id]) }}">{{ $type->translate('en', true)->name }}</a>
                                            </li>
                                        @endforeach
                                        </ul>
                                    </div>
                                    <div class="share-post">
                                        <span>Share</span>
                                        <ul class="flat-socials">
                                            
                                            <li>
                                                <a href="#"><i class="icon-twitter"></i></a>
                                            </li>
                                            <li>
                                                <a href="#"><i class="icon-dribbble"></i></a>
                                            </li>
                                            <li>
                                                <a href="#"><i class="icon-behance"></i></a>
                                            </li>
                                            <li>
                                                <a href="#"><i class="icon-pinterest"></i></a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div><!-- /.main-post -->
                        </article>
                        <!--<div class="comment-post">
                            <div class="comment-list-wrap">
                                <div class="select-comment">
                                    <h4 class="comment-title">03 Comments</h4>
                                    <div class="sort-by">
                                        <span>Sort By:</span>
                                        <select name="run" id="runs">
                                            <option value="Newest">Newest</option>
                                            <option value="oldest">Oldest</option>
                                        </select>
                                    </div>
                                </div>
                                <ul class="comment-list">
                                    <li>
                                        <article class="comment">
                                            <div class="profile">
                                                <div class="comment-user">
                                                    <div class="avata">
                                                        <img src="images/blog/cmt1.jpg" alt="image">
                                                    </div>
                                                    <div class="name">
                                                        <span class="comment-author"><a href="#">Guy Hawkins</a></span>
                                                        <span class="comment-date">1 days ago</span>
                                                    </div>
                                                </div>
                                                <div class="icon-comment">
                                                    <svg width="20" height="5" viewBox="0 0 20 5" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M10 5C9.41063 5 8.8454 4.76587 8.42865 4.34913C8.01191 3.93238 7.77778 3.36715 7.77778 2.77778C7.77778 2.18841 8.01191 1.62318 8.42865 1.20643C8.8454 0.789682 9.41063 0.555555 10 0.555555C10.5894 0.555555 11.1546 0.789682 11.5713 1.20643C11.9881 1.62318 12.2222 2.18841 12.2222 2.77778C12.2222 3.36715 11.9881 3.93238 11.5713 4.34913C11.1546 4.76587 10.5894 5 10 5ZM17.7778 5C17.1884 5 16.6232 4.76587 16.2064 4.34913C15.7897 3.93238 15.5556 3.36715 15.5556 2.77778C15.5556 2.18841 15.7897 1.62318 16.2064 1.20643C16.6232 0.789682 17.1884 0.555555 17.7778 0.555555C18.3671 0.555555 18.9324 0.789682 19.3491 1.20643C19.7659 1.62318 20 2.18841 20 2.77778C20 3.36715 19.7659 3.93238 19.3491 4.34913C18.9324 4.76587 18.3671 5 17.7778 5ZM2.22222 5C1.63285 5 1.06762 4.76587 0.650874 4.34913C0.234126 3.93238 0 3.36715 0 2.77778C0 2.18841 0.234126 1.62318 0.650874 1.20643C1.06762 0.789682 1.63285 0.555555 2.22222 0.555555C2.81159 0.555555 3.37682 0.789682 3.79357 1.20643C4.21032 1.62318 4.44444 2.18841 4.44444 2.77778C4.44444 3.36715 4.21032 3.93238 3.79357 4.34913C3.37682 4.76587 2.81159 5 2.22222 5Z"
                                                            fill="#A0A0A0" />
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="comment-detail">
                                                <p class="post comment-body">Lorem ipsum dolor sit amet consectetur.
                                                    Cursus
                                                    nunc pharetra arcu quam turpis risus amet turpis. Facilisis
                                                    elementum tincidunt pellentesque sed rutrum enim.</p>
                                            </div>
                                            <div class="comment-meta">
                                                <div class="meta-emotional"><i class="icon-Icon-3"></i>20</div>
                                                <div class="meta-reply">
                                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M15.5 10.5C15.5 10.942 15.3244 11.366 15.0118 11.6785C14.6993 11.9911 14.2754 12.1667 13.8333 12.1667H3.83333L0.5 15.5V2.16667C0.5 1.72464 0.675595 1.30072 0.988155 0.988155C1.30072 0.675595 1.72464 0.5 2.16667 0.5H13.8333C14.2754 0.5 14.6993 0.675595 15.0118 0.988155C15.3244 1.30072 15.5 1.72464 15.5 2.16667V10.5Z"
                                                            stroke="#121212" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                    Hide Replies
                                                </div>
                                                <a href="#" class="comment-reply">Reply</a>
                                            </div>
                                        </article>
                                        <ul class="children">
                                            <li>
                                                <article class="comment">
                                                    <div class="profile">
                                                        <div class="comment-user">
                                                            <div class="avata">
                                                                <img src="images/blog/cmt2.jpg" alt="image">
                                                            </div>
                                                            <div class="name">
                                                                <span class="comment-author"><a href="#">Jost
                                                                        Phegan</a></span>
                                                                <span class="comment-date">1 days ago</span>
                                                            </div>
                                                        </div>
                                                        <div class="icon-comment">
                                                            <svg width="20" height="5" viewBox="0 0 20 5" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                                    d="M10 5C9.41063 5 8.8454 4.76587 8.42865 4.34913C8.01191 3.93238 7.77778 3.36715 7.77778 2.77778C7.77778 2.18841 8.01191 1.62318 8.42865 1.20643C8.8454 0.789682 9.41063 0.555555 10 0.555555C10.5894 0.555555 11.1546 0.789682 11.5713 1.20643C11.9881 1.62318 12.2222 2.18841 12.2222 2.77778C12.2222 3.36715 11.9881 3.93238 11.5713 4.34913C11.1546 4.76587 10.5894 5 10 5ZM17.7778 5C17.1884 5 16.6232 4.76587 16.2064 4.34913C15.7897 3.93238 15.5556 3.36715 15.5556 2.77778C15.5556 2.18841 15.7897 1.62318 16.2064 1.20643C16.6232 0.789682 17.1884 0.555555 17.7778 0.555555C18.3671 0.555555 18.9324 0.789682 19.3491 1.20643C19.7659 1.62318 20 2.18841 20 2.77778C20 3.36715 19.7659 3.93238 19.3491 4.34913C18.9324 4.76587 18.3671 5 17.7778 5ZM2.22222 5C1.63285 5 1.06762 4.76587 0.650874 4.34913C0.234126 3.93238 0 3.36715 0 2.77778C0 2.18841 0.234126 1.62318 0.650874 1.20643C1.06762 0.789682 1.63285 0.555555 2.22222 0.555555C2.81159 0.555555 3.37682 0.789682 3.79357 1.20643C4.21032 1.62318 4.44444 2.18841 4.44444 2.77778C4.44444 3.36715 4.21032 3.93238 3.79357 4.34913C3.37682 4.76587 2.81159 5 2.22222 5Z"
                                                                    fill="#A0A0A0" />
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <div class="comment-detail">
                                                        <p class="post comment-body">Lorem ipsum dolor sit amet
                                                            consectetur. Cursus
                                                            nunc pharetra arcu quam turpis risus amet turpis. Facilisis
                                                            elementum tincidunt pellentesque sed rutrum enim.</p>
                                                    </div>
                                                    <div class="comment-meta">
                                                        <div class="meta-emotional"><i class="icon-Icon-3"></i>20</div>
                                                        <a href="#" class="comment-reply">Reply</a>
                                                    </div>
                                                </article>
                                            </li>
                                        </ul>
                                    </li>
                                    <li>
                                        <article class="comment">
                                            <div class="profile">
                                                <div class="comment-user">
                                                    <div class="avata">
                                                        <img src="images/blog/cmt3.jpg" alt="image">
                                                    </div>
                                                    <div class="name">
                                                        <span class="comment-author"><a href="#">John Smith</a></span>
                                                        <span class="comment-date">1 days ago</span>
                                                    </div>
                                                </div>
                                                <div class="icon-comment">
                                                    <svg width="20" height="5" viewBox="0 0 20 5" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M10 5C9.41063 5 8.8454 4.76587 8.42865 4.34913C8.01191 3.93238 7.77778 3.36715 7.77778 2.77778C7.77778 2.18841 8.01191 1.62318 8.42865 1.20643C8.8454 0.789682 9.41063 0.555555 10 0.555555C10.5894 0.555555 11.1546 0.789682 11.5713 1.20643C11.9881 1.62318 12.2222 2.18841 12.2222 2.77778C12.2222 3.36715 11.9881 3.93238 11.5713 4.34913C11.1546 4.76587 10.5894 5 10 5ZM17.7778 5C17.1884 5 16.6232 4.76587 16.2064 4.34913C15.7897 3.93238 15.5556 3.36715 15.5556 2.77778C15.5556 2.18841 15.7897 1.62318 16.2064 1.20643C16.6232 0.789682 17.1884 0.555555 17.7778 0.555555C18.3671 0.555555 18.9324 0.789682 19.3491 1.20643C19.7659 1.62318 20 2.18841 20 2.77778C20 3.36715 19.7659 3.93238 19.3491 4.34913C18.9324 4.76587 18.3671 5 17.7778 5ZM2.22222 5C1.63285 5 1.06762 4.76587 0.650874 4.34913C0.234126 3.93238 0 3.36715 0 2.77778C0 2.18841 0.234126 1.62318 0.650874 1.20643C1.06762 0.789682 1.63285 0.555555 2.22222 0.555555C2.81159 0.555555 3.37682 0.789682 3.79357 1.20643C4.21032 1.62318 4.44444 2.18841 4.44444 2.77778C4.44444 3.36715 4.21032 3.93238 3.79357 4.34913C3.37682 4.76587 2.81159 5 2.22222 5Z"
                                                            fill="#A0A0A0" />
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="comment-detail">
                                                <p class="post comment-body">Lorem ipsum dolor sit amet consectetur.
                                                    Cursus
                                                    nunc pharetra arcu quam turpis risus amet turpis. Facilisis
                                                    elementum tincidunt pellentesque sed rutrum enim.</p>
                                            </div>
                                            <div class="comment-meta">
                                                <div class="meta-emotional"><i class="icon-Icon-3"></i>20</div>
                                                <div class="meta-reply">
                                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M15.5 10.5C15.5 10.942 15.3244 11.366 15.0118 11.6785C14.6993 11.9911 14.2754 12.1667 13.8333 12.1667H3.83333L0.5 15.5V2.16667C0.5 1.72464 0.675595 1.30072 0.988155 0.988155C1.30072 0.675595 1.72464 0.5 2.16667 0.5H13.8333C14.2754 0.5 14.6993 0.675595 15.0118 0.988155C15.3244 1.30072 15.5 1.72464 15.5 2.16667V10.5Z"
                                                            stroke="#121212" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                    Hide Replies
                                                </div>
                                                <a href="#" class="comment-reply">Reply</a>
                                            </div>
                                        </article>
                                    </li>
                                </ul>
                            </div>
                            <div id="respond" class="comment-respond">
                                <h4 class="comment-title">Leave a Comment</h4>
                                <form action="#" method="post" id="commentform" class="comment-form" novalidate="">
                                    <fieldset class="name-container">
                                        <input type="text" id="author" placeholder="Your name" class="tb-my-input"
                                            name="author" tabindex="1" value="" size="32" aria-required="true">
                                    </fieldset>
                                    <fieldset class="email-container">
                                        <input type="text" id="email" placeholder="Your email" class="tb-my-input"
                                            name="email" tabindex="2" value="" size="32" aria-required="true">
                                    </fieldset>
                                    <fieldset class="message">
                                        <textarea id="comment-message" name="comment" rows="8"
                                            tabindex="4">Comment</textarea>
                                    </fieldset>
                                    <p class="check">
                                        <input type="checkbox" name="vehicle" value="Boat" checked>
                                        <span> Save my name, email, and website in this browser for the next time I
                                            comment.</span>
                                    </p>
                                    <p class="form-submit">
                                        <input name="submit" type="submit" id="comment-reply" class="submit"
                                            value="Send messenger">
                                    </p>
                                </form>
                            </div>
                        </div><!-- /.comment-post -->
                    </div><!-- /.post-wrap -->
                </div><!-- /.col-md-9 -->
                <div class="col-md-12 col-lg-3 col-xl-3 col-xxl-3">
                    <div class="sidebar">
                        <!--<div class="widget widget-text widget-aboutme ">
                            <div class="textwidget">
                                <div class="profile">
                                    <div class="imgae-profile">
                                        <img src="images/blog/profile-blog.png" alt="images">
                                    </div>
                                    <div class="content-profile">
                                        <span>Maverick Nguyen</span>
                                        <p>200 Follower</p>
                                        <button class="flat-button">Follow</button>
                                    </div>
                                </div>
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
                            </div>
                        </div>
                        <div class="widget widget-search">
                            <form action="/" id="searchforms" method="get">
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
                                <li><a href="{{ route('article.category' , ['id'=>$type->id]) }}"><i class="icon-Arrow---Right-2"></i>{{ $type->translate('en', true)->name }}</a></li>
                                @endforeach
                            </ul>
                        </div><!-- /.widget-categories -->
                        <div class="widget widget-tags">
                            <h5 class="widget-title">Popular Tags</h5>
                            <div class="tag">
                                <ul>
                                    @foreach ($types as $type)
                                    <li>
                                        <a href="{{ route('article.category' , ['id'=>$type->id]) }}">{{ $type->translate('en', true)->name }}</a>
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