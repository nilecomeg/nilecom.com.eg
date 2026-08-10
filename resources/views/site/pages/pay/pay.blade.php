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
                                                        <td>العنوان :</td>
                                                        <td>
                                                            {{$order->user->address}}
                                                        </td>
                                                    </tr>
                                                    @foreach($order->products as $product)
                                                    <tr>
                                                        <td>{{$product->pivot->quantity}} | {{$product->translate('ar', true)->name}} | المقاس: {{$product->pivot->size}}</td>
                                                        <td>: {{$loop->index +1}} المنتج</td>
                                                    </tr>
                                                    @endforeach
                                                    <tr>
                                                        <td>المجموع الفرعي :</td>
                                                        <td>{{ $order->subtotal}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>الضرائب:</td>
                                                        <td>{{$order->tax}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>المجوع الكلي:</td>
                                                        <td>{{ $order->total}}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div><br><br>
                            <div class="row">
                                <div class="col-lg-12 paymentdiv">
                                    <div class="pull-left"><a href="{{route('products')}}" class="btn btn-outline-primary"><span>مواصلة التسوق</span></a></div>
                                    <!--<input type="button" value="إدفع" onclick="Checkout.showPaymentPage();"  class="btn btn-oblong btn-outline-primary mg-b-10"/>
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
        </section>

        <section class="small-section pt">
            
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 offset-md-3">
                            <div class="review-section" id="printableArea">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="cart-thead">
                                            <tr class="cart-tr">
                                                <th class="cart-th">Order Details</th>
                                                <th class="cart-th"> </th>
                                            </tr>
                                        </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="cart-td">Name :</td>
                                                        <td class="cart-td">{{$order->user->name}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="cart-td">Address :</td>
                                                        <td class="cart-td">
                                                            {{$order->user->address}}
                                                        </td>
                                                    </tr>
                                                    @foreach($order->products as $product)
                                                    <tr>
                                                        <td class="cart-td">Product {{$loop->index +1}} :</td>
                                                        <td class="cart-td">{{$product->pivot->quantity}} | {{$product->translate('en', true)->name}} | Size: {{$product->pivot->size}}</td>
                                                    </tr>
                                                    @endforeach
                                                    <tr>
                                                        <td class="cart-td">Subtotal :</td>
                                                        <td class="cart-td"> {{ $order->subtotal}} </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="cart-td">Vat:</td>
                                                        <td class="cart-td">{{$order->tax}}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="cart-td">Total:</td>
                                                        <td class="cart-td">{{ $order->total}}</td>
                                                    </tr>
                                                </tbody>
                                    </table>
                                </div>
                                <div class="col-lg-6 offset-md-4">
                                    <!--<input type="button" value="Pay with Lightbox" onclick="Checkout.showLightbox();" />-->
                                    <div class="pull-left"><a href="{{route('products')}}" class="btn btn-outline-primary"><span>Continue Shopping</span></a></div>
                                    <!--<input type="button" value="Pay" onclick="Checkout.showPaymentPage();"  class="btn btn-oblong btn-outline-primary mg-b-10"/>-->
                                    <!--<input type="button" value="Pay" onclick="Checkout.showPaymentPage();"  class="btn btn-oblong btn-outline-primary mg-b-10"/>
                                    <!--<input type="button" value="Pay with Payment Page" onclick="Checkout.showPaymentPage();"  class="btn btn-oblong btn-outline-primary mg-b-10"/>
                                    <form method="post" action="https://test-nbe.gateway.mastercard.com/api/page/version/61/pay">
                                        <input type="hidden" name="operation" value="Purchase"/>
                                        <input type="hidden" name="merchant" value="EGPTEST1"/>
                                        <input type="hidden" name="order.id" value="{{$order->id}}"/>
                                        <input type="hidden" name="order.amount" value="{{$order->total}}"/>
                                        <input type="hidden" name="order.currency" value="EGP"/>
                                        <input type="hidden" name="order.description" value="The order number : {{$order->id}}"/>
                                        <input type="hidden" name="interaction.merchant.name" value="{{$order->user->name}}"/>
                                        <input type="hidden" name="interaction.cancelUrl" value="https://HUE.online/"/>
                                        <input type="hidden" name="interaction.returnUrl" value="https://HUE.online/success/{{$order->id}}"/>
                                        <button type="submit" value="Checkout" class="btn btn-oblong btn-outline-primary mg-b-10"><i class="fa fa-card"></i> Payment</button>
                                    </form>-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            
        </section>
        @endif
@endsection
@include('site.pages.pay.scripts')