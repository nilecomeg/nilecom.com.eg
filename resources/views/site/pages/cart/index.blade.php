@extends('site.layouts.master')
@section('meta')
    @if(Config::get('app.locale') == 'ar')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="HUE">
    <meta property="og:image" content="{{asset('vendors/site/EN/images/seo.png')}}">
    <meta name="description" content="هنالك العديد من الأنواع المتوفرة لنصوص لوريم إيبسوم، ولكن الغالبية تم تعديلها بشكل ما عبر إدخال بعض النوادر أو الكلمات العشوائية إلى النص. إن كنت تريد أن تستخدم نص لوريم إيبسوم ما، عليك أن تتحقق أولاً أن ليس هناك أي كلمات أو
                                عبارات محرجة أو غير لائقة مخبأة في هذا النص.">
    @elseif(Config::get('app.locale') == 'en')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="HUE">
    <meta property="og:image" content="{{asset('vendors/site/EN/images/seo.png')}}">
    <meta name="description" content="Nam nec tellus a odio tincidunt auctor a ornare odio. Sed non mauris vitae erat consequat auctor eu in elit. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos.">
    @endif
@endsection
@if(Config::get('app.locale') == 'ar')
    @section('title','عربة التسوق | HUE')
@elseif(Config::get('app.locale') == 'en')
    @section('title','Shopping Cart | HUE')
@endif
@section('styles')
    @if(Config::get('app.locale') == 'ar')
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/slick.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/slick-theme.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/responsive.css')}}">
        <link href="{{asset('vendors/site/AR/css/swiper.css')}}" rel="stylesheet">
        <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    @elseif(Config::get('app.locale') == 'en')
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/slick.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/slick-theme.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/responsive.css')}}">
        <link href="{{asset('vendors/site/EN/css/swiper.css')}}" rel="stylesheet">
        <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    @endif
