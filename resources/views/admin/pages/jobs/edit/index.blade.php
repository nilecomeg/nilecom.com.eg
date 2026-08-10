@extends('admin.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="author" content="ThemePixels">
    <meta name="csrf_token" content="{{csrf_token()}}">
@endsection
@section('title','Jobs')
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
            <a class="breadcrumb-item active" href="{{route('admin.jobs')}}">Jobs</a>
        </nav>
      </div>

      <div class="br-pagebody">
        <div class="br-section-wrapper">
          <div class="form-layout form-layout-1">
            <form class="parsley-style-1" id="job_form" method="post" enctype="multipart/form-data" data-parsley-validate>
            {{csrf_field()}}
            <div class="row mg-b-25">
              <div class="col-lg-12">
                <div class="user-img-upload">
                  <div class="fileUpload user-editimg">
                      <span><i class="fa fa-camera"></i> Upload</span>
                      <input type="file" id="imgInp" class="upload" name="image">
                  </div>
                  @if($job->image != null)
                  <img src="{{asset('public/images/jobs/'.$job->image)}}" id="blah" class="img-circle" alt="">
                  @else
                  <img src="{{asset('vendors/img/1.jpg')}}" id="blah" class="img-circle" alt="">
                  @endif
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Main Title in English</label>
                      <input type="hidden" value="{{Auth::user()->id}}" name="user_id">
                      <input type="hidden" value="{{$job->id}}" name="id">
                      <input class="form-control" value="{{$job->translate('en', true)->name}}" type="text" name="translatedAttrs[en][name]" data-parsley-class-handler="#fnWrapper" required>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Main Title in Arabic</label>
                      <input class="form-control" value="{{$job->translate('en', true)->name}}" type="text" name="translatedAttrs[ar][name]" data-parsley-class-handler="#lnWrapper" dir="rtl" required>
                  </div>
                </div>
              </div>
              <!--<div class="col-lg-6">
                <div id="fnWrapper1" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Slug باللغة الانجليزية</label>
                      <input class="form-control" value="{{$job->translate('en', true)->slug}}" type="text" name="translatedAttrs[en][slug]" data-parsley-class-handler="#fnWrapper1" required>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper1" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Slug باللغة العربية</label>
                      <input class="form-control" value="{{$job->translate('en', true)->slug}}" type="text" name="translatedAttrs[ar][slug]" data-parsley-class-handler="#lnWrapper1" dir="rtl" required>
                  </div>
                </div>
              </div>-->
              <div class="col-lg-6">
                <div id="fnWrapper2" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Header in English</label>
                      <input class="form-control" value="{{$job->translate('en', true)->header}}" type="text" name="translatedAttrs[en][header]" data-parsley-class-handler="#fnWrapper2" required>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper2" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Header in Arabic</label>
                      <input class="form-control" value="{{$job->translate('en', true)->header}}" type="text" name="translatedAttrs[ar][header]" data-parsley-class-handler="#lnWrapper2" dir="rtl" required>
                  </div>
                </div>
              </div>
            <div class="col-lg-6">
              <div class="d-flex">
                <div id="slWrapper" class="parsley-select" style="width:100%">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Category</label>
                      <select class="form-control pmd-select2 select2-show-search" name="cate_id" data-parent="#accordion" data-parsley-class-handler="#slWrapper"
                        data-parsley-errors-container="#slErrorContainer" style="width:100%">
                        @foreach($groups as $group)
                          <option value="{{$group->id}}" @if($job->cate_id == $group->id) selected @endif>{{$group->translate('en', true)->name}}</option>
                        @endforeach
                      </select>
                      <div id="slErrorContainer"></div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="col-lg-6">
              <div class="d-flex">
                <div id="slWrapper" class="parsley-select" style="width:100%">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">City</label>
                      <select class="form-control pmd-select2 select2-show-search" name="city_id" data-parent="#accordion" data-parsley-class-handler="#slWrapper"
                        data-parsley-errors-container="#slErrorContainer" style="width:100%">
                        <option> </option>
                        @foreach($cities as $city)
                          <option value="{{$city->id}}" @if($job->city_id == $city->id) selected @endif>{{$city->translate('en', true)->name}}</option>
                        @endforeach
                      </select>
                      <div id="slErrorContainer"></div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label class="ckbox">
                  <input id="ckbox1" name="top" type="checkbox" @if($job->top == 1) value="1" checked @else value="0" @endif>
                  <span>Home</span>
                </label>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label class="ckbox">
                  <input id="ckbox2" name="status" type="checkbox" @if($job->status == 1) value="1" checked @else value="0" @endif>
                  <span>Activate</span>
                </label>
              </div>
            </div>
            <div class="col-lg-12">
              <div id="fnWrapper5" class="parsley-input">
                  <div class="form-group">
                      <label class="control-label">Details in Arabic</label>
                      <textarea rows="7" class="form-control summernote" name="translatedAttrs[ar][description]" data-parsley-class-handler="#fnWrapper5">{{$job->translate('ar', true)->description}}</textarea>
                  </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div id="fnWrapper5" class="parsley-input">
                  <div class="form-group">
                      <label class="control-label">Details in English</label>
                      <textarea rows="7" class="form-control summernote" name="translatedAttrs[en][description]" data-parsley-class-handler="#fnWrapper5">{{$job->translate('en', true)->description}}</textarea>
                  </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div id="fnWrapper6" class="parsley-input">
                  <div class="form-group">
                      <label class="control-label">Details in Arabic</label>
                      <textarea rows="7" class="form-control summernote" name="translatedAttrs[ar][details]" data-parsley-class-handler="#fnWrapper6">{{$job->translate('ar', true)->details}}</textarea>
                  </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div id="fnWrapper7" class="parsley-input">
                  <div class="form-group">
                      <label class="control-label">Details in English</label>
                      <textarea rows="7" class="form-control summernote" name="translatedAttrs[en][details]" data-parsley-class-handler="#fnWrapper7">{{$job->translate('en', true)->details}}</textarea>
                  </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div id="fnWrapper8" class="parsley-input">
                  <div class="form-group">
                      <label class="control-label">Requirements in Arabic</label>
                      <textarea rows="7" class="form-control summernote" name="translatedAttrs[ar][requirements]" data-parsley-class-handler="#fnWrapper8">{{$job->translate('ar', true)->requirements}}</textarea>
                  </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div id="fnWrapper9" class="parsley-input">
                  <div class="form-group">
                      <label class="control-label">Requirements in English</label>
                      <textarea rows="7" class="form-control summernote" name="translatedAttrs[en][requirements]" data-parsley-class-handler="#fnWrapper9">{{$job->translate('en', true)->requirements}}</textarea>
                  </div>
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
@include('admin.pages.jobs.edit.scripts')