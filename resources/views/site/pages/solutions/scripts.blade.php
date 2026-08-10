@section('scripts')
    <script src="{{asset('vendors/site/jquery-3.3.1.min.js')}}"></script>
    <!-- Load Scripts Start -->
    <script src="{{asset('vendors/site/js/libs.min.js')}}"></script>
    <script src="{{asset('vendors/site/js/app.js')}}"></script>
    <script>
	    const statsCounter1 = new countUp.CountUp("stats-counter-1", 1750, optionsPlus);
	      const statsCounter2 = new countUp.CountUp("stats-counter-2", 80, optionsPercent);
	      const statsCounter3 = new countUp.CountUp("stats-counter-3", 27, optionsPlus);
	      const statsCounter4 = new countUp.CountUp("stats-counter-4", 2500, optionsPlus);
	      const statsCounter5 = new countUp.CountUp("stats-counter-5", 50, optionsPlus);
	      const statsCounter6 = new countUp.CountUp("stats-counter-6", 250, optionsPlus);
	      const statsCounter7 = new countUp.CountUp("stats-counter-7", 1750, optionsPlus);
	      const statsCounter8 = new countUp.CountUp("stats-counter-8", 2500, optionsPlus);
	      const statsCounter9 = new countUp.CountUp("stats-counter-9", 50, optionsPlus);
	      const statsCounter10 = new countUp.CountUp("stats-counter-10", 250, optionsPlus);
	      statsCounter1.start();
	      statsCounter2.start();
	      statsCounter3.start();
	      statsCounter4.start();
	      statsCounter5.start();
	      statsCounter6.start();
	</script>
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