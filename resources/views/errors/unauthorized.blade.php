<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Access Denied - Speedy Auto Keys</title>
  <!-- Stylesheets -->
  <link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/responsive.css') }}" rel="stylesheet">

  <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">
  <link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">

  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
</head>

<body>

  <div class="page-wrapper">
    <!-- Preloader -->
    <div class="preloader"></div>

    <!-- Main Header -->
    @include('_partials.navbar')
    <!-- End Main Header -->

    <!-- Access Denied Section -->
    <section class="page-title" style="background-image:url">
      <div class="auto-container text-center">
        <h1 class="text-danger">Access Denied</h1>
        <p class="text-light">You do not have permission to access this page.</p>
        <a href="{{ route('admin.login') }}" class="theme-btn btn-style-one">Go to Login</a>
      </div>
    </section>
    <!-- End Access Denied Section -->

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

  <!-- Scripts -->
  <script src="{{ asset('assets/js/jquery.js') }}"></script>
  <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/script.js') }}"></script>

</body>

</html>