@extends('admin.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="author" content="ThemePixels">
    <meta name="csrf_token" content="{{csrf_token()}}">
@endsection
@section('title','Projects')
@section('styles')
    <link href="{{asset('vendors/lib/font-awesome/css/font-awesome.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/Ionicons/css/ionicons.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/perfect-scrollbar/css/perfect-scrollbar.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/jquery-switchbutton/jquery.switchButton.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/highlightjs/github.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/datatables/jquery.dataTables.css')}}" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/1.7.0/css/buttons.dataTables.min.css" rel="stylesheet">
    <link href="{{asset('vendors/lib/select2/css/select2.min.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/css/bootstrap-toggle.min.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/jt.timepicker/jquery.timepicker.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/spectrum/spectrum.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/bootstrap-tagsinput/bootstrap-tagsinput.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/ion.rangeSlider/css/ion.rangeSlider.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/ion.rangeSlider/css/ion.rangeSlider.skinFlat.css')}}" rel="stylesheet">
    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{asset('vendors/site/lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/site/css/style.css')}}" rel="stylesheet">
    <!-- Bracket CSS -->
    <link rel="stylesheet" href="{{asset('vendors/css/dropzone.css')}}">
    <link rel="stylesheet" href="{{asset('vendors/css/bracket.css')}}">
    <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/css/float-labels.css')}}" rel="stylesheet">    
    
@endsection
@section('content')
    <!-- br-mainpanel -->
    <div class="br-pageheader pd-y-15 pd-l-20">
        <nav class="breadcrumb pd-0 mg-0 tx-12">
            <a class="breadcrumb-item" href="{{route('dashboard')}}">EverGreen</a>
            <a class="breadcrumb-item active" href="{{route('admin.factories')}}">Projects</a>
        </nav>
        </div><!-- br-pageheader -->
        <div class="br-pagebody">
            <div class="br-section-wrapper">
                <a class="btn btn-oblong btn-outline-primary mg-b-10 float-right" href="{{route('factories.add')}}" target="_blank">Add New</a>
                <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">Projects Table</h6>
                <p class="mg-b-25 mg-lg-b-50">Searching, ordering and paging goodness will be immediately added to the table.</p>
                <a style="margin-right: 5px; @if(Route::currentRouteName()=='admin.factories') background-color: #000; color: #ffffff; @endif" class="btn btn-oblong btn-outline-primary mg-b-10 float-left" href="{{route('admin.factories')}}">All</a>
                <a style="margin-right: 5px; @if(Route::currentRouteName()=='factories.published') background-color: #000; color: #ffffff; @endif" class="btn btn-oblong btn-outline-primary mg-b-10 float-left" href="{{route('factories.published')}}">Published</a>
                <a style="margin-right: 5px; @if(Route::currentRouteName()=='factories.unpublished') background-color: #000; color: #ffffff; @endif" class="btn btn-oblong btn-outline-primary mg-b-10 float-left" href="{{route('factories.unpublished')}}">Unpublished</a>
                <div class="table-wrapper">
                    <table id="factories_datatable" class="table display responsive nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Address</th>
                                <th>Country</th>
                                <th>City</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($factories as $item)
                                <tr>
                                    <th>{{$item->id}} <i class="fa fa-plus"></i></th>
                                    <th>{{ \Illuminate\Support\Str::limit($item->name, 40, $end='...') }}</th>
                                    <th>{{ \Illuminate\Support\Str::limit($item->address, 40, $end='...') }}</th>
                                    <th>@if($item->country != null) {{$item->country->name}} @endif</th>
                                    <th>{{$item->city}}</th>
                                    <th>{{$item->phone}}</th>
                                    <th>{{$item->email}}</th>
                                    <th>@if($item->status == 1) Active @else Not Active @endif</th>
                                    <th>
                                        @if($item->status == 1)
                                        <form method="POST" action="{{route('factory.unpublish', ['id' => $item->id])}}">
                                            {{csrf_field()}}
                                            <a target="_blank" href="{{ route('factories.edit' , ['id' => $item->id]) }}" class="text-primary edit" title="Edit Factory"><i class="fa fa-edit"></i></a>     
                                            <a title="Delete Factory" href="#" class="text-danger btndelet" id="{{$item->id}}"><i class="fa fa-close"></i></a>     
                                            <a target="_blank" href="{{ route('factory-details' , ['id'=>$item->id]) }}" class="text-primary view" title="View Factory"><i class="fa fa-eye"></i></a>
                                            <button type="submit" class="btn btn-outline-danger btn-icon mg-r-5">
                                                <div><i class="icon ion-toggle-filled" id="toggle_icon{{$item->id}}"></i></div>
                                            </button>
                                        </form>
                                        @else
                                        <form method="POST" action="{{route('factory.publish', ['id' => $item->id])}}">
                                            {{csrf_field()}}
                                            <a href="{{ route('factories.edit' , ['id' => $item->id]) }}" class="text-primary edit" title="Edit Factory"><i class="fa fa-edit"></i></a>     
                                            <a title="Delete Factory" href="#" class="text-danger btndelet" id="{{$item->id}}"><i class="fa fa-close"></i></a>     
                                            <a target="_blank" href="{{ route('factory-details' , ['id'=>$item->id]) }}" class="text-primary view" title="View Factory"><i class="fa fa-eye"></i></a>
                                            <button type="submit" class="btn btn-outline-danger btn-icon mg-r-5">
                                                <div><i class="icon ion-toggle" id="toggle_icon{{$item->id}}"></i></div>
                                            </button>
                                        </form>
                                        @endif
                                    </th>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div><!-- table-wrapper -->
            </div><!-- br-section-wrapper -->
        </div><!-- br-pagebody -->
        <!-- modal -->
        <div id="delete-modal" class="modal fade" role="dialog">
            <div class="modal-dialog">
                <div class = "modal-content" >
                    {{csrf_field()}}
                    <div class = "modal-header" >
                        <h4 class = "bold">Do you want to delete this item ?</h4>
                    </div>
                    <div class = "modal-body" >
                        <p>Notes: All related data will be deleted also.</p>
                    </div>
                    <div class = "modal-footer" >
                        <a href = "#" class = "btn btn-danger btndel">Delete</a>
                        <button type = "button" class = "btn btn-default" data-dismiss = "modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>   
@endsection
@include('admin.pages.factories.index.scripts')