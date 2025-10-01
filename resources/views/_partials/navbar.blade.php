<!-- Include Flaticon CSS -->


<header class="main-header">
    <div class="header-top">
        <div class="auto-container clearfix">
            <div class="top-left pull-left">
                <div class="text"><span class="flaticon-location-pin"></span>2864 Highway 54 Suite A, Peachtree City, GA 30268</div>
            </div>
            <div class="top-right pull-right">
                <div class="text">Call us for inquiry : <a href="tel:18008795247">1800.879.5247</a></div>
            </div>
        </div>
    </div>

    <!-- Header Upper -->
    <div class="header-lower">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <div class="logo-outer clearfix">
                    <div class="logo"><a href="{{ route('landingPage') }}"><img src="{{ asset('assets/images/PNG Logo Files/Transparent Logo.png') }}" alt="" title=""></a></div>
                </div>

                <div class="nav-outer clearfix">
                    <!--Mobile Navigation Toggler-->
                    <div class="mobile-nav-toggler"><span class="icon flaticon-menu-button"></span></div>

                    <div class="nav-inner">
                        <!-- Main Menu -->
                        <nav class="main-menu navbar-expand-md navbar-light">
                            <div class="navbar-header">
                                <!-- Togg le Button -->
                                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                    <span class="icon fa fa-bars"></span>
                                </button>
                            </div>

                            <div class="collapse navbar-collapse clearfix" id="navbarSupportedContent">
                                <ul class="navigation clearfix">
                                    <li class="{{ request()->routeIs('landingPage') ? 'current' : '' }} dropdown">
                                        <a href="{{ route('landingPage') }}">Home</a>
                                        <!-- <ul>
                                            <li><a href="index.html">Home page 01</a></li>
                                            <li><a href="index-2.html">Home page 02</a></li>
                                            <li><a href="index-3.html">Home page 03</a></li>
                                            <li class="dropdown"><a href="#">Header Styles</a>
                                                <ul>
                                                    <li><a href="index.html">Header Style One</a></li>
                                                    <li><a href="index-2.html">Header Style Two</a></li>
                                                    <li><a href="index-3.html">Header Style Three</a></li>
                                                </ul>
                                            </li>
                                        </ul> -->
                                    </li>
                                    <li class="{{ request()->routeIs('aboutUs', 'our-team') ? 'current' : '' }} dropdown">
                                        <a href="{{ route('aboutUs') }}">About Us</a>
                                        <ul>
                                            <li><a href="{{ route('aboutUs') }}">About Us</a></li>
                                            <li><a href="{{ route('our-team') }}">Our Team</a></li>
                                            <!-- <li><a href="pricing.html">Pricing Table</a></li> -->
                                        </ul>
                                    </li>
                                    <li class="{{ request()->routeIs('key-search', 'appointment-booking', 'service-workflow') ? 'current' : '' }} dropdown">
                                        <a href="{{ route('services') }}">Services</a>
                                        <ul>
                                            <li><a href="{{ route('key-search') }}">Key Serach</a></li>
                                            <li><a href="{{ route('appointment-booking') }}">Appointment Booking</a></li>
                                            <li><a href="{{ route('service-workflow') }}">Service Workflow</a></li>
                                        </ul>
                                    </li>
                                    <li class="{{ request()->routeIs('locksmith.login', 'locksmith.register') ? 'current' : '' }} dropdown">
                                        <a href="">LockSmith</a>
                                        <ul>
                                            <li><a href="{{ route('locksmith.login') }}">Login</a></li>
                                            <li><a href="{{ route('locksmith.register') }}">Register</a></li>
                                        </ul>
                                    </li>
                                    <!-- <li class="{{ request()->routeIs('blog') ? 'current' : '' }} dropdown">
                                        <a href="#">Admin</a>
                                        <ul>
                                            <li><a href="{{ route('admin.login') }}">Login</a></li>
                                        </ul>
                                    </li> -->
                                    <li class="{{ request()->routeIs('contact') ? 'current' : '' }}">
                                        <a href="{{ route('contact') }}">Contact Us</a>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                        <!-- Main Menu End-->

                        <div class="outer-box">
                            <!--Search Box-->
                            <div class="search-box-outer">
                                <div class="dropdown">
                                    <button class="search-box-btn dropdown-toggle" type="button" id="dropdownMenu3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="flaticon-search"></span></button>
                                    <ul class="dropdown-menu pull-right search-panel" aria-labelledby="dropdownMenu3">
                                        <li class="panel-outer">
                                            <div class="form-container">
                                                <form method="post" action="">
                                                    <div class="form-group">
                                                        <input type="search" name="field-name" value="" placeholder="Search Here" required>
                                                        <button type="submit" class="search-btn"><span class="fa fa-search"></span></button>
                                                    </div>
                                                </form>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End Header Upper-->

    <!-- Mobile Menu  -->
    <div class="mobile-menu">
        <div class="menu-backdrop"></div>
        <div class="close-btn"><span class="icon flaticon-cancel-music"></span></div>

        <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
        <nav class="menu-box">
            <div class="nav-logo"><a href="{{ route('comingsoon') }}"><img src="{{ asset('assets/images/logo.png') }}" alt="" title=""></a></div>

            <ul class="navigation clearfix"><!--Keep This Empty / Menu will come through Javascript--></ul>
        </nav>
    </div><!-- End Mobile Menu -->
</header>