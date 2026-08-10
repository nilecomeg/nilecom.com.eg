@extends('admin.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="author" content="ThemePixels">
    <meta name="csrf_token" content="{{csrf_token()}}">
@endsection
@section('title','العملاء')
@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.rtl.min.css" integrity="sha384-trxYGD5BY4TyBTvU5H23FalSCYwpLA0vWEvXXGm5eytyztxb+97WzzY+IWDOSbav" crossorigin="anonymous">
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
            <a class="breadcrumb-item" href="{{route('dashboard')}}">الرئيسية</a>
            <a class="breadcrumb-item active" href="{{route('admin.clients')}}">العملاء</a>
        </nav>
        </div><!-- br-pageheader -->
        <div class="br-pagebody">
            <div class="br-section-wrapper">
                <a class="btn btn-oblong btn-outline-primary mg-b-10 float-left" href="{{route('clients.add')}}">أضف عميل</a>
                <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">العملاء</h6>
                <p class="mg-b-25 mg-lg-b-50">ستتم إضافة ميزات البحث والطلب والترحيل على الفور إلى الجدول.</p>
                <div class="table-wrapper">
                    <table id="clients_datatable" class="table display nowrap" style="width:100%">
                    <!--<table id="clients_datatable" class="table display responsive nowrap">-->
                        <thead>
                            <tr>
                                <th>#</th>
                                <!--<th>Image</th>-->
                                <th>الإسم</th>
                                <th>البريد الإلكتروني</th>
                                <th>المسمي الوظيفي</th>
                                @if(Auth::user()->role == 'admin') <th>الإجراءات</th>@endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($clients as $item)
                                <tr>
                                    <td></td>
                                    <!--<th><img src="{{asset('images/clients/'.$item->image)}}" class="wd-150" alt="logo"></th>-->
                                    <td>{{$item->name}}</td>
                                    <td>{{$item->email}}</td>
                                    <td>{{$item->title}}</td>
                                    @if(Auth::user()->role == 'admin') <td><a href="{{ route('clients.edit' , ['id' => $item->id]) }}" class="text-primary edit" title="تعديل"><i class="fa fa-edit"></i></a>     
                                        <a title="مسح" href="#" class="text-danger btndelet" id="{{$item->id}}"><i class="fa fa-close"></i></a>
                                    </td> @endif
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
                        <h4 class = "bold" >هل أنت متأكد من مسح البيانات؟</h4>
                    </div>
                    <div class = "modal-body" >
                        <p >ملحوظة: سيتم مسح كل البيانات المتعلقة بهذا العنصر.</p>
                    </div>
                    <div class = "modal-footer" >
                        <a href = "#" class = "btn btn-danger btndel">مسح</a>
                        <button type = "button" class = "btn btn-default" data-dismiss = "modal" >أغلق</button >
                    </div>
                </div>
            </div>
        </div>  
@endsection
@include('admin.pages.clients.index.scripts')