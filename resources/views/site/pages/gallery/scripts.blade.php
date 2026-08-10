@if(Config::get('app.locale') == 'ar')
    @section('scripts')
    <script src="{{asset('vendors/site/AR/js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset('vendors/site/AR/js/modernizr-3.6.0.min.js')}}"></script>
    <script src="{{asset('vendors/site/AR/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('vendors/site/AR/js/html5lightbox.js')}}"></script>
    <script src="{{asset('vendors/site/AR/js/slick.js')}}"></script>
    <script src="{{asset('vendors/site/AR/js/scripts.js')}}"></script>
    
@endsection
@elseif(Config::get('app.locale') == 'en')
    @section('scripts')
    <script src="{{asset('vendors/site/EN/js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset('vendors/site/EN/js/modernizr-3.6.0.min.js')}}"></script>
    <script src="{{asset('vendors/site/EN/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('vendors/site/EN/js/html5lightbox.js')}}"></script>
    <script src="{{asset('vendors/site/EN/js/slick.js')}}"></script>
    <script src="{{asset('vendors/site/EN/js/scripts.js')}}"></script>
    
@endsection
@endif