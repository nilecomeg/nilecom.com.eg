@extends('admin.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="author" content="ThemePixels">
    <meta name="csrf_token" content="{{csrf_token()}}">
@endsection
@section('title','Courses')
@section('styles')
    <link href="{{asset('public/vendors/lib/font-awesome/css/font-awesome.css')}}" rel="stylesheet">
    <link href="{{asset('public/vendors/lib/Ionicons/css/ionicons.css')}}" rel="stylesheet">
    <link href="{{asset('public/vendors/lib/perfect-scrollbar/css/perfect-scrollbar.css')}}" rel="stylesheet">
    <link href="{{asset('public/vendors/lib/jquery-switchbutton/jquery.switchButton.css')}}" rel="stylesheet">
    <link href="{{asset('public/vendors/lib/highlightjs/github.css')}}" rel="stylesheet">
    <link href="{{asset('public/vendors/lib/bootstrap-summernote/summernote.css')}}" rel="stylesheet">
    <link href="{{asset('public/vendors/lib/datatables/jquery.dataTables.css')}}" rel="stylesheet">
    <link href="{{asset('public/vendors/lib/select2/css/select2.min.css')}}" rel="stylesheet">
    <link href="{{asset('public/vendors/css/bootstrap-toggle.min.css')}}" rel="stylesheet">
    <link href="{{asset('public/vendors/lib/jt.timepicker/jquery.timepicker.css')}}" rel="stylesheet">
    <link href="{{asset('public/vendors/lib/spectrum/spectrum.css')}}" rel="stylesheet">
    <link href="{{asset('public/vendors/lib/bootstrap-tagsinput/bootstrap-tagsinput.css')}}" rel="stylesheet">
    
    <!-- Bracket CSS -->
    <link rel="stylesheet" href="{{asset('public/vendors/css/bracket.css')}}">
    <link href="{{asset('public/vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    <link href="{{asset('public/vendors/css/float-labels.css')}}" rel="stylesheet">
@endsection
@section('content')
    <!-- br-mainpanel -->
    <div class="br-pageheader pd-y-15 pd-l-20">
        <nav class="breadcrumb pd-0 mg-0 tx-12">
            <a class="breadcrumb-item" href="{{route('dashboard')}}">S-Lab</a>
            <a class="breadcrumb-item" href="{{route('admin.courses')}}">Courses</a>
            <span class="breadcrumb-item active">Courses Form</span>
        </nav>
      </div><!-- br-pageheader -->
      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <h4 class="tx-gray-800 mg-b-5">Courses Form</h4>
        <p class="mg-b-0">Forms are used to collect user information with different element types of input, select, checkboxes, radios and more.</p>
      </div>
      <div class="br-pagebody">
        <div class="br-section-wrapper">
          <div class="form-layout form-layout-1">
            <form class="parsley-style-1" id="course_form" method="post" enctype="multipart/form-data" data-parsley-validate>
            {{csrf_field()}}
            <div class="row mg-b-25">
              <div class="col-lg-12">
                <div class="user-img-upload">
                  <div class="fileUpload user-editimg">
                      <span><i class="fa fa-camera"></i> Change</span>
                      <input type="file" id="imgInp" class="upload" name="image" value="{{$course->image}}">
                  </div>
                  <img src="{{asset('public/images/courses/'.$course->image)}}" id="blah" class="img-circle" alt="">
                  <p>Upload Image</p><hr>
                </div>
              </div>
              <hr>
              <div class="col-lg-6">
                <div id="fnWrapper" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Name in English</label>
                      <input type="hidden" value="{{$course->id}}" name="id">
                      <input value="{{$course->translate('en', true)->name}}" class="form-control" type="text" name="translatedAttrs[en][name]" data-parsley-class-handler="#fnWrapper" required>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Name in Arabic</label>
                      <input value="{{$course->translate('ar', true)->name}}" class="form-control" type="text" name="translatedAttrs[ar][name]" data-parsley-class-handler="#lnWrapper" dir="rtl" required>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper1" class="parsley-input">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">Slug in English</label>
                        <input class="form-control" value="{{$course->translate('en', true)->slug}}" type="text" name="translatedAttrs[en][slug]" data-parsley-class-handler="#fnWrapper1" required>
                    </div>
                </div>
              </div>
              <div class="col-lg-6">
                  <div id="lnWrapper1" class="parsley-input">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                          <label class="control-label">Slug in Arabic</label>
                          <input class="form-control" value="{{$course->translate('ar', true)->slug}}" type="text" name="translatedAttrs[ar][slug]" data-parsley-class-handler="#lnWrapper1" dir="rtl" required>
                      </div>
                  </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper3" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Price</label>
                      <input value="{{$course->price}}" class="form-control" type="text" name="price" data-parsley-class-handler="#fnWrapper3" required>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label"> </label>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper2" class="parsley-input">
                    <div class="form-group">
                        <label class="control-label">Description in English</label>
                        <textarea rows="7" class="form-control summernote" name="translatedAttrs[en][description]" data-parsley-class-handler="#fnWrapper2" required>{!! $course->translate('en', true)->description !!}</textarea>
                    </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper2" class="parsley-input">
                    <div class="form-group">
                        <label class="control-label">Description in Arabic</label>
                        <textarea dir="rtl" rows="7" class="form-control summernote" name="translatedAttrs[ar][description]" data-parsley-class-handler="#lnWrapper2" required>{!! $course->translate('ar', true)->description !!}</textarea>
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
@include('admin.pages.courses.edit.scripts')