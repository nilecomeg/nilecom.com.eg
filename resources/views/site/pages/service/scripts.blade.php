@section('scripts')
    <script src="{{asset('vendors/site/jquery-3.3.1.min.js')}}"></script>
    <!-- Load Scripts Start -->
    <script src="{{asset('vendors/site/js/libs.min.js')}}"></script>
    <script src="{{asset('vendors/site/js/app.js')}}"></script>
    <!-- Load Scripts End -->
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