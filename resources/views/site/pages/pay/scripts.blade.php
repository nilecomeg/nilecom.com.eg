@if(Config::get('app.locale') == 'ar')
    @section('scripts')
    <script src="{{asset('vendors/site/AR/js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset('vendors/site/AR/js/modernizr-3.6.0.min.js')}}"></script>
    <script src="{{asset('vendors/site/AR/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('vendors/site/AR/js/slick.js')}}"></script>
    <script src="{{asset('vendors/site/AR/js/scripts.js')}}"></script>
    <script src="https://test-nbe.gateway.mastercard.com/checkout/version/61/checkout.js"
        data-error="errorCallback" data-cancel="cancelCallback" data-complete="https://remply.online/success/{{$order->id}}"></script>

    <script type="text/javascript">
            function errorCallback(error) {
                  console.log(JSON.stringify(error));
            }
            function cancelCallback() {
                console.log("payment canceled");
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url:"{{ route('order.cancel',['id' => $order->id]) }}",
                    method:"POST",
                    data:{},
                    dataType:"json",
                    cache: false,
                    contentType : false,
                    processData: false,
                    success:function(data)
                    {
                        toastr.success(data.original.data.message, 'تم!', {timeOut: 5000});
                    },
                    error: function(data) { 
                        var error = data.responseJSON.errors;
                        $.each(error, function(k, v) {
                            toastr.error(v, 'خطأ!', {timeOut: 5000});
                        });
                    }
                });
            }
            function completeCallback() {
                console.log('Payment completed');
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url:"{{ route('order.complete',['id' => $order->id]) }}",
                    method:"POST",
                    data:{},
                    dataType:"json",
                    cache: false,
                    contentType : false,
                    processData: false,
                    success:function(data)
                    {
                        toastr.success(data.original.data.message, 'تم!', {timeOut: 5000});
                        window.location.href = "{{URL::to('/')}}"
                    },
                    error: function(data) { 
                        var error = data.responseJSON.errors;
                        $.each(error, function(k, v) {
                            toastr.error(v, 'خطأ!', {timeOut: 5000});
                        });
                    }
                });
            }
            Checkout.configure({
              
              session: { 
            	id: '{{$order->session_id}}'
       		  },
              order: {
                //amount: '{{$order->total}}',
                amount: function () {
                        //Dynamic calculation of amount
                        return '{{$order->total}}';
                    },
                currency: 'EGP',
                description: 'رقم الطلب : {{$order->id}}', 
                id: '{{$order->id}}1980remply'
              },
              interaction: {
                    operation: 'PURCHASE',
                    merchant: {
                        name: '{{$order->user->name}}'   
                    }
               }
            });
    </script>
@endsection
@elseif(Config::get('app.locale') == 'en')
    @section('scripts')
    <script src="{{asset('vendors/site/EN/js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset('vendors/site/EN/js/modernizr-3.6.0.min.js')}}"></script>
    <script src="{{asset('vendors/site/EN/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('vendors/site/EN/js/slick.js')}}"></script>
    <script src="{{asset('vendors/site/EN/js/scripts.js')}}"></script>
    <!--<script src="https://test-nbe.gateway.mastercard.com/checkout/version/56/checkout.js"
        data-error="errorCallback" data-cancel="cancelCallback" data-complete="https://remply.online/success/{{$order->id}}"></script>-->
    <script src="https://test-nbe.gateway.mastercard.com/checkout/version/61/checkout.js"
        data-error="errorCallback" data-cancel="cancelCallback"></script>

    <script type="text/javascript">
            function errorCallback(error) {
                  console.log(JSON.stringify(error));
            }
            function cancelCallback() {
                console.log("payment canceled");
            }
            Checkout.configure({
              
              session: { 
            	id: '{{$order->session_id}}'
       		  },
              order: {
                //amount: '{{$order->total}}',
                amount: function () {
                        //Dynamic calculation of amount
                        return '{{$order->total}}';
                    },
                currency: 'EGP',
                description: 'The order number : {{$order->id}}', 
                id: '{{$order->id}}1980remply'
              },
              interaction: {
                    operation: 'PURCHASE',
                    merchant: {
                        name: '{{$order->user->name}}'   
                    }
               }
            });
    </script>
@endsection
@endif