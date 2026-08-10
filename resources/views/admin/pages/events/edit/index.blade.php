@extends('admin.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="author" content="ThemePixels">
    <meta name="csrf_token" content="{{csrf_token()}}">
@endsection
@section('title','Events')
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
            <a class="breadcrumb-item active" href="{{route('admin.events')}}">Events</a>
        </nav>
      </div>

      <div class="br-pagebody">
        <div class="br-section-wrapper">
          <div class="form-layout form-layout-1">
            <form class="parsley-style-1" id="event_form" method="post" enctype="multipart/form-data" data-parsley-validate>
            {{csrf_field()}}
            <div class="row mg-b-25">
              <div class="col-lg-6">
                <div class="user-img-upload">
                  <div class="fileUpload user-editimg">
                      <span><i class="fa fa-camera"></i> Upload</span>
                      <input type="file" id="imgInp" class="upload" name="image">
                  </div>
                  @if($event->image != null)
                  <img src="{{asset('public/images/articles/'.$event->image)}}" id="blah" class="img-circle" alt="">
                  @else
                  <img src="{{asset('vendors/img/1.jpg')}}" id="blah" class="img-circle" alt="">
                  @endif
                  <p>Image</p><hr>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="user-img-upload">
                  <div class="fileUpload user-editimg">
                      <span><i class="fa fa-camera"></i> Upload</span>
                      <input type="file" id="imgInp1" class="upload" name="logo">
                  </div>
                  @if($event->logo != null)
                  <img src="{{asset('public/images/articles/'.$event->logo)}}" id="blah1" class="img-circle" alt="">
                  @else
                  <img src="{{asset('vendors/img/1.jpg')}}" id="blah1" class="img-circle" alt="">
                  @endif
                  <p>Logo</p><hr>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Main Title in English</label>
                      <input type="hidden" value="{{Auth::user()->id}}" name="user_id">
                      <input type="hidden" value="{{$event->id}}" name="id">
                      <input class="form-control" value="{{$event->translate('en', true)->name}}" type="text" name="translatedAttrs[en][name]" data-parsley-class-handler="#fnWrapper">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Main Title in Arabic</label>
                      <input class="form-control" value="{{$event->translate('ar', true)->name}}" type="text" name="translatedAttrs[ar][name]" data-parsley-class-handler="#lnWrapper" dir="rtl">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
              <div class="d-flex">
                <div id="slWrapper2" class="parsley-select" style="width:100%">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Country</label>
                      <select class="form-control pmd-select2 select2-show-search" name="country_id" data-parent="#accordion" data-parsley-class-handler="#slWrapper2"
                        data-parsley-errors-container="#slErrorContainer2" style="width:100%">
                        @foreach($countries as $c)
                            <option value="{{$c->id}}" @if($event->country_id == $c->id) selected @endif>{{$c->name}}</option>
                        @endforeach
                      </select>
                      <div id="slErrorContainer2"></div>
                    </div>
                  </div>
                </div>
            </div>
              <!--<div class="col-lg-6">
                <div id="fnWrapper1" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Slug باللغة الانجليزية</label>
                      <input class="form-control" value="{{$event->translate('en', true)->slug}}" type="text" name="translatedAttrs[en][slug]" data-parsley-class-handler="#fnWrapper1">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper1" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Slug باللغة العربية</label>
                      <input class="form-control" value="{{$event->translate('ar', true)->slug}}" type="text" name="translatedAttrs[ar][slug]" data-parsley-class-handler="#lnWrapper1" dir="rtl">
                  </div>
                </div>
              </div>-->
              <div class="col-lg-6">
                <div id="fnWrapper2" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Header in English</label>
                      <input class="form-control" value="{{$event->translate('en', true)->header}}" type="text" name="translatedAttrs[en][header]" data-parsley-class-handler="#fnWrapper2">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper2" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Header in Arabic</label>
                      <input class="form-control" value="{{$event->translate('ar', true)->header}}" type="text" name="translatedAttrs[ar][header]" data-parsley-class-handler="#lnWrapper2" dir="rtl">
                  </div>
                </div>
              </div>
            <div class="col-lg-6">
              <div class="d-flex">
                <div id="slWrapper" class="parsley-select" style="width:100%">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Category</label>
                      <select class="form-control pmd-select2 select2-show-search" name="categ_id" data-parent="#accordion" data-parsley-class-handler="#slWrapper"
                        data-parsley-errors-container="#slErrorContainer" style="width:100%">
                        @foreach($groups as $group)
                          <option value="{{$group->id}}" @if($event->categ_id == $group->id) selected @endif>{{$group->translate('ar', true)->name}}</option>
                        @endforeach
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
                      <label class="control-label">Type</label>
                      <select class="form-control pmd-select2 select2-show-search" name="type" data-parent="#accordion" data-parsley-class-handler="#slWrapper1"
                        data-parsley-errors-container="#slErrorContainer1" style="width:100%">
                        <option value="Exhibition" @if($event->type == 'Exhibition') selected @endif>Exhibition</option>
                        <option value="Conference" @if($event->type == 'Conference') selected @endif>Conference</option>
                      </select>
                      <div id="slErrorContainer1"></div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group pmd-textfield pmd-textfield-floating-label pmd-textfield-floating-label-completed">
                    <label class="control-label">Date From</label>
                    <input type="date" class="form-control" name="date" id="txtDate0" autocomplete="off" value="{{$event->date}}"/>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group pmd-textfield pmd-textfield-floating-label pmd-textfield-floating-label-completed">
                    <label class="control-label">Date To</label>
                    <input type="date" class="form-control" name="to" id="txtDate0" autocomplete="off" value="{{$event->to}}"/>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper24" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">City</label>
                      <input class="form-control" type="text" name="city" data-parsley-class-handler="#lnWrapper24" value="{{$event->city}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper220" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Contact Person</label>
                      <input class="form-control" type="text" name="contact" data-parsley-class-handler="#fnWrapper220" value="{{$event->contact}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper221" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Website</label>
                      <input class="form-control" type="text" name="website" data-parsley-class-handler="#fnWrapper221" value="{{$event->website}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper222" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Email</label>
                      <input class="form-control" type="email" name="email" data-parsley-class-handler="#fnWrapper222" value="{{$event->email}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper223" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Location</label>
                      <input class="form-control" type="text" name="location" data-parsley-class-handler="#fnWrapper223" value="{{$event->location}}">
                  </div>
                </div>
              </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label class="ckbox">
                  <input id="ckbox1" name="top" type="checkbox" @if($event->top == 1) value="1" checked @else value="0" @endif>
                  <span>Featured</span>
                </label>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label class="ckbox">
                  <input id="ckbox2" name="status" type="checkbox" @if($event->status == 1) value="1" checked @else value="0" @endif>
                  <span>Show</span>
                </label>
              </div>
            </div>
            <div class="col-lg-12">
              <div id="fnWrapper5" class="parsley-input">
                  <div class="form-group">
                      <label class="control-label">Details in Arabic</label>
                      <textarea rows="7" class="form-control summernote1" name="translatedAttrs[ar][description]" data-parsley-class-handler="#fnWrapper5">{{$event->translate('ar', true)->description}}</textarea>
                  </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div id="fnWrapper5" class="parsley-input">
                  <div class="form-group">
                      <label class="control-label">Details in English</label>
                      <textarea rows="7" class="form-control summernote1" name="translatedAttrs[en][description]" data-parsley-class-handler="#fnWrapper5">{{$event->translate('en', true)->description}}</textarea>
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
@include('admin.pages.events.edit.scripts')