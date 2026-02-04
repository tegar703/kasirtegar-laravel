<!DOCTYPE html>

<!-- =========================================================
* Sneat - Bootstrap 5 HTML Admin Template - Pro | v1.0.0
==============================================================

* Product Page: https://themeselection.com/products/sneat-bootstrap-html-admin-template/
* Created by: ThemeSelection
* License: You must have a valid license purchased in order to legally use the theme for your project.
* Copyright ThemeSelection (https://themeselection.com)

=========================================================
 -->
<!-- beautify ignore:start -->
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Loka Coffee Space - Admin</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('sneat/img/favicon/favicon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{ asset('sneat/vendor/fonts/boxicons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('sneat/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('sneat/vendor/css/theme-default.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('sneat/css/demo.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('sneat/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <link rel="stylesheet" href="{{ asset('sneat/vendor/libs/apex-charts/apex-charts.css') }}" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="{{ asset('sneat/vendor/js/helpers.js') }}"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{ asset('sneat/js/config.js') }}"></script>

    <style>
      @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

      :root {
        /* Palette Loka Coffee - Lighter/Warmer */
        --bg-body: #F4F4F4;
        --bg-card: #FFFFFF;

        /* Main Brown (Lighter than before) */
        --primary-dark: #5D4037; /* Base Brown */
        --primary: #795548;      /* Lighter Brown */
        --primary-light: #A1887F;

        /* Components */
        --navbar-bg: #5D4037;   /* Uniform Brown */
        --sidebar-bg: #5D4037;  /* Sidebar is now Brown too */

        /* Text Colors */
        --text-main: #3E2723;
        --text-muted: #757575;
        --text-on-brown: #EFEBE9;

        --radius: 12px;
      }

      body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: var(--bg-body);
        color: var(--text-main);
      }

      /* Navbar (Top Header) */
      .layout-navbar {
        background-color: var(--navbar-bg) !important;
        backdrop-filter: none;
        box-shadow: none !important; /* Flat blend with sidebar */
        color: var(--text-on-brown) !important;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        height: 70px;
      }

      .layout-navbar .navbar-nav-right .nav-link,
      .layout-navbar .navbar-nav-right i,
      .layout-navbar .text-main,
      .layout-navbar .fw-bold {
        color: var(--text-on-brown) !important;
      }

      /* Search Input Style */
      .navbar-search-wrapper {
        background: rgba(255,255,255,0.15);
        border-radius: 8px;
        padding: 5px 15px;
        width: 400px;
      }
      .navbar-search-wrapper input {
        background: transparent;
        border: none;
        color: #fff;
        width: 100%;
      }
      .navbar-search-wrapper input::placeholder {
        color: rgba(255,255,255,0.7);
      }
      .navbar-search-wrapper input:focus {
        outline: none;
      }

      /* Sidebar */
      .bg-menu-theme {
        background-color: var(--sidebar-bg) !important;
        color: var(--text-on-brown) !important;
      }
      .bg-menu-theme .menu-link {
        color: rgba(255,255,255,0.8) !important;
      }
      .bg-menu-theme .menu-link:hover {
        background-color: rgba(255,255,255,0.1) !important;
        color: #fff !important;
      }
      .bg-menu-theme .menu-item.active .menu-link {
        background-color: rgba(255,255,255,0.2) !important;
        color: #fff !important;
        font-weight: 700;
        border-left: 3px solid #fff;
      }
      .bg-menu-theme .menu-header-text {
        color: rgba(255,255,255,0.5) !important;
      }
      .bg-menu-theme .menu-icon {
        color: rgba(255,255,255,0.8) !important;
      }
      .bg-menu-theme .menu-item.active .menu-icon {
        color: #fff !important;
      }

      /* Brand/Logo Area */
      .app-brand {
         background-color: var(--sidebar-bg) !important;
      }
      .app-brand .app-brand-text {
        color: #fff !important;
        font-size: 1.2rem;
        text-transform: uppercase;
      }

      /* Dashboard Stats Cards (Brown) */
      .card-stat-brown {
        background: linear-gradient(135deg, #795548 0%, #5D4037 100%); /* Lighter gradient */
        color: #fff;
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(93, 64, 55, 0.2);
      }
      .card-stat-brown h4, .card-stat-brown small {
        color: #fff !important;
      }

      /* General Cards */
      .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.03);
      }
      .card-header h5 {
          color: #5D4037; /* Brown Headers */
      }

      /* Tables */
      .table thead th {
        background-color: #ECEAE5;
        color: #5D4037;
        font-weight: 700;
      }

      .text-success { color: var(--success) !important; }
      .bg-success { background-color: var(--success) !important; }
      .bg-label-success { background-color: #EEF6ED !important; color: var(--success) !important; }

      .text-info { color: var(--primary) !important; }
      .bg-info { background-color: var(--primary) !important; }
      .bg-label-info { background-color: #EFEBE9 !important; color: var(--primary) !important; }

      .text-warning { color: var(--warning) !important; }
      .bg-warning { background-color: var(--warning) !important; }
      .bg-label-warning { background-color: #FCF8EE !important; color: var(--warning) !important; }

      .text-danger { color: var(--danger) !important; }
      .bg-danger { background-color: var(--danger) !important; }
      .bg-label-danger { background-color: #FCEAEA !important; color: var(--danger) !important; }

      .text-dark { color: var(--text-main) !important; }
      .bg-label-dark { background-color: #D7CCC8 !important; color: var(--text-main) !important; }

      .text-muted { color: var(--text-muted) !important; }

      /* Buttons */
      .btn-primary {
          background-color: #795548 !important;
          border-color: #795548 !important;
      }
      .btn-primary:hover {
          background-color: #5D4037 !important;
          border-color: #5D4037 !important;
      }
      .btn-outline-primary {
          color: #795548 !important;
          border-color: #795548 !important;
      }
      .btn-outline-primary:hover {
          background-color: #795548 !important;
          color: #fff !important;
      }
      .text-primary {
          color: #795548 !important;
      }

      /* Helper Layout adjustments */
      .layout-page {
         padding-top: 0 !important;
      }
      .layout-navbar {
          position: sticky;
          top: 0;
          z-index: 1000;
          width: 100%;
          left: 0;
      }

     .welcome-card {
  position: relative;
  padding: 24px 28px 48px;
  background: linear-gradient(135deg, #ffffff 0%, #f3f7ff 100%);
  overflow: visible;
  margin-bottom: 32px;
}

.welcome-content {
  max-width: 55%;
}

.welcome-image {
  position: absolute;
  right: 24px;
  top: 50%;
  transform: translateY(-50%);
  height: 250px;
  width: auto;

  z-index: 1;              /* 🔥 TURUNKAN */
  pointer-events: none;   /* BIAR GA NANGKEP KLIK */
}

.card {
  position: relative;
  z-index: 5;
}



    </style>
  </head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

       @include('partials.aside')
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->
            @include('partials.navbar')

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            @yield('content')

            <!-- / Content -->



            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->


    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{ asset('sneat/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('sneat/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('sneat/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('sneat/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>

    <script src="{{ asset('sneat/vendor/js/menu.js') }}"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('sneat/vendor/libs/apex-charts/apexcharts.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('sneat/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('sneat/js/dashboards-analytics.js') }}"></script>

    <!-- Global IDR formatter for inputs with data-format-idr -->
    <script>
      (function(){
        function onlyDigitsToInt(v){ var s=(v||'').toString().replace(/[^\d]/g,''); return s?parseInt(s):0; }
        function formatIdr(n){ return (n||0).toLocaleString('id-ID'); }
        function bind(el){ if(!el) return; el.addEventListener('input', function(){ var raw=onlyDigitsToInt(this.value); this.value = raw?formatIdr(raw):''; }); }
        document.querySelectorAll('[data-format-idr]').forEach(bind);
      })();
    </script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>
