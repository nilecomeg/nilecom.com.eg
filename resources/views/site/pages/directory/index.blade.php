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
                <li class="list-inline-item text-black-50">Directory</li>
            </ul>
        </div>
    </div>

    <div class="overlay-div pb-3">
        <div class="container-fluid">
            <div class="box-white">
                <h1 class="h4 mb-3">Browse Fairs by Category</h1>
                <div class="grid">
                    <div class="box-category">
                        <div class="one">
                            <div class="watermarked">
                                <img src="{{asset('vendors/site/img/grid/1.jpg')}}" alt="" class="img-fluid">
                                
                                <div class="puzzle-div">
                                    <a href="{{ route('factory-list' , ['id'=> 1]) }}">
                                        <div class="puzzle puzzle-img">
                                            <h2 class="h4">Manufacturing</h2>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="two">
                            <div class="watermarked">
                                <img src="{{asset('vendors/site/img/grid/2.jpg')}}" alt="" class="img-fluid">
                                
                                <div class="puzzle-div">
                                    <a href="{{ route('factory-list' , ['id'=> 2]) }}">
                                        <div class="puzzle puzzle-img">
                                            <h2 class="h4">Sewing Thread</h2>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="three">
                            <div class="watermarked">
                                <img src="{{asset('vendors/site/img/grid/3.jpg')}}" alt="" class="img-fluid">
                                
                                <div class="puzzle-div">
                                    <a href="{{ route('factory-list' , ['id'=> 3]) }}">
                                        <div class="puzzle puzzle-img">
                                            <h2 class="h4">Fabrics</h2>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="four">
                            <div class="watermarked">
                                <img src="{{asset('vendors/site/img/grid/2.jpg')}}" alt="" class="img-fluid">
                                
                                <div class="puzzle-div">
                                    <a href="{{ route('factory-list' , ['id'=> 4]) }}">
                                        <div class="puzzle puzzle-img">
                                            <h2 class="h4">Dyeing & Finishing</h2>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="five">
                            <div class="watermarked">
                                <img src="{{asset('vendors/site/img/grid/5.jpg')}}" alt="" class="img-fluid">
                                
                                <div class="puzzle-div">
                                    <a href="{{ route('factory-list' , ['id'=> 5]) }}">
                                        <div class="puzzle puzzle-img">
                                            <h2 class="h4">Garments</h2>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="six">
                            <div class="watermarked">
                                <img src="{{asset('vendors/site/img/grid/6.jpg')}}" alt="" class="img-fluid">
                                
                                <div class="puzzle-div">
                                    <a href="{{ route('factory-list' , ['id'=> 6]) }}">
                                        <div class="puzzle puzzle-img">
                                            <h2 class="h4">Embroidery</h2>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="seven">
                            <div class="watermarked">
                                <img src="{{asset('vendors/site/img/grid/6.jpg')}}" alt="" class="img-fluid">
                                
                                <div class="puzzle-div">
                                    <a href="{{ route('factory-list' , ['id'=> 7]) }}">
                                        <div class="puzzle puzzle-img">
                                            <h2 class="h4">Labels</h2>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="eight">
                            <div class="watermarked">
                                <img src="{{asset('vendors/site/img/grid/1.jpg')}}" alt="" class="img-fluid">
                                <div class="puzzle-div">
                                    <a href="{{ route('factory-list' , ['id'=> 8]) }}">
                                        <div class="puzzle puzzle-img">
                                            <h2 class="h4">Medical Cotton</h2>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="nine">
                            <div class="watermarked">
                                <img src="{{asset('vendors/site/img/grid/5.jpg')}}" alt="" class="img-fluid">
                                
                                <div class="puzzle-div">
                                    <a href="{{ route('factory-list' , ['id'=> 9]) }}">
                                        <div class="puzzle puzzle-img">
                                            <h2 class="h4">Home Textiles</h2>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="ten">
                            <div class="watermarked">
                                <img src="{{asset('vendors/site/img/grid/3.jpg')}}" alt="" class="img-fluid">
                                
                                <div class="puzzle-div">
                                    <a href="{{ route('factory-list' , ['id'=> 10]) }}">
                                        <div class="puzzle puzzle-img">
                                            <h2 class="h4">Carpets & Rugs</h2>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="eleven">
                            <div class="watermarked">
                                <img src="{{asset('vendors/site/img/grid/3.jpg')}}" alt="" class="img-fluid">
                                
                                <div class="puzzle-div">
                                    <a href="{{ route('factory-list' , ['id'=> 11]) }}">
                                        <div class="puzzle puzzle-img">
                                            <h2 class="h4">Ropes</h2>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div> 
                        <div class="twelve">
                            <div class="watermarked">
                                <img src="{{asset('vendors/site/img/grid/1.jpg')}}" alt="" class="img-fluid">
                                
                                <div class="puzzle-div">
                                    <a href="{{ route('factory-list' , ['id'=> 13]) }}">
                                        <div class="puzzle puzzle-img">
                                            <h2 class="h4">Buttons</h2>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="direct-inner-det p-color mt-3">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <div class="box-white mb-3">
                        <div class="row">
                            <div class="col-md-6">
                                <h2 class="h4 card-header">Manufacturing</h2>
                                <ul class="nav nav-direct border flex-column mb-3">
                                    <li class="nav-item">
                                        <a class="collapsed" href="#submenu1" data-toggle="collapse" data-target="#submenu1">Yarn Manufacturing <i class="fa fa-chevron-down"></i></a>
                                        <div class="collapse" id="submenu1" aria-expanded="false">
                                            <ul class="flex-column nav">
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 56]) }}">Egyptian Cotton Linen</a></li>
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 58]) }}">Man-made Fibers</a></li>
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 59]) }}">Silk</a></li>
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 60]) }}">Wool</a></li>
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 61]) }}">Jute</a></li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="nav-item">
                                        <a class="collapsed" href="{{ route('factory-list' , ['id'=> 6]) }}">Sewing Thread</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="collapsed" href="#submenu2" data-toggle="collapse" data-target="#submenu2">Fabrics <i class="fa fa-chevron-down"></i></a>
                                        <div class="collapse" id="submenu2" aria-expanded="false">
                                            <ul class="flex-column nav">
                                                <li class="nav-item">
                                                    <a class="nav-link collapsed" href="#submenu1sub2" data-toggle="collapse" data-target="#submenu1sub2">Woven Fabrics <i class="fa fa-chevron-down"></i></a>
                                                    <div class="collapse" id="submenu1sub2" aria-expanded="false">
                                                        <ul class="flex-column nav">
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 107]) }}"> Plain </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 108]) }}"> Twills </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 109]) }}"> Satins </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 110]) }}"> Jacquards </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 111]) }}"> Leno </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 112]) }}"> Denim </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 113]) }}"> Lace </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 140]) }}"> Linen </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 141]) }}"> Silk </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 142]) }}"> Wool </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link collapsed" href="{{ route('factory-list' , ['id'=> 7]) }}">Man Made</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link collapsed" href="#submenu212sub2121" data-toggle="collapse" data-target="#submenu212sub2121">Knitted Fabrics<i class="fa fa-chevron-down"></i></a>
                                                    <div class="collapse" id="submenu212sub2121" aria-expanded="false">
                                                        <ul class="flex-column nav">
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 114]) }}"> Circular </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 115]) }}"> Flat </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 116]) }}"> Socks </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link collapsed" href="{{ route('factory-list' , ['id'=> 52]) }}">Non-woven Fabrics</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link collapsed" href="{{ route('factory-list' , ['id'=> 51]) }}">Others</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="nav-item">
                                        <a class="collapsed" href="#submenu3" data-toggle="collapse" data-target="#submenu3">Dyeing & Finishing <i class="fa fa-chevron-down"></i></a>
                                        <div class="collapse" id="submenu3" aria-expanded="false">
                                            <ul class="flex-column nav">
                                                <li class="nav-item">
                                                    <a class="nav-link collapsed" href="#submenu1sub4" data-toggle="collapse" data-target="#submenu1sub4">Dye Houses<i class="fa fa-chevron-down"></i></a>
                                                    <div class="collapse" id="submenu1sub4" aria-expanded="false">
                                                        <ul class="flex-column nav">
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 100]) }}"> Knitted </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 101]) }}"></i> Synthetic </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 102]) }}"></i> Woven </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 103]) }}"></i> Yarn Dyeing </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link collapsed" href="#submenu1sub4" data-toggle="collapse" data-target="#submenu1sub4">Printing<i class="fa fa-chevron-down"></i></a>
                                                    <div class="collapse" id="submenu1sub4" aria-expanded="false">
                                                        <ul class="flex-column nav">
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 104]) }}"> Rotary </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 105]) }}"></i> Screen </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 106]) }}"></i> Transfer </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="nav-item">
                                        <a class="collapsed" href="#submenu4" data-toggle="collapse" data-target="#submenu4">Garments <i class="fa fa-chevron-down"></i></a>
                                        <div class="collapse" id="submenu4" aria-expanded="false">
                                            <ul class="flex-column nav">
                                                <li class="nav-item">
                                                    <a class="nav-link collapsed" href="#submenu1sub4" data-toggle="collapse" data-target="#submenu1sub4">Women<i class="fa fa-chevron-down"></i></a>
                                                    <div class="collapse" id="submenu1sub4" aria-expanded="false">
                                                        <ul class="flex-column nav">
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 97]) }}"> Dresses </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 98]) }}"></i> Lingerie </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 99]) }}"></i> Suits </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link collapsed" href="#submenu1sub4" data-toggle="collapse" data-target="#submenu1sub4">Men<i class="fa fa-chevron-down"></i></a>
                                                    <div class="collapse" id="submenu1sub4" aria-expanded="false">
                                                        <ul class="flex-column nav">
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 94]) }}"> Shirts </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 95]) }}"></i> Trousers </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('factory-list' , ['id'=> 96]) }}"></i> Suits </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="collapsed" href="{{ route('factory-list' , ['id'=> 45]) }}">Children</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="collapsed" href="{{ route('factory-list' , ['id'=> 39]) }}">Knitwear</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="collapsed" href="{{ route('factory-list' , ['id'=> 40]) }}">Tricot</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="collapsed" href="{{ route('factory-list' , ['id'=> 41]) }}">Underwear</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="collapsed" href="{{ route('factory-list' , ['id'=> 46]) }}">Sportswear</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="collapsed" href="{{ route('factory-list' , ['id'=> 47]) }}">Ties & Gloves</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="collapsed" href="{{ route('factory-list' , ['id'=> 42]) }}">Uniforms & Safety Wear</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="nav-item">
                                        <a class="collapsed" href="{{ route('factory-list' , ['id'=> 8]) }}">Embroidery</a>
                                    </li>
                                    <li class="nav-item show_hide border-bottom">Show More..</li>
                                    <div class="spread">
                                        <li class="nav-item">
                                            <a class="collapsed" href="{{ route('factory-list' , ['id'=> 9]) }}">Labels</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="collapsed" href="{{ route('factory-list' , ['id'=> 10]) }}">Medical Cotton</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="collapsed" href="#submenu3101" data-toggle="collapse" data-target="#submenu3101">Home Textiles <i class="fa fa-chevron-down"></i></a>
                                            <div class="collapse" id="submenu3101" aria-expanded="false">
                                                <ul class="flex-column nav">
                                                    <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 48]) }}">Blankets</a></li>
                                                    <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 145]) }}">Upholestry</a></li>
                                                    <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 50]) }}">Sheets & Quilts</a></li>
                                                    <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 49]) }}">Towels</a></li>
                                                    <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 51]) }}">Others</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            <a class="collapsed" href="#submenu3102" data-toggle="collapse" data-target="#submenu3102">Carpets & Rugs <i class="fa fa-chevron-down"></i></a>
                                            <div class="collapse" id="submenu3102" aria-expanded="false">
                                                <ul class="flex-column nav">
                                                    <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 65]) }}">Woven</a></li>
                                                    <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 66]) }}">Non-woven</a></li>
                                                    <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 64]) }}">Hand-made</a></li>
                                                    <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 67]) }}">Others</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            <a class="collapsed" href="{{ route('factory-list' , ['id'=> 5]) }}">Ropes</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="collapsed" href="#submenu31021" data-toggle="collapse" data-target="#submenu31021">Others<i class="fa fa-chevron-down"></i></a>
                                            <div class="collapse" id="submenu31021" aria-expanded="false">
                                                <ul class="flex-column nav">
                                                    <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 68]) }}">Cone Winding</a></li>
                                                    <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 69]) }}">Warping</a></li>
                                                    <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 70]) }}">Sizing</a></li>
                                                    <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 71]) }}">Ginning</a></li>
                                                    <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 72]) }}">Waste Processing</a></li>
                                                    <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 73]) }}">Others</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                    </div>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h2 class="h4 card-header">Accessories</h2>
                                <ul class="nav nav-direct border flex-column mb-3">
                                    <li class="nav-item"><a href="{{ route('factory-list' , ['id'=> 143]) }}"> Ribbons</a></li>
                                    <li class="nav-item"><a href="{{ route('factory-list' , ['id'=> 27]) }}"> Buttons</a></li>
                                    <li class="nav-item">
                                        <a class="collapsed" href="#submenu31" data-toggle="collapse" data-target="#submenu31">Tag & Labels <i class="fa fa-chevron-down"></i></a>
                                        <div class="collapse" id="submenu31" aria-expanded="false">
                                            <ul class="flex-column nav">
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 78]) }}">Local</a></li>
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 79]) }}">Foreign</a></li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="nav-item"><a href="{{ route('factory-list' , ['id'=> 28]) }}"> Closures</a></li>
                                    <li class="nav-item"><a href="{{ route('factory-list' , ['id'=> 136]) }}"> Elastic</a></li>
                                    <li class="nav-item"><a href="{{ route('factory-list' , ['id'=> 29]) }}"> Packing</a></li>
                                    <li class="nav-item"><a href="{{ route('factory-list' , ['id'=> 26]) }}"> Others</a></li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h2 class="h4 card-header">Machinery</h2>
                                <ul class="nav nav-direct border flex-column mb-3">
                                    <li class="nav-item"><a href="{{ route('factory-list' , ['id'=> 20]) }}">Spinning Frames & Machinery</a></li>
                                    <li class="nav-item"><a href="{{ route('factory-list' , ['id'=> 167]) }}">Laundry Units</a></li>
                                    <li class="nav-item"><a href="{{ route('factory-list' , ['id'=> 19]) }}">Knitting Machines</a></li>
                                    <li class="nav-item"><a href="{{ route('factory-list' , ['id'=> 21]) }}">Weaving Looms</a></li>
                                    <li class="nav-item show_hide border-bottom">Show More..</li>
                                    <div class="spread">
                                        <li class="nav-item"><a href="{{ route('factory-list' , ['id'=> 18]) }}">Dyeing & Printing</a></li>
                                        <li class="nav-item"><a href="{{ route('factory-list' , ['id'=> 22]) }}">Industrial Sewing</a></li>
                                        <li class="nav-item"><a href="{{ route('factory-list' , ['id'=> 23]) }}">Ironing & Pressing</a></li>
                                        <li class="nav-item"><a href="{{ route('factory-list' , ['id'=> 17]) }}">Testing & Quality Control</a></li>
                                        <li class="nav-item"><a href="{{ route('factory-list' , ['id'=> 24]) }}">Speciality Machines</a></li>
                                    </div>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h2 class="h4 card-header">Services</h2>
                                <ul class="nav nav-direct border flex-column mb-3">
                                    <li class="nav-item">
                                        <a class="collapsed" href="#submenu31231" data-toggle="collapse" data-target="#submenu31231">Organizations<i class="fa fa-chevron-down"></i></a>
                                        <div class="collapse" id="submenu31231" aria-expanded="false">
                                            <ul class="flex-column nav">
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 88]) }}">Textile Industry</a></li>
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 89]) }}">Trade Associations</a></li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="nav-item">
                                        <a class="collapsed" href="#submenu31232" data-toggle="collapse" data-target="#submenu31232">Publications<i class="fa fa-chevron-down"></i></a>
                                        <div class="collapse" id="submenu31232" aria-expanded="false">
                                            <ul class="flex-column nav">
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 161]) }}">Textile Magazines</a></li>
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 162]) }}">Periodicals</a></li>
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 163]) }}">Journals</a></li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="nav-item">
                                        <a class="collapsed" href="#submenu31233" data-toggle="collapse" data-target="#submenu31233">Consultants<i class="fa fa-chevron-down"></i></a>
                                        <div class="collapse" id="submenu31233" aria-expanded="false">
                                            <ul class="flex-column nav">
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 152]) }}">Spinning</a></li>
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 153]) }}">Weaving</a></li>
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 154]) }}">Confection</a></li>
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 155]) }}">Dyeing</a></li>
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 156]) }}">Managemnet</a></li>
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 157]) }}">Marketing</a></li>
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 158]) }}">Finance</a></li>
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 159]) }}">Human Resources</a></li>
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 160]) }}">Information Technology</a></li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="nav-item">
                                        <a class="collapsed" href="#submenu31234" data-toggle="collapse" data-target="#submenu31234">Online Services<i class="fa fa-chevron-down"></i></a>
                                        <div class="collapse" id="submenu31234" aria-expanded="false">
                                            <ul class="flex-column nav">
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 165]) }}">E-shops</a></li>
                                                <li class="nav-item"><a class="nav-link" href="{{ route('factory-list' , ['id'=> 166]) }}">Online Portals</a></li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="nav-item show_hide border-bottom">Show More..</li>
                                    <div class="spread">
                                        <li class="nav-item"><a href="{{ route('factory-list' , ['id'=> 33]) }}">Inspection & Quality Control Assurance</a></li>
                                        <li class="nav-item"><a href="{{ route('factory-list' , ['id'=> 38]) }}">Software</a></li>
                                        <li class="nav-item">
                                            <a class="collapsed" href="#submenu202" data-toggle="collapse" data-target="#submenu202">Imports <i class="fa fa-chevron-down"></i></a>
                                            <div class="collapse" id="submenu202" aria-expanded="false">
                                                <ul class="flex-column nav">
                                                    <li class="nav-item">
                                                        <a class="nav-link collapsed" href="#submenu202sub202" data-toggle="collapse" data-target="#submenu202sub202"> Fabrics <i class="fa fa-chevron-down"></i></a>
                                                        <div class="collapse" id="submenu202sub202" aria-expanded="false">
                                                            <ul class="flex-column nav">
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="{{ route('factory-list' , ['id'=> 123]) }}"> Woven </a>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="{{ route('factory-list' , ['id'=> 124]) }}"> Knitted </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('factory-list' , ['id'=> 146]) }}">Garments</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('factory-list' , ['id'=> 147]) }}">Home Textiles</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('factory-list' , ['id'=> 148]) }}">Trim</a>
                                                    </li>
                                                    
                                                    <li class="nav-item">
                                                        <a class="nav-link collapsed" href="#submenu313sub3135" data-toggle="collapse" data-target="#submenu313sub3135">Filaments<i class="fa fa-chevron-down"></i></a>
                                                        <div class="collapse" id="submenu313sub3135" aria-expanded="false">
                                                            <ul class="flex-column nav">
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="{{ route('factory-list' , ['id'=> 117]) }}"> Man-made </a>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="{{ route('factory-list' , ['id'=> 118]) }}"> Natural </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link collapsed" href="#submenu313sub3136" data-toggle="collapse" data-target="#submenu313sub3136">Yarn<i class="fa fa-chevron-down"></i></a>
                                                        <div class="collapse" id="submenu313sub3136" aria-expanded="false">
                                                            <ul class="flex-column nav">
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="{{ route('factory-list' , ['id'=> 119]) }}"> Man-made </a>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="{{ route('factory-list' , ['id'=> 120]) }}"> Natural </a>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="{{ route('factory-list' , ['id'=> 121]) }}"> Lycra </a>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="{{ route('factory-list' , ['id'=> 122]) }}"> Sewing Threads </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link collapsed" href="{{ route('factory-list' , ['id'=> 77]) }}">Dyeing & Finishing Chemicals</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            <a class="collapsed" href="{{ route('factory-list' , ['id'=> 37]) }}"> Export Agents </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="collapsed" href="#submenu323sub3237" data-toggle="collapse" data-target="#submenu323sub3237">Finance<i class="fa fa-chevron-down"></i></a>
                                            <div class="collapse" id="submenu323sub3237" aria-expanded="false">
                                                <ul class="flex-column nav">
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('factory-list' , ['id'=> 83]) }}"> Banks </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('factory-list' , ['id'=> 84]) }}"> Leasing Companies </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('factory-list' , ['id'=> 85]) }}"> Aid Programs </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            <a class="collapsed" href="#submenu323sub32318" data-toggle="collapse" data-target="#submenu323sub32318">Insurance Firms<i class="fa fa-chevron-down"></i></a>
                                            <div class="collapse" id="submenu323sub32318" aria-expanded="false">
                                                <ul class="flex-column nav">
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('factory-list' , ['id'=> 86]) }}"> Life </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('factory-list' , ['id'=> 87]) }}"> Property </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            <a class="collapsed" href="#submenu323sub32329" data-toggle="collapse" data-target="#submenu323sub32329">Transport & Shipping<i class="fa fa-chevron-down"></i></a>
                                            <div class="collapse" id="submenu323sub32329" aria-expanded="false">
                                                <ul class="flex-column nav">
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('factory-list' , ['id'=> 80]) }}"> Freight & Cargo </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('factory-list' , ['id'=> 81]) }}"> Shipping Forwarders </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('factory-list' , ['id'=> 82]) }}"> Couriers </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('factory-list' , ['id'=> 149]) }}"> Logistics </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            <a class="collapsed" href="#submenu323sub323201" data-toggle="collapse" data-target="#submenu323sub323201">Travel<i class="fa fa-chevron-down"></i></a>
                                            <div class="collapse" id="submenu323sub323201" aria-expanded="false">
                                                <ul class="flex-column nav">
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('factory-list' , ['id'=> 90]) }}"> Airlines </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('factory-list' , ['id'=> 91]) }}"> Hotels </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('factory-list' , ['id'=> 92]) }}"> Car Rentals </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('factory-list' , ['id'=> 93]) }}"> Travel Agents </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                    </div>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="box-white mb-3">
                        <div class="card-header mb-3">
                            <h3 class="h5 mb-4 pt-3 text-center font-weight-bold">QUICK FACTORY SEARCH</h3>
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
                        @foreach($ads as $ad)
                        @if($ad->size == '500 X 535' && $ad->position == 'Right')
                            <img src="{{asset('public/images/advertising/'.$ad->image)}}" class="img-fluid border-r d-block mb-3 ad-direct sm-h-auto" alt="">
                        @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@include('site.pages.directory.scripts')