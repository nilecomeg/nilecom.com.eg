@section('scripts')
    <script src="{{asset('public/vendors/lib/jquery/jquery.js')}}"></script>
    <script src="{{asset('public/vendors/lib/popper.js/popper.js')}}"></script>
    <script src="{{asset('public/vendors/lib/bootstrap/bootstrap.js')}}"></script>
    <script src="{{asset('public/vendors/lib/perfect-scrollbar/js/perfect-scrollbar.jquery.js')}}"></script>
    <script src="{{asset('public/vendors/lib/moment/moment.js')}}"></script>
    <script src="{{asset('public/vendors/lib/bootstrap-summernote/summernote.min.js')}}"></script>
    <script src="{{asset('public/vendors/lib/jquery-ui/jquery-ui.js')}}"></script>
    <script src="{{asset('public/vendors/lib/jquery-switchbutton/jquery.switchButton.js')}}"></script>
    <script src="{{asset('public/vendors/lib/peity/jquery.peity.js')}}"></script>
    <script src="{{asset('public/vendors/lib/highlightjs/highlight.pack.js')}}"></script>
    <script src="{{asset('public/vendors/lib/jt.timepicker/jquery.timepicker.js')}}"></script>
    <script src="{{asset('public/vendors/lib/spectrum/spectrum.js')}}"></script>
    <script src="{{asset('public/vendors/lib/jquery.maskedinput/jquery.maskedinput.js')}}"></script>
    <script src="{{asset('public/vendors/lib/bootstrap-tagsinput/bootstrap-tagsinput.js')}}"></script>
    <script src="{{asset('public/vendors/js/dropzone.js')}}"></script>
    <script src="{{asset('public/vendors/js/bracket.js')}}"></script>
    <script src="{{asset('public/vendors/js/jquery.nicescroll.min.js')}}"></script>
    <script src="{{asset('public/vendors/toastr/toastr.min.js')}}"></script>
    <script src="{{asset('public/vendors/js/float-labels.js')}}"></script>
    <script src="{{asset('public/vendors/lib/parsleyjs/parsley.js')}}"></script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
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
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 250,
                popover: {
                    image: [],
                    link: [],
                    air: []
                },
                toolbar: [
                    // [groupName, [list of button]]
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough', 'superscript', 'subscript']],
                    ['fontsize', ['fontsize']],
                    ['fontname', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['codeview']],
                  ],
                callbacks: {
                    onImageUpload: function (files, editor, welEditable) {
                        // upload image to server and create imgNode...
                        sendFile1(files[0], editor, welEditable);
                    }
                }
            });
            $('.form-layout .form-control').on('focusin', function(){
                $(this).closest('.form-group').addClass('form-group-active');
            });
    
            $('.form-layout .form-control').on('focusout', function(){
                $(this).closest('.form-group').removeClass('form-group-active');
            });

            $('#course_form').on('submit', function(event){
                event.preventDefault();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url:"{{ route('courses.insert') }}",
                    method:"POST",
                    data:new FormData(this),
                    dataType:"json",
                    cache: false,
                    contentType : false,
                    processData: false,
                    success:function(data)
                    {
                        toastr.success(data.original.data.message, 'Success!', {timeOut: 5000});
                        window.location.href = "{{URL::to('/admin/courses')}}"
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
@endsection