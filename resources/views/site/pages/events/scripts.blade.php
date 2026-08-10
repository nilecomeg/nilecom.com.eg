@section('scripts')
    <script type="text/javascript" src="{{asset('vendors/site/javascript/jquery.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('vendors/site/javascript/bootstrap.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('vendors/site/javascript/bootstrap.bundle.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('vendors/site/javascript/jquery.cookie.js')}}"></script>
    <script type="text/javascript" src="{{asset('vendors/site/javascript/swiper-bundle.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('vendors/site/javascript/owl.carousel.js')}}"></script>
    <script type="text/javascript" src="{{asset('vendors/site/javascript/wow.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('vendors/site/javascript/count-down.js')}}"></script>
    <script type="text/javascript" src="{{asset('vendors/site/javascript/magnific-popup.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('vendors/site/javascript/map.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('vendors/site/javascript/map.js')}}"></script>
    <script type="text/javascript" src="{{asset('vendors/site/javascript/jquery-waypoints.js')}}"></script>
    <script type="text/javascript" src="{{asset('vendors/site/javascript/jquery-countTo.js')}}"></script>
    <script type="text/javascript" src="{{asset('vendors/site/javascript/main.js')}}"></script>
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
@endsection