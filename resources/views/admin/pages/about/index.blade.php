@extends('admin.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="author" content="ThemePixels">
    <meta name="csrf_token" content="{{csrf_token()}}">
@endsection
@section('title','Text Pages')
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
            <a class="breadcrumb-item active" href="{{route('admin.about')}}">Text Pages</a>
        </nav>
      </div><!-- br-pageheader -->

      <div class="br-pagebody">
        <div class="br-section-wrapper">
          <div class="form-layout form-layout-1">
            <form class="parsley-style-1" id="about_form" method="post" enctype="multipart/form-data" data-parsley-validate>
            {{csrf_field()}}
            <div class="row mg-b-25">
                <div class="col-lg-12">
                <div class="user-img-upload">
                  <div class="fileUpload user-editimg">
                      <span><i class="fa fa-camera"></i> Upload</span>
                      <input type="file" id="imgInp" class="upload" name="report">
                  </div>
                  <img src="{{asset('public/images/about/'.$about->report)}}" id="blah" class="img-circle" alt="">
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper98" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Corporate Identity No.</label>
                      <input class="form-control" value="{{$about->corporate}}" type="text" name="corporate" data-parsley-class-handler="#fnWrapper98" >
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper78" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">GST No.</label>
                      <input class="form-control" value="{{$about->gst}}" type="text" name="gst" data-parsley-class-handler="#fnWrapper78" >
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                  <div id="lnWrapper1" class="parsley-input">
                      <div class="form-group">
                          <label class="control-label">Home Page Header</label>
                          <textarea rows="7" class="form-control summernote" name="header" data-parsley-class-handler="#lnWrapper1">{!! $about->header !!}</textarea>
                      </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div id="lnWrapper2" class="parsley-input">
                      <div class="form-group">
                          <label class="control-label">Home Page Description</label>
                          <textarea rows="7" class="form-control summernote" name="description" data-parsley-class-handler="#lnWrapper2">{!! $about->description !!}</textarea>
                      </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div id="lnWrapper3" class="parsley-input">
                      <div class="form-group">
                          <label class="control-label">Footer</label>
                          <textarea rows="7" class="form-control summernote" name="footer" data-parsley-class-handler="#lnWrapper3">{!! $about->footer !!}</textarea>
                      </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div id="lnWrapper3" class="parsley-input">
                      <div class="form-group">
                          <label class="control-label">Newsletter</label>
                          <textarea rows="7" class="form-control summernote" name="footer" data-parsley-class-handler="#lnWrapper3">{!! $about->newsletter !!}</textarea>
                      </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div id="fnWrapper" class="parsley-input">
                      <div class="form-group">
                          <label class="control-label">About Us</label>
                          <textarea rows="7" class="form-control summernote" name="about" data-parsley-class-handler="#fnWrapper">{!! $about->about !!}</textarea>
                      </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div id="lnWrapper5" class="parsley-input">
                      <div class="form-group">
                          <label class="control-label">Registration</label>
                          <textarea rows="7" class="form-control summernote" name="registration" data-parsley-class-handler="#lnWrapper3">{!! $about->registration !!}</textarea>
                      </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div id="fnWrapper1" class="parsley-input">
                      <div class="form-group">
                          <label class="control-label">Privacy Policy</label>
                          <textarea rows="7" class="form-control summernote" name="policy" data-parsley-class-handler="#fnWrapper1">{!! $about->policy !!}</textarea>
                      </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div id="fnWrapper2" class="parsley-input">
                      <div class="form-group">
                          <label class="control-label">Terms & Conditions</label>
                          <textarea rows="7" class="form-control summernote" name="terms" data-parsley-class-handler="#fnWrappe2">{!! $about->terms !!}</textarea>
                      </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div id="fnWrapper3" class="parsley-input">
                      <div class="form-group">
                          <label class="control-label">Why should you advertise on EverGreen?</label>
                          <textarea rows="7" class="form-control summernote" name="advertise" data-parsley-class-handler="#fnWrappe3">{!! $about->advertise !!}</textarea>
                      </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div id="fnWrapper4" class="parsley-input">
                      <div class="form-group">
                          <label class="control-label">Ability to target</label>
                          <textarea rows="7" class="form-control summernote" name="target" data-parsley-class-handler="#fnWrappe4">{!! $about->target !!}</textarea>
                      </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div id="fnWrapper5" class="parsley-input">
                      <div class="form-group">
                          <label class="control-label">Broad reach</label>
                          <textarea rows="7" class="form-control summernote" name="reach" data-parsley-class-handler="#fnWrappe5">{!! $about->reach !!}</textarea>
                      </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div id="fnWrapper6" class="parsley-input">
                      <div class="form-group">
                          <label class="control-label">Customization</label>
                          <textarea rows="7" class="form-control summernote" name="customization" data-parsley-class-handler="#fnWrappe6">{!! $about->customization !!}</textarea>
                      </div>
                  </div>
                </div>
              <div class="col-lg-6">
                <div id="fnWrapper7" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Email Address</label>
                      <input class="form-control" value="{{$about->email}}" type="text" name="email" data-parsley-class-handler="#fnWrapper7" >
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper8" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Mobile</label>
                      <input class="form-control" value="{{$about->mobile}}" type="text" name="mobile" data-parsley-class-handler="#fnWrapper8" >
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper9" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Facebook</label>
                      <input class="form-control" value="{{$about->facebook}}" type="text" name="facebook" data-parsley-class-handler="#fnWrapper9" >
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper10" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Youtube</label>
                      <input class="form-control" value="{{$about->youtube}}" type="text" name="youtube" data-parsley-class-handler="#fnWrapper10" >
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper11" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Twitter</label>
                      <input class="form-control" value="{{$about->twitter}}" type="text" name="twitter" data-parsley-class-handler="#fnWrapper11" >
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper12" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Instagram</label>
                      <input class="form-control" value="{{$about->instagram}}" type="text" name="instagram" data-parsley-class-handler="#fnWrapper12" >
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper13" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Linkedin</label>
                      <input class="form-control" value="{{$about->linkedin}}" type="text" name="linkedin" data-parsley-class-handler="#fnWrapper13" >
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper14" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Head Office</label>
                      <input class="form-control" value="{{$about->address}}" type="text" name="address" data-parsley-class-handler="#fnWrapper14" >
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
@include('admin.pages.about.scripts')