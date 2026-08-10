<div class="br-header">
  <div class="br-header-left">
    <div class="navicon-left hidden-md-down"><a id="btnLeftMenu" href=""><i class="icon ion-navicon-round"></i></a></div>
    <div class="navicon-left hidden-lg-up"><a id="btnLeftMenuMobile" href=""><i class="icon ion-navicon-round"></i></a></div>
    <!--<div class="input-group hidden-xs-down wd-170 transition">
      <input id="searchbox" type="text" class="form-control" placeholder="Search">
      <span class="input-group-btn">
        <button class="btn btn-secondary" type="button"><i class="fa fa-search"></i></button>
      </span>
    </div> input-group -->
  </div><!-- br-header-left -->
  <div class="br-header-right">
    <nav class="nav">

      <div class="dropdown">
        <a href="" class="nav-link nav-link-profile" data-toggle="dropdown">
          <span class="logged-name hidden-md-down">{{Auth::user()->name}}</span>
          @if(Auth::user()->image != null)
            <img src="{{asset('public/images/users').'/'.Auth::user()->image}}" alt="" class="wd-32 rounded-circle">
          @else
            <img src="{{asset('public/images/users/user-zCzPUhOYJM.jpg')}}" alt="" class="wd-32 rounded-circle">
          @endif
          <span class="square-10 bg-success"></span>
        </a>
        <div class="dropdown-menu dropdown-menu-header wd-200">
          <ul class="list-unstyled user-profile-nav">
            <li><a href="{{route('logout')}}" onclick="event.preventDefault();
              document.getElementById('logout-form').submit();"><i class="icon ion-power"></i> Sign Out</a></li>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
              @csrf
            </form>
          </ul>
        </div><!-- dropdown-menu -->
      </div><!-- dropdown -->
    </nav>
    <!--<div class="navicon-right">
      <a href="#" class="pos-relative">
        <i class="icon ion-ios-chatboxes-outline"></i>
      </a>
    </div> navicon-right -->
  </div><!-- br-header-right -->
</div><!-- br-header -->