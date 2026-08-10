@extends('site.layouts.master')
@section('meta')
    @if(Config::get('app.locale') == 'ar')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="Egypt Official Textile Industry Portal">
    <meta property="og:image" content="{{asset('vendors/site/img/logo.png')}}">
    <meta name="description" content="There is no need to mention the vital impact that the Internet has played in every walk of life, and specifically in the business world. Faster, swifter, more efficient are adjectives synopsis with the breading of the Internet in our everyday business.">
    @elseif(Config::get('app.locale') == 'en')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="Egypt Official Textile Industry Portal">
    <meta property="og:image" content="{{asset('vendors/site/img/logo.png')}}">
    <meta name="description" content="There is no need to mention the vital impact that the Internet has played in every walk of life, and specifically in the business world. Faster, swifter, more efficient are adjectives synopsis with the breading of the Internet in our everyday business.">
    @endif
@endsection
@if(Config::get('app.locale') == 'ar')
    @section('title','Egypt Official Textile Industry Portal')
@elseif(Config::get('app.locale') == 'en')
    @section('title','Egypt Official Textile Industry Portal')
@endif
@section('styles')
    <!-- Libraries Stylesheet -->
    <link href="{{asset('vendors/site/lib/fontawesome/css/all.min.css')}}" rel="stylesheet"/>
    <link href="{{asset('vendors/site/lib/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/site/lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{asset('vendors/site/css/style.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
@endsection
@section('content')
    <div class="page-tittle my-2 bg-gray py-3">
        <div class="container-fluid">
            <ul class="list-inline m-0">
                <li class="list-inline-item"><a href="{{route('welcome')}}">Home</a></li>
                <li class="list-inline-item"><span>/</span></li>
                <li class="list-inline-item text-black-50">Forget Password</li>
            </ul>
        </div>
    </div>

    <div class="signin-inner p-color py-5">
        <div class="container-fluid">
            <div class="row">
            	<div class="col-md-6 offset-md-3">
                    <div class="box-white">
                        <h1 class="h3 text-center pb-3">Forget Password</h1>
                        <p  style="text-align:center;">Please Enter a Valid Email</p>
                        <form method="POST" action="{{route('forgetpasswordd')}}" class="contact-form w-100">
                            @csrf
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Email Address" name="email">
                            </div>
                            <!--<button type="submit" class="btn btn-primary m-auto w-75 f-18 d-block">Send Email</button>-->
                            <button class="btn btn-primary m-auto w-75 f-18 d-block" type="submit">Send Email</button>
                            <a href="{{route('signup')}}" class="color-navy d-block text-center mt-3">New User? Register Now</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@include('site.pages.login.scripts')