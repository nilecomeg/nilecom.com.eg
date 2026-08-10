@extends('site.layouts.master')
@section('meta')
    @if(Config::get('app.locale') == 'ar')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="Egypt Official Textile Industry Portal">
    <meta property="og:image" content="{{asset('vendors/site/img/logo.png')}}">
    <meta name="description" content="There is no need to mention the vital impact that the Internet has played in every walk of life, and specifically in the business world. Faster, swifter, more efficient are adjectives synopsis with the breading of the Internet in our everyday business.">
    @elseif(Config::get('app.locale') == 'en')
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="Egypt Official Textile Industry Portal">
    <meta property="og:image" content="{{asset('vendors/site/img/logo.png')}}">
    <meta name="description" content="There is no need to mention the vital impact that the Internet has played in every walk of life, and specifically in the business world. Faster, swifter, more efficient are adjectives synopsis with the breading of the Internet in our everyday business.">
    @endif
@endsection
@if(Config::get('app.locale') == 'ar')
    @section('title','Egypt Official Textile Industry Portal')
@elseif(Config::get('app.locale') == 'en')
    @section('title','Egypt Official Textile Industry Portal')
@endif
@section('styles')
    <!-- Libraries Stylesheet -->
    <link href="{{asset('vendors/site/lib/fontawesome/css/all.min.css')}}" rel="stylesheet"/>
    <link href="{{asset('vendors/site/lib/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/site/lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{asset('vendors/site/css/style.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
