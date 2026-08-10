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
                  <div id="slWrapper40" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">عدد مرات التكرار</label>
                        <select onchange="timesFunction()" class="form-control pmd-select2 select2-show-search" name="times" id="times" data-parsley-class-handler="#slWrapper40"
                          data-parsley-errors-container="#slErrorContainer40" style="width:100%" required>
                          <option value="1" selected>1</option>
                          <option value="2">2</option>
                          <option value="4">4</option>
                          <option value="5">5</option>
                          <option value="6">6</option>
                          <option value="7">7</option>
                          <option value="8">8</option>
                          <option value="9">9</option>
                          <option value="10">10</option>
                          <option value="11">11</option>
                          <option value="12">12</option>
                          <option value="13">13</option>
                          <option value="14">14</option>
                          <option value="15">15</option>
                          <option value="16">16</option>
                          <option value="17">17</option>
                          <option value="18">18</option>
                          <option value="19">19</option>
                          <option value="20">20</option>
                          <option value="21">21</option>
                          <option value="22">22</option>
                          <option value="23">23</option>
                          <option value="24">24</option>
                          <option value="25">25</option>
                          <option value="26">26</option>
                          <option value="27">27</option>
                          <option value="28">28</option>
                          <option value="29">29</option>
                          <option value="30">30</option>
                          <option value="31">31</option>
                          <option value="32">32</option>
                          <option value="33">33</option>
                          <option value="34">34</option>
                          <option value="35">35</option>
                          <option value="36">36</option>
                          <option value="37">37</option>
                          <option value="38">38</option>
                          <option value="39">39</option>
                          <option value="40">40</option>
                          <option value="41">41</option>
                          <option value="42">42</option>
                          <option value="43">43</option>
                          <option value="44">44</option>
                          <option value="45">45</option>
                          <option value="46">46</option>
                          <option value="47">47</option>
                          <option value="48">48</option>
                          <option value="49">49</option>
                          <option value="50">50</option>
                        </select>
                        <div id="slErrorContainer40"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group pmd-textfield pmd-textfield-floating-label pmd-textfield-floating-label-completed">
                    <label class="control-label">التاريخ</label>
                    <input type="date" class="form-control" name="date_0" id="txtDate0" autocomplete="off" required/>
                </div>
              </div>
            </div>
            <div class="row mg-b-25" id="dates">
            </div>
            <div class="row mg-b-25">
              <div class="col-lg-6">
                <div class="d-flex">
                  <div id="slWrapper" class="parsley-select" style="width:100%">
                      <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label class="control-label">الفئة</label>
                        <select onchange="categoryFunction()" class="form-control pmd-select2 select2-show-search" name="category" id="category" data-parsley-class-handler="#slWrapper"
                          data-parsley-errors-container="#slErrorContainer" style="width:100%" required>
                          <option></option>
                          <option value="First Class">First Class</option>
                          <option value="VIP">VIP</option>
                          <option value="Private">Private</option>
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
                      <input class="form-control"  type="number" name="price" data-parsley-class-handler="#lnWrapper" required autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                    <label class="control-label">الوقت</label>
                    <input type="time" class="form-control" name="time" autocomplete="off" value="00:00:00">
                  </div>
              </div>
              <div class="col-lg-3">
                <div id="fnWrapper1" class="parsley-input">
                  <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">عدد الكراسي</label>
                      <input class="form-control" type="number" name="persons" min="0" data-parsley-class-handler="#fnWrapper1" required autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="col-lg-3">
                <div id="fnWrapper2" class="parsley-input">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                      <label class="control-label">عدد الحيوانات</label>
                        <input class="form-control" type="number" min="0" value="0" name="pets" data-parsley-class-handler="#fnWrapper2" required autocomplete="off">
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
                          <option></option>
                          @foreach($cities as $city)
                            <option value="{{$city->id}}">{{$city->translate('ar', true)->name}}</option>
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
                          <option></option>
                          @foreach($cities as $city)
                            <option value="{{$city->id}}">{{$city->translate('ar', true)->name}}</option>
                          @endforeach
                        </select>
                        <div id="slErrorContainer2"></div>
                      </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-12" style="display:none;" id="from_div">
                <div class="d-flex">
                  <div id="slWrapper41" class="parsley-select" style="width:100%;">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label select_data">
                      <label class="control-label">المحطات من</label>
                      <select class="form-control pmd-select2 select2-show-search" id="stations_from" name="stations_from[]" data-parsley-class-handler="#slWrapper41"
                        data-parsley-errors-container="#slErrorContainer41" style="width:100%" multiple required>
                        <option></option>
                      </select>
                      <div id="slErrorContainer41"></div>
                    </div>
                  </div>
                </div>
              </div>
            <div class="col-lg-12" style="display:none;" id="to_div">
                <div class="d-flex">
                  <div id="slWrapper42" class="parsley-select" style="width:100%;">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label select_data">
                      <label class="control-label">المحطات الي</label>
                      <select class="form-control pmd-select2 select2-show-search" id="stations_to" name="stations_to[]" data-parsley-class-handler="#slWrapper42"
                        data-parsley-errors-container="#slErrorContainer42" style="width:100%" multiple required>
                        <option></option>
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
                  <input name="rdio" type="radio" onclick="ShowHideDiv()" id="bus" checked="" value="bus">
                  <span>1</span>
                </label>
              </div><!-- col-4 -->
              <div class="col-lg-4 mg-t-20 mg-lg-t-0">
                <label class="rdiobox">
                  <input name="rdio" type="radio" onclick="ShowHideDiv()" id="buses" value="buses">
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
                          <option></option>
                          @foreach($buses as $bus)
                            <option value="{{$bus->id}}">{{$bus->code}}</option>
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
                          data-parsley-errors-container="#slErrorContainer4" style="width:100%" disabled>
                          <option></option>
                          @foreach($buses as $bus)
                            <option value="{{$bus->id}}">{{$bus->code}}</option>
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
                          <option></option>
                          @foreach($drivers as $driver)
                            <option value="{{$driver->id}}">{{$driver->name}}</option>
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
                          data-parsley-errors-container="#slErrorContainer74" style="width:100%" disabled>
                          <option></option>
                          @foreach($drivers as $driver)
                            <option value="{{$driver->id}}">{{$driver->name}}</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="one" data-parsley-class-handler="#slWrapper5"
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
                        <select class="form-control pmd-select2 select2-show-search" name="one2" id="one2" data-parsley-class-handler="#slWrapper6"
                          data-parsley-errors-container="#slErrorContainer6" style="width:100%" disabled>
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
                        <select class="form-control pmd-select2 select2-show-search" name="two" data-parsley-class-handler="#slWrapper7"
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
                        <select class="form-control pmd-select2 select2-show-search" name="two2" id="two2" data-parsley-class-handler="#slWrapper8"
                          data-parsley-errors-container="#slErrorContainer8" style="width:100%" disabled>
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
                        <select class="form-control pmd-select2 select2-show-search" name="three" id="three" data-parsley-class-handler="#slWrapper9"
                          data-parsley-errors-container="#slErrorContainer9" style="width:100%" required>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="three2" id="three2" data-parsley-class-handler="#slWrapper10"
                          data-parsley-errors-container="#slErrorContainer10" style="width:100%" disabled>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="four" id="four" data-parsley-class-handler="#slWrapper11"
                          data-parsley-errors-container="#slErrorContainer11" style="width:100%" required>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="four2" id="four2" data-parsley-class-handler="#slWrapper12"
                          data-parsley-errors-container="#slErrorContainer12" style="width:100%" disabled>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="five" id="five" data-parsley-class-handler="#slWrapper13"
                          data-parsley-errors-container="#slErrorContainer13" style="width:100%" required>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="five2" id="five2" data-parsley-class-handler="#slWrapper14"
                          data-parsley-errors-container="#slErrorContainer14" style="width:100%" disabled>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="six" id="six" data-parsley-class-handler="#slWrapper15"
                          data-parsley-errors-container="#slErrorContainer15" style="width:100%" required>
                          <option value="canbepicked">يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed" selected>لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="six2" id="six2" data-parsley-class-handler="#slWrapper16"
                          data-parsley-errors-container="#slErrorContainer16" style="width:100%" disabled>
                          <option value="canbepicked">يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed" selected>لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="seven" id="seven" data-parsley-class-handler="#slWrapper17"
                          data-parsley-errors-container="#slErrorContainer17" style="width:100%" required>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="seven2" id="seven2" data-parsley-class-handler="#slWrapper18"
                          data-parsley-errors-container="#slErrorContainer18" style="width:100%" disabled>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="eight" id="eight" data-parsley-class-handler="#slWrapper19"
                          data-parsley-errors-container="#slErrorContainer19" style="width:100%" required>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="eight2" id="eight2" data-parsley-class-handler="#slWrapper20"
                          data-parsley-errors-container="#slErrorContainer20" style="width:100%" disabled>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="nine" id="nine" data-parsley-class-handler="#slWrapper21"
                          data-parsley-errors-container="#slErrorContainer21" style="width:100%" required>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="nine2" id="nine2" data-parsley-class-handler="#slWrapper22"
                          data-parsley-errors-container="#slErrorContainer22" style="width:100%" disabled>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="ten" id="ten" data-parsley-class-handler="#slWrapper23"
                          data-parsley-errors-container="#slErrorContainer23" style="width:100%" required>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="ten2" id="ten2" data-parsley-class-handler="#slWrapper24"
                          data-parsley-errors-container="#slErrorContainer24" style="width:100%" disabled>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="eleven" id="eleven" data-parsley-class-handler="#slWrapper25"
                          data-parsley-errors-container="#slErrorContainer25" style="width:100%" required>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="eleven2" id="eleven2" data-parsley-class-handler="#slWrapper26"
                          data-parsley-errors-container="#slErrorContainer26" style="width:100%" disabled>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="twelve" id="twelve" data-parsley-class-handler="#slWrapper27"
                          data-parsley-errors-container="#slErrorContainer27" style="width:100%" required>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="twelve2" id="twelve2" data-parsley-class-handler="#slWrapper28"
                          data-parsley-errors-container="#slErrorContainer28" style="width:100%" disabled>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="thirteen" id="thirteen" data-parsley-class-handler="#slWrapper29"
                          data-parsley-errors-container="#slErrorContainer29" style="width:100%" required>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="thirteen2" id="thirteen2" data-parsley-class-handler="#slWrapper30"
                          data-parsley-errors-container="#slErrorContainer30" style="width:100%" disabled>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="fourteen" id="fourteen" data-parsley-class-handler="#slWrapper31"
                          data-parsley-errors-container="#slErrorContainer31" style="width:100%" required>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="fourteen2" id="fourteen2" data-parsley-class-handler="#slWrapper32"
                          data-parsley-errors-container="#slErrorContainer32" style="width:100%" disabled>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="fifteen" id="fifteen" data-parsley-class-handler="#slWrapper33"
                          data-parsley-errors-container="#slErrorContainer33" style="width:100%" required>
                          <option value="canbepicked">يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed" selected>لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="fifteen2" id="fifteen2" data-parsley-class-handler="#slWrapper34"
                          data-parsley-errors-container="#slErrorContainer34" style="width:100%" disabled>
                          <option value="canbepicked">يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed" selected>لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="sixteen" id="sixteen" data-parsley-class-handler="#slWrapper35"
                          data-parsley-errors-container="#slErrorContainer35" style="width:100%" required>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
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
                        <select class="form-control pmd-select2 select2-show-search" name="sixteen2" id="sixteen2" data-parsley-class-handler="#slWrapper36"
                          data-parsley-errors-container="#slErrorContainer36" style="width:100%" disabled>
                          <option value="canbepicked" selected>يمكن حجزه</option>
                          <option value="picked">محجوز</option>
                          <option value="removed">لا يمكن حجزه</option>
                        </select>
                        <div id="slErrorContainer36"></div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <label class="ckbox">
                    <input id="ckbox1" name="status" type="checkbox">
                    <span>تفعيل</span>
                  </label>
                </div>
              </div>
              <div class="col-lg-12">
                <button type="submit" id="submit" class="btn btn-primary">حفظ</button>
              </div><!-- form-layout-footer -->
            </form>
          </div><!-- form-layout -->
        </div><!-- br-section-wrapper -->
      </div><!-- br-pagebody -->   
@endsection
@include('admin.pages.trips.add.scripts')