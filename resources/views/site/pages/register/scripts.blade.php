@section('scripts')
<!-- JavaScript Libraries -->
    <script src="{{asset('vendors/site/lib/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('vendors/site/lib/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('vendors/site/lib/easing/easing.min.js')}}"></script>
    <script src="{{asset('vendors/site/lib/owlcarousel/owl.carousel.min.js')}}"></script>

    <!-- Template Javascript -->
    <script src="{{asset('vendors/site/js/new-main.js')}}"></script>
    <script type="text/javascript">
        const passwordField = document.getElementById('password');
        const confirmPasswordField = document.getElementById('confirm_password');
    
        function checkPasswords() {
            if (passwordField.value === confirmPasswordField.value && passwordField.value !== '') {
                passwordField.style.borderColor = 'green';
                confirmPasswordField.style.borderColor = 'green';
                document.getElementById('message1').innerHTML = 'Passwords is matching!';
                document.getElementById('message2').innerHTML = 'Passwords is matching!';
                document.getElementById('submit').disabled = false;
            } else if (passwordField.value === '' && confirmPasswordField.value === '') {
                passwordField.style.borderColor = 'gray'; // Reset to default
                confirmPasswordField.style.borderColor = 'gray'; // Reset to default
            } else {
                passwordField.style.borderColor = 'red';
                confirmPasswordField.style.borderColor = 'red';
                document.getElementById('message1').innerHTML = 'Passwords is not matching!';
                document.getElementById('message2').innerHTML = 'Passwords is not matching!';
                document.getElementById('submit').disabled = true;
            }
        }
    
        passwordField.addEventListener('keyup', checkPasswords);
        confirmPasswordField.addEventListener('keyup', checkPasswords);
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#register_form').on('submit', function(event){
                event.preventDefault();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url:"{{ route('new.user') }}",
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
                                toastr.success(data.original.data.message, 'Success!', {timeOut: 5000});
                                var url = "https://egytex.com/verify/";
                                var userid = data.responseJSON.message.user_id;
                                window.location.href = url+userid;
                            }
                        },
                    },
                });
            });
        });
    </script>
@endsection