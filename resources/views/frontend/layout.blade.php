<!DOCTYPE html>
<html lang="en">
  <head>
    <title>CarRental &mdash; Free Website Template by Colorlib</title>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />

    <link
      href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700;900&display=swap"
      rel="stylesheet"
    />

    <link rel="stylesheet" href="{{ asset('frontend/fonts/icomoon/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap-datepicker.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/jquery.fancybox.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/owl.theme.default.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/fonts/flaticon/font/flaticon.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/aos.css') }}" />

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}" />

    <style>
      .auth-buttons .btn {
        border-radius: 30px;
        font-weight: 600;
        padding: 8px 22px;
      }

      .auth-buttons .btn-outline-primary {
        border: 2px solid #007bff;
        color: #007bff;
        background: transparent;
      }

      .auth-buttons .btn-outline-primary:hover {
        background: #007bff;
        color: white;
      }

      .auth-buttons .btn-primary {
        background: #007bff;
        border: none;
      }

      .auth-buttons .btn-primary:hover {
        background: #0056b3;
      }

      .dropdown-menu {
        border-radius: 12px;
        border: none;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      }

      .dropdown-item {
        padding: 10px 18px;
        font-weight: 500;
      }

      .dropdown-item:hover {
        background: #f5f5f5;
      }
    </style>
  </head>

  <body>
    <div class="site-wrap" id="home-section">

      <!-- MOBILE MENU -->
      <div class="site-mobile-menu site-navbar-target">
        <div class="site-mobile-menu-header">
          <div class="site-mobile-menu-close mt-3">
            <span class="icon-close2 js-menu-toggle"></span>
          </div>
        </div>

        <div class="site-mobile-menu-body"></div>
      </div>

      <!-- HEADER -->
      <header class="site-navbar site-navbar-target" role="banner">
        <div class="container">

          <div class="row align-items-center position-relative">

            <!-- LOGO -->
            <div class="col-3">
              <div class="site-logo">
                <a href="{{ url('/') }}">
                  <strong>CarRental</strong>
                </a>
              </div>
            </div>

            <!-- NAVBAR -->
            <div class="col-9 d-flex justify-content-end align-items-center">

              <!-- MOBILE TOGGLE -->
              <span class="d-inline-block d-lg-none">
                <a href="#" class="site-menu-toggle js-menu-toggle py-5">
                  <span class="icon-menu h3 text-black"></span>
                </a>
              </span>

              <!-- MENU -->
              <nav
                class="site-navigation text-right ml-auto d-none d-lg-block"
                role="navigation"
              >
                <ul class="site-menu main-menu js-clone-nav ml-auto">

                  <li class="active">
                    <a href="{{ url('/') }}" class="nav-link">
                      Home
                    </a>
                  </li>

                  <li>
                    <a href="{{ url('daftar-mobil') }}" class="nav-link">
                      Daftar Mobil
                    </a>
                  </li>

                  <li>
                    <a href="{{ url('blog') }}" class="nav-link">
                      Blog
                    </a>
                  </li>

                  <li>
                    <a href="{{ url('tentang-kami') }}" class="nav-link">
                      Tentang Kami
                    </a>
                  </li>

                  <li>
                    <a href="{{ url('kontak') }}" class="nav-link">
                      Kontak
                    </a>
                  </li>

                </ul>
              </nav>

              <!-- AUTH -->
              <div class="ml-4 auth-buttons d-flex align-items-center">

                @auth

                <div class="dropdown">

                  <button
                    class="btn btn-primary dropdown-toggle"
                    type="button"
                    id="userDropdown"
                    data-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="false"
                  >
                    {{ Auth::user()->username }}
                  </button>

                  <div class="dropdown-menu dropdown-menu-right">

                    @can('view-dashboard')
                    <a class="dropdown-item" href="{{ route('dashboard') }}">
                      Dashboard
                    </a>
                    @endcan

                    <!-- -->

                    <form method="POST" action="{{ route('logout') }}">
                      @csrf

                      <button type="submit" class="dropdown-item w-100 text-left border-0 bg-white">
                        Log Out
                      </button>
                    </form>

                  </div>
                </div>

                @else

                <a href="{{ url('/login') }}"
                   class="btn btn-outline-primary btn-sm mr-2">
                  Log In
                </a>

                <a href="{{ url('/register') }}"
                   class="btn btn-primary btn-sm">
                  Register
                </a>

                @endauth

              </div>
              <!-- END AUTH -->

            </div>
          </div>
        </div>
      </header>

      <!-- CONTENT -->
      @yield('content')

      <!-- CTA -->
      <div class="site-section bg-primary py-5">
        <div class="container">

          <div class="row align-items-center">

            <div class="col-lg-7 mb-4 mb-md-0">
              <h2 class="mb-0 text-white">
                Apa yang kalian tunggu ?
              </h2>

              <p class="mb-0 opa-7">
                Buruan sewa mobil sekarang sebelum harga bbm naik
              </p>
            </div>

            <div class="col-lg-5 text-md-right">
              <a href="#" class="btn btn-primary btn-white">
                Sewa Sekarang
              </a>
            </div>

          </div>
        </div>
      </div>

      <!-- FOOTER -->
      <footer class="site-footer">
        <div class="container">

          <div class="row">

            <div class="col-lg-3">

              <h2 class="footer-heading mb-4">
                About Us
              </h2>

              <p>
                {{ $setting->footer_description }}
              </p>

              <ul class="list-unstyled social">

                <li>
                  <a href="{{ $setting->facebook }}">
                    <span class="icon-facebook"></span>
                  </a>
                </li>

                <li>
                  <a href="{{ $setting->instagram }}">
                    <span class="icon-instagram"></span>
                  </a>
                </li>

                <li>
                  <a href="{{ $setting->twitter }}">
                    <span class="icon-twitter"></span>
                  </a>
                </li>

                <li>
                  <a href="{{ $setting->linkedin }}">
                    <span class="icon-linkedin"></span>
                  </a>
                </li>

              </ul>
            </div>

            <div class="col-lg-8 ml-auto">

              <div class="row">

                <div class="col-lg-3">
                  <h2 class="footer-heading mb-4">Quick Links</h2>

                  <ul class="list-unstyled">
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Testimonials</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Privacy</a></li>
                    <li><a href="#">Contact Us</a></li>
                  </ul>
                </div>

                <div class="col-lg-3">
                  <h2 class="footer-heading mb-4">Resources</h2>

                  <ul class="list-unstyled">
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Testimonials</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Privacy</a></li>
                    <li><a href="#">Contact Us</a></li>
                  </ul>
                </div>

                <div class="col-lg-3">
                  <h2 class="footer-heading mb-4">Support</h2>

                  <ul class="list-unstyled">
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Testimonials</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Privacy</a></li>
                    <li><a href="#">Contact Us</a></li>
                  </ul>
                </div>

                <div class="col-lg-3">
                  <h2 class="footer-heading mb-4">Company</h2>

                  <ul class="list-unstyled">
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Testimonials</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Privacy</a></li>
                    <li><a href="#">Contact Us</a></li>
                  </ul>
                </div>

              </div>
            </div>
          </div>

          <div class="row pt-5 mt-5 text-center">

            <div class="col-md-12">

              <div class="border-top pt-5">
                <p>
                  Copyright &copy; {{ date('Y') }}
                  Rental Mobil.
                  All rights reserved.
                </p>
              </div>

            </div>
          </div>

        </div>
      </footer>

    </div>

    <!-- SCRIPTS -->
    <script src="{{ asset('frontend/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('frontend/js/popper.min.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.sticky.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.animateNumber.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.fancybox.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.easing.1.3.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('frontend/js/aos.js') }}"></script>
    <script src="{{ asset('frontend/js/main.js') }}"></script>

    @stack('script-alt')

  </body>
</html>
