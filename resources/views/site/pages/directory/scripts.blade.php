@section('scripts')
<!-- JavaScript Libraries -->
    <script src="{{asset('vendors/site/lib/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('vendors/site/lib/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('vendors/site/lib/easing/easing.min.js')}}"></script>
    <script src="{{asset('vendors/site/lib/owlcarousel/owl.carousel.min.js')}}"></script>

    <!-- Template Javascript -->
    <script src="{{asset('vendors/site/js/main.js')}}"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#contact_form').on('submit', function(event){
                event.preventDefault();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url:"{{ route('contact.insert') }}",
                    method:"POST",
                    data:new FormData(this),
                    dataType:"json",
                    cache: false,
                    contentType : false,
                    processData: false,
                    success:function(data)
                    {
                        toastr.success(data.original.data.message, 'Success!', {timeOut: 5000});
                        $('#contact_form')[0].reset();                            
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
    <script type="text/javascript">
        $(document).ready(function() {
            $('#factoryContact').on('submit', function(event){
                event.preventDefault();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url:"{{ route('factoryContact') }}",
                    method:"POST",
                    data:new FormData(this),
                    dataType:"json",
                    cache: false,
                    contentType : false,
                    processData: false,
                    success:function(data)
                    {
                        toastr.success(data.original.data.message, 'Success!', {timeOut: 5000});
                        $('#factoryContact')[0].reset();                            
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
@endsection