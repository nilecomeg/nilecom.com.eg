@extends('site.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@if(Config::get('app.locale') == 'ar')
    @section('title','شكرا | We-Bus')
@elseif(Config::get('app.locale') == 'en')
    @section('title','Thanks | We-Bus')
@endif
@section('styles')
    @if(Config::get('app.locale') == 'ar')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.rtl.min.css" integrity="sha384-trxYGD5BY4TyBTvU5H23FalSCYwpLA0vWEvXXGm5eytyztxb+97WzzY+IWDOSbav" crossorigin="anonymous">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/owl.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/responsive.css')}}">
        <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    @elseif(Config::get('app.locale') == 'en')
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/owl.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/responsive.css')}}">
        <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    @endif
@endsection
@section('content')
        @if(Config::get('app.locale') == 'ar')
            <section class="pager-sec bfr">
                <div class="container">
                    <div class="pager-sec-details">
                        <h3>شكرا</h3>
                        <ul>
                            <li><a href="{{route('welcome')}}" title="">الرئيسية</a></li>
                            <li><span>></span></li>
                            <li><span>شكرا</span></li>
                        </ul>
                    </div>
                    <!--pager-sec-details end-->
                </div>
                <div class="bottom-shape-holder">
                    <svg viewBox="0 0 800 200" style="enable-background:new 0 0 800 200;" preserveAspectRatio="none">
                        <path id="bottom-path" class="white" d="M0,200c0,0,-8.210653634792967 -58.554665664214845,17.78934636520703 -56.554665664214845s39.659992481611326,37.765319299007814,70.65999248161133,35.765319299007814s63.32799398528906,-37.07329072913085,120.32799398528905,-36.07329072913085s37.2466942340918 25.611938349212885,113.2466942340918 16.611938349212885s87.57068370834766,-28.053268173964838,160.57068370834764,-33.05326817396484s156.90528922545312 24.803966919089838,203.90528922545312 31.803966919089838S796,129,800,100c0,54,0,100,0,100H0z"></path>
                    </svg>
                </div>
            </section>


        <section class="hp5 section-padding" style="direction: ltr;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-heading">
                            @if($cardstatus == "done")
                            <h3>لقد تم حجز رحلتك بنجاح</h3>
                            @else
                                <h3>فشل في عملية الحجز، برجاء إعادة المحاولة</h3>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @elseif(Config::get('app.locale') == 'en')
            <section class="pager-sec bfr">
                <div class="container">
                    <div class="pager-sec-details">
                        <h3>Thanks</h3>
                        <ul>
                            <li><a href="{{route('welcome')}}" title="">Home</a></li>
                            <li><span>Thanks</span></li>
                        </ul>
                    </div>
                    <!--pager-sec-details end-->
                </div>
                <div class="bottom-shape-holder">
                    <svg viewBox="0 0 800 200" style="enable-background:new 0 0 800 200;" preserveAspectRatio="none">
                        <path id="bottom-path" class="white" d="M0,200c0,0,-8.210653634792967 -58.554665664214845,17.78934636520703 -56.554665664214845s39.659992481611326,37.765319299007814,70.65999248161133,35.765319299007814s63.32799398528906,-37.07329072913085,120.32799398528905,-36.07329072913085s37.2466942340918 25.611938349212885,113.2466942340918 16.611938349212885s87.57068370834766,-28.053268173964838,160.57068370834764,-33.05326817396484s156.90528922545312 24.803966919089838,203.90528922545312 31.803966919089838S796,129,800,100c0,54,0,100,0,100H0z"></path>
                    </svg>
                </div>
            </section>

            <section class="hp5 section-padding">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-6">
                            <div class="section-heading">
                                @if($cardstatus == "done")
                                <h3>Your Trip Is Booked Successfully</h3>
                                @else
                                <h3>Your payment request failed, please try again</h3>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
@endsection
@include('site.pages.success.scripts')