@section('scripts')
    <script src="{{asset('vendors/site/jquery-3.3.1.min.js')}}"></script>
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
    <script type="text/javascript" src="{{asset('vendors/site/javascript/main2.js')}}"></script>
    <script type="module" src="{{asset('vendors/site/javascript/model-viewer.min.js')}}"></script>
    
    <script type="text/javascript">
        $(document).ready(function() {
            $('#contact-us').on('submit', function(event){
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
                        $('#contactform-page')[0].reset();                            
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
    <script type="module" src="{{asset('vendors/site/javascript/zoom.js')}}"></script>
@endsection