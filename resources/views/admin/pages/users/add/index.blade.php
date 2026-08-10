@extends('admin.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="author" content="ThemePixels">
    <meta name="csrf_token" content="{{csrf_token()}}">
@endsection
@section('title','Users')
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
            <a class="breadcrumb-item active" href="{{route('admin.users')}}">Users</a>
        </nav>
      </div><!-- br-pageheader -->
      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <h4 class="tx-gray-800 mg-b-5">Users Form</h4>
        <p class="mg-b-0">Forms are used to collect user information with different element types of input, select, checkboxes, radios and more.</p>
      </div>

      <div class="br-pagebody">
        <div class="br-section-wrapper">
          <div class="form-layout form-layout-1">
            <form class="parsley-style-1" id="user_form" method="post" enctype="multipart/form-data" data-parsley-validate>
            {{csrf_field()}}
            <div class="row mg-b-25">
              <div class="col-lg-12">
                <div class="user-img-upload">
                  <div class="fileUpload user-editimg">
                      <span><i class="fa fa-camera"></i> Upload</span>
                      <input type="file" id="imgInp" class="upload" name="image">
                  </div>
                  <img src="{{asset('vendors/img/1.jpg')}}" id="blah" class="img-circle" alt="">
                  <p> </p><hr>
                </div>
              </div><!-- col-12 -->
              <div class="col-lg-6">
                <div id="fnWrapper" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Full Name</label>
                      <input class="form-control" type="text" name="name" data-parsley-class-handler="#fnWrapper" required autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label"> Email</label>
                      <input class="form-control" type="email" name="email" data-parsley-class-handler="#lnWrapper" required autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper5" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label"> Mobile</label>
                      <input class="form-control" type="text" name="mobile" data-parsley-class-handler="#fnWrapper5" required autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper55" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label"> Phone</label>
                      <input class="form-control" type="text" name="phone" data-parsley-class-handler="#fnWrapper55" autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper8" class="parsley-input">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">Password</label>
                        <input class="form-control" type="password" name="password" data-parsley-class-handler="#fnWrapper8" required autocomplete="off">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div id="fnWrapper2" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label"> Job Title</label>
                      <input class="form-control" type="text" name="title" data-parsley-class-handler="#fnWrapper2" autocomplete="off">
                  </div>
                </div>
              </div>
              <!--<div class="col-lg-6">
                <div id="lnWrapper5" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Bio</label>
                      <input class="form-control" type="text" name="bio" data-parsley-class-handler="#lnWrapper5" autocomplete="off">
                  </div>
                </div>
              </div>-->
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label"> Role</label>
                        <select class="form-control pmd-select2 select2-show-search" name="role" data-parsley-class-handler="#slWrapper"
                          data-parsley-errors-container="#slErrorContainer" style="width:100%" required>
                          <option></option>
                          @foreach($roles as $role)
                            <option value="{{$role->name}}">{{$role->name}}</option>
                          @endforeach
                        </select>
                        <div id="slErrorContainer"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper66" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Address</label>
                      <input class="form-control" type="text" name="address" data-parsley-class-handler="#fnWrapper66"  autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper6" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">City</label>
                      <input class="form-control" type="text" name="city" data-parsley-class-handler="#fnWrapper6"  autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper7" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">State</label>
                      <input class="form-control" type="text" name="state" data-parsley-class-handler="#fnWrapper7"  autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
              <div class="d-flex">
                <div id="slWrapper2" class="parsley-select" style="width:100%">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Country</label>
                      <select class="form-control pmd-select2 select2-show-search" name="country" data-parent="#accordion" data-parsley-class-handler="#slWrapper2"
                        data-parsley-errors-container="#slErrorContainer2" style="width:100%" >
                        <option></option>
                          @foreach($countries as $country)
                            <option value="{{$country->id}}">{{$country->name}}</option>
                          @endforeach
                      </select>
                      <div id="slErrorContainer2"></div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div id="fnWrapper9" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Website</label>
                      <input class="form-control" type="text" name="website" data-parsley-class-handler="#fnWrapper9" autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper10" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Fax</label>
                      <input class="form-control" type="text" name="fax" data-parsley-class-handler="#fnWrapper10" autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper11" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Company</label>
                      <input class="form-control" type="text" name="company" data-parsley-class-handler="#fnWrapper11" autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper4" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">Business Category</label>
                        <select class="form-control pmd-select2 select2-show-search" name="business" data-parsley-class-handler="#slWrapper4"
                          data-parsley-errors-container="#slErrorContainer4" style="width:100%" required>
                          <option> </option>
                                        	<option value="garment-manufacturer">Garment-Manufacturer</option>
                                        	<option value="garment-importer">Garment-Importer</option>
                                        	<option value="garment-buyinghouse">Garment-Buying House</option>
                                        	<option value="garment-stocklot">Garment-Stocklot Dealer</option>
                                        	<option value="fabrics-manufacturer">Fabrics-Manufacturer</option>
                                        
                                        	<option value="fabrics-importer">Fabrics-Importer</option>
                                        	<option value="fabrics-buyinghouse">Fabrics-Buying House</option>
                                        	<option value="fabrics-stocklot">Fabrics-Stocklot Dealer</option>
                                        	<option value="fibre-manufacturer">Fibre-Manufacturer</option>
                                        	<option value="fibre-importer">Fibre-Importer</option>
                                        	<option value="fibre-buyinghouse">Fibre-Buying House</option>
                                        
                                        	<option value="accessory-manufacturer">Accessories-Manufacturer</option>
                                        	<option value="accessory-importer">Accessories-Importer</option>
                                        	<option value="accessory-dealer">Accessories-Dealer</option>
                                        	<option value="machinery-manufacturer">Machinery-Manufacturer</option>
                                        	<option value="machinery-importer">Machinery-Importer</option>
                                        	<option value="machinery-dealer">Machinery-Dealer</option>
                                        
                                        	<option value="equipment-manufacturer">Equipment-Manufacturer</option>
                                        	<option value="equipment-importer">Equipment-Importer</option>
                                        	<option value="equipment-dealer">Equipment-Dealer</option>
                                        	<option value="trims-manufacturer">Trims-Manufacturer</option>
                                        	<option value="trims-importer">Trims-Importer</option>
                                        	<option value="trims-dealer">Trims-Dealer</option>
                                        
                                        	<option value="yarn-manufacturer">Yarn-Manufacturer</option>
                                        	<option value="yarn-importer">Yarn-Importer</option>
                                        	<option value="Yarn-Buying House">Yarn-Buying House</option>
                                        	<option value="Dyes-Manufacturer">Dyes-Manufacturer</option>
                                        	<option value="Dyes-Importer">Dyes-Importer</option>
                                        	<option value="Dyes-Dealer">Dyes-Dealer</option>
                                        
                                        	<option value="Garment-Consultant">Garment-Consultant</option>
                                        	<option value="Texile-Consultant">Texile-Consultant</option>
                                        	<option value="Finance-Consultant">Finance-Consultant</option>
                                        	<option value="Custom-Consultant">Custom-Consultant</option>
                                        	<option value="Shipping-Carrier">Shipping-Carrier</option>
                                        	<option value="Shipping-Company">Shipping-Company</option>
                                        
                                        	<option value="Courier-Company">Courier-Company</option>
                                        	<option value="Logistics-Warehousing">Logistics-Warehousing</option>
                                        	<option value="Software-IT-Services">Software-IT-Services</option>
                                        	<option value="JobWork">JobWork</option>
                                        	<option value="Inspection-Service">Inspection-Service</option>
                                        	<option value="Laundry-Unit">Laundry-Unit</option>
                                        
                                        	<option value="Agents-Brokers">Agents-Brokers</option>
                                        	<option value="Trade Organisations">Trade Organisations</option>
                                        	<option value="Fashion and Image Management">Fashion and Image Management</option>
                                        	<option value="Packaging">Packaging</option>
                                        	<option value="E-shops Online Portals">E-shops Online Portals</option>
                        </select>
                        <div id="slErrorContainer4"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
              <div class="form-group">
                <label class="ckbox">
                  <input id="ckbox1" name="subscribe" type="checkbox">
                  <span>Subscribe to Newsletter</span>
                </label>
              </div>
            </div>
              <div class="col-lg-12">
                <div id="lnWrapper13" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">Products</label>
                      <input class="form-control" type="text" name="products" data-parsley-class-handler="#lnWrapper13" autocomplete="off">
                  </div>
                </div>
              </div>
              
            <div class="col-lg-12">
              <button type="submit" class="btn btn-primary">Submit</button>
            </div><!-- form-layout-footer -->
            </form>
          </div><!-- form-layout -->
        </div><!-- br-section-wrapper -->
      </div><!-- br-pagebody -->   
@endsection
@include('admin.pages.users.add.scripts')