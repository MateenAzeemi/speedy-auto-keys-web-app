<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Home - Speedy Auto Keys</title>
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

        <!-- Bnner Section -->
        <section class="banner-section" style="background-image: url(images/background/1.jpg);">
            <div class="auto-container clearfix">
                <div class="content-box wow fadeInUp" data-wow-delay="300ms">
                    <h2><span>Looking for</span> Computer / Laptop Repair</h2>
                    <div class="text">Our techies will diagnose your computer errors and troubleshoot it and restore your PC to its original state. Call us now to get instant tech support.</div>
                    <strong class="bold-text">Computer Repair, Laptop Repair, Printer Repair, On-Site & Online Support</strong>
                    <div class="info-box">
                        <div class="icon flaticon-phone-receiver"></div> Toll Free : <strong><a href="tel:1800-879-5247">1800.879.5247</a></strong>
                    </div>
                    <div class="style-font">Answered in less then 60 seconds</div>
                </div>

                <div class="image-box wow fadeInRight" data-wow-delay="600ms">
                    <figure class="image"><img src="images/resource/man-img.png" alt=""></figure>
                </div>
            </div>
            <div class="banner-base">
                <div class="auto-container">
                    <div class="images-box clearfix">
                        <figure class="image"><a href="#"><img src="images/resource/feature-img-1.png" alt=""></a></figure>
                        <figure class="image"><a href="#"><img src="images/resource/feature-img-2.png" alt=""></a></figure>
                        <figure class="image"><a href="#"><img src="images/resource/feature-img-3.png" alt=""></a></figure>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Bnner Section -->

        <!-- Services Section -->
        <section class="services-section">
            <div class="auto-container">
                <!-- Sec Title -->
                <div class="sec-title text-center">
                    <h2>Computer Repair Services For Your Computer</h2>
                    <div class="text">Compurox offers you tech services anywhere and anytime via the internet. Our techies are reliable, attentive and patient. We offer you reliable secure remote tech assistance. We have served more than 1000 computers in USA. We guarantee an outstanding experience. Customer's satisfaction is our ultimate goaal. Our specialist techies will diagnose and resolve your computer issues. </div>
                </div>

                <div class="row clearfix">
                    <div class="btns-column col-lg-3 col-md-12 col-sm-12">
                        <!--Tabs Box-->
                        <ul class="buttons-list clearfix">
                            <li><a href="complete-computer-setup.html">Complete Computer Setup</a></li>
                            <li><a href="computer-repairs.html">Computer Repairs</a></li>
                            <li><a href="networking.html">Networking</a></li>
                            <li><a href="custom-build-pc.html">Custom Build PC</a></li>
                            <li><a href="hardware-upgrade.html">Hardware UPgrade</a></li>
                            <li><a href="virus-removal.html">Virus Removal</a></li>
                            <li><a href="software-installation.html">Software Installation</a></li>
                            <li><a href="battery-replacement.html">Battery Replacement</a></li>
                            <li><a href="data-recovery.html">Data Recovery</a></li>
                        </ul>
                    </div>

                    <div class="services-column col-lg-9 col-md-12 col-sm-12">
                        <div class="inner-content">

                            <div class="row clearfix">
                                <!-- Service Block -->
                                <div class="service-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image-box">
                                            <figure class="image"><a href="computer-repairs.html"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                                        </div>
                                        <div class="lower-content">
                                            <h5><a href="computer-repairs.html">Mac & PC Repairs</a></h5>
                                            <div class="text">We guarantee an outstanding experience. Customer's satisfaction is our ultimate goaal. Our specialist techies.</div>
                                            <div class="link-box"><a href="computer-repairs.html">Read more</a></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Service Block -->
                                <div class="service-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image-box">
                                            <figure class="image"><a href="virus-removal.html"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                                        </div>
                                        <div class="lower-content">
                                            <h5><a href="virus-removal.html">Virus Removal</a></h5>
                                            <div class="text">We guarantee an outstanding experience. Customer's satisfaction is our ultimate goaal. Our specialist techies.</div>
                                            <div class="link-box"><a href="virus-removal.html">Read more</a></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Service Block -->
                                <div class="service-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image-box">
                                            <figure class="image"><a href="data-recovery.html"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                                        </div>
                                        <div class="lower-content">
                                            <h5><a href="data-recovery.html">Data Revoery</a></h5>
                                            <div class="text">We guarantee an outstanding experience. Customer's satisfaction is our ultimate goaal. Our specialist techies.</div>
                                            <div class="link-box"><a href="data-recovery.html">Read more</a></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </section>
        <!--End Services Section -->

        <!-- Fun Fact Section -->
        <section class="fun-fact-section">
            <div class="layer-image" style="background-image: url(images/background/2.png);"></div>
            <div class="auto-container clearfix">
                <div class="outer-box">
                    <div class="text">Call Us Today for Expert Repair Service, Any Model, Any Brand Repair Service available for Laptop, Mac, PC, iPad and Accessories</div>
                    <div class="count-outer">
                        <div class="row">
                            <!--Column-->
                            <div class="counter-column col-lg-6 col-md-6 col-sm-12 wow fadeInUp">
                                <div class="count-box"><span class="count-text" data-speed="3000" data-stop="20">0</span>+</div>
                                <h6 class="counter-title">Available Repaire Expert</h6>
                            </div>
                            i
                            <!--Column-->
                            <div class="counter-column col-lg-6 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="400ms">
                                <div class="count-box"><span class="count-text" data-speed="3000" data-stop="50">0</span>+</div>
                                <h6 class="counter-title">Repair Request Delivery a Day</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--End Fun Fact Section -->

        <!-- Consultation Section -->
        <section class="consultation-section">
            <div class="auto-container">
                <div class="row">
                    <!-- Content Column -->
                    <div class="content-column col-lg-7 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <div class="title">Your Local Geeks Available 24×7!</div>
                            <h2>Rated #1 in Customer Service On Our Review Section!</h2>
                            <div class="message">We give service in Kennesaw, Acworth, West Cobb, East Cobb, Marietta, Dallas, Cartersville, Woodstock, Rome, Atlanta all Cobb County.</div>
                            <div class="text">We specializes in a wide range of services, including tailored IT services and solutions for individuals and businesses in the Greater Atlanta and Kennesaw Area. We are committed to providing each and every one of our clients with high quality service and support. Our unique IT specialists are incredibly friendly and will help you every step of the way with your business and computer needs. We expertly combine our services in order to provide you with customized help and support so you get what you need. Our innovative approach starts with a thorough investigation of what your company needs to succeed so that we can ensure a perfect fit with you and your business.</div>
                            <div class="small-text">Our Techs have the experience to get your computer back. We also can come to your Business or Home.</div>
                            <div class="info-box">Call us Today! <a href="#">770 693 0769</a></div>
                        </div>
                    </div>

                    <!-- Form Column -->
                    <div class="form-column col-lg-5 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <div class="quote-form">
                                <div class="title-box">
                                    <span>Facing Any Problem With Computer / Laptop?</span>
                                    <h4>Get a Free Consultation</h4>
                                </div>
                                <div class="form-box">
                                    <form method="post" action="index.html">
                                        <div class="row">
                                            <div class="form-group col-lg-6 col-md-12 col-sm-12">
                                                <input type="text" name="first-name" placeholder="First Name" required="">
                                            </div>

                                            <div class="form-group col-lg-6 col-md-12 col-sm-12">
                                                <input type="text" name="last-name" placeholder="Last Name" required="">
                                            </div>

                                            <div class="form-group col-lg-6 col-md-12 col-sm-12">
                                                <input type="text" name="phone" placeholder="Phone" required="">
                                            </div>

                                            <div class="form-group col-lg-6 col-md-12 col-sm-12">
                                                <input type="email" name="email" placeholder="Email" required="">
                                            </div>

                                            <div class="form-group col-lg-12 col-md-12 col-sm-12">
                                                <select class="custom-select-box">
                                                    <option>Choose Your Product</option>
                                                    <option>Choose Your Product</option>
                                                    <option>Choose Your Product</option>
                                                    <option>Choose Your Product</option>
                                                    <option>Choose Your Product</option>
                                                </select>
                                            </div>

                                            <div class="form-group col-lg-12 col-md-12 col-sm-12">
                                                <textarea name="message" placeholder="Message" required=""></textarea>
                                            </div>

                                            <div class="form-group col-lg-12 col-md-12 col-sm-12 btn-box">
                                                <button class="theme-btn btn-style-one" type="submit" name="submit-form">Get a Quote</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--End Consultation Section -->

        <!-- Why Choose Us -->
        <section class="why-choose-us">
            <div class="auto-container">
                <div class="row">
                    <!-- Content Column -->
                    <div class="content-column col-lg-8 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <div class="sec-title style-two">
                                <h2>Why Choose Us</h2>
                                <div class="text">Fed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur.</div>
                            </div>
                            <div class="feature-outer">
                                <ul class="list-style-one clearfix">
                                    <li>Professional Staff</li>
                                    <li>Very Cheap Rates</li>
                                    <li>Certified Materials</li>
                                    <li>Fix Error before Deadline</li>
                                    <li>Online Support</li>
                                    <li>Free Estimate</li>
                                    <li>Latest Technology</li>
                                    <li>Unifored Licensed Worker</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="image-column col-lg-4 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <figure class="image wow zoomIn"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></figure>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--End Why Choose Us -->

        <!-- Pricing Section -->
        <section class="pricing-section">
            <div class="auto-container">
                <div class="sec-title text-center">
                    <h2>Service Prices Plans</h2>
                    <div class="text">Are you fed up of the slow speed of your PC? Select the service as per your need</div>
                </div>

                <div class="row">
                    <!-- Pricing Table -->
                    <div class="pricing-table col-lg-4 col-md-6 col-sm-12 wow fadeInUp">
                        <div class="inner-box">
                            <div class="table-header">
                                <div class="title">Basic Plan</div>
                                <div class="price">$9.95 <span>month</span></div>
                            </div>
                            <div class="table-content">
                                <ul>
                                    <li>Unlimited Computer Remote Support</li>
                                    <li>Weekly Maintenance</li>
                                    <li>No Contract Required</li>
                                </ul>
                                <div class="table-footer">
                                    <a href="contact.html" class="theme-btn btn-style-one">Contact Us</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Table -->
                    <div class="pricing-table tagged col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="400ms">
                        <div class="inner-box">
                            <div class="table-header">
                                <div class="title">Premium Plan</div>
                                <div class="price">$99.95 <span>year</span></div>
                            </div>
                            <div class="table-content">
                                <ul>
                                    <li>$20 Savings</li>
                                    <li>Unlimited Computer Remote Support</li>
                                    <li>Weekly Maintenance</li>
                                    <li>No Contract Required</li>
                                </ul>
                                <div class="table-footer">
                                    <a href="contact.html" class="theme-btn btn-style-one">Contact Us</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Table -->
                    <div class="pricing-table col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="800ms">
                        <div class="inner-box">
                            <div class="table-header">
                                <div class="title">Basic Plan</div>
                                <div class="price">$49 <span>hour</span></div>
                            </div>
                            <div class="table-content">
                                <ul>
                                    <li>On-site or Walk-in Computer Support</li>
                                    <li>1 month Unlimited Computer Support</li>
                                    <li>Weekly Maintenance</li>
                                    <li>No Contract Required</li>
                                </ul>
                                <div class="table-footer">
                                    <a href="contact.html" class="theme-btn btn-style-one">Contact Us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--End Pricing Section -->

        <!-- Testimonial Section Two -->
        <section class="testimonial-section" style="background-image: url(images/background/3.jpg);">
            <div class="auto-container">
                <!-- Testimonial Carousel  -->
                <div class="testimonial-carousel owl-carousel owl-theme">
                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">
                            <figure class="thumb"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></figure>
                            <div class="text">Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus, omnis voluptas assumenda est, omnis dolor repellendus. Temporibus autem quibusdam et aut officiis.</div>
                            <div class="info-box">
                                <h4 class="name">Michale John</h4>
                                <span class="designation">General Executive</span>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">
                            <figure class="thumb"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></figure>
                            <div class="text">Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus, omnis voluptas assumenda est, omnis dolor repellendus. Temporibus autem quibusdam et aut officiis.</div>
                            <div class="info-box">
                                <h4 class="name">Michale John</h4>
                                <span class="designation">General Executive</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--End Testimonial Section Two -->

        <!-- News Section -->
        <section class="news-section">
            <div class="auto-container">
                <div class="upper-box clearfix">
                    <div class="sec-title">
                        <h2>Latest Tips</h2>
                    </div>

                    <div class="link-box">
                        <a href="blog.html">View all Tips</a>
                    </div>
                </div>

                <div class="row">
                    <!-- News Block -->
                    <div class="news-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp">
                        <div class="inner-box">
                            <div class="image-box">
                                <figure class="image"><a href="#"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                            </div>
                            <div class="lower-content">
                                <div class="date">26 Aug. 2018</div>
                                <h5><a href="blog-detail.html">Mac Keychain Bug Could Be Big Problem For Apple</a></h5>
                                <div class="text">Fed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt ...</div>
                                <div class="link-box"><a href="blog-detail.html">Read more</a></div>
                            </div>
                        </div>
                    </div>

                    <!-- News Block -->
                    <div class="news-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="400ms">
                        <div class="inner-box">
                            <div class="image-box">
                                <figure class="image"><a href="#"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                            </div>
                            <div class="lower-content">
                                <div class="date">26 Aug. 2018</div>
                                <h5><a href="blog-detail.html">Your PC May Have Security Risks From Old Loaded Software</a></h5>
                                <div class="text">Fed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt ...</div>
                                <div class="link-box"><a href="blog-detail.html">Read more</a></div>
                            </div>
                        </div>
                    </div>

                    <!-- News Block -->
                    <div class="news-list col-lg-4 col-md-12 col-sm-12 wow fadeInUp" data-wow-delay="800ms">
                        <div class="inner-box">
                            <!-- List Item -->
                            <div class="list-item">
                                <h5><a href="blog-detail.html">Nanotechnology immersion along the information.</a></h5>
                                <span class="date">Aug 26 2018</span>
                            </div>

                            <!-- List Item -->
                            <div class="list-item">
                                <h5><a href="blog-detail.html">Ransomware Can Make Installing Illegal Software</a></h5>
                                <span class="date">Aug 26 2018</span>
                            </div>

                            <!-- List Item -->
                            <div class="list-item">
                                <h5><a href="blog-detail.html">PC Has Security Risks From Old Loaded Software</a></h5>
                                <span class="date">Aug 26 2018</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--End News Section -->

        <!-- Clients Section -->
        <section class="clients-section">
            <div class="auto-container">
                <div class="sec-title">
                    <h2>Our Partners</h2>
                </div>
                <div class="sponsors-outer">
                    <!--Sponsors Carousel-->
                    <ul class="sponsors-carousel owl-carousel owl-theme">
                        <li class="slide-item">
                            <figure class="image-box"><a href="#"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                        </li>
                        <li class="slide-item">
                            <figure class="image-box"><a href="#"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                        </li>
                        <li class="slide-item">
                            <figure class="image-box"><a href="#"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                        </li>
                        <li class="slide-item">
                            <figure class="image-box"><a href="#"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                        </li>
                        <li class="slide-item">
                            <figure class="image-box"><a href="#"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                        </li>
                        <li class="slide-item">
                            <figure class="image-box"><a href="#"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                        </li>
                        <li class="slide-item">
                            <figure class="image-box"><a href="#"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                        </li>
                        <li class="slide-item">
                            <figure class="image-box"><a href="#"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                        </li>
                        <li class="slide-item">
                            <figure class="image-box"><a href="#"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                        </li>
                        <li class="slide-item">
                            <figure class="image-box"><a href="#"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                        </li>
                        <li class="slide-item">
                            <figure class="image-box"><a href="#"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                        </li>
                        <li class="slide-item">
                            <figure class="image-box"><a href="#"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt=""></a></figure>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        <!--End Clients Section-->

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
                                            <a href="index.html"><img src="{{ asset('assets/images/resource/service-1.jpg') }}" alt="" /></a>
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