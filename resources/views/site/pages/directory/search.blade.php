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
                <li class="list-inline-item"><a href="{{route('directory')}}">Directory</a></li>
                <li class="list-inline-item"><span>/</span></li>
                <li class="list-inline-item"><a href="#">Factory List</a></li>
            </ul>
        </div>
    </div>

    <div class="factory-div my-3">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-2">
                    <a href="#"><img src="{{asset('vendors/site/img/ad1.jpg')}}" alt="" class="img-fluid border-r pb-2"></a>
                    <a href="#"><img src="{{asset('vendors/site/img/ad1.jpg')}}" alt="" class="img-fluid border-r pb-2"></a>
                </div>
                <div class="col-lg-6">
                    <div class="box-white mb-3">
                        <h1 class="h3 mt-2 text-capitalize font-weight-bold">Factories</h1>
                        <div class="factory">
                            <div class="card mb-2">
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="box-white mb-3">
                        <div class="card-header">
                            <h2 class="h5 mb-4 text-center font-weight-bold">QUICK FACTORY SEARCH</h2>
                            <form class="promote-form" action="{{route('search.directory')}}" method="get">
                                <div class="row gy-4">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input type="text" name="factory" placeholder="Factory Name" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <select class="form-control" name="category">
                                            <option>Select Category</option>
                                            @foreach($categories as $category)
                                            <option value="{{$category->id}}">{{$category->translate('en', true)->name}}</option>
                                            @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <select class="form-control" name="city">
                                            <option>Select Location</option>
                                            <option value="Cairo">Cairo</option>
                                            <option value="Alexandria">Alexandria</option>
                                            <option value="Qalyubia">Qalyubia</option>
                                            <option value="Ismailia">Ismailia</option>
                                            <option value="Kafr El-Sheikh">Kafr El-Sheikh</option>
                                            <option value="Aswan">Aswan</option>
                                            <option value="Assiut">Assiut</option>
                                            <option value="Luxor">Luxor</option>
                                            <option value="New Valley">New Valley</option>
                                            <option value="North Sinai">North Sinai</option>
                                            <option value="Beheira">Beheira</option>
                                            <option value="Beni Suef">Beni Suef</option>
                                            <option value="Port Said">Port Said</option>
                                            <option value="Red Sea">Red Sea</option>
                                            <option value="Giza">Giza</option>
                                            <option value="Dakahlia">Dakahlia</option>
                                            <option value="South Sinai">South Sinai</option>
                                            <option value="Damietta">Damietta</option>
                                            <option value="Sohag">Sohag</option>
                                            <option value="Suez">Suez</option>
                                            <option value="Sharqiya">Sharqiya</option>
                                            <option value="Gharbeya">Gharbeya</option>
                                            <option value="Fayoum">Fayoum</option>
                                            <option value="Qena">Qena</option>
                                            <option value="Matrouh">Matrouh</option>
                                            <option value="Menoufia">Menoufia</option>
                                            <option value="Minya">Minya</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <button class="btn btn-read mb-2 w-100">Search</button>
                                    </div>
                                    <div class="col-lg-12"> 
                                        <img src="{{asset('vendors/site/img/directorybg2.jpg')}}" alt="" class="mt-2 img-fluid">
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@include('site.pages.directory.scripts')