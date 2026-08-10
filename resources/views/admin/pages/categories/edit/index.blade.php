@extends('admin.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="author" content="ThemePixels">
    <meta name="csrf_token" content="{{csrf_token()}}">
@endsection
@section('title','Categories')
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
            <a class="breadcrumb-item" href="{{route('dashboard')}}">Nile.com</a>
            <a class="breadcrumb-item active" href="{{route('admin.categories')}}">Categories</a>
        </nav>
      </div><!-- br-pageheader -->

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
                      <input type="file" id="imgInp" class="upload" name="image">
                  </div>
                  @if($category->image != null)
                  <img src="{{asset('public/images/categories/'.$category->image)}}" id="blah" class="img-circle" alt="">
                  @else
                  <img src="{{asset('vendors/img/1.jpg')}}" id="blah" class="img-circle" alt="">
                  @endif
                  <p>Image</p><hr>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Main Title in English</label>
                      <input type="hidden" value="{{$category->id}}" name="id">
                      <input class="form-control" value="{{$category->translate('en', true)->name}}" type="text" name="translatedAttrs[en][name]" data-parsley-class-handler="#fnWrapper" required>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Main Title in Arabic</label>
                      <input class="form-control" value="{{$category->translate('ar', true)->name}}" type="text" name="translatedAttrs[ar][name]" data-parsley-class-handler="#lnWrapper" dir="rtl" required>
                  </div>
                </div>
              </div>
			<div class="col-lg-6">
                  <div id="fnWrapper2" class="parsley-input">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">Header in English</label>
                        <input class="form-control" type="text" name="translatedAttrs[en][header]" value="{{$category->translate('en', true)->header}}" data-parsley-class-handler="#fnWrapper2" required>
                    </div>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div id="lnWrapper2" class="parsley-input">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">Header in Arabic</label>
                        <input class="form-control" type="text" name="translatedAttrs[ar][header]" value="{{$category->translate('ar', true)->header}}" data-parsley-class-handler="#lnWrapper2" dir="rtl" required>
                    </div>
                  </div>
                </div>
				<div class="col-lg-12">
                  <div id="fnWrapper5" class="parsley-input">
                      <div class="form-group">
                          <label class="control-label">Details in Arabic</label>
                          <textarea rows="7" class="form-control summernote" name="translatedAttrs[ar][description]" data-parsley-class-handler="#fnWrapper5">{{$category->translate('ar', true)->description}}</textarea>
                      </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div id="fnWrapper5" class="parsley-input">
                      <div class="form-group">
                          <label class="control-label">Details in English</label>
						  <input type="hidden" value="{{Auth::user()->id}}" name="user_id">
                          <textarea rows="7" class="form-control summernote" name="translatedAttrs[en][description]" data-parsley-class-handler="#fnWrapper5">{{$category->translate('en', true)->description}}</textarea>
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
@include('admin.pages.categories.edit.scripts')