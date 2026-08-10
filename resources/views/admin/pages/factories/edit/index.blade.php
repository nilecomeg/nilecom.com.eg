@extends('admin.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="author" content="ThemePixels">
    <meta name="csrf_token" content="{{csrf_token()}}">
@endsection
@section('title','Projects')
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
            <a class="breadcrumb-item active" href="{{route('admin.factories')}}">Projects</a>
        </nav>
      </div>

      <div class="br-pagebody">
        <div class="br-section-wrapper">
          <div class="form-layout form-layout-1">
            <form class="parsley-style-1" id="factory_form" method="post" enctype="multipart/form-data" data-parsley-validate>
            {{csrf_field()}}
            <div class="row mg-b-25">
              <div class="col-lg-6">
                <div class="user-img-upload">
                  <div class="fileUpload user-editimg">
                      <span><i class="fa fa-camera"></i> Upload</span>
                      <input type="file" id="imgInp" class="upload" name="logo">
                  </div>
                  @if($factory->image != null)
                  <img src="{{asset('public/images/factories/'.$factory->logo)}}" id="blah" class="img-circle" alt="">
                  @else
                  <img src="{{asset('vendors/img/1.jpg')}}" id="blah" class="img-circle" alt="">
                  @endif
                  <p>Logo</p><hr>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="user-img-upload">
                  <div class="fileUpload user-editimg">
                      <span><i class="fa fa-camera"></i> Upload</span>
                      <input type="file" id="imgInp1" class="upload" name="image">
                  </div>
                  @if($factory->image != null)
                  <img src="{{asset('public/images/factories/'.$factory->image)}}" id="blah1" class="img-circle" alt="">
                  @else
                  <img src="{{asset('vendors/img/1.jpg')}}" id="blah1" class="img-circle" alt="">
                  @endif
                  <p>Advertising Image</p><hr>
                </div>
              </div>
              <div class="col-lg-12">
                <div id="lnWrapper7" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Advertising Url</label>
                      <input type="hidden" value="{{Auth::user()->id}}" name="user_id">
                      <input type="hidden" value="{{$factory->id}}" name="id">
                      <input class="form-control" type="text" name="url" data-parsley-class-handler="#lnWrapper7" value="{{$factory->url}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                  <div class="d-flex">
                    <div id="slWrapper" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">Categories</label>
                        <select class="form-control pmd-select2 select2-show-search" name="categories[]" data-parsley-class-handler="#slWrapper"
                          data-parsley-errors-container="#slErrorContainer" style="width:100%" multiple>
                            @foreach($factory->categories as $c)
                              <option selected value="{{$c->id}}">{{$c->id}} : {{$c->translate('en', true)->name}}</option>
                            @endforeach
                            @foreach($groups as $category)
                              <option value="{{$category->id}}">{{$category->id}} : {{$category->translate('en', true)->name}}</option>
                            @endforeach
                        </select>
                        <div id="slErrorContainer"></div>
                      </div>
                    </div>
                  </div>
                </div>
              <div class="col-lg-6">
                <div id="fnWrapper" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Name</label>
                      <input class="form-control" type="text" name="name" data-parsley-class-handler="#fnWrapper" value="{{$factory->name}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Activities</label>
                      <input class="form-control" type="text" name="activities" data-parsley-class-handler="#lnWrapper" value="{{$factory->activities}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper2" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Contact Person</label>
                      <input class="form-control" type="text" name="contact" data-parsley-class-handler="#fnWrapper2" value="{{$factory->contact}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper2" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Year Estaplished</label>
                      <input class="form-control" type="text" name="year" data-parsley-class-handler="#lnWrapper2" value="{{$factory->year}}">
                  </div>
                </div>
              </div>
            
            <div class="col-lg-3">
              <div class="form-group">
                <label class="ckbox">
                  <input id="ckbox1" name="top" type="checkbox" @if($factory->top == 1) value="1" checked @else value="0" @endif>
                  <span>Featured</span>
                </label>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label class="ckbox">
                  <input id="ckbox2" name="status" type="checkbox" @if($factory->status == 1) value="1" checked @else value="0" @endif>
                  <span>Show</span>
                </label>
              </div>
            </div>
            <div class="col-lg-12">
                <div id="lnWrapper1" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Address</label>
                      <input class="form-control" type="text" name="address" data-parsley-class-handler="#lnWrapper1" value="{{$factory->address}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
              <div class="d-flex">
                <div id="slWrapper3" class="parsley-select" style="width:100%">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Country</label>
                      <select class="form-control pmd-select2 select2-show-search" name="country_id" data-parent="#accordion" data-parsley-class-handler="#slWrapper3"
                        data-parsley-errors-container="#slErrorContainer3" style="width:100%">
                        @foreach($countries as $c)
                            <option value="{{$c->id}}" @if($factory->country_id == $c->id) selected @endif>{{$c->name}}</option>
                        @endforeach
                      </select>
                      <div id="slErrorContainer3"></div>
                    </div>
                  </div>
                </div>
            </div>
              <div class="col-lg-6">
              <div class="d-flex">
                <div id="slWrapper2" class="parsley-select" style="width:100%">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">City</label>
                      <select class="form-control pmd-select2 select2-show-search" name="city" data-parent="#accordion" data-parsley-class-handler="#slWrapper2"
                        data-parsley-errors-container="#slErrorContainer2" style="width:100%">
                        <option value="{{$factory->city}}" selected >{{$factory->city}}</option>
                        <option value="Cairo">Cairo</option>
                                            <option value="Alexandria">Alexandria</option>
                                            <option value="Qalyubia">Qalyubia</option>
                                            <option value="Ismailia">Ismailia</option>
                                            <option value="Kafr El-Sheikh">Kafr El-Sheikh</option>
                                            <option value="Aswan">Aswan</option>
                                            <option value="Assiut">Assiut</option>
                                            <option value="Luxor">Luxor</option>
                                            <option value="New Valley">New Valley</option>
                                            <option value="North Sinai">North Sinai</option>
                                            <option value="Beheira">Beheira</option>
                                            <option value="Beni Suef">Beni Suef</option>
                                            <option value="Port Said">Port Said</option>
                                            <option value="Red Sea">Red Sea</option>
                                            <option value="Giza">Giza</option>
                                            <option value="Dakahlia">Dakahlia</option>
                                            <option value="South Sinai">South Sinai</option>
                                            <option value="Damietta">Damietta</option>
                                            <option value="Sohag">Sohag</option>
                                            <option value="Suez">Suez</option>
                                            <option value="Sharqiya">Sharqiya</option>
                                            <option value="Gharbeya">Gharbeya</option>
                                            <option value="Fayoum">Fayoum</option>
                                            <option value="Qena">Qena</option>
                                            <option value="Matrouh">Matrouh</option>
                                            <option value="Menoufia">Menoufia</option>
                                            <option value="Minya">Minya</option>
                      </select>
                      <div id="slErrorContainer2"></div>
                    </div>
                  </div>
                </div>
            </div>
              <div class="col-lg-6">
                <div id="lnWrapper5" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Phone</label>
                      <input class="form-control" type="text" name="phone" data-parsley-class-handler="#lnWrapper5" value="{{$factory->phone}}">
                  </div>
                </div>
              </div>
              
              <div class="col-lg-6">
                <div id="fnWrapper" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Email</label>
                      <input class="form-control" type="text" name="email" data-parsley-class-handler="#fnWrapper" value="{{$factory->email}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper1" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Postal Code</label>
                      <input class="form-control" type="text" name="postal" data-parsley-class-handler="#fnWrapper1" value="{{$factory->postal}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper3" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Website</label>
                      <input class="form-control" type="text" name="website" data-parsley-class-handler="#fnWrapper3" value="{{$factory->website}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div id="fnWrapper2" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Products</label>
                      <input class="form-control" type="text" name="products" data-parsley-class-handler="#fnWrapper2" value="{{$factory->products}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper6" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Number of Employees</label>
                      <input class="form-control" type="text" name="employees" data-parsley-class-handler="#lnWrapper6" value="{{$factory->employees}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper1" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Rating</label>
                      <select class="form-control pmd-select2 select2-show-search" name="rating" data-parent="#accordion" data-parsley-class-handler="#slWrapper1"
                        data-parsley-errors-container="#slErrorContainer1" style="width:100%">
                        <option value="1 Star" @if($factory->rating == '1 Star') selected @endif>1 Star</option>
                        <option value="2 Stars" @if($factory->rating == '2 Stars') selected @endif>2 Stars</option>
                        <option value="3 Stars" @if($factory->rating == '3 Stars') selected @endif>3 Stars</option>
                        <option value="4 Stars" @if($factory->rating == '4 Stars') selected @endif>4 Stars</option>
                        <option value="5 Stars" @if($factory->rating == '5 Stars') selected @endif>5 Stars</option>
                      </select>
                      <div id="slErrorContainer1"></div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper7" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Imports Amount</label>
                      <input class="form-control" type="number" name="imports" data-parsley-class-handler="#lnWrapper7" value="{{$factory->imports}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper8" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Exports Amount</label>
                      <input class="form-control" type="number" name="exports" data-parsley-class-handler="#lnWrapper8" value="{{$factory->exports}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper9" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Local Purchase</label>
                      <input class="form-control" type="number" name="purchase" data-parsley-class-handler="#lnWrapper9" value="{{$factory->purchase}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper10" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Local Sales</label>
                      <input class="form-control" type="number" name="sales" data-parsley-class-handler="#lnWrapper10" value="{{$factory->sales}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper11" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Capital Investments</label>
                      <input class="form-control" type="number" name="capital" data-parsley-class-handler="#lnWrapper11" value="{{$factory->capital}}">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper12" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Production Value</label>
                      <input class="form-control" type="number" name="production" data-parsley-class-handler="#lnWrapper12" value="{{$factory->production}}">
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
@include('admin.pages.factories.edit.scripts')