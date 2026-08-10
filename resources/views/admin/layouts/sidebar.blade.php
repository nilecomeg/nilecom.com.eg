<div class="br-logo"><a href="{{route('dashboard')}}"><span>BYAF</span></a></div>
<div class="br-sideleft overflow-y-auto">
    <label class="sidebar-label pd-x-15 mg-t-20">Dashboard</label>
    <div class="br-sideleft-menu">
        <!--<a href="{{route('dashboard')}}" class="br-menu-link @if(Route::currentRouteName()=='dashboard') active @endif">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                <span class="menu-item-label">Dashboard</span>
            </div>
        </a>-->
        @if(Auth::user()->role == 'admin')
        <a href="{{route('dashboard')}}" class="br-menu-link @if(Route::currentRouteName()=='dashboard') active @endif">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                <span class="menu-item-label">Dashboard</span>
            </div>
            <!-- menu-item -->
        </a>
        
        <a href="{{route('admin.about')}}" class="br-menu-link @if(Route::currentRouteName()=='admin.about') active show-sub @endif">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-list-outline tx-22"></i>
                <span class="menu-item-label">Text Pages</span>
            </div>
            <!-- menu-item -->
        </a>
        <a href="#" class="br-menu-link @if(Route::currentRouteName()=='admin.articles' || Route::currentRouteName()=='articles.add' || Route::currentRouteName()=='articles.edit' || Route::currentRouteName()=='admin.types' || Route::currentRouteName()=='types.add' || Route::currentRouteName()=='types.edit') active show-sub @endif">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-paper-outline tx-22"></i>
                <span class="menu-item-label">News</span>
            </div>
            <!-- menu-item -->
        </a>
        <ul class="br-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{route('admin.articles')}}" class="nav-link @if(Route::currentRouteName()=='admin.articles' || Route::currentRouteName()=='articles.add' || Route::currentRouteName()=='articles.edit') active @endif">Articles</a></li>
            <li class="nav-item"><a href="{{route('admin.types')}}" class="nav-link @if(Route::currentRouteName()=='admin.types' || Route::currentRouteName()=='types.add' || Route::currentRouteName()=='types.edit') active @endif">Categories</a></li>
        </ul>
        <!--<a href="#" class="br-menu-link @if(Route::currentRouteName()=='admin.researches' || Route::currentRouteName()=='researches.add' || Route::currentRouteName()=='researches.edit' || Route::currentRouteName()=='admin.cats' || Route::currentRouteName()=='cats.add' || Route::currentRouteName()=='cats.edit') active show-sub @endif">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-paper-outline tx-22"></i>
                <span class="menu-item-label">Researches</span>
            </div>
        </a>-->
        <ul class="br-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{route('admin.researches')}}" class="nav-link @if(Route::currentRouteName()=='admin.researches' || Route::currentRouteName()=='researches.add' || Route::currentRouteName()=='researches.edit') active @endif">Researches</a></li>
            <li class="nav-item"><a href="{{route('admin.cats')}}" class="nav-link @if(Route::currentRouteName()=='admin.cats' || Route::currentRouteName()=='cats.add' || Route::currentRouteName()=='cats.edit') active @endif">Categories</a></li>
        </ul>
        <a href="#" class="br-menu-link @if(Route::currentRouteName()=='admin.solutions' || Route::currentRouteName()=='solutions.add' || Route::currentRouteName()=='solutions.edit' || Route::currentRouteName()=='admin.categs' || Route::currentRouteName()=='categs.add' || Route::currentRouteName()=='categs.edit') active show-sub @endif">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-paper-outline tx-22"></i>
                <span class="menu-item-label">Solutions</span>
            </div>
            <!-- menu-item -->
        </a>
        <ul class="br-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{route('admin.solutions')}}" class="nav-link @if(Route::currentRouteName()=='admin.solutions' || Route::currentRouteName()=='solutions.add' || Route::currentRouteName()=='solutions.edit') active @endif">Solutions</a></li>
            <li class="nav-item"><a href="{{route('admin.categs')}}" class="nav-link @if(Route::currentRouteName()=='admin.categs' || Route::currentRouteName()=='categs.add' || Route::currentRouteName()=='cacategsts.edit') active @endif">Categories</a></li>
        </ul>
        <a href="#" class="br-menu-link @if(Route::currentRouteName()=='admin.services' || Route::currentRouteName()=='services.add' || Route::currentRouteName()=='services.edit' || Route::currentRouteName()=='admin.categories' || Route::currentRouteName()=='categories.add' || Route::currentRouteName()=='categories.edit' || Route::currentRouteName()=='admin.sub1' || Route::currentRouteName()=='sub1.add' || Route::currentRouteName()=='sub1.edit' || Route::currentRouteName()=='admin.sub2' || Route::currentRouteName()=='sub2.add' || Route::currentRouteName()=='sub2.edit' || Route::currentRouteName()=='admin.sub3' || Route::currentRouteName()=='sub3.add' || Route::currentRouteName()=='sub3.edit' || Route::currentRouteName()=='admin.sub4' || Route::currentRouteName()=='sub4.add' || Route::currentRouteName()=='sub4.edit') active show-sub @endif">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-paper-outline tx-22"></i>
                <span class="menu-item-label">Services</span>
            </div>
            <!-- menu-item -->
        </a>
        <ul class="br-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{route('admin.services')}}" class="nav-link @if(Route::currentRouteName()=='admin.services' || Route::currentRouteName()=='services.add' || Route::currentRouteName()=='services.edit') active @endif">Services</a></li>
            <li class="nav-item"><a href="{{route('admin.categories')}}" class="nav-link @if(Route::currentRouteName()=='admin.categories' || Route::currentRouteName()=='categories.add' || Route::currentRouteName()=='categories.edit') active @endif">Categories</a></li>
            <!--<li class="nav-item"><a href="{{route('admin.sub1')}}" class="nav-link @if(Route::currentRouteName()=='admin.sub1' || Route::currentRouteName()=='sub1.add' || Route::currentRouteName()=='sub1.edit') active @endif">Sub Categories 1</a></li>
            <li class="nav-item"><a href="{{route('admin.sub2')}}" class="nav-link @if(Route::currentRouteName()=='admin.sub2' || Route::currentRouteName()=='sub2.add' || Route::currentRouteName()=='sub2.edit') active @endif">Sub Categories 2</a></li>
            <li class="nav-item"><a href="{{route('admin.sub3')}}" class="nav-link @if(Route::currentRouteName()=='admin.sub3' || Route::currentRouteName()=='sub3.add' || Route::currentRouteName()=='sub3.edit') active @endif">Sub Categories 3</a></li>
            <li class="nav-item"><a href="{{route('admin.sub4')}}" class="nav-link @if(Route::currentRouteName()=='admin.sub4' || Route::currentRouteName()=='sub4.add' || Route::currentRouteName()=='sub4.edit') active @endif">Sub Categories 4</a></li>-->
        </ul>
        <a href="{{route('admin.advertising')}}" class="br-menu-link @if(Route::currentRouteName()=='admin.advertising' || Route::currentRouteName()=='advertising.add' || Route::currentRouteName()=='advertising.edit') active @endif">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-paper-outline tx-22"></i>
                <span class="menu-item-label">Advertising</span>
            </div>
        </a>
        <a href="{{route('admin.countries')}}" class="br-menu-link @if(Route::currentRouteName()=='admin.countries' || Route::currentRouteName()=='countries.add' || Route::currentRouteName()=='countries.edit') active @endif">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-paper-outline tx-22"></i>
                <span class="menu-item-label">Countries</span>
            </div>
        </a>
        <a href="#" class="br-menu-link @if(Route::currentRouteName()=='admin.jobs' || Route::currentRouteName()=='jobs.add' || Route::currentRouteName()=='jobs.edit' || Route::currentRouteName()=='admin.cates' || Route::currentRouteName()=='cates.add' || Route::currentRouteName()=='cates.edit' || Route::currentRouteName()=='admin.countries' || Route::currentRouteName()=='countries.add' || Route::currentRouteName()=='countries.edit') active show-sub @endif">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-paper-outline tx-22"></i>
                <span class="menu-item-label">Jobs</span>
            </div>
            <!-- menu-item -->
        </a>
        <ul class="br-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{route('admin.jobs')}}" class="nav-link @if(Route::currentRouteName()=='admin.jobs' || Route::currentRouteName()=='jobs.add' || Route::currentRouteName()=='jobs.edit') active @endif">Jobs</a></li>
            <li class="nav-item"><a href="{{route('admin.cates')}}" class="nav-link @if(Route::currentRouteName()=='admin.cates' || Route::currentRouteName()=='cates.add' || Route::currentRouteName()=='cates.edit') active @endif">Categories</a></li>
        </ul>
        <a href="{{route('admin.subscribers')}}" class="br-menu-link @if(Route::currentRouteName()=='admin.subscribers' || Route::currentRouteName()=='subscribers.send' || Route::currentRouteName()=='subscribers.all') active @endif">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-photos-outline tx-20"></i>
                <span class="menu-item-label">Newsletter</span>
            </div>
        </a>
        <a href="{{route('contacts')}}" class="br-menu-link @if(Route::currentRouteName()=='contacts' || Route::currentRouteName()=='factoryContacts' || Route::currentRouteName()=='eventContacts') active show-sub @endif">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-email-outline tx-24"></i>
                <span class="menu-item-label">Messages</span>
            </div>
            <!-- menu-item -->
        </a>
        <ul class="br-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{route('contacts')}}" class="nav-link @if(Route::currentRouteName()=='contacts') active @endif">Contact Us</a></li>
            <li class="nav-item"><a href="{{route('eventContacts')}}" class="nav-link @if(Route::currentRouteName()=='eventContacts') active @endif">Events</a></li>
        </ul>
        <a href="{{route('admin.users')}}" class="br-menu-link @if(Route::currentRouteName()=='admin.users' || Route::currentRouteName()=='users.add' || Route::currentRouteName()=='users.edit') active @endif">
            <div class="br-menu-item">
                <i class="menu-item-icon icon ion-ios-people-outline tx-24"></i>
                <span class="menu-item-label">Users</span>
            </div>
            <!-- menu-item -->
        </a>
        @endif
        <!-- br-menu-link -->
    </div>
    <!-- br-sideleft-menu -->

    <label class="sidebar-label pd-x-15 mg-t-25 mg-b-20 tx-info op-9">Information Summary</label>

    <div class="info-list">
        <div class="d-flex align-items-center justify-content-between pd-x-15">
            <div>
                <p class="tx-10 tx-roboto tx-uppercase tx-spacing-1 tx-white op-3 mg-b-2 space-nowrap">Memory Usage</p>
                <h5 class="tx-lato tx-white tx-normal mg-b-0">32.3%</h5>
            </div>
            <span class="peity-bar" data-peity='{ "fill": ["#ffffff"], "height": 35, "width": 60 }'>8,6,5,9,8,4,9,3,5,9</span>
        </div>

        <div class="d-flex align-items-center justify-content-between pd-x-15 mg-t-20">
            <div>
                <p class="tx-10 tx-roboto tx-uppercase tx-spacing-1 tx-white op-3 mg-b-2 space-nowrap">CPU Usage</p>
                <h5 class="tx-lato tx-white tx-normal mg-b-0">140.05</h5>
            </div>
            <span class="peity-bar" data-peity='{ "fill": ["#ffffff"], "height": 35, "width": 60 }'>4,3,5,7,12,10,4,5,11,7</span>
        </div>

        <div class="d-flex align-items-center justify-content-between pd-x-15 mg-t-20">
            <div>
                <p class="tx-10 tx-roboto tx-uppercase tx-spacing-1 tx-white op-3 mg-b-2 space-nowrap">Disk Usage</p>
                <h5 class="tx-lato tx-white tx-normal mg-b-0">82.02%</h5>
            </div>
            <span class="peity-bar" data-peity='{ "fill": ["#ffffff"], "height": 35, "width": 60 }'>1,2,1,3,2,10,4,12,7</span>
        </div>

        <div class="d-flex align-items-center justify-content-between pd-x-15 mg-t-20">
            <div>
                <p class="tx-10 tx-roboto tx-uppercase tx-spacing-1 tx-white op-3 mg-b-2 space-nowrap">Daily Traffic</p>
                <h5 class="tx-lato tx-white tx-normal mg-b-0">62,201</h5>
            </div>
            <span class="peity-bar" data-peity='{ "fill": ["#ffffff"], "height": 35, "width": 60 }'>3,12,7,9,2,3,4,5,2</span>
        </div>
    </div>
    <br>
</div>
<!-- br-sideleft -->