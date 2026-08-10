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
    <div class="page-tittle my-2 bg-gray py-3">
        <div class="container-fluid">
            <ul class="list-inline m-0">
                <li class="list-inline-item"><a href="{{route('welcome')}}">Home</a></li>
                <li class="list-inline-item"><span>/</span></li>
                <li class="list-inline-item text-black-50">New User Registration </li>
            </ul>
        </div>
    </div>

    <div class="register-inner p-color py-5">
        <div class="container-fluid">
            <div class="row">
            	<div class="col-md-6 offset-md-3">
                    <div class="box-white p-posti">
                        <h1 class="h3 text-center pb-3">Sign Up For Egytex</h1>
                        <form method="POST" action="{{route('new.user')}}" class="contact-form w-100">
                        @csrf
                            <div class="row gy-4">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" placeholder="Full Name*" name="name" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" placeholder=" E-mail*" name="email" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        
                                        <input type="password" class="form-control" placeholder="Password" id="password" name="password">
                                        <i class="fa fa-eye bi-eye" id="togglePassword"></i>
                                        <label id="message1" style="color:red;"></label>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        
                                        <input type="password" class="form-control" placeholder="Confirm Password" name="confirm" id="confirm_password">
                                        <i class="fa fa-eye bi-eye" id="togglePassword2"></i>
                                        <label id="message2" style="color:red;"></label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="text" class="form-control" placeholder="Address*" name="address" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" placeholder="City*" name="city" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" placeholder="State*" name="state" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <select class="form-control" name="country" required>
                                            <option>Select Country</option>
                                            @foreach($countries as $country)
                                                <option value="{{$country->id}}">{{$country->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" placeholder="Website" name="website">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" placeholder="Mobile*" name="mobile" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" placeholder="Phone*" name="phone">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" placeholder="Fax" name="fax">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-check text-left pr-4">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck11">
                                        <label class="form-check-label color-navy" for="exampleCheck11">Subscribe to Newsletter</label>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Company Name*</label>
                                        <input type="text" class="form-control" placeholder="Company Name*" name="company" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Select Category*</label>
                                        <select class="form-control" name="business" required>	
                                            <option> </option>
                                        	<option value="garment-manufacturer">Garment-Manufacturer</option>
                                        	<option value="garment-importer">Garment-Importer</option>
                                        	<option value="garment-buyinghouse">Garment-Buying House</option>
                                        	<option value="garment-stocklot">Garment-Stocklot Dealer</option>
                                        	<option value="fabrics-manufacturer">Fabrics-Manufacturer</option>
                                        
                                        	<option value="fabrics-importer">Fabrics-Importer</option>
                                        	<option value="fabrics-buyinghouse">Fabrics-Buying House</option>
                                        	<option value="fabrics-stocklot">Fabrics-Stocklot Dealer</option>
                                        	<option value="fibre-manufacturer">Fibre-Manufacturer</option>
                                        	<option value="fibre-importer">Fibre-Importer</option>
                                        	<option value="fibre-buyinghouse">Fibre-Buying House</option>
                                        
                                        	<option value="accessory-manufacturer">Accessories-Manufacturer</option>
                                        	<option value="accessory-importer">Accessories-Importer</option>
                                        	<option value="accessory-dealer">Accessories-Dealer</option>
                                        	<option value="machinery-manufacturer">Machinery-Manufacturer</option>
                                        	<option value="machinery-importer">Machinery-Importer</option>
                                        	<option value="machinery-dealer">Machinery-Dealer</option>
                                        
                                        	<option value="equipment-manufacturer">Equipment-Manufacturer</option>
                                        	<option value="equipment-importer">Equipment-Importer</option>
                                        	<option value="equipment-dealer">Equipment-Dealer</option>
                                        	<option value="trims-manufacturer">Trims-Manufacturer</option>
                                        	<option value="trims-importer">Trims-Importer</option>
                                        	<option value="trims-dealer">Trims-Dealer</option>
                                        
                                        	<option value="yarn-manufacturer">Yarn-Manufacturer</option>
                                        	<option value="yarn-importer">Yarn-Importer</option>
                                        	<option value="Yarn-Buying House">Yarn-Buying House</option>
                                        	<option value="Dyes-Manufacturer">Dyes-Manufacturer</option>
                                        	<option value="Dyes-Importer">Dyes-Importer</option>
                                        	<option value="Dyes-Dealer">Dyes-Dealer</option>
                                        
                                        	<option value="Garment-Consultant">Garment-Consultant</option>
                                        	<option value="Texile-Consultant">Texile-Consultant</option>
                                        	<option value="Finance-Consultant">Finance-Consultant</option>
                                        	<option value="Custom-Consultant">Custom-Consultant</option>
                                        	<option value="Shipping-Carrier">Shipping-Carrier</option>
                                        	<option value="Shipping-Company">Shipping-Company</option>
                                        
                                        	<option value="Courier-Company">Courier-Company</option>
                                        	<option value="Logistics-Warehousing">Logistics-Warehousing</option>
                                        	<option value="Software-IT-Services">Software-IT-Services</option>
                                        	<option value="JobWork">JobWork</option>
                                        	<option value="Inspection-Service">Inspection-Service</option>
                                        	<option value="Laundry-Unit">Laundry-Unit</option>
                                        
                                        	<option value="Agents-Brokers">Agents-Brokers</option>
                                        	<option value="Trade Organisations">Trade Organisations</option>
                                        	<option value="Fashion and Image Management">Fashion and Image Management</option>
                                        	<option value="Packaging">Packaging</option>
                                        	<option value="E-shops Online Portals">E-shops Online Portals</option>
                                        	</select>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <textarea class="form-control" placeholder="Product of Interest" name="products" required></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck55" required>
                                        <label class="form-check-label text-black" for="exampleCheck55">I agree to the Terms & Conditions</a> of www.egytex.com</label>
                                      </div>
                                </div>
                            </div>
                            <button type="submit" id="submit" class="btn btn-primary m-auto w-75 f-18 d-block">Sign Up</button>
                          </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@include('site.pages.register.scripts')