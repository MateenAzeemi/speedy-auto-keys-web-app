<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Appointment Booking - Speedy Auto Keys</title>
    <!-- Stylesheets -->
    <link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/responsive.css') }}" rel="stylesheet">

    <link rel="shortcut icon" href="{{ asset('assets/images/Favicon/Favicon Original.ico') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('assets/images/Favicon/Favicon Original.ico') }}" type="image/x-icon">
    <!-- Responsive -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
    <!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->
</head>

<body>

    <div class="page-wrapper">
        <!-- Preloader -->
        <div class="preloader"></div>

        <!-- Main Header -->
        @include('_partials.navbar')
        <!-- End Main Header -->

        <!--Page Title-->
        <section class="page-title" style="background-image:url(images/background/6.jpg);">
            <div class="auto-container">
                <h1>Appointment Booking</h1>
                <ul class="bread-crumb clearfix">
                    <li><a href="{{ route('landingPage') }}">Home</a></li>
                    <li>Appointment Booking</li>
                </ul>
                <div class="image-box wow fadeInRight" data-wow-delay="600ms">
                    <figure class="image"><img src="{{ asset('assets/images/resource/laptop.png') }}" alt=""></figure>
                </div>
            </div>
        </section>
        <!--End Page Title-->

        <!--Sidebar Page Container-->
        <div class="sidebar-page-container">
            <div class="auto-container">
                <div class="row clearfix">

                    <!--Content Side / Our Blog-->
                    <div class="content-side col-xl-9 col-lg-8 col-md-12 col-sm-12 order-2">
                        <div class="service-detail">
                            <div class="upper-box">
                                <div class="image-box wow fadeIn">
                                    <figure class="image"><a href="images/resource/service-single-3.jpg" class="lightbox-image"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                                </div>
                            </div>

                            <div class="lower-content">
                                <h2>Computer Repairs</h2>
                                <p>Leverage agile frameworks to provide a robust synopsis for high level overviews. Iterative approaches to corporate strategy foster collaborative thinking to further the overall value proposition. Organically grow the holistic world view of disruptive innovation via workplace diversity and empowerment. Bring to the table win-win survival strategies to ensure proactive domination.</p>
                                <p>At the end of the day, going forward, a new normal that has evolved from generation X is on the runway heading towards a streamlined cloud solution. User generated content in real-time will have multiple touchpoints for offshoring.</p>
                                <div class="row two-column">
                                    <div class="image-column col-lg-5 col-md-6 col-sm-12 order-2">
                                        <div class="image-box wow fadeIn">
                                            <figure class="image"><a href="images/resource/service-img-3.jpg" class="lightbox-image"><img src="{{ asset('assets/images/resource/service-img-3.jpg') }}" alt=""></a></figure>
                                        </div>
                                    </div>
                                    <div class="text-column col-lg-7 col-md-6 col-sm-12">
                                        <div class="inner">
                                            <h2>Software upgrades</h2>
                                            <p>Organically grow the holistic world view of disruptive innovation via workplace diversity and empowerment. Bring to the table win-win survival strategies to ensure proactive domination.</p>
                                            <ul class="list-style-three">
                                                <li>Laptop computer repair</li>
                                                <li>Desktop computer selection and installation</li>
                                                <li>Desktop hardware repair</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="free-consultation">
                                    <div class="row">
                                        <div class="content-column col-xl-7 col-lg-12  order-2">
                                            <div class="inner">
                                                <h2>You might need a Compuroxs if…</h2>
                                                <p>Organically grow the holistic world view of disruptive innovation via workplace diversity and empowerment. Nano technology immersion along the information highway will close the loop on focusing.</p>
                                                <ul class="list-style-one">
                                                    <li>Your laptop is broken or performing poorly</li>
                                                    <li>Your desktop computer keeps crashing</li>
                                                    <li>Internet connection is slow or frequently drops out</li>
                                                    <li>Machinerefuse to stay connected to your network</li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="brochure-column col-xl-5 col-lg-12 col-sm-12">
                                            <div class="inner">
                                                <div class="brochure-box">
                                                    <span class="title">Have you any question or querry</span>
                                                    <h4>Get Free Consultation With Engineer</h4>
                                                    <a href="contact.html" class="theme-btn btn-style-one">Contact Us</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--Sidebar Side-->
                    <div class="sidebar-side col-xl-3 col-lg-4 col-md-12 col-sm-12">
                        <aside class="sidebar services-sidebar">
                            <!--Blog Category Widget-->
                            <div class="sidebar-widget services-category">
                                <ul class="category-list">
                                    <li class="{{ request()->routeIs('key-search') ? 'current active' : '' }}"><a href="{{ route('key-search') }}">Key Search</a></li>
                                    <li class="{{ request()->routeIs('appointment-booking') ? 'current active' : '' }}"><a href="{{ route('appointment-booking') }}">Appointment Booking</a></li>
                                    <li class="{{ request()->routeIs('service-workflow') ? 'current active' : '' }}"><a href="{{ route('service-workflow') }}">Service Workflow</a></li>
                                </ul>
                            </div>

                            <div class="sidebar-widget contact-widget">
                                <div class="sidebar-title">
                                    <h3>Contact Info</h3>
                                </div>
                                <ul class="info-list">
                                    <li>562, Mallin Street, New York, <br>NY 100 254</li>
                                    <li>Phone : <a href="tel:+18004567890">+1800 456 7890</a></li>
                                    <li>Email : <a href="mailto:info@Compurox.com">info@Compurox.com</a></li>
                                </ul>
                            </div>

                            <div class="sidebar-widget download-widget">
                                <div class="sidebar-title">
                                    <h3>Download</h3>
                                </div>
                                <div class="btn-box">
                                    <a href="#" class="theme-btn btn-style-one">Download Brochure <span class="icon icon-download"></span></a>
                                </div>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>
            </o
                <!-- End Sidebar Page Container -->

            <!-- Call To Action -->
            <section class="call-to-action">
                <div class="auto-container clearfix">
                    <div class="content-column">
                        <span class="title">Unable to work? Your computer freezes?</span>
                        <h3>We’ll help you get back to work. Fast and Qualitatively.</h3>
                    </div>

                    <div class="btn-column">
                        <a href="contact.html" class="theme-btn btn-style-one">Contact Us</a>
                    </div>
                </div>
            </section>
            <!--End Call To Action -->

            <!-- Main Footer -->
            <footer class="main-footer" style="background-image: url(images/background/4.jpg);">
                <div class="auto-container">
                    <!--Widgets Section-->
                    <div class="widgets-section">
                        <div class="row">
                            <!--Big Column-->
                            <div class="big-column col-xl-6 col-lg-12 col-md-12">
                                <div class="row">
                                    <!--Footer Column-->
                                    <div class="footer-column col-lg-6 col-md-6 col-sm-12">
                                        <div class="footer-widget about-widget">
                                            <div class="logo">
                                                <a href="index.html"><img src="{{ asset('assets/images/footer-logo.png') }}" alt="" /></a>
                                            </div>

                                            <div class="widget-content">
                                                <div class="text">Leverage agile frameworks to provide a robust synopsis for high level overviews. Iterative approaches to corporate strategy foster collaborative thinking to further.</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!--Footer Column-->
                                    <div class="footer-column col-lg-6 col-md-6 col-sm-12">
                                        <div class="footer-widget links-widget">
                                            <h2 class="widget-title">Quick links</h2>
                                            <div class="widget-content">
                                                <ul class="list clearfix">
                                                    <li><a href="index.html">Home</a></li>
                                                    <li><a href="about.html">About Us</a></li>
                                                    <li><a href="#">Request Call Back</a></li>
                                                    <li><a href="#">Testimonials</a></li>
                                                    <li><a href="#">Contact Us</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Big Column-->
                            <div class="big-column col-xl-6 col-lg-12 col-md-12">
                                <div class="row">
                                    <!--Footer Column-->
                                    <div class="footer-column col-lg-6 col-md-6 col-sm-12">
                                        <div class="footer-widget services-widget">
                                            <h2 class="widget-title">Services</h2>
                                            <div class="widget-content">
                                                <ul class="list clearfix">
                                                    <li><a href="#">Networking</a></li>
                                                    <li><a href="#">Custom Build PC</a></li>
                                                    <li><a href="#">Hardware UPgrade</a></li>
                                                    <li><a href="#">Virus Removal</a></li>
                                                    <li><a href="#">Software Installation</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    <!--Footer Column-->
                                    <div class="footer-column col-lg-6 col-md-6 col-sm-12">
                                        <div class="footer-widget info-widget">
                                            <h5 class="widget-title">Get In Touch</h5>
                                            <div class="widget-content">
                                                <ul class="info-list">
                                                    <li class="number"><strong><a href="tel:1800-574-9687">(1800) 574 9687</a></strong></li>
                                                    <li>542, 8 no. Street, New Youk, MAC 5245</li>
                                                    <li><a href="mailto:Compurox@contact.gmail.com">Compurox@contact.gmail.com</a></li>
                                                </ul>

                                                <ul class="social-icon-one">
                                                    <li><a href="#"><span class="fab fa-facebook-f"></span></a></li>
                                                    <li><a href="#"><span class="fab fa-linkedin-in"></span></a></li>
                                                    <li><a href="#"><span class="fab fa-twitter"></span></a></li>
                                                    <li><a href="#"><span class="fab fa-google-plus-g"></span></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Bottom -->
                <div class="footer-bottom">
                    <div class="auto-container">
                        <div class="outer-box clearfix">
                            <div class="copyright-text">&copy; Copyright <a href="#">Compurox</a> 2019. All right reserved.</div>
                            <div class="privacy">Created by : <a href="#">ThemeArc.</a></div>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- End Main Footer -->
        </div>
        <!--End pagewrapper-->

        <!--Scroll to top-->
        <div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-angle-double-up"></span></div>

        <!--Scroll to top-->
        <script src="{{ asset('assets/js/jquery.js') }}"></script>
        <script src="{{ asset('assets/js/popper.min.js') }}"></script>
        <script src="{{ asset('assets/js/jquery-ui.js') }}"></script>
        <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('assets/js/jquery.fancybox.js') }}"></script>
        <script src="{{ asset('assets/js/owl.js') }}"></script>
        <script src="{{ asset('assets/js/wow.js') }}"></script>
        <script src="{{ asset('assets/js/appear.js') }}"></script>
        <script src="{{ asset('assets/js/script.js') }}"></script>
</body>

</html>