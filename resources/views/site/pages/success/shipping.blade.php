<!DOCTYPE html>
<html lang="ar" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta property="og:title" content="WEBUS Egypt">
        <meta property="og:image" content="{{asset('vendors/site/EN/images/slider.png')}}">
        @if(Config::get('app.locale') == 'ar')
        <meta name="description" content="وي باص هي شركة رائدة في مجال النقل البري في مصر ، وهدفنا هو تقديم خدمات متنوعة للسفر لمسافات طويلة بين المحافظات ، من خلال أفضل أنواع النقل الجماعي التي تتمتع بأعلى معايير سلامة أثناء السفر والحفاظ على أفضل جودة من الخدمة لعملائنا المحبوبين.">
        @elseif(Config::get('app.locale') == 'en')
        <meta name="description" content="Remply is a leading company in the road transportation field in Egypt, our goal is to provide varied services for long-distance travel between the governorates, through the best types of transportation that enjoy the highest standards of travel safety and maintain the best quality of service for our lovely customers. Remply depends on using the best types of vehicles (Hi-Ace) that provide comfort and safety during the trips to our customers and also speed, which is what our customers suffer from using large vehicles before.">
        @endif
        @if(Config::get('app.locale') == 'ar')
            <title>ايصال الشحن | Remply</title>
        @elseif(Config::get('app.locale') == 'en')
            <title>Shipping | Remply</title>
        @endif
        <link rel="icon" href="{{asset('vendors/site/EN/images/favicon.png')}}" type="image/x-icon">
        <link rel="stylesheet" href="{{asset('vendors/site/AR/css/new_styles.css')}}">
    </head>
    <body style="overflow: hidden; dir:rtl; padding:20px;" onload="window.print()">
        <div class="row">
            <table class="ticket_table" style="width:100% !important; text-align:center;">
                <thead>
                    <tr>
                        <td><img style="max-width:200px;" src="{{asset('vendors/site/EN/images/logo.png')}}"></td>
                    </tr>
                    <tr>
                        <td>وقت اصدار الايصال : {{(new Date($now))->format('Y-m-d')}} - {{(new DateTime($now))->format('h:i A')}}</td>
                    </tr>
                    <tr>
                        <td>العنوان : {{$order->user->address}}</td>
                    </tr>
                </thead>
            </table>
        </div>
        <div class="row">
            <table class="ticket_table" style="font-size:medium !important;">
                <tbody>
                        <tr>
                            <td>اسم العميل : {{$order->user->name}}</td>
                            <td>رقم موبايل العميل : {{$order->user->mobile}}</td>
                        </tr>
                        @foreach($order->products as $product)
                        <tr>
                            <td>{{$product->translate('ar', true)->name}}</td>
                            <td>العدد : {{$product->pivot->quantity}} | المقاس: {{$product->pivot->size}}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td>المبلغ المدفوع :</td>
                            <td>ج.م {{(integer)$order->total}}</td>
                        </tr>
                </tbody>
            </table>
        </div>
    </body>
</html>