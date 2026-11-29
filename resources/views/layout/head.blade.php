<!DOCTYPE html>
<html
  lang="en"
  class="light-style layout-navbar-fixed layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="{{asset('assetsadmin')}}/"
  data-template="vertical-menu-template">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>UKKKP UNESA</title>

    <meta name="description" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('img/logo-ukkkp.jpg') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{asset('assetsadmin')}}/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="{{asset('assetsadmin')}}/vendor/fonts/tabler-icons.css" />
    <link rel="stylesheet" href="{{asset('assetsadmin')}}/vendor/fonts/flag-icons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{asset('assetsadmin')}}/vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{asset('assetsadmin')}}/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{asset('assetsadmin')}}/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{asset('assetsadmin')}}/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="{{asset('assetsadmin')}}/vendor/libs/node-waves/node-waves.css" />
    <link rel="stylesheet" href="{{asset('assetsadmin')}}/vendor/libs/typeahead-js/typeahead.css" />
    <link rel="stylesheet" href="{{asset('assetsadmin')}}/vendor/libs/apex-charts/apex-charts.css" />
    <link rel="stylesheet" href="{{asset('assetsadmin')}}/vendor/libs/swiper/swiper.css" />
    <link rel="stylesheet" href="{{asset('assetsadmin')}}/vendor/libs/datatables-bs5/datatables.bootstrap5.css" />
    <link rel="stylesheet" href="{{asset('assetsadmin')}}/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css" />
    <link rel="stylesheet" href="{{asset('assetsadmin')}}/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css" />
    <link rel="stylesheet" href="{{asset('assetsadmin')}}/vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.css" />
    <link rel="stylesheet" href="{{asset('assetsadmin')}}/vendor/libs/datatables-fixedheader-bs5/fixedheader.bootstrap5.css" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="{{asset('assetsadmin')}}/vendor/css/pages/cards-advance.css" />
    <!-- Helpers -->
    <script src="{{asset('assetsadmin')}}/vendor/js/helpers.js"></script>

   
    <script src="{{asset('assetsadmin')}}/vendor/js/template-customizer.js"></script>
  <script src="{{asset('assetsadmin')}}/js/config.js"></script>
  <style>
  /* Bilah tanggal: dua baris rapi di HP, sama untuk tamu dan yang sudah login */
  @media (max-width: 767.98px) {
    #layout-navbar { height: auto !important; min-height: 4rem; padding-top: .5rem !important; padding-bottom: .5rem !important; }
    #layout-navbar .navbar-nav-right { flex-wrap: nowrap; min-width: 0; }
    #layout-navbar .navbar-nav-right > .navbar-nav:first-child { flex: 1 1 0; min-width: 0; }
    #layout-navbar .navbar-search-wrapper { min-width: 0; }
    #layout-navbar .tgl-wrap { margin: 0 !important; line-height: 1.3; }
    #layout-navbar .tgl-baris { display: block; font-size: min(1em, 4.9vw); }
    #layout-navbar ul.navbar-nav.flex-row { flex: 0 0 auto; margin-left: .5rem; }
    #layout-navbar .layout-menu-toggle { flex: 0 0 auto; }
    #layout-navbar .btn-masuk { width: 38px; height: 38px; padding: 0 !important; display: inline-flex; align-items: center; justify-content: center; }
    #layout-navbar .btn-masuk i { margin: 0 !important; }
  }
  @media (min-width: 768px) { #layout-navbar .tgl-baris { white-space: nowrap; } }
</style>
</head>