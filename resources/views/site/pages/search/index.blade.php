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
    @section('title','إيفرجرين')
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
    @if(Config::get('app.locale') == 'ar')
        <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/style-ar.css')}}">
    @elseif(Config::get('app.locale') == 'en')
        <link rel="stylesheet" type="text/css" href="{{asset('vendors/site/stylesheets/style.css')}}">
    @endif
    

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
    @if(Config::get('app.locale') == 'ar')
        <!-- Page Title -->
    <div class="page-title">
        <div class="themeflat-container">
            <div class="row">
                <div class="col-md-12">
                    <div class="page-title-heading">
                        <h1 class="title">مشاريعنا</h1>
                    </div><!-- /.page-title-captions -->
                    <div class="breadcrumbs">
                        <ul>
                            <li><a href="{{route('welcome')}}">الرئيسية</a></li>
                            <li><i class="icon-Arrow---Right-2"></i></li>
                            <li><a>مشاريعنا</a></li>
                        </ul>
                    </div><!-- /.breadcrumbs -->

                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div><!-- /.page-title -->

    <section class="main-content blog-posts">
        <div class="themeflat-container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="sidebar-filter">
                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="mb-0">تصفيات</h4>
                            <i class="icon-cross close-filter"></i>
                        </div>
                        <div class="sidebar-item sidebar-product">
                            <h6>فئات المشاريع</h6>
                            <ul>
                                @foreach($categories as $category)
                                    <li><a href="{{ route('product.category' , ['id' => $category->id , 'slug' => $category->translate(Config::get('app.locale'), true)->name]) }}">{{$category->translate(Config::get('app.locale'), true)->name}}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="widget-our-product grid-3 mb_30">
                        @foreach($products as $product)
                        <div class="our-product-item wow fadeInUp">
                            <div class="featured-product">
                                <a href="{{ route('product' , ['id'=>$product->id , 'slug'=>$product->translate(Config::get('app.locale'), true)->name]) }}" class="product-thumnail">
                                    <img class="image-thumnail" src="{{asset('public/images/products/'.$product->image)}}" alt="Image Product">
                                    @foreach ($product->gallery as $g)
										@if($loop->index == 0)
											<img class="image-hover" src="{{asset('public/images/gallery').'/'.$g->image}}" alt="">
										@endif
									@endforeach
                                </a>
                            </div>
                            <div class="product-content">
                                <a href="{{ route('product' , ['id'=>$product->id , 'slug'=>$product->translate(Config::get('app.locale'), true)->name]) }}">
                                    <h3 class="product-title">{{$product->translate(Config::get('app.locale'), true)->name}}</h3>
                                </a>
                                <!--<div class="star-review">
                                    <svg width="11" height="12" viewBox="0 0 11 12" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M2.64341 7.16511L0.530896 5.41633C0.132176 5.09747 0.307053 4.45625 0.813031 4.38397L3.80926 4.25048L5.08878 1.04264C5.17797 0.864851 5.35926 0.75293 5.55803 0.75293C5.75681 0.75293 5.9381 0.865434 6.02729 1.04264L7.30681 4.25048L10.303 4.38397C10.809 4.45625 10.9839 5.09747 10.5852 5.41633L8.47266 7.16511L9.04917 10.5793C9.11562 11.0451 8.63179 11.3936 8.21151 11.1832L5.55803 9.49681L2.90456 11.1826C2.48369 11.3931 2.00045 11.0445 2.0669 10.5787L2.64341 7.16511Z"
                                            fill="#ECB018" />
                                    </svg>
                                    <svg width="11" height="12" viewBox="0 0 11 12" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M2.64341 7.16511L0.530896 5.41633C0.132176 5.09747 0.307053 4.45625 0.813031 4.38397L3.80926 4.25048L5.08878 1.04264C5.17797 0.864851 5.35926 0.75293 5.55803 0.75293C5.75681 0.75293 5.9381 0.865434 6.02729 1.04264L7.30681 4.25048L10.303 4.38397C10.809 4.45625 10.9839 5.09747 10.5852 5.41633L8.47266 7.16511L9.04917 10.5793C9.11562 11.0451 8.63179 11.3936 8.21151 11.1832L5.55803 9.49681L2.90456 11.1826C2.48369 11.3931 2.00045 11.0445 2.0669 10.5787L2.64341 7.16511Z"
                                            fill="#ECB018" />
                                    </svg>
                                    <svg width="11" height="12" viewBox="0 0 11 12" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M2.64341 7.16511L0.530896 5.41633C0.132176 5.09747 0.307053 4.45625 0.813031 4.38397L3.80926 4.25048L5.08878 1.04264C5.17797 0.864851 5.35926 0.75293 5.55803 0.75293C5.75681 0.75293 5.9381 0.865434 6.02729 1.04264L7.30681 4.25048L10.303 4.38397C10.809 4.45625 10.9839 5.09747 10.5852 5.41633L8.47266 7.16511L9.04917 10.5793C9.11562 11.0451 8.63179 11.3936 8.21151 11.1832L5.55803 9.49681L2.90456 11.1826C2.48369 11.3931 2.00045 11.0445 2.0669 10.5787L2.64341 7.16511Z"
                                            fill="#ECB018" />
                                    </svg>
                                    <svg width="11" height="12" viewBox="0 0 11 12" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M2.64341 7.16511L0.530896 5.41633C0.132176 5.09747 0.307053 4.45625 0.813031 4.38397L3.80926 4.25048L5.08878 1.04264C5.17797 0.864851 5.35926 0.75293 5.55803 0.75293C5.75681 0.75293 5.9381 0.865434 6.02729 1.04264L7.30681 4.25048L10.303 4.38397C10.809 4.45625 10.9839 5.09747 10.5852 5.41633L8.47266 7.16511L9.04917 10.5793C9.11562 11.0451 8.63179 11.3936 8.21151 11.1832L5.55803 9.49681L2.90456 11.1826C2.48369 11.3931 2.00045 11.0445 2.0669 10.5787L2.64341 7.16511Z"
                                            fill="#ECB018" />
                                    </svg>
                                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M3.10826 7.16511L0.99574 5.41633C0.597019 5.09747 0.771897 4.45625 1.27787 4.38397L4.27411 4.25048L5.55362 1.04264C5.64281 0.864851 5.8241 0.75293 6.02288 0.75293C6.22166 0.75293 6.40295 0.865434 6.49213 1.04264L7.77165 4.25048L10.7679 4.38397C11.2739 4.45625 11.4487 5.09747 11.05 5.41633L8.9375 7.16511L9.51401 10.5793C9.58047 11.0451 9.09664 11.3936 8.67635 11.1832L6.02288 9.49681L3.36941 11.1826C2.94854 11.3931 2.46529 11.0445 2.53175 10.5787L3.10826 7.16511Z"
                                            fill="#E9E9E9" />
                                    </svg>
                                </div>-->
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div><!-- /.row -->
            <div class="themeflat-container">
                <div class="row" style="text-align: center; padding-top:50px;">
                    <div class="blog-pagination">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div><!-- /.container -->
    </section>

    <!-- banner-paralax -->
    <div class="tf-widget-banner">
        <div class="themeflat-container">
            <div class="tf-banne-paralax">
                <h2 class="title-banner wow fadeInUp animated">
                    تواصل معنا الآن بخصوص استفسارك
                </h2><br><br>
                <a href="{{route('contact')}}" class="flat-button wow fadeInUp animated">اتصل بنا</a>
            </div>
        </div>
    </div><!-- banner-paralax -->
    @elseif(Config::get('app.locale') == 'en')
        <!-- Page Title -->
    <div class="page-title">
        <div class="themeflat-container">
            <div class="row">
                <div class="col-md-12">
                    <div class="page-title-heading">
                        <h1 class="title">Our Projects</h1>
                    </div><!-- /.page-title-captions -->
                    <div class="breadcrumbs">
                        <ul>
                            <li><a href="{{route('welcome')}}">Homepage</a></li>
                            <li><i class="icon-Arrow---Right-2"></i></li>
                            <li><a>Our Projects</a></li>
                        </ul>
                    </div><!-- /.breadcrumbs -->

                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div><!-- /.page-title -->

    <section class="main-content blog-posts">
        <div class="themeflat-container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="sidebar-filter">
                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="mb-0">Filters</h4>
                            <i class="icon-cross close-filter"></i>
                        </div>
                        <div class="sidebar-item sidebar-product">
                            <h6>Projects Categories</h6>
                            <ul>
                                @foreach($categories as $category)
                                    <li><a href="{{ route('product.category' , ['id' => $category->id , 'slug' => $category->translate(Config::get('app.locale'), true)->name]) }}">{{$category->translate(Config::get('app.locale'), true)->name}}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="widget-our-product grid-3 mb_30">
                        @foreach($products as $product)
                        <div class="our-product-item wow fadeInUp">
                            <div class="featured-product">
                                <a href="{{ route('product' , ['id'=>$product->id , 'slug'=>$product->translate(Config::get('app.locale'), true)->name]) }}" class="product-thumnail">
                                    <img class="image-thumnail" src="{{asset('public/images/products/'.$product->image)}}" alt="Image Product">
                                    @foreach ($product->gallery as $g)
										@if($loop->index == 0)
											<img class="image-hover" src="{{asset('public/images/gallery').'/'.$g->image}}" alt="">
										@endif
									@endforeach
                                </a>
                            </div>
                            <div class="product-content">
                                <a href="{{ route('product' , ['id'=>$product->id , 'slug'=>$product->translate(Config::get('app.locale'), true)->name]) }}">
                                    <h3 class="product-title">{{$product->translate(Config::get('app.locale'), true)->name}}</h3>
                                </a>
                                <!--<div class="star-review">
                                    <svg width="11" height="12" viewBox="0 0 11 12" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M2.64341 7.16511L0.530896 5.41633C0.132176 5.09747 0.307053 4.45625 0.813031 4.38397L3.80926 4.25048L5.08878 1.04264C5.17797 0.864851 5.35926 0.75293 5.55803 0.75293C5.75681 0.75293 5.9381 0.865434 6.02729 1.04264L7.30681 4.25048L10.303 4.38397C10.809 4.45625 10.9839 5.09747 10.5852 5.41633L8.47266 7.16511L9.04917 10.5793C9.11562 11.0451 8.63179 11.3936 8.21151 11.1832L5.55803 9.49681L2.90456 11.1826C2.48369 11.3931 2.00045 11.0445 2.0669 10.5787L2.64341 7.16511Z"
                                            fill="#ECB018" />
                                    </svg>
                                    <svg width="11" height="12" viewBox="0 0 11 12" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M2.64341 7.16511L0.530896 5.41633C0.132176 5.09747 0.307053 4.45625 0.813031 4.38397L3.80926 4.25048L5.08878 1.04264C5.17797 0.864851 5.35926 0.75293 5.55803 0.75293C5.75681 0.75293 5.9381 0.865434 6.02729 1.04264L7.30681 4.25048L10.303 4.38397C10.809 4.45625 10.9839 5.09747 10.5852 5.41633L8.47266 7.16511L9.04917 10.5793C9.11562 11.0451 8.63179 11.3936 8.21151 11.1832L5.55803 9.49681L2.90456 11.1826C2.48369 11.3931 2.00045 11.0445 2.0669 10.5787L2.64341 7.16511Z"
                                            fill="#ECB018" />
                                    </svg>
                                    <svg width="11" height="12" viewBox="0 0 11 12" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M2.64341 7.16511L0.530896 5.41633C0.132176 5.09747 0.307053 4.45625 0.813031 4.38397L3.80926 4.25048L5.08878 1.04264C5.17797 0.864851 5.35926 0.75293 5.55803 0.75293C5.75681 0.75293 5.9381 0.865434 6.02729 1.04264L7.30681 4.25048L10.303 4.38397C10.809 4.45625 10.9839 5.09747 10.5852 5.41633L8.47266 7.16511L9.04917 10.5793C9.11562 11.0451 8.63179 11.3936 8.21151 11.1832L5.55803 9.49681L2.90456 11.1826C2.48369 11.3931 2.00045 11.0445 2.0669 10.5787L2.64341 7.16511Z"
                                            fill="#ECB018" />
                                    </svg>
                                    <svg width="11" height="12" viewBox="0 0 11 12" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M2.64341 7.16511L0.530896 5.41633C0.132176 5.09747 0.307053 4.45625 0.813031 4.38397L3.80926 4.25048L5.08878 1.04264C5.17797 0.864851 5.35926 0.75293 5.55803 0.75293C5.75681 0.75293 5.9381 0.865434 6.02729 1.04264L7.30681 4.25048L10.303 4.38397C10.809 4.45625 10.9839 5.09747 10.5852 5.41633L8.47266 7.16511L9.04917 10.5793C9.11562 11.0451 8.63179 11.3936 8.21151 11.1832L5.55803 9.49681L2.90456 11.1826C2.48369 11.3931 2.00045 11.0445 2.0669 10.5787L2.64341 7.16511Z"
                                            fill="#ECB018" />
                                    </svg>
                                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M3.10826 7.16511L0.99574 5.41633C0.597019 5.09747 0.771897 4.45625 1.27787 4.38397L4.27411 4.25048L5.55362 1.04264C5.64281 0.864851 5.8241 0.75293 6.02288 0.75293C6.22166 0.75293 6.40295 0.865434 6.49213 1.04264L7.77165 4.25048L10.7679 4.38397C11.2739 4.45625 11.4487 5.09747 11.05 5.41633L8.9375 7.16511L9.51401 10.5793C9.58047 11.0451 9.09664 11.3936 8.67635 11.1832L6.02288 9.49681L3.36941 11.1826C2.94854 11.3931 2.46529 11.0445 2.53175 10.5787L3.10826 7.16511Z"
                                            fill="#E9E9E9" />
                                    </svg>
                                </div>-->
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div><!-- /.row -->
            <div class="themeflat-container">
                <div class="row" style="text-align: center; padding-top:50px;">
                    <div class="blog-pagination">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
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
    @endif
@endsection
@include('site.pages.home.scripts')