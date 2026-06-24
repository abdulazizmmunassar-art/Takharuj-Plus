<!DOCTYPE html>
@isset($pageConfigs)
  {!! Helper::updatePageConfig($pageConfigs) !!}
@endisset
@php
// confiData variable layoutClasses array in Helper.php file.
  $configData = Helper::applClasses();
 $configData['defaultLanguage']=session()->get('locale');
@endphp
<?php

$configData['direction']=__('lang.direction');
?>

<?php
if (!session()->has('locale')) {
   if ($configData['direction']=='rtl') {
       session()->put('locale','ar');
   }else{
     session()->put('locale','en');
   }
}
$configData['direction']=__('lang.direction');
$configData['defaultLanguage']=session()->get('locale');
?>

<html class="loading" lang="@if(session()->has('locale')){{session()->get('locale')}}@else{{$configData['defaultLanguage']}}@endif" data-textdirection="{{$configData['direction'] == 'rtl' ? 'rtl' : 'ltr' }}">
  <!-- BEGIN: Head-->
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">


        <title>@yield('title') - {{ setting('app_name') }}</title>
    <link rel="apple-touch-icon" href="{{asset('plugins/images/ico/apple-icon-120.png')}}">
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('plugins/images/ico/favicon.ico')}}">

    {{-- Include core + vendor Styles --}}
     @include('layouts.component.styles')
  </head>
  <!-- END: Head-->

  <!-- BEGIN: Body-->


  <body lang="{{ $configData['defaultLanguage'] }}"  class=" {{ $configData['direction'] }} vertical-layout 1-column navbar-sticky {{$configData['bodyCustomClass']}}  footer-static blank-page
  @if($configData['theme'] === 'dark'){{'dark-layout'}} @elseif($configData['theme'] === 'semi-dark'){{'semi-dark-layout'}} @else {{'light-layout'}} @endif" data-open="click" data-menu="vertical-menu-modern" data-col="1-column">
    <!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row">
        </div>
        <div class="content-body">

         @yield('content')
        </div>
      </div>
    </div>
    <!-- END: Content-->

    {{-- scripts --}}


    <!-- BEGIN: Vendor JS-->
    <script>
        var assetBaseUrl = "{{ asset('') }}";
    </script>
    <script src="{{asset('plugins/vendors/js/vendors.min.js')}}"></script>
    <script src="{{asset('plugins/fonts/LivIconsEvo/js/LivIconsEvo.tools.js')}}"></script>
    <script src="{{asset('plugins/fonts/LivIconsEvo/js/LivIconsEvo.defaults.js')}}"></script>
    <script src="{{asset('plugins/fonts/LivIconsEvo/js/LivIconsEvo.min.js')}}"></script>
    
    <!-- BEGIN Vendor JS-->


<!-- Firebase App is always required and must be first -->


<!-- firebase integration end -->

<!-- Comment out (or don't include) services that you don't want to use -->
<!-- <script src="https://www.gstatic.com/firebasejs/5.5.9/firebase-storage.js"></script> -->



    <!-- BEGIN: Page Vendor JS-->

        <!-- BEGIN: Page Vendor JS-->

    <!-- END: Page Vendor JS-->

    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="{{asset('plugins/js/scripts/configs/vertical-menu-light.js')}}"></script>
      <script src="{{asset('plugins/js/scripts/configs/vertical-menu-dark.js')}}"></script>
    <script src="{{asset('plugins/js/core/app-menu.js')}}"></script>

 <script src="{{asset('plugins/vendors/iCheck/icheck.min.js')}}"></script>
    <!-- select2 -->
<script src="{{asset('plugins/vendors/js/forms/select/select2.full.min.js')}}"></script>
  {{--  <script src="{{asset('plugins/js/scripts/dropzone/dist/min/dropzone.min.js')}}"></script> --}}

     <script src="{{asset('plugins/vendors/summernote/dist/summernote.js')}}"></script>
       <script src="{{asset('plugins/vendors/dropzone/dropzone.js')}}"></script>
           <script src="{{ asset('plugins/vendors/fancybox/source/jquery.fancybox.pack.js') }}"></script>
<script src="{{ asset('plugins/vendors/fancybox/source/jquery.fancybox.js') }}"></script>
    <script src="{{asset('plugins/js/core/app.js')}}"></script>
        <script src="{{asset('plugins/js/core/LocalStorageCalss.js')}}"></script>
    <script src="{{asset('plugins/js/scripts/components.js')}}"></script>
    <script src="{{asset('plugins/js/scripts/footer.js')}}"></script>
 {{--    <script src="https://js.pusher.com/6.0/pusher.min.js"></script> --}}

    <script src="{{asset('plugins/js/scripts/customizer.js')}}"></script>
    <script src="{{asset('plugins/assets/js/scripts.js')}}"></script>
    <script type="text/javascript" src="{{ asset('plugins/assets/js/Jspanel.js') }}"></script>
 @yield('page-scripts')

 @stack('scripts')
  </body>
  <!-- END: Body-->
</html>