@endsection
@section('content')

    <div class="page-tittle my-2 bg-gray py-3">
        <div class="container-fluid">
            <ul class="list-inline m-0">
                <li class="list-inline-item"><a href="{{route('welcome')}}">Home</a></li>
                <li class="list-inline-item"><span>/</span></li>
                <li class="list-inline-item"><a href="{{route('directory')}}">Directory</a></li>
                <li class="list-inline-item"><span>/</span></li>
                <li class="list-inline-item"><a href="#">Factory List</a></li>
            </ul>
        </div>
    </div>

    <div class="factory-div my-3">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-2">
                    <a href="#"><img src="{{asset('vendors/site/img/ad1.jpg')}}" alt="" class="img-fluid border-r pb-2"></a>
                    <a href="#"><img src="{{asset('vendors/site/img/ad1.jpg')}}" alt="" class="img-fluid border-r pb-2"></a>
                </div>
                @php $a = 0; $b = 0; $c = 0; $d = 0; $e = 0; $f = 0; $g = 0; $h = 0; $i = 0; $j = 0; $k = 0; $l = 0; $m = 0; $n = 0; $o = 0; $p = 0; $q = 0; $r = 0; $s = 0; $t = 0; $u = 0; $v = 0; $w = 0; $x = 0; $y = 0; $z = 0; @endphp
                @foreach($factories as $factory)
                    @if($city == $factory->city)
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "A" || mb_substr($factory->name, 0, 1, 'utf-8') == "a")
                        @php $a = $a + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "B" || mb_substr($factory->name, 0, 1, 'utf-8') == "b")
                        @php $b = $b + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "C" || mb_substr($factory->name, 0, 1, 'utf-8') == "c")
                        @php $c = $c + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "D" || mb_substr($factory->name, 0, 1, 'utf-8') == "d")
                        @php $d = $d + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "E" || mb_substr($factory->name, 0, 1, 'utf-8') == "e")
                        @php $e = $e + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "F" || mb_substr($factory->name, 0, 1, 'utf-8') == "f")
                        @php $f = $f + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "G" || mb_substr($factory->name, 0, 1, 'utf-8') == "g")
                        @php $g = $g + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "H" || mb_substr($factory->name, 0, 1, 'utf-8') == "h")
                        @php $h = $h + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "I" || mb_substr($factory->name, 0, 1, 'utf-8') == "i")
                        @php $i = $i + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "J" || mb_substr($factory->name, 0, 1, 'utf-8') == "j")
                        @php $j = $j + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "K" || mb_substr($factory->name, 0, 1, 'utf-8') == "k")
                        @php $k = $k + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "L" || mb_substr($factory->name, 0, 1, 'utf-8') == "l")
                        @php $l = $l + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "M" || mb_substr($factory->name, 0, 1, 'utf-8') == "m")
                        @php $m = $m + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "N" || mb_substr($factory->name, 0, 1, 'utf-8') == "n")
                        @php $n = $n + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "O" || mb_substr($factory->name, 0, 1, 'utf-8') == "o")
                        @php $o = $o + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "P" || mb_substr($factory->name, 0, 1, 'utf-8') == "p")
                        @php $p = $p + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "Q" || mb_substr($factory->name, 0, 1, 'utf-8') == "q")
                        @php $q = $q + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "R" || mb_substr($factory->name, 0, 1, 'utf-8') == "r")
                        @php $r = $r + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "S" || mb_substr($factory->name, 0, 1, 'utf-8') == "s")
                        @php $s = $s + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "T" || mb_substr($factory->name, 0, 1, 'utf-8') == "t")
                        @php $t = $t + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "U" || mb_substr($factory->name, 0, 1, 'utf-8') == "u")
                        @php $u = $u + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "V" || mb_substr($factory->name, 0, 1, 'utf-8') == "v")
                        @php $v = $v + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "W" || mb_substr($factory->name, 0, 1, 'utf-8') == "w")
                        @php $w = $w + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "X" || mb_substr($factory->name, 0, 1, 'utf-8') == "x")
                        @php $x = $x + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "Y" || mb_substr($factory->name, 0, 1, 'utf-8') == "y")
                        @php $y = $y + 1; @endphp
                    @endif
                    @if(mb_substr($factory->name, 0, 1, 'utf-8') == "Z" || mb_substr($factory->name, 0, 1, 'utf-8') == "z")
                        @php $z = $z + 1; @endphp
                    @endif
                @endif
                @endforeach
                <div class="col-lg-6">
                    <div class="box-white mb-3">
                        <h1 class="h3 mt-2 text-capitalize font-weight-bold">Factories</h1>
                        <div class="filter-factory">
                            <ul class="letters w-100 d-block">
                                @if($a > 0) <li><a href="#a">A</a></li> @endif
                                @if($b > 0) <li><a href="#b">B</a></li> @endif
                                @if($c > 0) <li><a href="#c">C</a></li> @endif
                                @if($d > 0) <li><a href="#d">D</a></li> @endif
                                @if($e > 0) <li><a href="#e">E</a></li> @endif
                                @if($f > 0) <li><a href="#f">F</a></li> @endif
                                @if($g > 0) <li><a href="#g">G</a></li> @endif
                                @if($h > 0) <li><a href="#h">H</a></li> @endif
                                @if($i > 0) <li><a href="#i">I</a></li> @endif
                                @if($j > 0) <li><a href="#j">J</a></li> @endif
                                @if($k > 0) <li><a href="#k">K</a></li> @endif
                                @if($l > 0) <li><a href="#l">L</a></li> @endif
                                @if($m > 0) <li><a href="#m">M</a></li> @endif
                                @if($n > 0) <li><a href="#n">N</a></li> @endif
                                @if($o > 0) <li><a href="#o">O</a></li> @endif
                                @if($p > 0) <li><a href="#p">P</a></li> @endif
                                @if($q > 0) <li><a href="#q">Q</a></li> @endif
                                @if($r > 0) <li><a href="#r">R</a></li> @endif
                                @if($s > 0) <li><a href="#s">S</a></li> @endif
                                @if($t > 0) <li><a href="#t">T</a></li> @endif
                                @if($u > 0) <li><a href="#u">U</a></li> @endif
                                @if($v > 0) <li><a href="#v">V</a></li> @endif
                                @if($w > 0) <li><a href="#w">W</a></li> @endif
                                @if($x > 0) <li><a href="#x">X</a></li> @endif
                                @if($y > 0) <li><a href="#y">Y</a></li> @endif
                                @if($z > 0) <li><a href="#z">Z</a></li> @endif
                            </ul>
                        </div>
                        <div class="factory">
                            @if($a > 0) 
                            <div class="card mb-2" id="a">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">A</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "A" || mb_substr($factory->name, 0, 1, 'utf-8') == "a")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($b > 0) 
                            <div class="card mb-2" id="b">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">B</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "B" || mb_substr($factory->name, 0, 1, 'utf-8') == "b")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($c > 0)  
                            <div class="card mb-2" id="c">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">C</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "C" || mb_substr($factory->name, 0, 1, 'utf-8') == "c")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($d > 0) 
                            <div class="card mb-2" id="d">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">D</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "D" || mb_substr($factory->name, 0, 1, 'utf-8') == "d")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($e > 0) 
                            <div class="card mb-2" id="e">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">E</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "E" || mb_substr($factory->name, 0, 1, 'utf-8') == "e")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($f > 0) 
                            <div class="card mb-2" id="f">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">F</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "F" || mb_substr($factory->name, 0, 1, 'utf-8') == "f")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($g > 0) 
                            <div class="card mb-2" id="g">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">G</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "G" || mb_substr($factory->name, 0, 1, 'utf-8') == "g")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($h > 0) 
                            <div class="card mb-2" id="h">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">H</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "H" || mb_substr($factory->name, 0, 1, 'utf-8') == "h")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($i > 0) 
                            <div class="card mb-2" id="i">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">I</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "I" || mb_substr($factory->name, 0, 1, 'utf-8') == "i")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($j > 0) 
                            <div class="card mb-2" id="j">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">J</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "J" || mb_substr($factory->name, 0, 1, 'utf-8') == "j")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($k > 0) 
                            <div class="card mb-2" id="k">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">K</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "K" || mb_substr($factory->name, 0, 1, 'utf-8') == "k")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($l > 0) 
                            <div class="card mb-2" id="l">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">L</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "L" || mb_substr($factory->name, 0, 1, 'utf-8') == "l")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($m > 0) 
                            <div class="card mb-2" id="m">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">M</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "M" || mb_substr($factory->name, 0, 1, 'utf-8') == "m")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($n > 0) 
                            <div class="card mb-2" id="n">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">N</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "N" || mb_substr($factory->name, 0, 1, 'utf-8') == "n")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($o > 0) 
                            <div class="card mb-2" id="o">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">O</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "O" || mb_substr($factory->name, 0, 1, 'utf-8') == "o")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>@endif
                            @if($p > 0) 
                            <div class="card mb-2" id="p">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">P</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "P" || mb_substr($factory->name, 0, 1, 'utf-8') == "p")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($q > 0) 
                            <div class="card mb-2" id="q">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">Q</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "Q" || mb_substr($factory->name, 0, 1, 'utf-8') == "q")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($r > 0) 
                            <div class="card mb-2" id="r">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">R</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "R" || mb_substr($factory->name, 0, 1, 'utf-8') == "r")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($s > 0) 
                            <div class="card mb-2" id="s">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">S</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "S" || mb_substr($factory->name, 0, 1, 'utf-8') == "s")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($t > 0) 
                            <div class="card mb-2" id="t">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">T</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "T" || mb_substr($factory->name, 0, 1, 'utf-8') == "t")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($u > 0) 
                            <div class="card mb-2" id="u">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">U</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "U" || mb_substr($factory->name, 0, 1, 'utf-8') == "u")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($v > 0) 
                            <div class="card mb-2" id="v">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">V</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "V" || mb_substr($factory->name, 0, 1, 'utf-8') == "v")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($w > 0) 
                            <div class="card mb-2" id="w">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">W</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "W" || mb_substr($factory->name, 0, 1, 'utf-8') == "w")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($x > 0) 
                            <div class="card mb-2" id="x">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">X</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "X" || mb_substr($factory->name, 0, 1, 'utf-8') == "x")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($y > 0) 
                            <div class="card mb-2" id="y">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">Y</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "Y" || mb_substr($factory->name, 0, 1, 'utf-8') == "y")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            @if($z > 0) 
                            <div class="card mb-2" id="z">
                                <div class="card-header py-2">
                                    <h2 class="h5 color font-weight-bold mb-0">Z</h2>
                                </div>
                                <div class="card-body border-bottom py-2">
                                    <ul class="pl-3">
                                        @foreach($factories as $factory)
                                            @if($city == $factory->city)
                                                @if(mb_substr($factory->name, 0, 1, 'utf-8') == "Z" || mb_substr($factory->name, 0, 1, 'utf-8') == "z")
                                                <li class="mb-1"><a href="{{ route('factory-details' , ['id'=>$factory->id]) }}" class="d-block font-weight-bold">{{$factory->name}}</a></li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="box-white mb-3">
                        <div class="card-header">
                            <h2 class="h5 mb-4 text-center font-weight-bold">QUICK FACTORY SEARCH</h2>
                            <form class="promote-form" action="{{route('search.directory')}}" method="get">
                                <div class="row gy-4">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input type="text" name="factory" placeholder="Factory Name" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <select class="form-control" name="category">
                                            <option>Select Category</option>
                                            @foreach($categories as $category)
                                            <option value="{{$category->id}}">{{$category->translate('en', true)->name}}</option>
                                            @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <select class="form-control" name="city">
                                            <option>Select Location</option>
                                            <option value="Cairo">Cairo</option>
                                            <option value="Alexandria">Alexandria</option>
                                            <option value="Qalyubia">Qalyubia</option>
                                            <option value="Ismailia">Ismailia</option>
                                            <option value="Kafr El-Sheikh">Kafr El-Sheikh</option>
                                            <option value="Aswan">Aswan</option>
                                            <option value="Assiut">Assiut</option>
                                            <option value="Luxor">Luxor</option>
                                            <option value="New Valley">New Valley</option>
                                            <option value="North Sinai">North Sinai</option>
                                            <option value="Beheira">Beheira</option>
                                            <option value="Beni Suef">Beni Suef</option>
                                            <option value="Port Said">Port Said</option>
                                            <option value="Red Sea">Red Sea</option>
                                            <option value="Giza">Giza</option>
                                            <option value="Dakahlia">Dakahlia</option>
                                            <option value="South Sinai">South Sinai</option>
                                            <option value="Damietta">Damietta</option>
                                            <option value="Sohag">Sohag</option>
                                            <option value="Suez">Suez</option>
                                            <option value="Sharqiya">Sharqiya</option>
                                            <option value="Gharbeya">Gharbeya</option>
                                            <option value="Fayoum">Fayoum</option>
                                            <option value="Qena">Qena</option>
                                            <option value="Matrouh">Matrouh</option>
                                            <option value="Menoufia">Menoufia</option>
                                            <option value="Minya">Minya</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <button class="btn btn-read mb-2 w-100">Search</button>
                                    </div>
                                    <div class="col-lg-12"> 
                                        <img src="{{asset('vendors/site/img/directorybg2.jpg')}}" alt="" class="mt-2 img-fluid">
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@include('site.pages.directory.scripts')