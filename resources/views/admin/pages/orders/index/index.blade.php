@extends('admin.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="author" content="ThemePixels">
    <meta name="csrf_token" content="{{csrf_token()}}">
@endsection
@section('title','Orders')
@section('styles')
    <link href="{{asset('vendors/lib/font-awesome/css/font-awesome.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/Ionicons/css/ionicons.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/perfect-scrollbar/css/perfect-scrollbar.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/jquery-switchbutton/jquery.switchButton.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/highlightjs/github.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/datatables/jquery.dataTables.css')}}" rel="stylesheet">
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
            <a class="breadcrumb-item active" href="{{route('admin.orders')}}">Orders</a>
        </nav>
        </div><!-- br-pageheader -->
        <div class="br-pagebody">
            <div class="br-section-wrapper">
                <!--<a class="btn btn-oblong btn-outline-primary mg-b-10 float-right" href="{{route('orders.add')}}">Add New</a>-->
                <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">Orders Table</h6>
                <p class="mg-b-25 mg-lg-b-50">Searching, ordering and paging goodness will be immediately added to the table.</p>
                <div class="table-wrapper">
                    <table id="orders_datatable" class="table display responsive nowrap">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Code</th>
                                <th>Client Name</th>
                                <th>Amount</th>
                                <th>Total</th>
                                <th>Subtotal</th>
                                <th>Taxes</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $item)
                                <tr>
                                    <th>{{$loop->index +1}}</th>
                                    <th>{{$item->code}}</th>
                                    <th>{{$item->user->name}}</th>
                                    <th>{{$item->total + $item->tax + $item->shipping}}</th>
                                    <th>{{$item->total}}</th>
                                    <th>{{$item->subtotal}}</th>
                                    <th>{{$item->tax}}</th>
                                    <th>@if($item->status == 'confirmed') Confirmed  @elseif($item->status == 'pending') Pending  @elseif($item->status == 'canceled') Canceled @endif </th>
                                    <th>{{(new DateTime($item->created_at))->format('j-m-Y')}} {{(new DateTime($item->created_at))->format('h:i A')}}</th>
                                    <th>
                                        <!--<a title="Edit order" href="{{ route('orders.edit' , ['id' => $item->id]) }}" class="text-primary edit"><i class="fa fa-edit"></i></a>     -->
                                        <a title="Delete" href="#" class="text-danger btndelet" id="{{$item->id}}"><i class="fa fa-close"></i></a>     
                                        <a target="_blank" href="{{ route('order.ticket' , ['id' => $item->id]) }}" class="text-primary edit" title="Receipt"><i class="fa fa-print"></i></a>  
                                        <a target="_blank" href="{{ route('order.shipping' , ['id' => $item->id]) }}" class="text-primary edit" title="Shipping Receipt"><i class="fa fa-credit-card"></i></a> 
                                        @if($item->status != 'confirmed')
                                        <form action="{{ route('order.confirm' , ['id' => $item->id]) }}" method="post" style="display: inline;">
                                            {{csrf_field()}}
                                            <button type="submit" class="btn btn-outline-danger btn-icon mg-r-5" style="border:none;">
                                                <div><i class="fa fa-check-square-o"></i></div>
                                            </button>
                                        </form>
                                        @endif
                                        @if($item->status == 'confirmed')
                                        <form action="{{ route('order.cancel' , ['id' => $item->id]) }}" method="post" style="display: inline;">
                                            {{csrf_field()}}
                                            <button type="submit" class="btn btn-outline-danger btn-icon mg-r-5">
                                                <div><i class="fa fa-close"></i></div>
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
        <!-- modal -->
        <div id="error-modal" class="modal fade" role="dialog">
            <div class="modal-dialog">
                <div class = "modal-content" >
                    <div class = "modal-header" >
                        <h4 class = "bold" >Please select atleast one checkbox</h4>
                    </div>
                    <div class = "modal-body" >
                    </div>
                    <div class = "modal-footer" >
                        <button type = "button" class = "btn btn-default" data-dismiss = "modal" >Close</button >
                    </div>
                </div>
            </div>
        </div>    
@endsection
@include('admin.pages.orders.index.scripts')