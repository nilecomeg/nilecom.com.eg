@extends('admin.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="author" content="ThemePixels">
    <meta name="csrf_token" content="{{csrf_token()}}">
@endsection
@section('title','Advertising')
@section('styles')
    <link href="{{asset('vendors/lib/font-awesome/css/font-awesome.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/Ionicons/css/ionicons.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/perfect-scrollbar/css/perfect-scrollbar.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/jquery-switchbutton/jquery.switchButton.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/highlightjs/github.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/bootstrap-summernote/summernote.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/select2/css/select2.min.css')}}" rel="stylesheet">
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
            <a class="breadcrumb-item active" href="{{route('admin.advertising')}}">Advertising</a>
        </nav>
      </div>

      <div class="br-pagebody">
        <div class="br-section-wrapper">
          <div class="form-layout form-layout-1">
            <form class="parsley-style-1" id="advertising_form" method="post" enctype="multipart/form-data" data-parsley-validate>
            {{csrf_field()}}
            <div class="row mg-b-25">
              <div class="col-lg-12">
                <div class="user-img-upload">
                  <div class="fileUpload user-editimg">
                      <span><i class="fa fa-camera"></i> Upload</span>
                      <input type="file" id="imgInp" class="upload" name="image">
                  </div>
                  @if($advertising->image != null)
                  <img src="{{asset('public/images/advertising/'.$advertising->image)}}" id="blah" class="img-circle" alt="">
                  @else
                  <img src="{{asset('vendors/img/1.jpg')}}" id="blah" class="img-circle" alt="">
                  @endif
                </div>
              </div>
              <div class="col-lg-6">
              <div class="d-flex">
                <div id="slWrapper" class="parsley-select" style="width:100%">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Page</label>
                      <select class="form-control pmd-select2 select2-show-search" name="page" data-parent="#accordion" data-parsley-class-handler="#slWrapper"
                        data-parsley-errors-container="#slErrorContainer" style="width:100%">
                        <option> </option>
                        <option value="News" @if($advertising->page == 'News') selected @endif>News</option>
                        <option value="Editorial" @if($advertising->page == 'Editorial') selected @endif>Editorial</option>
                        <option value="Reports" @if($advertising->page == 'Reports') selected @endif>Reports</option>
                        <option value="Interviews" @if($advertising->page == 'Interviews') selected @endif>Interviews</option>
                        <option value="Expert" @if($advertising->page == 'Expert') selected @endif>Expert</option>
                        <option value="Popular News" @if($advertising->page == 'Popular News') selected @endif>Popular News</option>
                        <option value="Trending Now" @if($advertising->page == 'Trending Now') selected @endif>Trending Now</option>
                        <option value="Recent News" @if($advertising->page == 'Recent News') selected @endif>Recent News</option>
                        <option value="Industry Reports" @if($advertising->page == 'Industry Reports') selected @endif>Industry Reports</option>
                        <option value="Events" @if($advertising->page == 'Events') selected @endif>Events</option>
                        <option value="Researches" @if($advertising->page == 'Researches') selected @endif>Researches</option>
                        <option value="Home Page" @if($advertising->page == 'Home Page') selected @endif>Home Page</option>
                        <option value="Directory" @if($advertising->page == 'Directory') selected @endif>Directory</option>
                        <option value="Our Blog" @if($advertising->page == 'Our Blog') selected @endif>Our Blog</option>
                      </select>
                      <div id="slErrorContainer"></div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
              <div class="d-flex">
                <div id="slWrapper1" class="parsley-select" style="width:100%">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Size</label>
                      <select class="form-control pmd-select2 select2-show-search" name="size" data-parent="#accordion" data-parsley-class-handler="#slWrapper1"
                        data-parsley-errors-container="#slErrorContainer1" style="width:100%">
                        <option> </option>
                        <option value="600 X 140" @if($advertising->size == '600 X 140') selected @endif>600 X 140</option>
                        <option value="800 X 115" @if($advertising->size == '800 X 115') selected @endif>800 X 115</option>
                        <option value="500 X 535" @if($advertising->size == '500 X 535') selected @endif>500 X 535</option>
                        <option value="700 X 116" @if($advertising->size == '700 X 116') selected @endif>700 X 116</option>
                        <option value="500 X 220" @if($advertising->size == '500 X 220') selected @endif>500 X 220</option>
                        <option value="1500 X 110" @if($advertising->size == '1500 X 110') selected @endif>1500 X 110</option>
                        <option value="384 × 362" @if($advertising->size == '384 × 362') selected @endif>384 × 362</option>
                      </select>
                      <div id="slErrorContainer1"></div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">URL</label>
                      <input type="hidden" value="{{$advertising->id}}" name="id">
                      <input type="hidden" value="{{Auth::user()->id}}" name="user_id">
                      <input class="form-control" type="text" name="url" data-parsley-class-handler="#fnWrapper" required value="{{$advertising->url}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
              <div class="d-flex">
                <div id="slWrapper2" class="parsley-select" style="width:100%">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Position</label>
                      <select class="form-control pmd-select2 select2-show-search" name="position" data-parent="#accordion" data-parsley-class-handler="#slWrapper2"
                        data-parsley-errors-container="#slErrorContainer2" style="width:100%">
                        <option> </option>
                        <option value="Up" @if($advertising->position == 'Up') selected @endif>Up</option>
                        <option value="Down" @if($advertising->position == 'Down') selected @endif>Down</option>
                        <option value="Right" @if($advertising->position == 'Right') selected @endif>Right</option>
                        <option value="Left" @if($advertising->position == 'Left') selected @endif>Left</option>
                      </select>
                      <div id="slErrorContainer2"></div>
                    </div>
                  </div>
                </div>
              </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label class="ckbox">
                  <input id="ckbox2" name="status" type="checkbox" @if($advertising->status == 1) value="1" checked @else value="0" @endif>
                  <span>Activate</span>
                </label>
              </div>
            </div>
            </div><!-- row -->
            <div class="form-layout-footer">
              <button type="submit" class="btn btn-primary">Submit</button>
            </div><!-- form-layout-footer -->
            </form>
          </div><!-- form-layout -->
        </div><!-- br-section-wrapper -->
      </div><!-- br-pagebody -->   
@endsection
@include('admin.pages.advertising.edit.scripts')