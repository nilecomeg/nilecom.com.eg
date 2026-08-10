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
              <li class="list-inline-item"><a href="{{route('jobs')}}">Jobs</a></li>
              <li class="list-inline-item"><span>/</span></li>
              <li class="list-inline-item"><a href="{{route('findjob')}}">Find Jobs</a></li>
              <li class="list-inline-item"><span>/</span></li>
              <li class="list-inline-item text-black-50">Job Title</li>
          </ul>
      </div>
  </div>

    <div class="jobs-inner j-det p-color">
        <div class="container-fluid">
            <div class="art-det">
                <div class="about-item box-white mb-3 pb-2">
                    <h1 class="h4 mb-2 content-title"> Sales Representative</h1>
                    <h2 class="h5 my-2 content-title">Company Name</h2>
                    <p class="mb-1">Cairo, Egypt</p>
                    <p class="mb-1"><small class="text-muted">5 days ago</small></p>
                </div>
                <div class="about-item box-white mb-3 pb-2">
                    <h2 class="h5 mb-3 content-title font-weight-bold">Job Details</h2>
                    <h3 class="mb-1 h6 fn">Experience Needed: <span class="font-weight-bold mx-2">3 years</span></h3>
                    <h3 class="mb-1 h6 fn">Job Categories: <span class="font-weight-bold mx-2">Sales</span></h3>
                    <h3 class="mb-1 h6 fn">Location: <span class="font-weight-bold mx-2">Cairo</span></h3>
                    <h3 class="mb-1 h6 fn">Workplace: <span class="font-weight-bold mx-2">Remote </span></h3>
                </div>
                <div class="about-item box-white mb-3 pb-2">
                    <h2 class="h5 fn mb-2 content-title font-weight-bold">Job Description</h2>
                    <p class="mb-2">
                        WE are Hiring Senior Sales Representative to join our team <br>
                        • Location: Nasr City<br>
                        • Working hours 10 am - 6 pm<br>
                        • 1 Years of experience in real estate field (5th Settlement, New Capital) is a must.<br>
                        • Excellent communication skills<br>
                        • Very good English level<br>
                        • Location: Nasr City<br>
                        • Working hours 10 am - 6 pm<br>
                    </p>
                    <button class="btn btn-primary my-3" type="button" data-toggle="collapse" data-target="#apply1" aria-expanded="false" aria-controls="apply1">
                        Apply Now
                      </button>
                    
                      <div class="collapse" id="apply1">

                        <div class="card card-body">
            
                        <form class="php-email-form" id="apply-form">
                        @csrf
                          <div class="row">
                            <div class="col-xl-6 form-group">
                              <input type="text" class="form-control" placeholder="Name">
                            </div>
                            <div class="col-xl-6 form-group">
                              <input type="text" class="form-control" placeholder="Mobile">
                            </div>
                          </div>
                          <div class="form-group">
                            <input type="text" class="form-control" placeholder="Email">
                          </div>
                          <div class="form-group">
                            <input type="text" class="form-control" placeholder="Qualifications">
                          </div>
                          <div class="form-group">
                            <label class="color-navy">  Upload Your CV:</label>
                            <input type="file" class="form-control">
                          </div>
                          <div class="text-center"><button type="submit" class="btn btn-primary">submit</button></div>
                        </form>
            
                      </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@include('site.pages.jobs.scripts')