@endsection
@section('content')
        @if(Config::get('app.locale') == 'ar')
        <section class="pager-sec bfr">
            <div class="container">
                <div class="pager-sec-details">
                    <h3>سلة المشتريات</h3>
                    <ul>
                        <li><a href="{{route('welcome')}}" title="">الرئيسية</a></li>
                        <li><span>سلة المشتريات</span></li>
                    </ul>
                </div>
                <!--pager-sec-details end-->
            </div>
        </section>
        
        <section class="page-main-content section-padding">
            <div class="container">
                <div class="cart-page">
                    <div class="row">
                        <div class="col-lg-8">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="cart-thead">
                                            <tr class="cart-tr">
                                                <th class="cart-th">الصورة</th>
                                                <th class="cart-th">اسم المنتج</th>
                                                <th class="cart-th">الكمية | المقاس</th>
                                                <th class="cart-th">سعر القطعة</th>
                                                <th class="cart-th">الإجمالي</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($cart as $c)
                                            <tr>
                                                <td class="cart-td">
                                                    <a href="{{ route('product' , ['id' => $c->weight]) }}"><img class="td-img" src="{{asset('public/images/products/'.$c->options->description)}}" alt="{{$c->options->description}}" title="Cropped light sweat shirt SS21"></a>
                                                </td>
                                                <td class="cart-td">{{$c->name}}</td>
                                                <td class="cart-td">
                                                    <div class="input-group btn-block">
                                                        <span class="input-group-btn">
                                                            
                                                            <form class="update_form" method="post" id="update_product_{{$c->id}}">
                                                                @csrf
                                                                <input type="hidden" name="rowId" value="{{$c->rowId}}">
                                                                <input type="hidden" name="description" value="{{$c->options->description}}">
                                                                <div class="stepper"><input type="number" name="quantity" value="{{$c->qty}}" size="1" class="cart-input"></div>
                                                                <div class="stepper">
                                                                    <select class="cart-input" name="size" style="width:70px;" required>
                                                                        @foreach($sizes as $size)
                                                                          <option value="{{$size->name}}" @if($c->options->size == $size->name) selected @endif>{{$size->name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <button type="submit" data-toggle="tooltip" title="" class="btn btn-outline-primary w-40" data-original-title="Update"><i class="fa fa-refresh"></i></button>
                                                                <a href="{{ route('remove-from-cart' , ['id' => $c->rowId]) }}" data-toggle="tooltip" title="" class="btn btn-outline-primary w-40" data-original-title="Remove"><i class="fa fa-times-circle"></i></a>
                                                            </form>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td class="cart-td">L.E {{$c->price}}</td>
                                                <td class="cart-td">L.E {{$c->price*$c->qty}}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="cart-bottom">
                                <div class="panels-total">
                                    <div class="row cart-total">
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <td><strong>المجموع الفرعي:</strong></td>
                                                    <td>L.E {{$subtotal}}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>الإجمالي:</strong></td>
                                                    <td>L.E {{$total}}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>الضرائب:</strong></td>
                                                    <td>L.E {{$tax}}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>يتم التوصيل في خلال </strong></td>
                                                    <td>{{$about->translate('ar', true)->shipping}}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="buttons clearfix">
                                    <div class="pull-left"><a href="{{route('products')}}" class="btn btn-outline-primary"><span>مواصلة التسوق</span></a></div>
                                    @auth
                                    <div class="pull-right">
                                        <form id="checkout" method="post">
                                            {{ csrf_field() }}
                                            @foreach($cart as $c)
                                            <input type="hidden" value="{{$c->weight}}" name="product_{{$c->weight}}">
                                            <input type="hidden" name="quantity_{{$c->weight}}" value="{{$c->qty}}">
                                            <input type="hidden" name="size_{{$c->weight}}" value="{{$c->options->size}}">
                                            @endforeach
                                            <input type="hidden" value="{{$tax}}" name="tax">
                                            <input type="hidden" value="{{$subtotal}}" name="subtotal">
                                            <input type="hidden" value="{{$total}}" name="total">
                                            <button type="submit" class="btn btn-outline-primary"><span>ادفع</span></button>
                                        </form>
                                    </div>
                                    @else
                                    <div class="pull-right">
                                        <a href="#" class="nav-link"><i class="la la-sign-in"></i><span><b class="signin-op">تسجيل الدخول</b> | <b class="reg-op">حساب جديد</b></span></a>
                                    </div>
                                    @endauth
                                </div>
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
                    <h3>Shopping Cart</h3>
                    <ul>
                        <li><a href="{{route('welcome')}}" title="">Home</a></li>
                        <li><span>Shopping Cart</span></li>
                    </ul>
                </div>
                <!--pager-sec-details end-->
            </div>
        </section>
        
        <section class="page-main-content section-padding">
            <div class="container">
                <div class="cart-page">
                    <div class="row">
                        <div class="col-lg-8">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="cart-thead">
                                            <tr class="cart-tr">
                                                <th class="cart-th">Image</th>
                                                <th class="cart-th">Product Name</th>
                                                <th class="cart-th">Quantity | Size</th>
                                                <th class="cart-th">Unit Price</th>
                                                <th class="cart-th">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($cart as $c)
                                            <tr>
                                                <td class="cart-td">
                                                    <a href="{{ route('product' , ['id' => $c->weight]) }}"><img class="td-img" src="{{asset('public/images/products/'.$c->options->description)}}" alt="{{$c->options->description}}" title="Cropped light sweat shirt SS21"></a>
                                                </td>
                                                <td class="cart-td">{{$c->name}}</td>
                                                <td class="cart-td">
                                                    <div class="input-group btn-block">
                                                        <span class="input-group-btn">
                                                            <form class="update_form" method="post" id="update_product_{{$c->id}}">
                                                                @csrf
                                                                <input type="hidden" name="rowId" value="{{$c->rowId}}">
                                                                <input type="hidden" name="description" value="{{$c->options->description}}">
                                                                <div class="stepper"><input type="number" name="quantity" value="{{$c->qty}}" size="1" class="cart-input"></div>
                                                                <div class="stepper">
                                                                    <select class="cart-input" name="size" style="width:70px;" required>
                                                                        @foreach($sizes as $size)
                                                                          <option value="{{$size->name}}" @if($c->options->size == $size->name) selected @endif>{{$size->name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <button type="submit" data-toggle="tooltip" title="" class="btn btn-outline-primary w-40" data-original-title="Update"><i class="fa fa-refresh"></i></button>
                                                                <a href="{{ route('remove-from-cart' , ['id' => $c->rowId]) }}" data-toggle="tooltip" title="" class="btn btn-outline-primary w-40" data-original-title="Remove"><i class="fa fa-times-circle"></i></a>
                                                            </form>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td class="cart-td">L.E {{$c->price}}</td>
                                                <td class="cart-td">L.E {{$c->price*$c->qty}}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="cart-bottom">
                                <div class="panels-total">
                                    <div class="row cart-total">
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <td><strong>Sub-Total:</strong></td>
                                                    <td>L.E {{$subtotal}}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Total:</strong></td>
                                                    <td>L.E {{$total}}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Tax:</strong></td>
                                                    <td>L.E {{$tax}}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Order will be delivered within</strong></td>
                                                    <td>{{$about->translate('en', true)->shipping}}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="buttons clearfix">
                                    <div class="pull-left"><a href="{{route('products')}}" class="btn btn-outline-primary"><span>Continue Shopping</span></a></div>
                                    @auth
                                    <div class="pull-right">
                                        <form id="checkout" method="post">
                                            {{ csrf_field() }}
                                            @foreach($cart as $c)
                                            <input type="hidden" value="{{$c->weight}}" name="product_{{$c->weight}}">
                                            <input type="hidden" name="quantity_{{$c->weight}}" value="{{$c->qty}}">
                                            <input type="hidden" name="size_{{$c->weight}}" value="{{$c->options->size}}">
                                            @endforeach
                                            <input type="hidden" value="{{$tax}}" name="tax">
                                            <input type="hidden" value="{{$subtotal}}" name="subtotal">
                                            <input type="hidden" value="{{$total}}" name="total">
                                            <button type="submit" class="btn btn-outline-primary"><span>Checkout</span></button>
                                        </form>
                                    </div>
                                    @else
                                    <div class="pull-right">
                                        <a href="#" class="nav-link"><i class="la la-sign-in"></i><span><b class="signin-op">Login</b> | <b class="reg-op">Register</b></span></a>
                                    </div>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif
@endsection
@include('site.pages.cart.scripts')