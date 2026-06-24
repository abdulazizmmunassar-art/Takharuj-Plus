
    <!-- BEGIN: Vendor CSS-->
  <link rel="stylesheet" type="text/css" href="{{asset('fonts/font-awesome/css/font-awesome.min.css')}}">
  <link rel="stylesheet" type="text/css" href="{{asset('fonts/glyphicons/glyphicons.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('vendors/css/vendor-custom.min.css') }}">
    @if($configData['direction'] === 'ltr')
   <link rel="stylesheet" type="text/css" href="{{asset('css/bootstrap.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/css/vendors.min.css')}}">
    @else
       <link rel="stylesheet" type="text/css" href="{{asset('css-rtl/bootstrap.css')}}">
      <link rel="stylesheet" type="text/css" href="{{asset('vendors/css/vendors-rtl.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/css/charts/apexcharts.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/css/extensions/swiper.min.css')}}">

    @endif
     <link rel="stylesheet" type="text/css" href="{{ asset('vendors/css/extensions/sweetalert2.min.css') }}">

  <link rel="stylesheet" type="text/css" href="{{ asset('vendors/css/pickers/pickadate/pickadate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/css/pickers/daterange/daterangepicker.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}">
{{--   <link rel="stylesheet" type="text/css" href="{{asset('vendors/dropzone/dropzone.min.css')}}"> --}}

  <link rel="stylesheet" type="text/css" href="{{asset('vendors/css/file-uploaders/dropzone.min.css')}}">
  <link rel="stylesheet" type="text/css" href="{{asset('css-rtl/plugins/file-uploaders/dropzone.css')}}">
     <link rel="stylesheet" type="text/css" href="{{asset('vendors/fancybox/source/jquery.fancybox.css')}}">

    @yield('vendor-styles')
    <!-- END: Vendor CSS-->


   @if($configData['direction'] === 'ltr')
    <!-- BEGIN: Theme CSS-->

    <link rel="stylesheet" type="text/css" href="{{asset('css/bootstrap-extended.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('css/colors.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('css/components.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('css/themes/dark-layout.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('css/themes/semi-dark-layout.css')}}">

     @else



    <link rel="stylesheet" type="text/css" href="{{asset('css-rtl/bootstrap-extended.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('css-rtl/colors.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('css-rtl/components.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('css-rtl/themes/dark-layout.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('css-rtl/themes/semi-dark-layout.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('css-rtl/custom-rtl.css')}}">

      @endif

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('css/core/menu/menu-types/vertical-menu.css')}}">
    @if($configData['direction'] === 'rtl')
    <link rel="stylesheet"  type="text/css"  href="{{asset('css-rtl/custom.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('css-rtl/core/menu/menu-types/vertical-menu.css')}}">
    @endif

    <!-- END: Theme CSS-->


    @yield('page-styles')
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->

    @if($configData['direction'] === 'ltr')
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/style.css')}}">
    @else
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/style-rtl.css')}}">
      <link rel="stylesheet" type="text/css" href="{{asset('fonts/font.css')}}">
    @endif

    <!-- END: Custom CSS-->
   <link rel="stylesheet" href="{{ asset('assets/css/aiz-core.css') }}">
  <link rel="stylesheet" type="text/css" href="{{asset('assets/css/custom-all.css')}}">
  <link rel="stylesheet" type="text/css" href="{{asset('assets/css/style.css')}}">


