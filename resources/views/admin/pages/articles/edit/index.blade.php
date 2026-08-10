@extends('admin.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="author" content="ThemePixels">
    <meta name="csrf_token" content="{{csrf_token()}}">
@endsection
@section('title','Blog')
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
            <a class="breadcrumb-item active" href="{{route('admin.articles')}}">Articles</a>
        </nav>
      </div>

      <div class="br-pagebody">
        <div class="br-section-wrapper">
          <div class="form-layout form-layout-1">
            <form class="parsley-style-1" id="article_form" method="post" enctype="multipart/form-data" data-parsley-validate>
            {{csrf_field()}}
            <div class="row mg-b-25">
              <div class="col-lg-12">
                <div class="user-img-upload">
                  <div class="fileUpload user-editimg">
                      <span><i class="fa fa-camera"></i> Upload</span>
                      <input type="file" id="imgInp" class="upload" name="image">
                  </div>
                  @if($article->image != null)
                  <img src="{{asset('public/images/articles/'.$article->image)}}" id="blah" class="img-circle" alt="">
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
                      <input type="hidden" value="{{$article->id}}" name="id">
                      <input class="form-control" value="{{$article->translate('en', true)->name}}" type="text" name="translatedAttrs[en][name]" data-parsley-class-handler="#fnWrapper">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Main Title in Arabic</label>
                      <input class="form-control" value="{{$article->translate('ar', true)->name}}" type="text" name="translatedAttrs[ar][name]" data-parsley-class-handler="#lnWrapper" dir="rtl">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group pmd-textfield pmd-textfield-floating-label pmd-textfield-floating-label-completed">
                    <label class="control-label">Date</label>
                    <input type="date" class="form-control" name="date" id="txtDate0" autocomplete="off" value="{{$article->date}}"/>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper77" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Source</label>
                      <input class="form-control" value="{{$article->source}}" type="text" name="source" data-parsley-class-handler="#lnWrapper77">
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
                            <option value="{{$c->id}}" @if($article->country_id == $c->id) selected @endif>{{$c->name}}</option>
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
                      <input class="form-control" value="{{$article->translate('en', true)->slug}}" type="text" name="translatedAttrs[en][slug]" data-parsley-class-handler="#fnWrapper1">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper1" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Slug باللغة العربية</label>
                      <input class="form-control" value="{{$article->translate('ar', true)->slug}}" type="text" name="translatedAttrs[ar][slug]" data-parsley-class-handler="#lnWrapper1" dir="rtl">
                  </div>
                </div>
              </div>-->
              <div class="col-lg-6">
                <div id="fnWrapper2" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Header in English</label>
                      <input class="form-control" value="{{$article->translate('en', true)->header}}" type="text" name="translatedAttrs[en][header]" data-parsley-class-handler="#fnWrapper2">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper2" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Header in Arabic</label>
                      <input class="form-control" value="{{$article->translate('ar', true)->header}}" type="text" name="translatedAttrs[ar][header]" data-parsley-class-handler="#lnWrapper2" dir="rtl">
                  </div>
                </div>
              </div>
            <div class="col-lg-6">
              <div class="d-flex">
                <div id="slWrapper" class="parsley-select" style="width:100%">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Category</label>
                      <select class="form-control pmd-select2 select2-show-search" name="type_id" data-parent="#accordion" data-parsley-class-handler="#slWrapper"
                        data-parsley-errors-container="#slErrorContainer" style="width:100%">
                        @foreach($groups as $group)
                          <option value="{{$group->id}}" @if($article->type_id == $group->id) selected @endif>{{$group->translate('ar', true)->name}}</option>
                        @endforeach
                      </select>
                      <div id="slErrorContainer"></div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="col-lg-6">
              <div class="d-flex">
                <div id="slWrapper3" class="parsley-select" style="width:100%">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Page Category</label>
                      <select class="form-control pmd-select2 select2-show-search" name="type" data-parent="#accordion" data-parsley-class-handler="#slWrapper3"
                        data-parsley-errors-container="#slErrorContainer3" style="width:100%">
                        <option value="News" @if($article->type == "News") selected @endif>News</option>
                        <option value="Editorial" @if($article->type == "Editorial") selected @endif>Editorial</option>
                        <option value="Reports" @if($article->type == "Reports") selected @endif>Reports</option>
                        <!--<option value="Industry Reports" @if($article->type == "Industry Reports") selected @endif>Industry Reports</option>-->
                        <option value="Interviews" @if($article->type == "Interviews") selected @endif>Interviews</option>
                        <option value="Expert" @if($article->type == "Expert") selected @endif>Expert</option>
                        <option value="Blog" @if($article->type == "Blog") selected @endif>Blog</option>
                        <option value="Press Release" @if($article->type == "Press Release") selected @endif>Press Release</option>
                      </select>
                      <div id="slErrorContainer3"></div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="ckbox">
                  <input id="ckbox1" name="top" type="checkbox" @if($article->top == 1) value="1" checked @else value="0" @endif>
                  <span>Featured</span>
                </label>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="ckbox">
                  <input id="ckbox2" name="status" type="checkbox" @if($article->status == 1) value="1" checked @else value="0" @endif>
                  <span>Show</span>
                </label>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="ckbox">
                  <input id="ckbox3" name="highlight" type="checkbox" @if($article->highlight == 1) value="1" checked @else value="0" @endif>
                  <span>Highlighted</span>
                </label>
              </div>
            </div>
            <div class="col-lg-12">
              <div id="fnWrapper5" class="parsley-input">
                  <div class="form-group">
                      <label class="control-label">First Paragraph</label>
                      <textarea rows="7" class="form-control summernote" name="translatedAttrs[en][description]" data-parsley-class-handler="#fnWrapper5">{{$article->translate('en', true)->description}}</textarea>
                  </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div id="lnWrapper5" class="parsley-input">
                  <div class="form-group">
                      <label class="control-label">Second Paragraph</label>
                      <textarea rows="7" class="form-control summernote" name="translatedAttrs[ar][description]" data-parsley-class-handler="#lnWrapper5">{{$article->translate('ar', true)->description}}</textarea>
                  </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div id="fnWrapper5" class="parsley-input">
                  <div class="form-group">
                      <label class="control-label">Third Paragraph</label>
                      <textarea rows="7" class="form-control summernote" name="translatedAttrs[en][details]" data-parsley-class-handler="#fnWrapper5">{{$article->translate('en', true)->details}}</textarea>
                  </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div id="lnWrapper5" class="parsley-input">
                  <div class="form-group">
                      <label class="control-label">Forth Paragraph</label>
                      <textarea rows="7" class="form-control summernote" name="translatedAttrs[ar][details]" data-parsley-class-handler="#lnWrapper5">{{$article->translate('ar', true)->details}}</textarea>
                  </div>
              </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group custom-inputfile" style="margin-left: 10px !important;">
                  <input type="file" name="file" id="file-6" class="inputfile inputfile-6" value="{{$article->file}}">
                  <label for="file-6"><span></span> <strong><svg xmlns="http://www.w3.org/2000/svg" width="20" height="17" viewBox="0 0 20 17"><path d="M10 0l-5.2 4.9h3.3v5.1h3.8v-5.1h3.3l-5.2-4.9zm9.3 11.5l-3.2-2.1h-2l3.4 2.6h-3.5c-.1 0-.2.1-.2.1l-.8 2.3h-6l-.8-2.2c-.1-.1-.1-.2-.2-.2h-3.6l3.4-2.6h-2l-3.2 2.1c-.4.3-.7 1-.6 1.5l.6 3.1c.1.5.7.9 1.2.9h16.3c.6 0 1.1-.4 1.3-.9l.6-3.1c.1-.5-.2-1.2-.7-1.5z"/></svg>Choose File&hellip;</strong></label>
                </div>
              </div>
              <div class="col-lg-12" id="progress_bar" style="display:none;">
                <div class="progress" id="myProgress">
                    <div id="myBar" class="progress-bar bg-danger wd-95p" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                </div><br>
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
@include('admin.pages.articles.edit.scripts')