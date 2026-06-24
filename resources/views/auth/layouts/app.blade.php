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
<html class="loading" lang="{{ $configData['defaultLanguage'] }}" data-textdirection="{{ $configData['direction'] }}">
  <!-- BEGIN: Head-->
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">


        <title>@yield('title') - {{ setting('app_name') }}</title>
    <link rel="apple-touch-icon" href="{{ asset('uploads/favicon.png')}}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('uploads/favicon.png')}}">
    {{-- Include core + vendor Styles --}}
    <script type="text/javascript">
        var APP_URL = {!! json_encode(url('/')) !!};
       const app_folder ="{{ env('app_folder') }}";
    </script>
    @include('auth.layouts.styles')
  </head>
  <!-- END: Head-->

  <!-- BEGIN: Body-->


  <body class="vertical-layout 1-column navbar-sticky {{$configData['bodyCustomClass']}} footer-static blank-page bg-full-screen-image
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
    @include('auth.layouts.scripts')

  </body>
  <!-- END: Body-->
</html>
