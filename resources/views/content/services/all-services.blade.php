<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Services - Speedy Auto Keys</title>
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
                <h1>Services</h1>
                <ul class="bread-crumb clearfix">
                    <li><a href="{{ route('landingPage') }}">Home</a></li>
                    <li>Services</li>
                </ul>
                <div class="image-box wow fadeInRight" data-wow-delay="600ms">
                    <figure class="image"><img src="images/resource/laptop.png" alt=""></figure>
                </div>
            </div>
        </section>
        <!--End Page Title-->

        <!-- Services Section -->
        <section class="services-section alternate">
            <div class="auto-container">
                <div class="sec-title text-center">
                    <h2>What We do</h2>
                    <div class="text">Compurox offers you tech services anywhere and anytime via the internet. Our techies are reliable, attentive and patient. We offer you reliable secure remote tech assistance. We have served more than 1000 computers in USA. We guarantee an outstanding experience. </div>
                </div>

                <div class="row">

                    <!-- Service Block -->
                    <div class="service-block col-xl-3 col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="800ms">
                        <div class="inner-box">
                            <div class="image-box">
                                <figure class="image"><a href="software-installation.html"><img src="{{ asset('assets/images/resource/service-3.jpg') }}" alt=""></a></figure>
                            </div>
                            <div class="lower-content">
                                <h5><a href="software-installation.html">Key Search</a></h5>
                                <div class="text">We guarantee an outstanding experience. Customer's satisfaction is our ultimate goaal. Our specialist techies.</div>
                                <div class="link-box"><a href="software-installation.html">Read more</a></div>
                            </div>
                        </div>
                    </div>

                    <!-- Service Block -->
                    <div class="service-block col-xl-3 col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="1200ms">
                        <div class="inner-box">
                            <div class="image-box">
                                <figure class="image"><a href="battery-replacement.html"><img src="{{ asset('assets/images/resource/service-3.jpg') }}" alt=""></a></figure>
                            </div>
                            <div class="lower-content">
                                <h5><a href="battery-replacement.html">Appointment Booking</a></h5>
                                <div class="text">We guarantee an outstanding experience. Customer's satisfaction is our ultimate goaal. Our specialist techies.</div>
                                <div class="link-box"><a href="battery-replacement.html">Read more</a></div>
                            </div>
                        </div>
                    </div>

                    <!-- Service Block -->
                    <div class="service-block col-xl-3 col-lg-4 col-md-6 col-sm-12 wow fadeInUp">
                        <div class="inner-box">
                            <div class="image-box">
                                <figure class="image"><a href="data-recovery.html"><img src="{{ asset('assets/images/resource/service-3.jpg') }}" alt=""></a></figure>
                            </div>
                            <div class="lower-content">
                                <h5><a href="data-recovery.html">Service Workflow</a></h5>
                                <div class="text">We guarantee an outstanding experience. Customer's satisfaction is our ultimate goaal. Our specialist techies.</div>
                                <div class="link-box"><a href="data-recovery.html">Read more</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--End Services Section -->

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
                                            <a href="index.html"><img src="images/footer-logo.png" alt="" /></a>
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
                                    i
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