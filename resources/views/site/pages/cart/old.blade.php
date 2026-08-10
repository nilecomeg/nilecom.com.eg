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
                        <div class="col-lg-6 offset-md-3">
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
                                                    @if($order->code != null)
                                                    <tr>
                                                        
                                                        <td>الخصم :</td>
                                                        @if($order->code->amount != null)
                                                        <td>ج.م {{$order->code->amount}}</td>
                                                        @elseif($order->code->percentage != null)
                                                        <td>{{$order->code->percentage}}%</td>
                                                        @endif
                                                    </tr>
                                                    @endif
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
                            <div class="row">
                                <div class="col-lg-12 paymentdiv">
                                    <a id="print" onclick="printDiv('printableArea')" class="btn btn-oblong btn-outline-primary mg-b-10 printbtn"><i class="fa fa-print"></i> إطبع</a>
                                    <input type="button" value="إدفع" onclick="Checkout.showLightbox();"  class="btn btn-oblong btn-outline-primary mg-b-10"/>
                                    <!--<input type="button" value="إدفع" onclick="Checkout.showPaymentPage();"  class="btn btn-oblong btn-outline-primary mg-b-10"/>
                                    <form method="post" action="https://test-nbe.gateway.mastercard.com/api/page/version/57/pay">
                                        <input type="hidden" name="operation" value="Purchase"/>
                                        <input type="hidden" name="merchant" value="EGPTEST1"/>
                                        <input type="hidden" name="order.id" value="{{$order->id}}"/>
                                        <input type="hidden" name="order.amount" value="{{$order->total}}"/>
                                        <input type="hidden" name="order.currency" value="EGP"/>
                                        <input type="hidden" name="order.description" value="37 Blue Widgets"/>
                                        <input type="hidden" name="interaction.merchant.name" value="{{$order->user->name}}"/>
                                        <input type="hidden" name="interaction.cancelUrl" value="http://127.0.0.1:8000/"/>
                                        <button type="submit" value="Checkout" class="btn btn-oblong btn-outline-primary mg-b-10"><i class="fa fa-card"></i> Pay</button>
                                    </form>-->
                                </div>
                            </div>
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
                        <div class="col-lg-6 offset-md-3">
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
                            <div class="row">
                                <div class="col-lg-12 paymentdiv">
                                    <!--<input type="button" value="Pay with Lightbox" onclick="Checkout.showLightbox();" />-->
                                    <a id="print" onclick="printDiv('printableArea')" class="btn btn-oblong btn-outline-primary mg-b-10 printbtn"><i class="fa fa-print"></i> Print</a>
                                    <!--<input type="button" value="Pay" onclick="Checkout.showPaymentPage();"  class="btn btn-oblong btn-outline-primary mg-b-10"/>-->
                                    <input type="button" value="Pay" onclick="Checkout.showLightbox();"  class="btn btn-oblong btn-outline-primary mg-b-10"/>
                                    <!--<form method="post" action="https://test-nbe.gateway.mastercard.com/api/page/version/57/pay">
                                        <input type="hidden" name="operation" value="Purchase"/>
                                        <input type="hidden" name="merchant" value="EGPTEST1"/>
                                        <input type="hidden" name="order.id" value="{{$order->id}}"/>
                                        <input type="hidden" name="order.amount" value="{{$order->total}}"/>
                                        <input type="hidden" name="order.currency" value="EGP"/>
                                        <input type="hidden" name="order.description" value="37 Blue Widgets"/>
                                        <input type="hidden" name="interaction.merchant.name" value="{{$order->user->name}}"/>
                                        <input type="hidden" name="interaction.cancelUrl" value="http://127.0.0.1:8000/"/>
                                        <button type="submit" value="Checkout" class="btn btn-oblong btn-outline-primary mg-b-10"><i class="fa fa-card"></i> Pay</button>
                                    </form>-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            
        </section>
        @endif
@endsection
@include('site.pages.cart.scripts')