@extends('admin.layouts.master')
@section('meta')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="author" content="ThemePixels">
    <meta name="csrf_token" content="{{csrf_token()}}">
@endsection
@section('title','الرحلات')
@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.rtl.min.css" integrity="sha384-trxYGD5BY4TyBTvU5H23FalSCYwpLA0vWEvXXGm5eytyztxb+97WzzY+IWDOSbav" crossorigin="anonymous">
    <link href="{{asset('vendors/lib/font-awesome/css/font-awesome.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/Ionicons/css/ionicons.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/perfect-scrollbar/css/perfect-scrollbar.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/jquery-switchbutton/jquery.switchButton.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/highlightjs/github.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/datatables/jquery.dataTables.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/select2/css/select2.min.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/css/bootstrap-toggle.min.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/jt.timepicker/jquery.timepicker.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/spectrum/spectrum.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/bootstrap-tagsinput/bootstrap-tagsinput.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/ion.rangeSlider/css/ion.rangeSlider.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/lib/ion.rangeSlider/css/ion.rangeSlider.skinFlat.css')}}" rel="stylesheet">
    
    <!-- Bracket CSS -->
    <link rel="stylesheet" href="{{asset('vendors/css/dropzone.css')}}">
    <link rel="stylesheet" href="{{asset('vendors/css/bracket.css')}}">
    <link href="{{asset('vendors/toastr/toastr.min.css')}}" rel="stylesheet">
    <link href="{{asset('vendors/css/float-labels.css')}}" rel="stylesheet">
