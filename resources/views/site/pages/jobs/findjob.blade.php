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
          </ul>
      </div>
  </div>

    <div class="jobs-inner p-color">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-post text-left box-white">
                        <button class="btn f-20 font-weight-bold color mb-3 px-0 w-100 text-left title-filter" type="button" data-toggle="collapse" data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
                            <i class="fa fa-filter mr-3"></i>Filter
                            <i class="fa fa-angle-double-down"></i>
                        </button>
                        <div class="collapse show" id="collapseExample">
                            <div class="sidebar-menu">
                                <form class="filter">
                                    <ul>
                                        <li class="sidebar-dropdown">
                                            <h1 class="h4">Job Category<i class="fa fa-angle-double-down"></i>
                                            </h1>
                                            <div class="sidebar-submenu">
                                                <label class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="">
                                                    <span class="form-check-label">
                                                        Sales
                                                    </span>
                                                </label> <!-- form-check.// -->
                                                <label class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="">
                                                    <span class="form-check-label">
                                                        Sales
                                                    </span>
                                                </label>  <!-- form-check.// -->
                                                <label class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="">
                                                    <span class="form-check-label">
                                                        Sales
                                                    </span>
                                                </label>  <!-- form-check.// -->
                                            </div>
                                        </li>
                                        <li class="sidebar-dropdown">
                                            <h1 class="h4">  location<i class="fa fa-angle-double-down"></i>
                                            </h1>
                                            <div class="sidebar-submenu">
                                                <label class="form-check">
                                                    <input class="form-check-input" type="radio" name="exampleRadio" value="">
                                                    <span class="form-check-label">
                                                        Country
                                                    </span>
                                                </label>
                                                <label class="form-check">
                                                    <input class="form-check-input" type="radio" name="exampleRadio" value="">
                                                    <span class="form-check-label">
                                                        Country
                                                    </span>
                                                </label>
                                                <label class="form-check">
                                                    <input class="form-check-input" type="radio" name="exampleRadio" value="">
                                                    <span class="form-check-label">
                                                        Country	
                                                    </span>
                                                </label>
                                            </div>
                                        </li>
                                        <li class="sidebar-dropdown">
                                            <h1 class="h4"> Years of experience<i class="fa fa-angle-double-down"></i>
                                            </h1>
                                            <div class="sidebar-submenu">
                                                <label class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="">
                                                    <span class="form-check-label">
                                                    2
                                                    </span>
                                                </label> <!-- form-check.// -->
                                                <label class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="">
                                                    <span class="form-check-label">
                                                    3
                                                    </span>
                                                </label>  <!-- form-check.// -->
                                                <label class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="">
                                                    <span class="form-check-label">
                                                   4
                                                    </span>
                                                </label>  <!-- form-check.// -->
                                            </div>
                                        </li>
                                        <li class="sidebar-dropdown">
                                            <h1 class="h4"> Date Posted<i class="fa fa-angle-double-down"></i>
                                            </h1>
                                            <div class="sidebar-submenu">
                                                <label class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="">
                                                    <span class="form-check-label">
                                                        Past 24 hours
                                                    </span>
                                                </label> <!-- form-check.// -->
                                                <label class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="">
                                                    <span class="form-check-label">
                                                        Past 24 hours
                                                    </span>
                                                </label>  <!-- form-check.// -->
                                                <label class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="">
                                                    <span class="form-check-label">
                                                        Past 24 hours
                                                    </span>
                                                </label>  <!-- form-check.// -->
                                            </div>
                                        </li>
                                        <li class="sidebar-dropdown">
                                            <h1 class="h4"> Workplace<i class="fa fa-angle-double-down"></i>
                                            </h1>
                                            <div class="sidebar-submenu">
                                                <label class="form-check">
                                                    <input class="form-check-input" type="radio">
                                                    <span class="form-check-label">
                                                        On-site
                                                    </span>
                                                </label>
                                                <label class="form-check">
                                                    <input class="form-check-input" type="radio">
                                                    <span class="form-check-label">
                                                        Remote
                                                    </span>
                                                </label>
                                            </div>
                                        </li>
                                    </ul>
                                
                            </form></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="findjob">
                        <div class="card mb-3">
                            <a href="{{route('job-details')}}">
                                <div class="card-body">
                                    <h1 class="h5 blue card-title mb-2 d-block fn">Marketing Specialist</h1>
                                    <h2 class="h5 my-2 content-title fn">Company Name</h2>
                                    <p class="card-text mb-1">Cairo, Egypt</p>
                                    <p class="card-text"><small class="text-muted">5 days ago</small></p>
                                    <span class="badge badge-pill bg-navy text-white p-2">On-site</span>
                                    <span class="badge badge-pill bg-navy text-white p-2">3 Years experience</span>
                                    <span class="badge badge-pill bg-navy text-white p-2">Sales</span>
                                    <p class="mt-3">WE are Hiring Senior Sales Representative to join our team
                                        • Location: Nasr City
                                        • Working hours 10 am - 6 pm
                                        • 1 Years of experience in real estate field (5th Settlement, New Capital) is a must.
                                    </p>
                                </div>
                            </a>
                        </div>
                        <div class="card mb-3">
                            <a href="{{route('job-details')}}">
                                <div class="card-body">
                                    <h1 class="h5 blue card-title mb-2 d-block fn">Marketing Specialist</h1>
                                    <h2 class="h5 my-2 content-title fn">Company Name</h2>
                                    <p class="card-text mb-1">Cairo, Egypt</p>
                                    <p class="card-text"><small class="text-muted">5 days ago</small></p>
                                    <span class="badge badge-pill bg-navy text-white p-2">On-site</span>
                                    <span class="badge badge-pill bg-navy text-white p-2">3 Years experience</span>
                                    <span class="badge badge-pill bg-navy text-white p-2">Sales</span>
                                    <p class="mt-3">WE are Hiring Senior Sales Representative to join our team
                                        • Location: Nasr City
                                        • Working hours 10 am - 6 pm
                                        • 1 Years of experience in real estate field (5th Settlement, New Capital) is a must.
                                    </p>
                                </div>
                            </a>
                        </div>
                        <div class="card mb-3">
                            <a href="{{route('job-details')}}">
                                <div class="card-body">
                                    <h1 class="h5 blue card-title mb-2 d-block fn">Marketing Specialist</h1>
                                    <h2 class="h5 my-2 content-title fn">Company Name</h2>
                                    <p class="card-text mb-1">Cairo, Egypt</p>
                                    <p class="card-text"><small class="text-muted">5 days ago</small></p>
                                    <span class="badge badge-pill bg-navy text-white p-2">On-site</span>
                                    <span class="badge badge-pill bg-navy text-white p-2">3 Years experience</span>
                                    <span class="badge badge-pill bg-navy text-white p-2">Sales</span>
                                    <p class="mt-3">WE are Hiring Senior Sales Representative to join our team
                                        • Location: Nasr City
                                        • Working hours 10 am - 6 pm
                                        • 1 Years of experience in real estate field (5th Settlement, New Capital) is a must.
                                    </p>
                                </div>
                            </a>
                        </div>
                        <div class="card mb-3">
                            <a href="{{route('job-details')}}">
                                <div class="card-body">
                                    <h1 class="h5 blue card-title mb-2 d-block fn">Marketing Specialist</h1>
                                    <h2 class="h5 my-2 content-title fn">Company Name</h2>
                                    <p class="card-text mb-1">Cairo, Egypt</p>
                                    <p class="card-text"><small class="text-muted">5 days ago</small></p>
                                    <span class="badge badge-pill bg-navy text-white p-2">On-site</span>
                                    <span class="badge badge-pill bg-navy text-white p-2">3 Years experience</span>
                                    <span class="badge badge-pill bg-navy text-white p-2">Sales</span>
                                    <p class="mt-3">WE are Hiring Senior Sales Representative to join our team
                                        • Location: Nasr City
                                        • Working hours 10 am - 6 pm
                                        • 1 Years of experience in real estate field (5th Settlement, New Capital) is a must.
                                    </p>
                                </div>
                            </a>
                        </div>
                        <div class="card mb-3">
                            <a href="{{route('job-details')}}">
                                <div class="card-body">
                                    <h1 class="h5 blue card-title mb-2 d-block fn">Marketing Specialist</h1>
                                    <h2 class="h5 my-2 content-title fn">Company Name</h2>
                                    <p class="card-text mb-1">Cairo, Egypt</p>
                                    <p class="card-text"><small class="text-muted">5 days ago</small></p>
                                    <span class="badge badge-pill bg-navy text-white p-2">On-site</span>
                                    <span class="badge badge-pill bg-navy text-white p-2">3 Years experience</span>
                                    <span class="badge badge-pill bg-navy text-white p-2">Sales</span>
                                    <p class="mt-3">WE are Hiring Senior Sales Representative to join our team
                                        • Location: Nasr City
                                        • Working hours 10 am - 6 pm
                                        • 1 Years of experience in real estate field (5th Settlement, New Capital) is a must.
                                    </p>
                                </div>
                            </a>
                        </div>
                        <div class="card mb-3">
                            <a href="{{route('job-details')}}">
                                <div class="card-body">
                                    <h1 class="h5 blue card-title mb-2 d-block fn">Marketing Specialist</h1>
                                    <h2 class="h5 my-2 content-title fn">Company Name</h2>
                                    <p class="card-text mb-1">Cairo, Egypt</p>
                                    <p class="card-text"><small class="text-muted">5 days ago</small></p>
                                    <span class="badge badge-pill bg-navy text-white p-2">On-site</span>
                                    <span class="badge badge-pill bg-navy text-white p-2">3 Years experience</span>
                                    <span class="badge badge-pill bg-navy text-white p-2">Sales</span>
                                    <p class="mt-3">WE are Hiring Senior Sales Representative to join our team
                                        • Location: Nasr City
                                        • Working hours 10 am - 6 pm
                                        • 1 Years of experience in real estate field (5th Settlement, New Capital) is a must.
                                    </p>
                                </div>
                            </a>
                        </div>
                        
                    </div>
                </div>
            </div>
            
        </div>
    </div>
@endsection
@include('site.pages.jobs.scripts')