@if(Config::get('app.locale') == 'ar')
    @section('scripts')
    <script src="{{asset('vendors/site/AR/js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset('vendors/site/AR/js/modernizr-3.6.0.min.js')}}"></script>
    <script src="{{asset('vendors/site/AR/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('vendors/site/AR/js/slick.js')}}"></script>
    <script src="{{asset('vendors/site/AR/js/scripts.js')}}"></script>
    <script src="{{asset('vendors/toastr/toastr.min.js')}}"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#update_form').on('submit', function(event){
                event.preventDefault();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url:"{{ route('users.updateUser') }}",
                    method:"POST",
                    data:new FormData(this),
                    dataType:"json",
                    cache: false,
                    contentType : false,
                    processData: false,
                    success:function(data)
                    {
                        toastr.success(data.original.data.message, 'تم!', {timeOut: 5000});
                        //location.reload();
                    },
                    error: function(data) { 
                        var error = data.responseJSON.errors;
                        $.each(error, function(k, v) {
                            toastr.error(v, 'خطأ!', {timeOut: 5000});
                        });
                    } 
                })
            });
        });
    </script>
    <script>
        function openCity(evt, cityName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }
    </script>
@endsection
@elseif(Config::get('app.locale') == 'en')
    @section('scripts')
    <script src="{{asset('vendors/site/EN/js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset('vendors/site/EN/js/modernizr-3.6.0.min.js')}}"></script>
    <script src="{{asset('vendors/site/EN/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('vendors/site/EN/js/slick.js')}}"></script>
    <script src="{{asset('vendors/site/EN/js/scripts.js')}}"></script>
    <script src="{{asset('vendors/toastr/toastr.min.js')}}"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#update_form').on('submit', function(event){
                event.preventDefault();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url:"{{ route('users.updateUser') }}",
                    method:"POST",
                    data:new FormData(this),
                    dataType:"json",
                    cache: false,
                    contentType : false,
                    processData: false,
                    success:function(data)
                    {
                        toastr.success(data.original.data.message, 'Success!', {timeOut: 5000});
                        //location.reload();
                    },
                    error: function(data) { 
                        var error = data.responseJSON.errors;
                        $.each(error, function(k, v) {
                            toastr.error(v, 'Error!', {timeOut: 5000});
                        });
                    } 
                })
            });
        });
    </script>
    <script>
        function openCity(evt, cityName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }
    </script>
@endsection
@endif