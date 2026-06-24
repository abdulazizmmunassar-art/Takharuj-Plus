@if($configData['direction'] === 'ltr')
   <link rel="stylesheet" type="text/css" href="{{asset('css/vendor-ltr.css?v=1')}}">

    @else
       <link rel="stylesheet" type="text/css" href="{{asset('css/vendor-rtl.css?v=1')}}">


    @endif



    @yield('vendor-styles')

    <!-- END: Vendor CSS-->

 @yield('datatable-styles')

    @yield('page-styles')
    <!-- END: Page CSS-->


  <link rel="stylesheet" type="text/css" href="{{asset('assets/css/custom-all.css?v=1')}}">


  @stack('styles')

