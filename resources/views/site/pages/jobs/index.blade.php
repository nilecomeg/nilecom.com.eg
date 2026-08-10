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
                <li class="list-inline-item text-black-50">Jobs</li>
            </ul>
        </div>
    </div>

    <div class="jobs p-color pb-2">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-9">
                    <nav class="nav nav-tab">
                        <a class="nav-link" href="{{route('findjob')}}">Find Jobs</a>
                        <a class="nav-link" href="{{route('postcv')}}">Post Your CV</a>
                        <a class="nav-link" href="{{route('blog')}}">Our blog</a>
                    </nav>
                </div>
                <div class="col-md-3">
                    <div class="box-job">
                        <a href="{{route('employers')}}" class="d-block w-50 btn-primary text-center ml-auto font-weight-bold p-2">For Employers</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="careers p-color">
        <div class="container-fluid">
            <div class="box-white py-4">
                <h1 class="h2 mt-2 text-center text-capitalize font-weight-bold">Take the leap and start your career today</h1>
                <p class="text-center">search for jobs among 4000 textile & apearel factories in egypt</p>
                <form class="php-email-form d-block w-100 pt-3">
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="form-group">
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                    <div class="input-group-text"><i class="fa fa-search"></i></div>
                                    </div>
                                    <input type="text" class="form-control" placeholder="Search Jobs, Skills, Companies">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="form-group">
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                    <div class="input-group-text"><i class="fa fa-map-marker-alt"></i></div>
                                    </div>
                                    <select class="form-control">
                                      <option>Select location</option>
                                      <option>Country</option>
                                      <option>Country</option>
                                      <option>Country</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="text-center d-block">
                                <button class="btn btn-primary m-auto w-100 f-18 d-block font-weight-bold">Find Jobs</button>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="search-inline">
                    <div class="row d-flex flex-wrap">
                        <p class="my-2 pt-2">Popular Searches</p>
                        <a href="{{route('findjob')}}" class="searchinlineb color-navy m-2"><i class="fa fa-search pr-2"></i>General Manager </a>
                        <a href="{{route('findjob')}}" class="searchinlineb color-navy m-2"><i class="fa fa-search pr-2"></i>General Manager </a>
                        <a href="{{route('findjob')}}" class="searchinlineb color-navy m-2"><i class="fa fa-search pr-2"></i>General Manager </a>
                        <a href="{{route('findjob')}}" class="searchinlineb color-navy m-2"><i class="fa fa-search pr-2"></i>General Manager </a>
                        <a href="{{route('findjob')}}" class="searchinlineb color-navy m-2"><i class="fa fa-search pr-2"></i>Senior Public Health Engineer </a>
                        <a href="{{route('findjob')}}" class="searchinlineb color-navy m-2"><i class="fa fa-search pr-2"></i>General Manager </a>
                        <a href="{{route('findjob')}}" class="color m-2 pt-2">See more<i class="fa fa-arrow-right pl-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="logos py-4">
        <div class="container-fluid">
            <h2 class="my-3 text-center text-capitalize font-weight-bold">Who's Hiring on Egytex.com</h2>
            <div class="owl-carousel carousel-logos position-relative py-5">
                <img src="{{asset('vendors/site/img/clients/client-1.png')}}" alt="">
                <img src="{{asset('vendors/site/img/clients/client-2.png')}}" alt="">
                <img src="{{asset('vendors/site/img/clients/client-3.png')}}" alt="">
                <img src="{{asset('vendors/site/img/clients/client-4.png')}}" alt="">
                <img src="{{asset('vendors/site/img/clients/client-5.png')}}" alt="">
                <img src="{{asset('vendors/site/img/clients/client-6.png')}}" alt="">
                <img src="{{asset('vendors/site/img/clients/client-7.png')}}" alt="">
                <img src="{{asset('vendors/site/img/clients/client-8.png')}}" alt="">
            </div>
        </div>
    </div>

    <div class="latestjobs p-color py-4">
        <div class="container-fluid">
            <div class="box-white mb-3">
                <h2 class="mt-2 mb-4 text-center text-capitalize font-weight-bold">latest Jobs</h2>
                <div class="row">
                    <div class="col-md-3">
                        <div class="card mb-3">
                            <a href="{{route('job-details')}}">
                                <div class="card-body">
                                    <h3 class="h5 fn blue card-title mb-2 d-block">Marketing Specialist</h3>
                                    <p class="card-text mb-1">Cairo, Egypt</p>
                                    <p class="card-text"><small class="text-muted">5 days ago</small></p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card mb-3">
                            <a href="{{route('job-details')}}">
                                <div class="card-body">
                                    <h3 class="h5 fn blue card-title mb-2 d-block">Marketing Specialist</h3>
                                    <p class="card-text mb-1">Cairo, Egypt</p>
                                    <p class="card-text"><small class="text-muted">5 days ago</small></p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card mb-3">
                            <a href="{{route('job-details')}}">
                                <div class="card-body">
                                    <h3 class="h5 fn blue card-title mb-2 d-block">Marketing Specialist</h3>
                                    <p class="card-text mb-1">Cairo, Egypt</p>
                                    <p class="card-text"><small class="text-muted">5 days ago</small></p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card mb-3">
                            <a href="{{route('job-details')}}">
                                <div class="card-body">
                                    <h3 class="h5 fn blue card-title mb-2 d-block">Marketing Specialist</h3>
                                    <p class="card-text mb-1">Cairo, Egypt</p>
                                    <p class="card-text"><small class="text-muted">5 days ago</small></p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card mb-3">
                            <a href="{{route('job-details')}}">
                                <div class="card-body">
                                    <h3 class="h5 fn blue card-title mb-2 d-block">Marketing Specialist</h3>
                                    <p class="card-text mb-1">Cairo, Egypt</p>
                                    <p class="card-text"><small class="text-muted">5 days ago</small></p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card mb-3">
                            <a href="{{route('job-details')}}">
                                <div class="card-body">
                                    <h3 class="h5 fn blue card-title mb-2 d-block">Marketing Specialist</h3>
                                    <p class="card-text mb-1">Cairo, Egypt</p>
                                    <p class="card-text"><small class="text-muted">5 days ago</small></p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card mb-3">
                            <a href="{{route('job-details')}}">
                                <div class="card-body">
                                    <h3 class="h5 fn blue card-title mb-2 d-block">Marketing Specialist</h3>
                                    <p class="card-text mb-1">Cairo, Egypt</p>
                                    <p class="card-text"><small class="text-muted">5 days ago</small></p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card mb-3">
                            <a href="{{route('job-details')}}">
                                <div class="card-body">
                                    <h3 class="h5 fn blue card-title mb-2 d-block">Marketing Specialist</h3>
                                    <p class="card-text mb-1">Cairo, Egypt</p>
                                    <p class="card-text"><small class="text-muted">5 days ago</small></p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <a href="{{route('findjob')}}" class="color text-right d-block w-100">More Jobs For Egytex.com<i class="fa fa-arrow-right pl-2"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="blog p-color pb-4">
        <div class="container-fluid">
            <div class="box-white mb-3">
                <h2 class="mt-2 mb-4 text-center text-capitalize font-weight-bold">Worth Reading Articles</h2>
                <div class="row">
                    <div class="col-lg-3">
                        <div class="mb-3 border">
                            <a href="{{route('blog-details')}}"><img class="img-fluid img-w4 sm-h-auto" src="{{asset('vendors/site/img/blog.jpg')}}" alt=""><figcaption>your caption here</figcaption></a>
                            <div class="bg-white padding-b pb-3"> 
                                <p class="text-body mb-1"><i class="fa fa-calendar-alt pr-2" aria-hidden="true"></i>Jan 01, 2024</p>
                                <h3><a class="h6 d-block color text-secondary text-capitalize font-weight-bold" href="{{route('blog-details')}}">A New Method of Measuring Yarns Twist</a></h3>
                            
                            </div> 
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mb-3 border">
                            <a href="{{route('blog-details')}}"><img class="img-fluid img-w4 sm-h-auto" src="{{asset('vendors/site/img/blog.jpg')}}" alt=""><figcaption>your caption here</figcaption></a>
                            <div class="bg-white padding-b pb-3"> 
                                <p class="text-body mb-1"><i class="fa fa-calendar-alt pr-2" aria-hidden="true"></i>Jan 01, 2024</p>
                                <h3><a class="h6 d-block color text-secondary text-capitalize font-weight-bold" href="{{route('blog-details')}}">A New Method of Measuring Yarns Twist</a></h3>
                            
                            </div> 
                        </div>
                    </div>
                    
                    <div class="col-lg-3">
                        <div class="mb-3 border">
                            <a href="{{route('blog-details')}}"><img class="img-fluid img-w4 sm-h-auto" src="{{asset('vendors/site/img/blog.jpg')}}" alt=""><figcaption>your caption here</figcaption></a>
                            <div class="bg-white padding-b pb-3"> 
                                <p class="text-body mb-1"><i class="fa fa-calendar-alt pr-2" aria-hidden="true"></i>Jan 01, 2024</p>
                                <h3><a class="h6 d-block color text-secondary text-capitalize font-weight-bold" href="{{route('blog-details')}}">A New Method of Measuring Yarns Twist</a></h3>
                            
                            </div> 
                        </div>
                    </div>
                    
                    <div class="col-lg-3">
                        <div class="mb-3 border">
                            <a href="{{route('blog-details')}}"><img class="img-fluid img-w4 sm-h-auto" src="{{asset('vendors/site/img/blog.jpg')}}" alt=""><figcaption>your caption here</figcaption></a>
                            <div class="bg-white padding-b pb-3"> 
                                <p class="text-body mb-1"><i class="fa fa-calendar-alt pr-2" aria-hidden="true"></i>Jan 01, 2024</p>
                                <h3><a class="h6 d-block color text-secondary text-capitalize font-weight-bold" href="{{route('blog-details')}}">A New Method of Measuring Yarns Twist</a></h3>
                            
                            </div> 
                        </div>
                    </div>
                    <div class="col-md-12">
                        <a href="blog.html" class="btn btn-read mb-4 mx-auto d-block w-25">View More Articles</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bylocation p-color pb-4">
        <div class="container-fluid">
            <div class="box-white py-4">
                <h2 class="mt-2 mb-4 text-center text-capitalize font-weight-bold">Job By Location</h2>
                <div class="row">
                    <div class="col-md-3">
                        <div class="bylocationimg">
                            <a href="{{route('findjob')}}">
                                <img class="img-fluid img-location sm-h-auto" src="{{asset('vendors/site/img/location/1.png')}}" alt=""><figcaption>your caption here</figcaption>
                                <div class="card-img-overlay">
                                    <p>Jobs In Cairo</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="bylocationimg">
                            <a href="{{route('findjob')}}">
                                <img class="img-fluid img-location sm-h-auto" src="{{asset('vendors/site/img/location/2.png')}}" alt=""><figcaption>your caption here</figcaption>
                                <div class="card-img-overlay">
                                    <p>Jobs In Cairo</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="bylocationimg">
                            <a href="{{route('findjob')}}">
                                <img class="img-fluid img-location sm-h-auto" src="{{asset('vendors/site/img/location/3.png')}}" alt=""><figcaption>your caption here</figcaption>
                                <div class="card-img-overlay">
                                    <p>Jobs In Cairo</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="bylocationimg">
                            <a href="{{route('findjob')}}">
                                <img class="img-fluid img-location sm-h-auto" src="{{asset('vendors/site/img/location/4.png')}}" alt=""><figcaption>your caption here</figcaption>
                                <div class="card-img-overlay">
                                    <p>Jobs In Cairo</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="links-location">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="{{route('findjob')}}" class="d-block w-100 blue mb-2">Jobs In Dubai</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 blue mb-2">Jobs In Dubai</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 blue mb-2">Jobs In Dubai</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 blue mb-2">Jobs In Dubai</a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{route('findjob')}}" class="d-block w-100 blue mb-2">Jobs In Dubai</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 blue mb-2">Jobs In Dubai</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 blue mb-2">Jobs In Dubai</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 blue mb-2">Jobs In Dubai</a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{route('findjob')}}" class="d-block w-100 blue mb-2">Jobs In Dubai</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 blue mb-2">Jobs In Dubai</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 blue mb-2">Jobs In Dubai</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 blue mb-2">Jobs In Dubai</a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{route('findjob')}}" class="d-block w-100 blue mb-2">Jobs In Dubai</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 blue mb-2">Jobs In Dubai</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 blue mb-2">Jobs In Dubai</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 blue mb-2">Jobs In Dubai</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bylocation categ p-color pb-4">
        <div class="container-fluid">
            <div class="box-white py-4">
                <h2 class="mt-2 mb-4 text-center text-capitalize font-weight-bold">Job By Categry</h2>
                <div class="row">
                    <div class="col-md-3">
                        <div class="bylocationimg">
                            <a href="{{route('findjob')}}">
                                <img class="img-fluid img-location sm-h-auto" src="{{asset('vendors/site/img/location/5.png')}}" alt=""><figcaption>your caption here</figcaption>
                                <div class="card-img-overlay">
                                    <p>Sales Jobs</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="bylocationimg">
                            <a href="{{route('findjob')}}">
                                <img class="img-fluid img-location sm-h-auto" src="{{asset('vendors/site/img/location/5.png')}}" alt=""><figcaption>your caption here</figcaption>
                                <div class="card-img-overlay">
                                    <p>Sales Jobs</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="bylocationimg">
                            <a href="{{route('findjob')}}">
                                <img class="img-fluid img-location sm-h-auto" src="{{asset('vendors/site/img/location/5.png')}}" alt=""><figcaption>your caption here</figcaption>
                                <div class="card-img-overlay">
                                    <p>Sales Jobs</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="bylocationimg">
                            <a href="{{route('findjob')}}">
                                <img class="img-fluid img-location sm-h-auto" src="{{asset('vendors/site/img/location/5.png')}}" alt=""><figcaption>your caption here</figcaption>
                                <div class="card-img-overlay">
                                    <p>Sales Jobs</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="links-location">
                    <div class="row">
                        <div class="col-md-3">
                            <h6><a href="#" class="d-block w-100 blue mb-2">Accounting/Finance Jobs</a></h6>
                            <a href="{{route('findjob')}}" class="d-block w-100 mb-2 color-navy">Financial Manager Jobs</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 mb-2 color-navy">Financial Manager Jobs</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 mb-2 color-navy">Financial Manager Jobs</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 mb-2 color-navy">Financial Manager Jobs</a>
                        </div>
                        <div class="col-md-3">
                            <h6><a href="#" class="d-block w-100 blue mb-2">Accounting/Finance Jobs</a></h6>
                            <a href="{{route('findjob')}}" class="d-block w-100 mb-2 color-navy">Financial Manager Jobs</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 mb-2 color-navy">Financial Manager Jobs</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 mb-2 color-navy">Financial Manager Jobs</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 mb-2 color-navy">Financial Manager Jobs</a>
                        </div>
                        <div class="col-md-3">
                            <h6><a href="#" class="d-block w-100 blue mb-2">Accounting/Finance Jobs</a></h6>
                            <a href="{{route('findjob')}}" class="d-block w-100 mb-2 color-navy">Financial Manager Jobs</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 mb-2 color-navy">Financial Manager Jobs</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 mb-2 color-navy">Financial Manager Jobs</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 mb-2 color-navy">Financial Manager Jobs</a>
                        </div>
                        <div class="col-md-3">
                            <h6><a href="#" class="d-block w-100 blue mb-2">Accounting/Finance Jobs</a></h6>
                            <a href="{{route('findjob')}}" class="d-block w-100 mb-2 color-navy">Financial Manager Jobs</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 mb-2 color-navy">Financial Manager Jobs</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 mb-2 color-navy">Financial Manager Jobs</a>
                            <a href="{{route('findjob')}}" class="d-block w-100 mb-2 color-navy">Financial Manager Jobs</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@include('site.pages.jobs.scripts')