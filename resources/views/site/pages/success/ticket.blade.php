<!DOCTYPE html>
<html style="height: 500px important;">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta property="og:title" content="HUE">
        <meta property="og:image" content="{{asset('vendors/site/EN/images/logo.png')}}">
        @if(Config::get('app.locale') == 'ar')
            <title>Order | HUE</title>
        @elseif(Config::get('app.locale') == 'en')
            <title>Order | HUE</title>
        @endif
        <link rel="icon" href="{{asset('vendors/site/EN/images/favicon.png')}}" type="image/x-icon">
        <link rel="stylesheet" href="{{asset('vendors/site/EN/css/new_style.css')}}">
        <script>
           function printDiv(divName) {
                var printContents = document.getElementById(divName).innerHTML;
                var originalContents = document.body.innerHTML;
    
                document.body.innerHTML = printContents;
    
                window.print();
    
                document.body.innerHTML = originalContents;
            }
        </script>
        <style>
            @media print {
               html, body {
                width: 100px;
                height:415px;
                position:absolute;
               }
            }
        </style>
    </head>
    <body style="overflow: hidden;" onload="window.print()">
    @if(Config::get('app.locale') == 'ar')
     <table class="ticket_table" style="border:0 !important;">
        <tbody>
            <tr style="border:0 !important;">
                <td style="text-align:center; border:0 !important;"><img style="max-width:120px;" src="{{asset('vendors/site/EN/images/logo.png')}}"></td>
            </tr style="border:0 !important;">
        </tbody>
    </table>
    <table class="ticket_table" style="font-size:large !important;">
        <tbody>
            <tr>
                <td>{{$order->code}}</td>
                <td>:الرقم المرجعي</td>
            </tr>
            <tr>
                <td>{{$order->user->name}}</td>
                <td>:الإسم</td>
            </tr>
            <tr>
                
                <td>{{$order->user->mobile}}</td>
                <td>:الموبايل</td>
            </tr>
            <tr>
                
                <td>{{$order->user->address}}</td>
                <td>:العنوان</td>
            </tr>
            @foreach($order->products as $product)
            <tr>
               
                <td>{{$product->pivot->quantity}} - {{$product->translate('ar', true)->name}} | المقاس: {{$product->pivot->size}}</td>
                <td>: {{$loop->index +1}} المنتج</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td>ج.م {{(integer)$order->subtotal}}</td>
                <td>:المجموع الفرعي</td>
            </tr>
            <tr>
                <td>ج.م {{(integer)$order->total}}</td>
                <td>:المبلغ المدفوع</td>
            </tr>
            <tr><td>Powered By: </td><td>www.HUE.online</td></tr>
        </tfoot>
    </table>
    @elseif(Config::get('app.locale') == 'en')
    <table class="ticket_table" style="border:0 !important;">
        <tbody>
            <tr style="border:0 !important;">
                <td style="text-align:center; border:0 !important;"><img style="max-width:120px;" src="{{asset('vendors/site/EN/images/logo.png')}}"></td>
            </tr style="border:0 !important;">
        </tbody>
    </table>
    <table class="ticket_table" style="font-size:large !important;">
        <tbody>
            <tr>
                <td>Reference Number :</td>
                <td>{{$order->code}}</td>
            </tr>
            <tr>
                <td>Name :</td>
                <td>{{$order->user->name}}</td>
            </tr>
            <tr>
                <td>Mobile :</td>
                <td>{{$order->user->mobile}}</td>
            </tr>
            <tr>
                <td>Address :</td>
                <td>{{$order->user->address}}</td>
            </tr>
            @foreach($order->products as $product)
            <tr>
                <td>Product {{$loop->index +1}} :</td>
                <td class="cart-td">{{$product->pivot->quantity}} - {{$product->translate('en', true)->name}} | Size: {{$product->pivot->size}}</td>
            </tr>
            @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td>Subtotal: </td>
                    <td>EGP {{(integer)$order->subtotal}}</td>
                </tr>
                <tr>
                    <td>Paid amount: </td>
                    <td>EGP {{(integer)$order->total}}</td>
                </tr>
                <tr><td>Powered By: </td><td>www.HUE.online</td></tr>
            </tfoot>
        </table>
    @endif
    </body>
</html>