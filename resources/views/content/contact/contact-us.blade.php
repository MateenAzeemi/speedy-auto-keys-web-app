<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Contact Us - Speedy Auto Keys</title>
    <!-- Stylesheets -->
    <link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/responsive.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/flaticon.css') }}" rel="stylesheet">
    
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">

    <!-- Responsive -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
    <!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->
</head>

<body>

    <div class="page-wrapper">
        <!-- Preloader -->
        <!-- <div class="preloader"></div> -->

        <!-- Main Header -->
        @include('_partials.navbar')
        <!-- End Main Header -->

        <!--Page Title-->
        <section class="page-title" style="background-image:url(images/background/6.jpg);">
            <div class="auto-container">
                <h1>Contact Us</h1>
                <ul class="bread-crumb clearfix">
                    <li><a href="index.html">Home</a></li>
                    <li>Contact Us</li>
                </ul>
                <div class="image-box wow fadeInRight" data-wow-delay="600ms">
                    <figure class="image"><img src="images/resource/laptop.png" alt=""></figure>
                </div>
            </div>
        </section>
        <!--End Page Title-->

        <!-- Contact Page Section -->
        <section class="contact-page-section">
            <div class="auto-container">
                <div class="row clearfix">
                    <!-- Form Column -->
                    <div class="form-column col-lg-8 col-md-12 col-sm-12 order-2">
                        <div class="inner-column wow fadeInRight" data-wow-delay="0ms">
                            <!-- Sec Title -->
                            <div class="sec-title">
                                <h2>Drop A Message</h2>
                                <span class="title">Same day appintment available</span>
                            </div>

                            <!-- Contact Form -->
                            <div class="contact-form">
                                <form method="post" action="sendemail.php" id="contact-form">
                                    <div class="form-group">
                                        <input type="text" name="username" placeholder="Your Name" required>
                                    </div>

                                    <div class="form-group">
                                        <input type="email" name="email" placeholder="Your Email " required>
                                    </div>

                                    <div class="form-group">
                                        <input type="text" name="phone" placeholder="Phone No." required>
                                    </div>

                                    <div class="form-group">
                                        <textarea name="message" placeholder="Message "></textarea>
                                    </div>

                                    <div class="form-group">
                                        <button class="theme-btn btn-style-one" type="submit" name="submit-form">submit now</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- image Column -->
                    <div class="image-column col-lg-4 col-md-12 col-sm-12">
                        <div class="image-box">
                            <figure class="image wow fadeInLeftBig" data-wow-delay="0ms"><img src="{{ asset('assets/images/resource/man-img-2.png') }}" alt=""></figure>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Contact Page Section -->

        <!-- Contact Map Section -->
        <section class="contact-map-section">
            <div class="auto-container">
                <div class="map-outer">
                    <div class="map-canvas"
                        data-zoom="12"
                        data-lat="-37.817085"
                        data-lng="144.955631"
                        data-type="roadmap"
                        data-hue="#ffc400"
                        data-title="Envato"
                        data-icon-path="{{ asset('assets/images/icons/map-marker.png') }}"
                        data-content="Melbourne VIC 3000, Australia<br><a href='mailto:info@youremail.com'>info@youremail.com</a>">
                    </div>
                </div>
            </div>
        </section>
        <!-- End Map Section -->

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
                                i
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
    <!--Google Map APi Key-->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDcaOOcFcQ0hoTqANKZYz-0ii-J0aUoHjk"></script>
    <script src="js/map-script.js"></script>
    <!--End Google Map APi-->
</body>

</html>