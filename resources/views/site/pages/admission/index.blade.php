@extends('site.layouts.master')
@section('meta')
    @if(Config::get('app.locale') == 'ar')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="Butterflies Schools">
    <meta property="og:image" content="{{asset('vendors/site/EN/images/logo.png')}}">
    <meta name="description" content="{{$about->translate('ar', true)->content}}">
    @elseif(Config::get('app.locale') == 'en')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="Butterflies Schools">
    <meta property="og:image" content="{{asset('vendors/site/EN/images/logo.png')}}">
    <meta name="description" content="{{$about->translate('en', true)->content}}">
    @endif
@endsection
@if(Config::get('app.locale') == 'ar')
    @section('title','Admission')
@elseif(Config::get('app.locale') == 'en')
    @section('title','Admission')
@endif
@section('styles')
    @if(Config::get('app.locale') == 'ar')
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/slick.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/slick-theme.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/responsive.css')}}">
        <link href="{{asset('vendors/site/EN/css/swiper.css')}}" rel="stylesheet">
        <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    @elseif(Config::get('app.locale') == 'en')
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/slick.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/slick-theme.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/responsive.css')}}">
        <link href="{{asset('vendors/site/EN/css/swiper.css')}}" rel="stylesheet">
        <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    @endif
@endsection
@section('content')
        @if(Config::get('app.locale') == 'ar')
        <section class="pager-sec bfr">
            <div class="container">
                <div class="pager-sec-details">
                    <h3>Admission</h3>
                    <ul>
                        <li><a href="{{route('welcome')}}" title="">Home</a></li>
                        <li><span>Admission</span></li>
                    </ul>
                </div>
                <!--pager-sec-details end-->
            </div>
        </section>
        <section class="blog-grid section-padding">
            <div class="container">
                <div class="blog-grid-posts">
                    <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-heading">
                            <span>Discover</span>
                            <h3>School fees</h3>
                        </div>
                    </div>
                </div>
                    <div class="row">
                        <div class="col-lg col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="text-align: center; border-top: 1 !important;">
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">KG1</a></h3>
                                    <h3 style="margin-bottom: 0px !important;"><hr></h3>
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">21,100</a></h3>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                        <div class="col-lg col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="text-align: center; border-top: 1 !important;">
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">KG2</a></h3>
                                    <h3 style="margin-bottom: 0px !important;"><hr></h3>
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">21,900</a></h3>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                        <div class="col-lg col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="text-align: center; border-top: 1 !important;">
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">KG3</a></h3>
                                    <h3 style="margin-bottom: 0px !important;"><hr></h3>
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">21,900</a></h3>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                        <div class="col-lg col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="text-align: center; border-top: 1 !important;">
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">Gr.1 - 3</a></h3>
                                    <h3 style="margin-bottom: 0px !important;"><hr></h3>
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">23,200</a></h3>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                        <div class="col-lg col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="text-align: center; border-top: 1 !important;">
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">Gr.4 - 6</a></h3>
                                    <h3 style="margin-bottom: 0px !important;"><hr></h3>
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">25,200</a></h3>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                        <div class="col-lg col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="text-align: center; border-top: 1 !important;">
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">Gr.7 - 9</a></h3>
                                    <h3 style="margin-bottom: 0px !important;"><hr></h3>
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">24,400</a></h3>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                    </div>
                </div>
                <!--blog-grid-posts end-->
            </div>
        </section>
        <section class="blog-grid">
            <div class="container">
                <div class="blog-grid-posts">
                    <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-heading">
                            <span>Discover</span>
                            <h3>Transportation</h3>
                        </div>
                    </div>
                </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="text-align: center; border-top: 1 !important;">
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">Two Ways Bus</a></h3>
                                    <h3 style="margin-bottom: 0px !important;"><hr></h3>
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">6000 SR / Year</a></h3>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="text-align: center; border-top: 1 !important;">
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">One Way Bus</a></h3>
                                    <h3 style="margin-bottom: 0px !important;"><hr></h3>
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">3800 SR/ Year</a></h3>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                    </div>
                </div>
                <!--blog-grid-posts end-->
            </div>
        </section>
        <section class="blog-grid">
            <div class="container">
                <div class="blog-grid-posts">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="border-top: 1 !important;">
                                    <h3><a href="#" title="">Registration steps ( 2023-2024)</a></h3>
                                    <p>
                                        <ul>
                                            <li style="margin-bottom: 20px !important;">
                                                <strong>Step 1:</strong> Read the “Guardians’ / Learners’ Handbook “and the terms and conditions of registration carefully.
                                            </li>
                                            <li style="margin-bottom: 20px !important;">
                                                <strong>Step 2:</strong> Fill out the admission form and receive your order number by clicking here.
                                            </li>
                                            <li style="margin-bottom: 20px !important;">    
                                                <strong>Step 3:</strong> Book an appointment for the admission test by clicking here. To prepare your
                                                son/daughter for the interview, kindly review the L.O.I.S. admission test materials
                                                page.
                                            </li>
                                            <li style="margin-bottom: 20px !important;">    
                                                <strong>Step 4:</strong> Transfer the admission test fee (SR 230 included VAT) for each learner alone to
                                                the school bank account, and submit a copy of the transfer before the admission test.
                                            </li style="margin-bottom: 20px !important;">
                                            <li style="margin-bottom: 20px !important;">    
                                                <strong>Step 5:</strong> When the learner passes the admission test, you will receive an SMS
                                            </li>
                                            <li style="margin-bottom: 20px !important;">    
                                                <strong>Step 6:</strong> Complete the registration process by clicking here and refer directly to the finance department in the school
                                            </li>
                                            <li style="margin-bottom: 20px !important;">    
                                                <strong>Step 7:</strong> Guardians are requested to fill out this contract, print it out, and submit the file
                                                (the financial contract+ violation contract + transportation service contract (if any ) +
                                                the required documents )to the registration office.
                                                The financial contract is meant to be acknowledged by the guardian that it’s his/her responsibility to read its terms and abide by its contents.
                                            </li>
                                            <li style="margin-bottom: 20px !important;">    
                                                <strong>Step 8:</strong> Transfer the enrollment fee as follow:
                                                SR 2300, including VAT, for non-Saudi
                                                SR 2000, not including VAT, for Saudi
                                                to L.O.I.S. bank account for each learner and attach a copy of the transfer receipt.
                                            </li>
                                        </ul>
                                    </p>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="border-top: 1 !important;">
                                    <h3><a href="#" title="">Fees payment methods</a></h3>
                                    <p>
                                        <li style="margin-bottom: 20px !important;">
                                        Guardians should pay the fees by (Bank Transfer, ATM , Visa and Master Card ).
                                        Bank transfers are done through
                                        </li>
                                        <li style="margin-bottom: 20px !important;">
                                        Al-Riyadh Bank Account: 2093771979940
                                        IBAN: SA 422 000 000 2093 7719 79940️
                                        </li>
                                        <li style="margin-bottom: 20px !important;">
                                        The bank transfer or ATM receipt must be sent to the finance office Email:
                                        accountant@lois.edu.sa
                                        </li>
                                    </p>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                    </div>
                </div>
                <!--blog-grid-posts end-->
            </div>
        </section>
        @elseif(Config::get('app.locale') == 'en')
        <section class="pager-sec bfr">
            <div class="container">
                <div class="pager-sec-details">
                    <h3>Admission</h3>
                    <ul>
                        <li><a href="{{route('welcome')}}" title="">Home</a></li>
                        <li><span>Admission</span></li>
                    </ul>
                </div>
                <!--pager-sec-details end-->
            </div>
        </section>
        <section class="blog-grid section-padding">
            <div class="container">
                <div class="blog-grid-posts">
                    <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-heading">
                            <span>Discover</span>
                            <h3>School fees</h3>
                        </div>
                    </div>
                </div>
                    <div class="row">
                        <div class="col-lg col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="text-align: center; border-top: 1 !important;">
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">KG1</a></h3>
                                    <h3 style="margin-bottom: 0px !important;"><hr></h3>
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">21,100</a></h3>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                        <div class="col-lg col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="text-align: center; border-top: 1 !important;">
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">KG2</a></h3>
                                    <h3 style="margin-bottom: 0px !important;"><hr></h3>
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">21,900</a></h3>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                        <div class="col-lg col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="text-align: center; border-top: 1 !important;">
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">KG3</a></h3>
                                    <h3 style="margin-bottom: 0px !important;"><hr></h3>
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">21,900</a></h3>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                        <div class="col-lg col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="text-align: center; border-top: 1 !important;">
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">Gr.1 - 3</a></h3>
                                    <h3 style="margin-bottom: 0px !important;"><hr></h3>
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">23,200</a></h3>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                        <div class="col-lg col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="text-align: center; border-top: 1 !important;">
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">Gr.4 - 6</a></h3>
                                    <h3 style="margin-bottom: 0px !important;"><hr></h3>
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">25,200</a></h3>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                        <div class="col-lg col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="text-align: center; border-top: 1 !important;">
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">Gr.7 - 9</a></h3>
                                    <h3 style="margin-bottom: 0px !important;"><hr></h3>
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">24,400</a></h3>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                    </div>
                </div>
                <!--blog-grid-posts end-->
            </div>
        </section>
        <section class="blog-grid">
            <div class="container">
                <div class="blog-grid-posts">
                    <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-heading">
                            <span>Discover</span>
                            <h3>Transportation</h3>
                        </div>
                    </div>
                </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="text-align: center; border-top: 1 !important;">
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">Two Ways Bus</a></h3>
                                    <h3 style="margin-bottom: 0px !important;"><hr></h3>
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">6000 SR / Year</a></h3>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="text-align: center; border-top: 1 !important;">
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">One Way Bus</a></h3>
                                    <h3 style="margin-bottom: 0px !important;"><hr></h3>
                                    <h3 style="margin-bottom: 0px !important;"><a href="#" title="">3800 SR/ Year</a></h3>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                    </div>
                </div>
                <!--blog-grid-posts end-->
            </div>
        </section>
        <section class="blog-grid">
            <div class="container">
                <div class="blog-grid-posts">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="border-top: 1 !important;">
                                    <h3><a href="#" title="">Registration steps ( 2023-2024)</a></h3>
                                    <p>
                                        <ul>
                                            <li style="margin-bottom: 20px !important;">
                                                <strong>Step 1:</strong> Read the “Guardians’ / Learners’ Handbook “and the terms and conditions of registration carefully.
                                            </li>
                                            <li style="margin-bottom: 20px !important;">
                                                <strong>Step 2:</strong> Fill out the admission form and receive your order number by clicking here.
                                            </li>
                                            <li style="margin-bottom: 20px !important;">    
                                                <strong>Step 3:</strong> Book an appointment for the admission test by clicking here. To prepare your
                                                son/daughter for the interview, kindly review the L.O.I.S. admission test materials
                                                page.
                                            </li>
                                            <li style="margin-bottom: 20px !important;">    
                                                <strong>Step 4:</strong> Transfer the admission test fee (SR 230 included VAT) for each learner alone to
                                                the school bank account, and submit a copy of the transfer before the admission test.
                                            </li style="margin-bottom: 20px !important;">
                                            <li style="margin-bottom: 20px !important;">    
                                                <strong>Step 5:</strong> When the learner passes the admission test, you will receive an SMS
                                            </li>
                                            <li style="margin-bottom: 20px !important;">    
                                                <strong>Step 6:</strong> Complete the registration process by clicking here and refer directly to the finance department in the school
                                            </li>
                                            <li style="margin-bottom: 20px !important;">    
                                                <strong>Step 7:</strong> Guardians are requested to fill out this contract, print it out, and submit the file
                                                (the financial contract+ violation contract + transportation service contract (if any ) +
                                                the required documents )to the registration office.
                                                The financial contract is meant to be acknowledged by the guardian that it’s his/her responsibility to read its terms and abide by its contents.
                                            </li>
                                            <li style="margin-bottom: 20px !important;">    
                                                <strong>Step 8:</strong> Transfer the enrollment fee as follow:
                                                SR 2300, including VAT, for non-Saudi
                                                SR 2000, not including VAT, for Saudi
                                                to L.O.I.S. bank account for each learner and attach a copy of the transfer receipt.
                                            </li>
                                        </ul>
                                    </p>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                            <div class="blog-single-post">
                                <div class="post_info" style="border-top: 1 !important;">
                                    <h3><a href="#" title="">Fees payment methods</a></h3>
                                    <p>
                                        <li style="margin-bottom: 20px !important;">
                                        Guardians should pay the fees by (Bank Transfer, ATM , Visa and Master Card ).
                                        Bank transfers are done through
                                        </li>
                                        <li style="margin-bottom: 20px !important;">
                                        Al-Riyadh Bank Account: 2093771979940
                                        IBAN: SA 422 000 000 2093 7719 79940️
                                        </li>
                                        <li style="margin-bottom: 20px !important;">
                                        The bank transfer or ATM receipt must be sent to the finance office Email:
                                        accountant@lois.edu.sa
                                        </li>
                                    </p>
                                </div>
                            </div>
                            <!--blog-single-post end-->
                        </div>
                    </div>
                </div>
                <!--blog-grid-posts end-->
            </div>
        </section>
        @endif
@endsection
@include('site.pages.admission.scripts')