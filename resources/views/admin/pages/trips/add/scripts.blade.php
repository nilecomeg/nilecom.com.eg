@section('scripts')
    <script src="{{asset('vendors/lib/jquery/jquery.js')}}"></script>
    <script src="{{asset('vendors/lib/popper.js/popper.js')}}"></script>
    <script src="{{asset('vendors/lib/bootstrap/bootstrap.js')}}"></script>
    <script src="{{asset('vendors/lib/perfect-scrollbar/js/perfect-scrollbar.jquery.js')}}"></script>
    <script src="{{asset('vendors/lib/moment/moment.js')}}"></script>
    <script src="{{asset('vendors/lib/bootstrap-summernote/summernote.min.js')}}"></script>
    <script src="{{asset('vendors/lib/jquery-ui/jquery-ui.js')}}"></script>
    <script src="{{asset('vendors/lib/jquery-switchbutton/jquery.switchButton.js')}}"></script>
    <script src="{{asset('vendors/lib/peity/jquery.peity.js')}}"></script>
    <script src="{{asset('vendors/lib/highlightjs/highlight.pack.js')}}"></script>
    <script src="{{asset('vendors/lib/select2/js/select2.min.js')}}"></script>
    <script src="{{asset('vendors/lib/jt.timepicker/jquery.timepicker.js')}}"></script>
    <script src="{{asset('vendors/lib/spectrum/spectrum.js')}}"></script>
    <script src="{{asset('vendors/lib/jquery.maskedinput/jquery.maskedinput.js')}}"></script>
    <script src="{{asset('vendors/lib/bootstrap-tagsinput/bootstrap-tagsinput.js')}}"></script>
    <script src="{{asset('vendors/js/dropzone.js')}}"></script>
    <script src="{{asset('vendors/js/bracket.js')}}"></script>
    <script src="{{asset('vendors/js/jquery.nicescroll.min.js')}}"></script>
    <script src="{{asset('vendors/toastr/toastr.min.js')}}"></script>
    <script src="{{asset('vendors/js/float-labels.js')}}"></script>
    <script src="{{asset('vendors/lib/parsleyjs/parsley.js')}}"></script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>
    <script type="text/javascript">
        function ShowHideDiv() {
            var bus = document.getElementById("bus");
            var buses = document.getElementById("buses");
            if(bus.checked){
                document.getElementById('buses2').disabled = true;
                document.getElementById('buses2').required = false;
                document.getElementById('driver2').disabled = true;
                document.getElementById('driver2').required = false;

                document.getElementById('one2').disabled = true;
                document.getElementById('one2').required = false;
                document.getElementById('two2').disabled = true;
                document.getElementById('two2').required = false;
                document.getElementById('three2').disabled = true;
                document.getElementById('three2').required = false;
                document.getElementById('four2').disabled = true;
                document.getElementById('four2').required = false;
                document.getElementById('five2').disabled = true;
                document.getElementById('five2').required = false;
                document.getElementById('six2').disabled = true;
                document.getElementById('six2').required = false;
                document.getElementById('seven2').disabled = true;
                document.getElementById('seven2').required = false;
                document.getElementById('eight2').disabled = true;
                document.getElementById('eight2').required = false;
                document.getElementById('nine2').disabled = true;
                document.getElementById('nine2').required = false;
                document.getElementById('ten2').disabled = true;
                document.getElementById('ten2').required = false;
                document.getElementById('eleven2').disabled = true;
                document.getElementById('eleven2').required = false;
                document.getElementById('twelve2').disabled = true;
                document.getElementById('twelve2').required = false;
                document.getElementById('thirteen2').disabled = true;
                document.getElementById('thirteen2').required = false;
                document.getElementById('fourteen2').disabled = true;
                document.getElementById('fourteen2').required = false;
                document.getElementById('fifteen2').disabled = true;
                document.getElementById('fifteen2').required = false;
                document.getElementById('sixteen2').disabled = true;
                document.getElementById('sixteen2').required = false;
            }
            if(buses.checked){
                document.getElementById('buses2').disabled = false;
                document.getElementById('buses2').required = true;
                document.getElementById('driver2').disabled = false;
                document.getElementById('driver2').required = true;
                
                document.getElementById('one2').disabled = false;
                document.getElementById('one2').required = true;
                document.getElementById('two2').disabled = false;
                document.getElementById('two2').required = true;
                document.getElementById('three2').disabled = false;
                document.getElementById('three2').required = true;
                document.getElementById('four2').disabled = false;
                document.getElementById('four2').required = true;
                document.getElementById('five2').disabled = false;
                document.getElementById('five2').required = true;
                document.getElementById('six2').disabled = false;
                document.getElementById('six2').required = true;
                document.getElementById('seven2').disabled = false;
                document.getElementById('seven2').required = true;
                document.getElementById('eight2').disabled = false;
                document.getElementById('eight2').required = true;
                document.getElementById('nine2').disabled = false;
                document.getElementById('nine2').required = true;
                document.getElementById('ten2').disabled = false;
                document.getElementById('ten2').required = true;
                document.getElementById('eleven2').disabled = false;
                document.getElementById('eleven2').required = true;
                document.getElementById('twelve2').disabled = false;
                document.getElementById('twelve2').required = true;
                document.getElementById('thirteen2').disabled = false;
                document.getElementById('thirteen2').required = true;
                document.getElementById('fourteen2').disabled = false;
                document.getElementById('fourteen2').required = true;
                document.getElementById('fifteen2').disabled = false;
                document.getElementById('fifteen2').required = true;
                document.getElementById('sixteen2').disabled = false;
                document.getElementById('sixteen2').required = true;
            }
        }
    </script>
    <script type="text/javascript">
        function readURL1(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#blah').attr('src', e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#imgInp").change(function() {
            readURL1(this);
        });
    </script>
    <script type="text/javascript">
        $("#ckbox1").change(function() {
            if(this.checked) {
                $('#ckbox1').val(1);
            }else{
                $('#ckbox1').val(0);
            }
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.form-layout .form-control').on('focusin', function(){
                $(this).closest('.form-group').addClass('form-group-active');
            });
    
            $('.form-layout .form-control').on('focusout', function(){
                $(this).closest('.form-group').removeClass('form-group-active');
            });

            // Input Masks
            $('#dateMask').mask('99/99/9999');
    
            // Time Picker
            $('#tpBasic0').timepicker({
                timeFormat: 'h:i A',
            });
            
            var dtToday = new Date();

            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if (month < 10)
                month = '0' + month.toString();
            if (day < 10)
                day = '0' + day.toString();

            var maxDate = year + '-' + month + '-' + day;

            $('#txtDate0').attr('min', maxDate);
                
            $('#trip_form').on('submit', function(event){
                event.preventDefault();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url:"{{ route('trips.insert') }}",
                    method:"POST",
                    data:new FormData(this),
                    dataType:"json",
                    cache: false,
                    contentType : false,
                    processData: false,
                    success:function(data)
                    {
                        document.getElementById('submit').disabled = true;
                        toastr.success(data.original.data.message, 'تم!', {timeOut: 5000});
                        //window.location.href = "{{URL::to('/admin/trips')}}"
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
    <script type="text/javascript">
        function categoryFunction() {
            var category = document.getElementById("category");
            if (category.value == 'VIP'){
                $('#five').empty();
                $('#five2').empty();
                $('#five').append('<option value="removed" selected>لا يمكن حجزه</option>');
                $('#five2').append('<option value="removed" selected>لا يمكن حجزه</option>');
                $('#six').empty();
                $('#six2').empty();
                $('#six').append('<option value="removed" selected>لا يمكن حجزه</option>');
                $('#six2').append('<option value="removed" selected>لا يمكن حجزه</option>');
                $('#eight').empty();
                $('#eight2').empty();
                $('#eight').append('<option value="removed" selected>لا يمكن حجزه</option>');
                $('#eight2').append('<option value="removed" selected>لا يمكن حجزه</option>');
                $('#eleven').empty();
                $('#eleven2').empty();
                $('#eleven').append('<option value="removed" selected>لا يمكن حجزه</option>');
                $('#eleven2').append('<option value="removed" selected>لا يمكن حجزه</option>');
                $('#fourteen').empty();
                $('#fourteen2').empty();
                $('#fourteen').append('<option value="removed" selected>لا يمكن حجزه</option>');
                $('#fourteen2').append('<option value="removed" selected>لا يمكن حجزه</option>');
                $('#fifteen').empty();
                $('#fifteen2').empty();
                $('#fifteen').append('<option value="removed" selected>لا يمكن حجزه</option>');
                $('#fifteen2').append('<option value="removed" selected>لا يمكن حجزه</option>');
            } else if (category.value == 'Private'){
                $('#five').empty();
                $('#five2').empty();
                $('#five').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#five2').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#six').empty();
                $('#six2').empty();
                $('#six').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#six2').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#eight').empty();
                $('#eight2').empty();
                $('#eight').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#eight2').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#eleven').empty();
                $('#eleven2').empty();
                $('#eleven').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#eleven2').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#fourteen').empty();
                $('#fourteen2').empty();
                $('#fourteen').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#fourteen2').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#fifteen').empty();
                $('#fifteen2').empty();
                $('#fifteen').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#fifteen2').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
            } else if (category.value == 'First Class'){
                $('#five').empty();
                $('#five2').empty();
                $('#five').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#five2').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#six').empty();
                $('#six2').empty();
                $('#six').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#six2').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#eight').empty();
                $('#eight2').empty();
                $('#eight').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#eight2').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#eleven').empty();
                $('#eleven2').empty();
                $('#eleven').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#eleven2').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#fourteen').empty();
                $('#fourteen2').empty();
                $('#fourteen').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#fourteen2').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#fifteen').empty();
                $('#fifteen2').empty();
                $('#fifteen').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
                $('#fifteen2').append('<option value="canbepicked" selected>يمكن حجزه</option><option value="picked">محجوز</option><option value="removed">لا يمكن حجزه</option>');
            }
        }
    </script>
    <script type="text/javascript">
        function timesFunction() {
            $('#dates').empty();
            var times = parseInt(document.getElementById("times").value);
            var i;
            for (i = 1; i <= times; i++) {
                $('#dates').append('<div class="col-lg-3"><div class="form-group pmd-textfield pmd-textfield-floating-label pmd-textfield-floating-label-completed"><label class="control-label">التاريخ</label><input type="date" class="form-control" name="date_'+i+'" id="txtDate'+i+'" autocomplete="off" required/></div></div>');
                var dtToday = new Date();

                var month = dtToday.getMonth() + 1;
                var day = dtToday.getDate();
                var year = dtToday.getFullYear();
                if (month < 10)
                    month = '0' + month.toString();
                if (day < 10)
                    day = '0' + day.toString();

                var maxDate = year + '-' + month + '-' + day;

                // or instead:
                // var maxDate = dtToday.toISOString().substr(0, 10);

                //alert(maxDate);
                $('#txtDate'+i).attr('min', maxDate);
            }
        }
    </script>
    <script type="text/javascript">
        function fromFunction() {
            document.getElementById("from_div").style.display = "block";
            var city_id = parseInt($('#city1_id').val());
            $('#stations_from').empty();
            $('#stations_from').append('<option>  </option>');
            $.ajax({
                url:"{{route('ajaxdata.stations_from')}}",
                method:'get',
                data:{id:city_id},
                dataType:'json',
                success:function(data){
                    $.each(data, function(index, stationObj){
                        $('#stations_from').append('<option value="'+stationObj.station_id+'">'+stationObj.station_name+'</option>')
                    });
                }
            });
        }
    </script>
    <script type="text/javascript">
        function toFunction() {
            document.getElementById("to_div").style.display = "block";
            var city_id = parseInt($('#city2_id').val());
            $('#stations_to').empty();
            $('#stations_to').append('<option>  </option>');
            $.ajax({
                url:"{{route('ajaxdata.stations_to')}}",
                method:'get',
                data:{id:city_id},
                dataType:'json',
                success:function(data){
                    $.each(data, function(index, stationObj){
                        $('#stations_to').append('<option value="'+stationObj.station_id+'">'+stationObj.station_name+'</option>')
                    });
                }
            });
        }
    </script>
@endsection