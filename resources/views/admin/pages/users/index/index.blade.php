@extends('admin.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="author" content="ThemePixels">
    <meta name="csrf_token" content="{{csrf_token()}}">
@endsection
@section('title','Users')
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
            <a class="breadcrumb-item active" href="{{route('admin.users')}}">Users</a>
        </nav>
        </div><!-- br-pageheader -->
        <div class="br-pagebody">
            <div class="br-section-wrapper">
                <a class="btn btn-oblong btn-outline-primary mg-b-10 float-right" href="{{route('users.add')}}">Add New</a>
                <a class="btn btn-oblong btn-outline-primary mg-b-10 float-right" style="margin-right:10px;" href="{{route('users.upload')}}">Upload Data</a>
                <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">Users Table</h6>
                <p class="mg-b-25 mg-lg-b-50">Searching, ordering and paging goodness will be immediately added to the table.</p>
                <div class="table-wrapper">
                    <table id="users_datatable" class="table display responsive nowrap">
                        <thead>
                            <tr>
                                <th>#</th>
                                <!--<th>Image</th>-->
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Address</th>
                                <th>City</th>
                                <th>State</th>
                                <th>Country</th>
                                <th>Registration Date</th>
                                <th>Last Activity</th>
                                <th>Products</th>
                                <th>Subscription</th>
                                <th>Subscription Date</th>
                                <th>Verify</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $item)
                                <tr>
                                    <th>{{$item->id}} <i class="fa fa-plus"></i></th>
                                    <!--<th><img src="{{asset('images/users/'.$item->image)}}" class="wd-150" alt="logo"></th>-->
                                    <th>{{ \Illuminate\Support\Str::limit($item->name, 40, $end='...') }}</th>
                                    <th>{{$item->email}}</th>
                                    <th>{{$item->mobile}}</th>
                                    <th>{{ \Illuminate\Support\Str::limit($item->address, 70, $end='...') }}</th>
                                    <th>{{ \Illuminate\Support\Str::limit($item->city, 40, $end='...') }}</th>
                                    <th>{{ \Illuminate\Support\Str::limit($item->state, 40, $end='...') }}</th>
                                    <th>@if($item->country != null) {{$item->country->name}} @endif</th>
                                    <th>{{$item->created_at}}</th>
                                    <th>{{$item->updated_at}}</th>
                                    <th>{{ \Illuminate\Support\Str::limit($item->products, 70, $end='...') }}</th>
                                    <th>{{$item->subscription}}</th>
                                    <th>{{$item->subscription_date}}</th>
                                    <th>@if($item->verify == 1) verified @else Unverified @endif</th>
                                    <th>{{$item->role}}</th>
                                    <th><a href="{{ route('users.edit' , ['id' => $item->id]) }}" class="text-primary edit" title="Edit User" target="_blank"><i class="fa fa-edit"></i></a>     
                                        <a title="Delete User" href="#" class="text-danger btndelet" id="{{$item->id}}"><i class="fa fa-close"></i></a>
                                    </th>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div><!-- table-wrapper -->
            </div><!-- br-section-wrapper -->
        </div><!-- br-pagebody -->
        <div id="delete-modal" class="modal fade" role="dialog">
            <div class="modal-dialog">
                <div class = "modal-content" >
                    {{csrf_field()}}
                    <div class = "modal-header" >
                        <h4 class = "bold" >Are you sure you want to Delete this data?</h4>
                    </div>
                    <div class = "modal-body" >
                        <p >Note : all the data related to this item will be deleted also!</p>
                    </div>
                    <div class = "modal-footer" >
                        <a href = "#" class = "btn btn-danger btndel">Delete</a>
                        <button type = "button" class = "btn btn-default" data-dismiss = "modal" >Close</button >
                    </div>
                </div>
            </div>
        </div>  
@endsection
@include('admin.pages.users.index.scripts')