@endsection
@section('content')
    <!-- br-mainpanel -->
    <div class="br-pageheader pd-y-15 pd-l-20">
        <nav class="breadcrumb pd-0 mg-0 tx-12">
            <a class="breadcrumb-item" href="{{route('dashboard')}}">الرئيسية</a>
            <a class="breadcrumb-item active" href="{{route('admin.trips')}}">الرحلات</a>
        </nav>
      </div><!-- br-pageheader -->
      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">الرحلات</h6>
        <p class="mg-b-0">تُستخدم النماذج لجمع معلومات المستخدم بأنواع عناصر مختلفة للإدخال والتحديد ومربعات الاختيار وأجهزة الراديو والمزيد.</p>
      </div>
      <div class="br-pagebody">
        <div class="br-section-wrapper">
          <div class="form-layout form-layout-1">
            <form class="parsley-style-1" id="trip_form" method="post" enctype="multipart/form-data" data-parsley-validate>
            {{csrf_field()}}
            <div class="row mg-b-25">
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">الفئة</label>
                        <select onchange="categoryFunction()" class="form-control pmd-select2 select2-show-search" name="category" id="category" data-parsley-class-handler="#slWrapper"
                          data-parsley-errors-container="#slErrorContainer" style="width:100%" required>
                          <option value="First Class" @if($trip->category == "First Class") selected @endif>First Class</option>
                          <option value="VIP" @if($trip->category == "VIP") selected @endif>VIP</option>
                          <option value="Private" @if($trip->category == "Private") selected @endif>Private</option>
                        </select>
                        <div id="slErrorContainer"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="lnWrapper" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">السعر</label>
                      <input type="hidden" id="status" name="status" value="{{$trip->status}}">
                      <input type="hidden" value="{{$trip->id}}" name="id">
                      <input type="hidden" value="{{$one->id}}" name="one">
                      <input type="hidden" value="{{$two->id}}" name="two">
                      <input type="hidden" value="{{$three->id}}" name="three">
                      <input type="hidden" value="{{$four->id}}" name="four">
                      <input type="hidden" value="{{$five->id}}" name="five">
                      <input type="hidden" value="{{$six->id}}" name="six">
                      <input type="hidden" value="{{$seven->id}}" name="seven">
                      <input type="hidden" value="{{$eight->id}}" name="eight">
                      <input type="hidden" value="{{$nine->id}}" name="nine">
                      <input type="hidden" value="{{$ten->id}}" name="ten">
                      <input type="hidden" value="{{$eleven->id}}" name="eleven">
                      <input type="hidden" value="{{$twelve->id}}" name="twelve">
                      <input type="hidden" value="{{$thirteen->id}}" name="thirteen">
                      <input type="hidden" value="{{$fourteen->id}}" name="fourteen">
                      <input type="hidden" value="{{$fifteen->id}}" name="fifteen">
                      <input type="hidden" value="{{$sixteen->id}}" name="sixteen">
                      @if($trip->bus2_id != null)
                        <input type="hidden" value="{{$one2->id}}" name="one2">
                        <input type="hidden" value="{{$two2->id}}" name="two2">
                        <input type="hidden" value="{{$three2->id}}" name="three2">
                        <input type="hidden" value="{{$four2->id}}" name="four2">
                        <input type="hidden" value="{{$five2->id}}" name="five2">
                        <input type="hidden" value="{{$six2->id}}" name="six2">
                        <input type="hidden" value="{{$seven2->id}}" name="seven2">
                        <input type="hidden" value="{{$eight2->id}}" name="eight2">
                        <input type="hidden" value="{{$nine2->id}}" name="nine2">
                        <input type="hidden" value="{{$ten2->id}}" name="ten2">
                        <input type="hidden" value="{{$eleven2->id}}" name="eleven2">
                        <input type="hidden" value="{{$twelve2->id}}" name="twelve2">
                        <input type="hidden" value="{{$thirteen2->id}}" name="thirteen2">
                        <input type="hidden" value="{{$fourteen2->id}}" name="fourteen2">
                        <input type="hidden" value="{{$fifteen2->id}}" name="fifteen2">
                        <input type="hidden" value="{{$sixteen2->id}}" name="sixteen2">
                      @endif
                      <input class="form-control"  type="number" name="price" value="{{$trip->price}}" data-parsley-class-handler="#lnWrapper" required autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">التاريخ</label>
                      <input class="form-control datepicker dpd" type="text" name="date" value="{{$trip->date}}" data-date-format="dd-mm-yyyy" data-parsley-class-handler="#fnWrapper" autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                    <label class="control-label">الوقت</label>
                    <input type="time" class="form-control" name="time" value="{{$trip->time}}" autocomplete="off">
                  </div>
                </div>
              <div class="col-lg-6">
                <div id="fnWrapper1" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">عدد الكراسي</label>
                      <input class="form-control" type="number" name="persons" value="{{$trip->persons}}" min="0" data-parsley-class-handler="#fnWrapper1" required autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div id="fnWrapper2" class="parsley-input">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">عدد الحيوانات</label>
                        <input class="form-control" type="number" min="0" value="0" value="{{$trip->pets}}" name="pets" data-parsley-class-handler="#fnWrapper2" required autocomplete="off">
                    </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper1" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">من</label>
                        <select onchange="fromFunction()" class="form-control pmd-select2 select2-show-search" name="city1_id" id="city1_id" data-parsley-class-handler="#slWrapper1"
                          data-parsley-errors-container="#slErrorContainer1" style="width:100%" required>
                          @foreach($cities as $city)
                            <option value="{{$city->id}}" @if($city->id == $trip->city1_id) selected @endif>{{$city->translate('ar', true)->name}}</option>
                          @endforeach
                        </select>
                        <div id="slErrorContainer1"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper2" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">الي</label>
                        <select onchange="toFunction()" class="form-control pmd-select2 select2-show-search" name="city2_id" id="city2_id" data-parsley-class-handler="#slWrapper2"
                          data-parsley-errors-container="#slErrorContainer2" style="width:100%" required>
                          @foreach($cities as $city)
                            <option value="{{$city->id}}" @if($city->id == $trip->city2_id) selected @endif>{{$city->translate('ar', true)->name}}</option>
                          @endforeach
                        </select>
                        <div id="slErrorContainer2"></div>
                      </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-12" id="from_div">
                <div class="d-flex">
                  <div id="slWrapper41" class="parsley-select" style="width:100%;">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label select_data">
                      <label class="control-label">المحطات من</label>
                      <select class="form-control pmd-select2 select2-show-search" id="stations_from" name="stations_from[]" data-parsley-class-handler="#slWrapper41"
                        data-parsley-errors-container="#slErrorContainer41" style="width:100%" multiple required>
                        @foreach($stations_from as $station)
                          <option value="{{$station->id}}">{{$station->translate('ar', true)->name}}</option>
                        @endforeach
                        @foreach($trip->stations as $station)
                          @if($station->pivot->key == 'from')
                            <option selected value="{{$station->id}}">{{$station->translate('ar', true)->name}}</option>
                          @endif
                        @endforeach
                      </select>
                      <div id="slErrorContainer41"></div>
                    </div>
                  </div>
                </div>
              </div>
            <div class="col-lg-12" id="to_div">
                <div class="d-flex">
                  <div id="slWrapper42" class="parsley-select" style="width:100%;">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label select_data">
                      <label class="control-label">المحطات الي</label>
                      <select class="form-control pmd-select2 select2-show-search" id="stations_to" name="stations_to[]" data-parsley-class-handler="#slWrapper42"
                        data-parsley-errors-container="#slErrorContainer42" style="width:100%" multiple required>
                        @foreach($stations_to as $station)
                          <option value="{{$station->id}}">{{$station->translate('ar', true)->name}}</option>
                        @endforeach
                        @foreach($trip->stations as $station)
                          @if($station->pivot->key == 'to')
                            <option selected value="{{$station->id}}">{{$station->translate('ar', true)->name}}</option>
                          @endif
                        @endforeach
                      </select>
                      <div id="slErrorContainer42"></div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="row mg-t-10">
              <div class="col-lg-4">
                <label class="control-label">إختر عدد العربات:</label>
              </div>
              <div class="col-lg-4">
                <label class="rdiobox">
                  <input name="rdio" type="radio" onclick="ShowHideDiv()" id="bus" @if($trip->bus2_id == null) checked="" @endif value="bus">
                  <span>1</span>
                </label>
              </div><!-- col-4 -->
              <div class="col-lg-4 mg-t-20 mg-lg-t-0">
                <label class="rdiobox">
                  <input name="rdio" type="radio" onclick="ShowHideDiv()" id="buses" value="buses" @if($trip->bus2_id != null) checked="" @endif>
                  <span>2</span>
                </label>
              </div><!-- col-4 -->
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper3" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">العربة الأولي</label>
                        <select class="form-control pmd-select2 select2-show-search" name="bus1_id" data-parsley-class-handler="#slWrapper3"
                          data-parsley-errors-container="#slErrorContainer3" style="width:100%" required>
                          @foreach($buses as $bus)
                            <option value="{{$bus->id}}" @if($bus->id == $trip->bus1_id) selected @endif>{{$bus->code}}</option>
                          @endforeach
                        </select>
                        <div id="slErrorContainer3"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper4" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">العربة الثانية</label>
                        <select class="form-control pmd-select2 select2-show-search" name="bus2_id" id="buses2" data-parsley-class-handler="#slWrapper4"
                          data-parsley-errors-container="#slErrorContainer4" style="width:100%"  @if($trip->bus2_id == null) disabled @endif>
                          @if($trip->bus2_id == null) <option> </option> @endif
                          @foreach($buses as $bus)
                            <option value="{{$bus->id}}" @if($bus->id == $trip->bus2_id) selected @endif>{{$bus->code}}</option>
                          @endforeach
                        </select>
                        <div id="slErrorContainer4"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper73" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">سائق العربة الأولي</label>
                        <select class="form-control pmd-select2 select2-show-search" name="driver1" data-parsley-class-handler="#slWrapper73"
                          data-parsley-errors-container="#slErrorContainer73" style="width:100%" required>
                          @foreach($drivers as $driver)
                            <option @if($driver->id == $trip->driver1) selected @endif value="{{$driver->id}}">{{$driver->name}}</option>
                          @endforeach
                        </select>
                        <div id="slErrorContainer73"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper74" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">سائق العربة الثانية</label>
                        <select class="form-control pmd-select2 select2-show-search" name="driver2" id="driver2" data-parsley-class-handler="#slWrapper74"
                          data-parsley-errors-container="#slErrorContainer74" style="width:100%"   @if($trip->bus2_id == null) disabled @endif>
                          @foreach($drivers as $driver)
                            <option @if($driver->id == $trip->driver2) selected @endif value="{{$driver->id}}">{{$driver->name}}</option>
                          @endforeach
                        </select>
                        <div id="slErrorContainer74"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper5" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي السائق</label>
                        <select class="form-control pmd-select2 select2-show-search" name="one_status" data-parsley-class-handler="#slWrapper5"
                          data-parsley-errors-container="#slErrorContainer5" style="width:100%" required>
                          <option value="removed" selected>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer5"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper6" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي السائق</label>
                        <select class="form-control pmd-select2 select2-show-search" name="one2_status" id="one2" data-parsley-class-handler="#slWrapper6"
                          data-parsley-errors-container="#slErrorContainer6" style="width:100%"  @if($trip->bus2_id == null) disabled @endif>
                          <option value="removed" selected>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer6"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper7" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 2</label>
                        <select class="form-control pmd-select2 select2-show-search" name="two_status" data-parsley-class-handler="#slWrapper7"
                          data-parsley-errors-container="#slErrorContainer7" style="width:100%" required>
                          <option value="removed" selected>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer7"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper8" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 2</label>
                        <select class="form-control pmd-select2 select2-show-search" name="two2_status" id="two2" data-parsley-class-handler="#slWrapper8"
                          data-parsley-errors-container="#slErrorContainer8" style="width:100%"  @if($trip->bus2_id == null) disabled @endif>
                          <option value="removed" selected>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer8"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper9" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي مميز 3</label>
                        <select class="form-control pmd-select2 select2-show-search" name="three_status" id="three" data-parsley-class-handler="#slWrapper9"
                          data-parsley-errors-container="#slErrorContainer9" style="width:100%" required>
                          <option value="canbepicked" @if($three->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($three->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($three->status == "removed") selected @endif>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer9"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper10" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي مميز 3</label>
                        <select class="form-control pmd-select2 select2-show-search" name="three2_status" id="three2" data-parsley-class-handler="#slWrapper10"
                          data-parsley-errors-container="#slErrorContainer10" style="width:100%"  @if($trip->bus2_id == null) disabled @endif>
                          @if($three2 != null)
                          <option value="canbepicked" @if($three2->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($three2->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($three2->status == "removed") selected @endif>لا يمكن حجزه</option>
                          @else
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
                          @endif
                        </select>
                        <div id="slErrorContainer10"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper11" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 4</label>
                        <select class="form-control pmd-select2 select2-show-search" name="four_status" id="four" data-parsley-class-handler="#slWrapper11"
                          data-parsley-errors-container="#slErrorContainer11" style="width:100%" required>
                          <option value="canbepicked" @if($four->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($four->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($four->status == "removed") selected @endif>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer11"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper12" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 4</label>
                        <select class="form-control pmd-select2 select2-show-search" name="four2_status" id="four2" data-parsley-class-handler="#slWrapper12"
                          data-parsley-errors-container="#slErrorContainer12" style="width:100%"  @if($trip->bus2_id == null) disabled @endif>
                          @if($four2 != null)
                          <option value="canbepicked" @if($four2->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($four2->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($four2->status == "removed") selected @endif>لا يمكن حجزه</option>
                          @else
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
                          @endif
                        </select>
                        <div id="slErrorContainer12"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper13" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 5</label>
                        <select class="form-control pmd-select2 select2-show-search" name="five_status" id="five" data-parsley-class-handler="#slWrapper13"
                          data-parsley-errors-container="#slErrorContainer13" style="width:100%" required>
                          <option value="canbepicked" @if($five->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($five->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($five->status == "removed") selected @endif>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer13"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper14" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 5</label>
                        <select class="form-control pmd-select2 select2-show-search" name="five2_status" id="five2" data-parsley-class-handler="#slWrapper14"
                          data-parsley-errors-container="#slErrorContainer14" style="width:100%"  @if($trip->bus2_id == null) disabled @endif>
                          @if($five2 != null)
                          <option value="canbepicked" @if($five2->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($five2->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($five2->status == "removed") selected @endif>لا يمكن حجزه</option>
                          @else
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
                          @endif
                        </select>
                        <div id="slErrorContainer14"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper15" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 6</label>
                        <select class="form-control pmd-select2 select2-show-search" name="six_status" id="six" data-parsley-class-handler="#slWrapper15"
                          data-parsley-errors-container="#slErrorContainer15" style="width:100%" required>
                          <option value="canbepicked" @if($six->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($six->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($six->status == "removed") selected @endif>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer15"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper16" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 6</label>
                        <select class="form-control pmd-select2 select2-show-search" name="six2_status" id="six2" data-parsley-class-handler="#slWrapper16"
                          data-parsley-errors-container="#slErrorContainer16" style="width:100%"  @if($trip->bus2_id == null) disabled @endif>
                          @if($six2 != null)
                          <option value="canbepicked" @if($six2->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($six2->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($six2->status == "removed") selected @endif>لا يمكن حجزه</option>
                          @else
                          <option value="canbepicked">يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed" selected>لا يمكن حجزه</option>
                          @endif
                        </select>
                        <div id="slErrorContainer16"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper17" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 7</label>
                        <select class="form-control pmd-select2 select2-show-search" name="seven_status" id="seven" data-parsley-class-handler="#slWrapper17"
                          data-parsley-errors-container="#slErrorContainer17" style="width:100%" required>
                          <option value="canbepicked" @if($seven->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($seven->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($seven->status == "removed") selected @endif>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer17"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper18" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 7</label>
                        <select class="form-control pmd-select2 select2-show-search" name="seven2_status" id="seven2" data-parsley-class-handler="#slWrapper18"
                          data-parsley-errors-container="#slErrorContainer18" style="width:100%"  @if($trip->bus2_id == null) disabled @endif>
                          @if($seven2 != null)
                          <option value="canbepicked" @if($seven2->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($seven2->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($seven2->status == "removed") selected @endif>لا يمكن حجزه</option>
                          @else
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
                          @endif
                        </select>
                        <div id="slErrorContainer18"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper19" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 8</label>
                        <select class="form-control pmd-select2 select2-show-search" name="eight_status" id="eight" data-parsley-class-handler="#slWrapper19"
                          data-parsley-errors-container="#slErrorContainer19" style="width:100%" required>
                          <option value="canbepicked" @if($eight->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($eight->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($eight->status == "removed") selected @endif>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer19"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper20" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 8</label>
                        <select class="form-control pmd-select2 select2-show-search" name="eight2_status" id="eight2" data-parsley-class-handler="#slWrapper20"
                          data-parsley-errors-container="#slErrorContainer20" style="width:100%"  @if($trip->bus2_id == null) disabled @endif>
                          @if($eight2 != null)
                          <option value="canbepicked" @if($eight2->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($eight2->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($eight2->status == "removed") selected @endif>لا يمكن حجزه</option>
                          @else
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
                          @endif
                        </select>
                        <div id="slErrorContainer20"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper21" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 9</label>
                        <select class="form-control pmd-select2 select2-show-search" name="nine_status" id="nine" data-parsley-class-handler="#slWrapper21"
                          data-parsley-errors-container="#slErrorContainer21" style="width:100%" required>
                          <option value="canbepicked" @if($nine->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($nine->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($nine->status == "removed") selected @endif>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer21"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper22" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 9</label>
                        <select class="form-control pmd-select2 select2-show-search" name="nine2_status" id="nine2" data-parsley-class-handler="#slWrapper22"
                          data-parsley-errors-container="#slErrorContainer22" style="width:100%"  @if($trip->bus2_id == null) disabled @endif>
                          @if($nine2 != null)
                          <option value="canbepicked" @if($nine2->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($nine2->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($nine2->status == "removed") selected @endif>لا يمكن حجزه</option>
                          @else
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
                          @endif
                        </select>
                        <div id="slErrorContainer22"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper23" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 10</label>
                        <select class="form-control pmd-select2 select2-show-search" name="ten_status" id="ten" data-parsley-class-handler="#slWrapper23"
                          data-parsley-errors-container="#slErrorContainer23" style="width:100%" required>
                          <option value="canbepicked" @if($ten->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($ten->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($ten->status == "removed") selected @endif>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer23"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper24" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 10</label>
                        <select class="form-control pmd-select2 select2-show-search" name="ten2_status" id="ten2" data-parsley-class-handler="#slWrapper24"
                          data-parsley-errors-container="#slErrorContainer24" style="width:100%"  @if($trip->bus2_id == null) disabled @endif>
                          @if($ten2 != null)
                          <option value="canbepicked" @if($ten2->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($ten2->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($ten2->status == "removed") selected @endif>لا يمكن حجزه</option>
                          @else
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
                          @endif
                        </select>
                        <div id="slErrorContainer24"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper25" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 11</label>
                        <select class="form-control pmd-select2 select2-show-search" name="eleven_status" id="eleven" data-parsley-class-handler="#slWrapper25"
                          data-parsley-errors-container="#slErrorContainer25" style="width:100%" required>
                          <option value="canbepicked" @if($eleven->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($eleven->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($eleven->status == "removed") selected @endif>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer25"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper26" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 11</label>
                        <select class="form-control pmd-select2 select2-show-search" name="eleven2_status" id="eleven2" data-parsley-class-handler="#slWrapper26"
                          data-parsley-errors-container="#slErrorContainer26" style="width:100%"  @if($trip->bus2_id == null) disabled @endif>
                          @if($eleven2 != null)
                          <option value="canbepicked" @if($eleven2->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($eleven2->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($eleven2->status == "removed") selected @endif>لا يمكن حجزه</option>
                          @else
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
                          @endif
                        </select>
                        <div id="slErrorContainer26"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper27" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 12</label>
                        <select class="form-control pmd-select2 select2-show-search" name="twelve_status" id="twelve" data-parsley-class-handler="#slWrapper27"
                          data-parsley-errors-container="#slErrorContainer27" style="width:100%" required>
                          <option value="canbepicked" @if($twelve->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($twelve->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($twelve->status == "removed") selected @endif>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer27"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper28" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 12</label>
                        <select class="form-control pmd-select2 select2-show-search" name="twelve2_status" id="twelve2" data-parsley-class-handler="#slWrapper28"
                          data-parsley-errors-container="#slErrorContainer28" style="width:100%"  @if($trip->bus2_id == null) disabled @endif>
                          @if($eleven2 != null)
                          <option value="canbepicked" @if($twelve2->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($twelve2->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($twelve2->status == "removed") selected @endif>لا يمكن حجزه</option>
                          @else
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
                          @endif
                        </select>
                        <div id="slErrorContainer28"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper29" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 13</label>
                        <select class="form-control pmd-select2 select2-show-search" name="thirteen_status" id="thirteen" data-parsley-class-handler="#slWrapper29"
                          data-parsley-errors-container="#slErrorContainer29" style="width:100%" required>
                          <option value="canbepicked" @if($thirteen->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($thirteen->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($thirteen->status == "removed") selected @endif>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer29"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper30" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 13</label>
                        <select class="form-control pmd-select2 select2-show-search" name="thirteen2_status" id="thirteen2" data-parsley-class-handler="#slWrapper30"
                          data-parsley-errors-container="#slErrorContainer30" style="width:100%"  @if($trip->bus2_id == null) disabled @endif>
                          @if($thirteen2 != null)
                          <option value="canbepicked" @if($thirteen2->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($thirteen2->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($thirteen2->status == "removed") selected @endif>لا يمكن حجزه</option>
                          @else
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
                          @endif
                        </select>
                        <div id="slErrorContainer30"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper31" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 14</label>
                        <select class="form-control pmd-select2 select2-show-search" name="fourteen_status" id="fourteen" data-parsley-class-handler="#slWrapper31"
                          data-parsley-errors-container="#slErrorContainer31" style="width:100%" required>
                          <option value="canbepicked" @if($fourteen->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($fourteen->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($fourteen->status == "removed") selected @endif>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer31"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper32" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 14</label>
                        <select class="form-control pmd-select2 select2-show-search" name="fourteen2_status" id="fourteen2" data-parsley-class-handler="#slWrapper32"
                          data-parsley-errors-container="#slErrorContainer32" style="width:100%"  @if($trip->bus2_id == null) disabled @endif>
                          @if($fourteen2 != null)
                          <option value="canbepicked" @if($fourteen2->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($fourteen2->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($fourteen2->status == "removed") selected @endif>لا يمكن حجزه</option>
                          @else
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
                          @endif
                        </select>
                        <div id="slErrorContainer32"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper33" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 15</label>
                        <select class="form-control pmd-select2 select2-show-search" name="fifteen_status" id="fifteen" data-parsley-class-handler="#slWrapper33"
                          data-parsley-errors-container="#slErrorContainer33" style="width:100%" required>
                          <option value="canbepicked" @if($fifteen->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($fifteen->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($fifteen->status == "removed") selected @endif>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer33"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper34" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 15</label>
                        <select class="form-control pmd-select2 select2-show-search" name="fifteen2_status" id="fifteen2" data-parsley-class-handler="#slWrapper34"
                          data-parsley-errors-container="#slErrorContainer34" style="width:100%"  @if($trip->bus2_id == null) disabled @endif>
                          @if($fifteen2 != null)
                          <option value="canbepicked" @if($fifteen2->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($fifteen2->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($fifteen2->status == "removed") selected @endif>لا يمكن حجزه</option>
                          @else
                          <option value="canbepicked">يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed" selected>لا يمكن حجزه</option>
                          @endif
                        </select>
                        <div id="slErrorContainer34"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper35" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 16</label>
                        <select class="form-control pmd-select2 select2-show-search" name="sixteen_status" id="sixteen" data-parsley-class-handler="#slWrapper35"
                          data-parsley-errors-container="#slErrorContainer35" style="width:100%" required>
                          <option value="canbepicked" @if($sixteen->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($sixteen->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($sixteen->status == "removed") selected @endif>لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer35"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper36" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">كرسي 16</label>
                        <select class="form-control pmd-select2 select2-show-search" name="sixteen2_status" id="sixteen2" data-parsley-class-handler="#slWrapper36"
                          data-parsley-errors-container="#slErrorContainer36" style="width:100%"  @if($trip->bus2_id == null) disabled @endif>
                          @if($sixteen2 != null)
                          <option value="canbepicked" @if($sixteen2->status == "canbepicked") selected @endif>يمكن حجزه</option>
                          <option value="picked" @if($sixteen2->status == "picked") selected @endif>محجوز</option>
                          <option value="removed" @if($sixteen2->status == "removed") selected @endif>لا يمكن حجزه</option>
                          @else
                          <option value="canbepicked">يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed" selected>لا يمكن حجزه</option>
                          @endif
                        </select>
                        <div id="slErrorContainer36"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <label class="ckbox">
                    <input id="ckbox1" type="checkbox" @if($trip->status == 1) checked @endif>
                    <span>تفعيل</span>
                  </label>
                </div>
              </div>
              <div class="col-lg-12">
                <button type="submit" class="btn btn-primary">حفظ</button>
              </div><!-- form-layout-footer -->
            </form>
          </div><!-- form-layout -->
        </div><!-- br-section-wrapper -->
      </div><!-- br-pagebody -->   
@endsection
@include('admin.pages.trips.edit.scripts')