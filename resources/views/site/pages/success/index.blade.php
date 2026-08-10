@extends('site.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@if(Config::get('app.locale') == 'ar')
    @section('title','شكرا')
@elseif(Config::get('app.locale') == 'en')
    @section('title','Thanks')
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
            </section>


        <section class="hp5 section-padding" style="direction: ltr;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-heading">
                            <h3>.تمت عملية الدفع بنجاح</h3>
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
            </section>

            <section class="hp5 section-padding">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-6">
                            <div class="section-heading">
                                <h3>The payment process is done successfully.</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
@endsection
@include('site.pages.success.scripts')