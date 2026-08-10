@extends('admin.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="author" content="ThemePixels">
    <meta name="csrf_token" content="{{csrf_token()}}">
@endsection
@section('title','Home SEO')
@section('styles')
    <link href="{{asset('vendors/lib/font-awesome/css/font-awesome.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/Ionicons/css/ionicons.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/perfect-scrollbar/css/perfect-scrollbar.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/jquery-switchbutton/jquery.switchButton.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/highlightjs/github.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/bootstrap-summernote/summernote.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/datatables/jquery.dataTables.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/select2/css/select2.min.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/css/bootstrap-toggle.min.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/jt.timepicker/jquery.timepicker.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/spectrum/spectrum.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/bootstrap-tagsinput/bootstrap-tagsinput.css')}}" rel="stylesheet">
    
    <!-- Bracket CSS -->
    <link rel="stylesheet" href="{{asset('vendors/css/bracket.css')}}">
    <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/css/float-labels.css')}}" rel="stylesheet">
@endsection
@section('content')
    <!-- br-mainpanel -->
    <div class="br-pageheader pd-y-15 pd-l-20">
        <nav class="breadcrumb pd-0 mg-0 tx-12">
            <a class="breadcrumb-item" href="{{route('dashboard')}}">EverGreen</a>
            <a class="breadcrumb-item" href="{{route('admin.home.seo')}}">Home SEO</a>
            <span class="breadcrumb-item active">Home SEO Form</span>
        </nav>
      </div><!-- br-pageheader -->
      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <h4 class="tx-gray-800 mg-b-5">Home SEO Form</h4>
        <p class="mg-b-0">Forms are used to collect user information with different element types of input, select, checkboxes, radios and more.</p>
      </div>

      <div class="br-pagebody">
        <div class="br-section-wrapper">
          <div class="form-layout form-layout-1">
            <form class="parsley-style-1" id="category_form" method="post" enctype="multipart/form-data" data-parsley-validate>
            {{csrf_field()}}
            <div class="row mg-b-25">
                <div class="col-lg-12">
                    <div class="user-img-upload">
                      <div class="fileUpload user-editimg">
                          <span><i class="fa fa-camera"></i> Upload</span>
                          <input type="file" id="imgInp" class="upload" name="image" value="{{$home->image}}">
                      </div>
                      @if($home->image != null)
                      <img src="{{asset('images/home/'.$home->image)}}" id="blah" class="img-circle" alt="">
                      @else
                      <img src="{{asset('vendors/img/1.jpg')}}" id="blah" class="img-circle" alt="">
                      @endif
                      <p>Image : (1200 x 453)</p><hr>
                    </div>
                  </div>
                <div class="col-lg-12">
                    <div id="fnWrapper" class="parsley-input">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                          <label class="control-label">SEO Title</label>
                          <input value="{{$home->title}}" class="form-control" type="text" name="title" data-parsley-class-handler="#fnWrapper" required>
                      </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div id="fnWrapper7" class="parsley-input">
                        <div class="form-group pmd-textfield pmd-textfield-floating-label">
                            <label class="control-label">SEO Description</label>
                            <textarea rows="7" class="form-control" name="description" data-parsley-class-handler="#fnWrapper7">{{$home->description}}</textarea>
                        </div>
                    </div>
                  </div>
                <div class="col-lg-12">
                    <div id="fnWrapper8" class="parsley-input">
                        <div class="form-group pmd-textfield pmd-textfield-floating-label">
                            <label class="control-label">SEO Keywords</label>
                            <textarea rows="7" class="form-control" name="keywords" data-parsley-class-handler="#fnWrapper8">{{$home->keywords}}</textarea>
                        </div>
                    </div>
                </div>
            </div><!-- row -->
            <div class="form-layout-footer">
              <input type="submit" name="submit" id="action" value="Submit" class="btn btn-primary">
            </div><!-- form-layout-footer -->
            </form>
          </div><!-- form-layout -->
        </div><!-- br-section-wrapper -->
      </div><!-- br-pagebody -->   
@endsection
@include('admin.pages.home.seo.scripts')