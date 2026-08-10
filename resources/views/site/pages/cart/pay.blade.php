@extends('site.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@if(Config::get('app.locale') == 'ar')
    @section('title','تفاصيل الدفع | HUE')
@elseif(Config::get('app.locale') == 'en')
    @section('title','Checkout | HUE')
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
                    <h3>تفاصيل الدفع</h3>
                    <ul>
                        <li><a href="{{route('welcome')}}" title="">الرئيسية</a></li>
                        <li><span>></span></li>
                        <li><span>تفاصيل الدفع</span></li>
                    </ul>
                </div>
            </div>
            <div class="bottom-shape-holder">
                <svg viewBox="0 0 800 200" style="enable-background:new 0 0 800 200;" preserveAspectRatio="none">
                    <path id="bottom-path" class="white" d="M0,200c0,0,-8.210653634792967 -58.554665664214845,17.78934636520703 -56.554665664214845s39.659992481611326,37.765319299007814,70.65999248161133,35.765319299007814s63.32799398528906,-37.07329072913085,120.32799398528905,-36.07329072913085s37.2466942340918 25.611938349212885,113.2466942340918 16.611938349212885s87.57068370834766,-28.053268173964838,160.57068370834764,-33.05326817396484s156.90528922545312 24.803966919089838,203.90528922545312 31.803966919089838S796,129,800,100c0,54,0,100,0,100H0z"></path>
                </svg>
            </div>
        </section>

        <section class="small-section pt">
            
                <div class="container">
                    <div class="row">
                        <div class="col-lg-7">
                            <div class="product_img_scroll" data-sticky_column="">
                                <div class="review-section">
                                    <div class="review_box">
                                        <div class="title-top">
                                            <h5>طرق الدفع</h5>
                                        </div>
                                        <div class="flight_detail payment-gateway">
                                            <div class="accordion" id="accordionExample">
                                                <div class="card">
                                                    <div class="card-header" id="h_one">
                                                        <div class="btn btn-link" data-toggle="collapse" data-target="#one" aria-expanded="true">
                                                            <label for="r_one">
                                                                <input class="radio_animated ml-0" type="radio" id="r_one" name="occupation" value="Working" required="">
                                                                ماستر كارد / فيزا
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div id="one" class="collapse" aria-labelledby="h_one" data-parent="#accordionExample">
                                                        <div class="card-body" style="padding: 0;  margin: 0;">
                                                            <iframe id="cardpaymentframe" width="100%" height="680px; border-width:0px;" src="https://accept.paymobsolutions.com/api/acceptance/iframes/74319?payment_token={{$order->session_id}}"></iframe>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card">
                                                    <div class="card-header" id="h_two">
                                                        <div class="btn btn-link collapsed" data-toggle="collapse" data-target="#two" aria-expanded="false" aria-controls="two">
                                                            <label for="r_two">
                                                                <input class="radio_animated ml-0" type="radio" id="r_two" name="occupation" value="Working" required="">  ادفع عن طريق أمان، مصاري، او ممكن
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div id="two" class="collapse" aria-labelledby="h_two" data-parent="#accordionExample">
                                                        <div class="card-body">
                                                            <!-- FawryPay Checkout Button -->
                                                            <button onclick="kioskFun()" class="btn-link">
                                                                <div class="row">
                                                                    <div class="col-lg-4"><img width="100px" src="https://www.webusegypt.com/user/images/aman.png"></div>
                                                                    <div class="col-lg-4"><img width="100px" src="https://www.webusegypt.com/user/images/masary.png"></div>
                                                                    <div class="col-lg-4"><img width="100px" src="https://www.webusegypt.com/user/images/momken.png"></div>
                                                                </div>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="review-section" id="printableArea">
                                <div class="review_box">
                                    <div class="title-top">
                                        <h5>ملخص الحجز</h5>
                                    </div>
                                    <div class="flight_detail">
                                        <div class="summery_box">
                                            <table class="table table-borderless">
                                                <tbody>
                                                    <tr>
                                                        <td>الإسم :</td>
                                                        <td id="first_name">{{$order->user->name}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>التفاصيل :</td>
                                                        <td>
                                                            {{$order->trip->city1->translate(app()->getLocale(), true)->name}} &gt; {{$order->trip->city2->translate(app()->getLocale(), true)->name}}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>نقطة التجمع :</td>
                                                        <td>{{ $order->station1->translate(app()->getLocale(), true)->name}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>وقت التجمع:</td>
                                                        <td>{{$order->trip->date}} - {{$order->trip->time}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>نقطة الوصول:</td>
                                                        <td>{{ $order->station2->translate(app()->getLocale(), true)->name}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>نوع العربة:</td>
                                                        <td>{{$order->trip->category}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>الكراسي: </td>
                                                        <td>{{$order->seats}}</td>
                                                    </tr>
                                                </tbody>
                                                 <tfoot style="color: #d0314b;">
                                                    <tr>
                                                        <td>إجمالي :</td>
                                                        <td id="first_name">ج.م {{$order->total}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>الخصم :</td>
                                                        @if($order->code->amount != null)
                                                        <td>ج.م {{$order->code->amount}}</td>
                                                        @elseif($order->code->percentage != null)
                                                        <td>{{$order->code->percentage}}%</td>
                                                        @endif
                                                    </tr>
                                                    <tr>
                                                        <td>المجموع الفرعي :</td>
                                                        <td>ج.م {{$order->trip->price}}</td>
                                                    </tr>
                                                    @if($order->special_addon > 0)
                                                        <tr>
                                                            <td>حجز خاص :</td>
                                                            <td>ج.م {{$order->special_addon}}</td>
                                                        </tr>
                                                    @endif
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div><br><br>
                            <button id="print"  onclick="printDiv('printableArea')" class="btn btn-oblong btn-outline-primary mg-b-10"><i class="fa fa-print"></i> إطبع</button>
                        </div>
                    </div>
                </div>
            
        </section>
        @elseif(Config::get('app.locale') == 'en')
        <section class="pager-sec bfr">
            <div class="container">
                <div class="pager-sec-details">
                    <h3>Checkout</h3>
                    <ul>
                        <li><a href="{{route('welcome')}}" title="">Home</a></li>
                        <li><span>Checkout</span></li>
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

        <section class="small-section pt">
            
                <div class="container">
                    <div class="row">
                        <div class="col-lg-7">
                            <div class="product_img_scroll" data-sticky_column="">
                                <div class="review-section">
                                    <div class="review_box">
                                        <div class="title-top">
                                            <h5>Payment options</h5>
                                        </div>
                                        <div class="flight_detail payment-gateway">
                                            <div class="accordion" id="accordionExample">
                                                <div class="accordion" id="accordionExample">
                                                <div class="card">
                                                    <div class="card-header" id="h_one">
                                                        <div class="btn btn-link" data-toggle="collapse" data-target="#one" aria-expanded="true">
                                                            <label for="r_one">
                                                                <input class="radio_animated ml-0" type="radio" id="r_one" name="occupation" value="Working" required="">
                                                                Visa/Master Card
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div id="one" class="collapse" aria-labelledby="h_one" data-parent="#accordionExample">
                                                        <div class="card-body" style="padding: 0;  margin: 0;">
                                                            <iframe id="cardpaymentframe" width="100%" height="680px; border-width:0px;" src="https://accept.paymobsolutions.com/api/acceptance/iframes/74319?payment_token={{$order->session_id}}"></iframe>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card">
                                                    <div class="card-header" id="h_two">
                                                        <div class="btn btn-link collapsed" data-toggle="collapse" data-target="#two" aria-expanded="false" aria-controls="two">
                                                            <label for="r_two">
                                                                <input class="radio_animated ml-0" type="radio" id="r_two" name="occupation" value="Working" required="">   Pay with Aman, Masary or Momken
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div id="two" class="collapse" aria-labelledby="h_two" data-parent="#accordionExample">
                                                        <div class="card-body">
                                                            <!-- FawryPay Checkout Button -->
                                                            <button onclick="kioskFun()" class="btn-link">
                                                                <div class="row">
                                                                    <div class="col-lg-4"><img width="100px" src="https://www.webusegypt.com/user/images/aman.png"></div>
                                                                    <div class="col-lg-4"><img width="100px" src="https://www.webusegypt.com/user/images/masary.png"></div>
                                                                    <div class="col-lg-4"><img width="100px" src="https://www.webusegypt.com/user/images/momken.png"></div>
                                                                </div>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="review-section" id="printableArea">
                                <div class="review_box">
                                    <div class="title-top">
                                        <h5>Booking Summery</h5>
                                    </div>
                                    <div class="flight_detail">
                                        <div class="summery_box">
                                            <table class="table table-borderless">
                                                <tbody>
                                                    <tr>
                                                        <td>Name :</td>
                                                        <td id="first_name">{{$order->user->name}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Details :</td>
                                                        <td>
                                                            {{$order->trip->city1->translate(app()->getLocale(), true)->name}} &gt; {{$order->trip->city2->translate(app()->getLocale(), true)->name}}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Pickup :</td>
                                                        <td> {{ $order->station1->translate(app()->getLocale(), true)->name}} </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Pickup date:</td>
                                                        <td>{{$order->trip->date}} - {{$order->trip->time}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Drop Off:</td>
                                                        <td>{{ $order->station2->translate(app()->getLocale(), true)->name}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Bus Category:</td>
                                                        <td>{{$order->trip->category}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Seats: </td>
                                                        <td>{{$order->seats}}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="grand_total">
                                                <h5>Total: <span>EGP {{$order->total}}</span></h5>
                                                @if($order->code_id != null)
                                                <h5>Discount: 
                                                    @if($order->code->amount != null)
                                                    <span>EGP {{$order->code->amount}}</span>
                                                    @elseif($order->code->percentage != null)
                                                    <span>{{$order->code->percentage}}%</span>
                                                    @endif
                                                </h5> 
                                                @endif
                                                <h5>Subtotal: <span>EGP {{$order->trip->price}}</span></h5>
                                                @if($order->special_addon > 0)<h5>Special Booking: <span>EGP {{$order->special_addon}}</span></h5>@endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div><br><br>
                            <button id="print" onclick="printDiv('printableArea')" class="btn btn-oblong btn-outline-primary mg-b-10"><i class="fa fa-print"></i> Print</button>
                        </div>
                    </div>
                </div>
            
        </section>
        @endif
@endsection
@include('site.pages.cart.scripts')