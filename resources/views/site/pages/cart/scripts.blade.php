@if(Config::get('app.locale') == 'ar')
    @section('scripts')
    <script src="{{asset('vendors/site/AR/js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset('vendors/site/AR/js/modernizr-3.6.0.min.js')}}"></script>
    <script src="{{asset('vendors/site/AR/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('vendors/site/AR/js/slick.js')}}"></script>
    <script src="{{asset('vendors/site/AR/js/scripts.js')}}"></script>
    <script>
        $(document).ready(function() {
            $('#checkout').on('submit', function(event){
                event.preventDefault();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url:"{{ route('insert.order') }}",
                    method:"POST",
                    data:new FormData(this),
                    dataType:"json",
                    cache: false,
                    contentType : false,
                    processData: false,
                    statusCode: {
                        500: function(data) {
                            
                            toastr.error(data.responseJSON.message, 'خطأ!', {timeOut: 5000});
                        },
                        
                        422: function(data) {
                            
                            var error = data.responseJSON.errors;
                            $.each(error, function(k, v) {
                                toastr.error(v, 'خطأ!', {timeOut: 5000});
                            });
                        },
                        
                        200: function(data) {
                            if(data.original.data.status_code == 400){
                                
                                toastr.error(data.original.data.message, 'خطأ!', {timeOut: 5000});
                            }

                            if(data.original.data.status_code == 422){
                                
                                toastr.error(data.original.data.message, 'خطأ!', {timeOut: 5000});
                            }

                            if(data.original.data.status_code == 500){
                                
                                toastr.error(data.original.data.message, 'خطأ!', {timeOut: 5000});
                            }
                            
                            if(data.original.data.status_code == 200){
                                toastr.success(data.original.data.message, 'تم!', {timeOut: 15000});
                                var new_id = data.original.data.id;
                                window.location.href = "{{URL::to('/checkout')}}"+"/"+new_id;
                            }
                        },
                    }
                })
            });
        });
    </script>
    @foreach($cart as $item)
    <script type="text/javascript">
        $(document).ready(function() {
            $('#update_product_{{$item->id}}').on('submit', function(event){
                event.preventDefault();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url:"{{ route('update-cart') }}",
                    method:"POST",
                    data:new FormData(this),
                    dataType:"json",
                    cache: false,
                    contentType : false,
                    processData: false,
                    success:function(data)
                    {
                        toastr.success(data.original.data.message, 'تم!', {timeOut: 5000});
                        location.reload();
                    },
                    error: function(data) { 
                        var error = data.responseJSON.errors;
                        $.each(error, function(k, v) {
                            toastr.error(v, 'خطأ!', {timeOut: 5000});
                        });
                    } 
                });
            });
        });
    </script>
    @endforeach
@endsection
@elseif(Config::get('app.locale') == 'en')
    @section('scripts')
    <script src="{{asset('vendors/site/EN/js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset('vendors/site/EN/js/modernizr-3.6.0.min.js')}}"></script>
    <script src="{{asset('vendors/site/EN/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('vendors/site/EN/js/slick.js')}}"></script>
    <script src="{{asset('vendors/site/EN/js/scripts.js')}}"></script>
    <script>
        $(document).ready(function() {
            $('#checkout').on('submit', function(event){
                event.preventDefault();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url:"{{ route('insert.order') }}",
                    method:"POST",
                    data:new FormData(this),
                    dataType:"json",
                    cache: false,
                    contentType : false,
                    processData: false,
                    statusCode: {
                        500: function(data) {
                            
                            toastr.error(data.responseJSON.message, 'Error!', {timeOut: 5000});
                        },
                        
                        422: function(data) {
                            
                            var error = data.responseJSON.errors;
                            $.each(error, function(k, v) {
                                toastr.error(v, 'Error!', {timeOut: 5000});
                            });
                        },
                        
                        200: function(data) {
                            if(data.original.data.status_code == 400){
                                toastr.error(data.original.data.message, 'Error!', {timeOut: 5000});
                            }

                            if(data.original.data.status_code == 422){
                                
                                toastr.error(data.original.data.message, 'Error!', {timeOut: 5000});
                            }

                            if(data.original.data.status_code == 500){
                                
                                toastr.error(data.original.data.message, 'Error!', {timeOut: 5000});
                            }
                            
                            if(data.original.data.status_code == 200){
                                toastr.success(data.original.data.message, 'Done!', {timeOut: 15000});
                                var new_id = data.original.data.id;
                                window.location.href = "{{URL::to('/checkout')}}"+"/"+new_id;
                            }
                        },
                    }
                })
            });
        });
    </script>
    @foreach($cart as $item)
    <script type="text/javascript">
        $(document).ready(function() {
            $('#update_product_{{$item->id}}').on('submit', function(event){
                event.preventDefault();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url:"{{ route('update-cart') }}",
                    method:"POST",
                    data:new FormData(this),
                    dataType:"json",
                    cache: false,
                    contentType : false,
                    processData: false,
                    success:function(data)
                    {
                        toastr.success(data.original.data.message, 'Success!', {timeOut: 5000});
                        location.reload();
                    },
                    error: function(data) { 
                        var error = data.responseJSON.errors;
                        $.each(error, function(k, v) {
                            toastr.error(v, 'Error!', {timeOut: 5000});
                        });
                    } 
                });
            });
        });
    </script>
    @endforeach
@endsection
@endif