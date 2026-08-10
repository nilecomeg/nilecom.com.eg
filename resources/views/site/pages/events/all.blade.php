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
    <link href="{{asset('vendors/site/css/new-style.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
@endsection
@section('content')
    <div class="news news-inner">
        <div class="container-fluid">
            <nav class="nav nav-tab">
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='news') active @endif" href="{{route('news')}}">News</a></h1>
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='editorial') active @endif" href="{{route('editorial')}}">Editorial</a></h1>
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='reports') active @endif" href="{{route('reports')}}">Reports</a></h1>
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='interviews') active @endif" href="{{route('interviews')}}">Interviews</a></h1>
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='expert') active @endif" href="{{route('expert')}}">Expert's opinion</a></h1>
                <h1 class="m-0"><a class="nav-link @if(Route::currentRouteName()=='events') active @endif" href="{{route('events')}}">Events</a></h1>
            </nav>
        </div>
    </div>
    <div class="pills-event py-3">
        <div class="container-fluid">
            <div class="box-white mb-3">
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pills-home-tab" data-toggle="pill" data-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">All Fairs</button>
                    </li>
                    
                    @foreach ($categories as $item)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-{{$item->id}}-tab" data-toggle="pill" data-target="#pills-{{$item->id}}" type="button" role="tab" aria-controls="pills-{{$item->id}}" aria-selected="false">{{$item->translate('en', true)->name}}</button>
                    </li>
                    @endforeach
                    <li class="ml-auto nav-link"><a href="{{route('allevents')}}">View All</a></li>
                </ul>
                
                <div class="search-pills-events">
                    <form>
                        <div class="row">
                            <div class="col-1">
                                <h5 class="pt-1 font-weight-bold">Filter</h5>
                            </div>
                            
                            <div class="col">
                                <div class="form-group">
                                    <select class="form-control">
                                    <option>Select Event Type</option>
                                    <option>Exhibition</option>
                                    <option>Conference</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <select class="form-control">
                                    <option>Select Country</option>
                                    <option>Egypt</option>
                                    <option>Egypt</option>
                                    <option>Egypt</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col">
                                <div class="form-group">
                                    <select class="form-control">
                                    <option>Select Month</option>
                                    <option>Egypt</option>
                                    <option>Egypt</option>
                                    <option>Egypt</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <select class="form-control">
                                    <option>Select Year</option>
                                    <option>Egypt</option>
                                    <option>Egypt</option>
                                    <option>Egypt</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                        <div class="row">
                            @foreach ($events as $item)
                            <div class="col-lg-4">
                                <div class="events-side mb-2 w-100">
                                    <div class="row d-flex align-items-center justify-content-center">
                                        <div class="col-lg-4">
                                            <a href="{{ route('event' , ['id'=>$item->id]) }}"><img src="{{asset('public/images/articles/'.$item->image)}}" alt="" class="img-fluid event-height sm-h-auto"><figcaption>your caption here</figcaption></a>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="mb-2 event-date">
                                                <h2><a class="h5 mb-3 mt-2 d-block text-secondary text-capitalize font-weight-bold" href="{{ route('event' , ['id'=>$item->id]) }}">{{$item->translate('en', true)->name}}</a></h2>
                                                <p class="text-body mb-1"><i class="fa fa-calendar-alt pr-2" aria-hidden="true"></i>{{(new DateTime($item->date))->format('F d, Y')}}</p>
                                                    <p class="text-body"><i class="fas fa-map-marker-alt pr-2"></i>{{$item->city}}, {{$item->country->name}}</p>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="row">
                            {{ $events->links() }}
                        </div>
                    </div>
                    @foreach ($categories as $c)
                    <div class="tab-pane fade" id="pills-{{$c->id}}" role="tabpanel" aria-labelledby="pills-{{$c->id}}-tab">
                        <div class="row">
                            @foreach ($c->events as $item)
                            <div class="col-lg-4">
                                <div class="events-side mb-2 w-100">
                                    <div class="row d-flex align-items-center justify-content-center">
                                        <div class="col-lg-4">
                                            <a href="{{ route('event' , ['id'=>$item->id]) }}"><img src="{{asset('public/images/articles/'.$item->image)}}" alt="" class="img-fluid event-height sm-h-auto"><figcaption>your caption here</figcaption></a>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="mb-2 event-date">
                                                <h2><a class="h5 mb-3 mt-2 d-block text-secondary text-capitalize font-weight-bold" href="{{ route('event' , ['id'=>$item->id]) }}">{{$item->translate('en', true)->name}}</a></h2>
                                                <p class="text-body mb-1"><i class="fa fa-calendar-alt pr-2" aria-hidden="true"></i>{{(new DateTime($item->date))->format('F d, Y')}}</p>
                                                    <p class="text-body"><i class="fas fa-map-marker-alt pr-2"></i>{{$item->city}}, {{$item->country->name}}</p>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
      
    <div class="postfair mb-4">
        <div class="container-fluid">
            <div class="promote-det p-3">
                <div class="row d-flex align-items-center justify-content-center">
                    <div class="col-lg-6">
                        <h3 class="h4 text-left"> Get your upcoming fair listed for free !</h3>
                    </div>
                    
                    <div class="col-lg-3 ml-auto">
                        <button type="button" class="btn btn-read2 f-18 mb-2 mt-1" data-toggle="modal" data-target="#postfair">
                            Post Your Fair
                        </button>
                         <!-- Modal -->
                         <div class="modal fade" id="postfair" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-gray">
                                    <h5 class="modal-title" id="exampleModalLabel">
                                        Post Trade Fair  </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    </div>
                                    <div class="modal-body py-4">
                                        <form class="promote-form px-3 py-3" id="eventContact" method="POST">
                                            @csrf
                                            <div class="row gy-4">
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                    <input type="text" class="form-control" placeholder="Fair Name" name="name" required>
                                                  </div>
                                                </div>
                                                <div class="col-lg-6">
                                                  <div class="form-group">
                                                    <input type="text" class="form-control" placeholder="Fair venue" name="venue" required>
                                                  </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                    <input type="date" class="form-control" placeholder="Start Date" name="date_from" required>
                                                  </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                    <input type="date" class="form-control" placeholder="End Date" name="date_to" required>
                                                  </div>
                                                </div>
                                                <div class="col-lg-6">
                                                  <div class="form-group">
                                                    <input type="text" class="form-control" placeholder="contact person" name="contact_name" required>
                                                  </div>
                                                </div>
                                                <div class="col-lg-6">
                                                  <div class="form-group">
                                                    <input type="text" class="form-control" placeholder="Phone" name="phone" required>
                                                  </div>
                                                </div>
                                                <div class="col-lg-6">
                                                  <div class="form-group">
                                                    <input type="email" class="form-control" placeholder="Email" name="email" required>
                                                  </div>
                                                </div>
                                                <div class="col-lg-6">
                                                  <div class="form-group">
                                                    <input type="text" class="form-control" placeholder="URL" name="url" required>
                                                  </div>
                                                </div>
                                                <div class="col-lg-12">
                                                   <p class="text-left">By submitting, you agree to our <a href="{{route('terms')}}">Terms</a> of Use and <a href="privacy.html">Privacy Policy.</a> </p>
                                                </div>
                                            </div>
                                          
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@include('site.pages.events.scripts')