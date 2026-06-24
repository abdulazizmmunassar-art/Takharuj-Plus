<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">


@isset($pageConfigs)
  {!! Helper::updatePageConfig($pageConfigs) !!}
@endisset
@php
// confiData variable layoutClasses array in Helper.php file.
  $configData = Helper::applClasses();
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

<html class="loading" lang="@if(session()->has('locale')){{session()->get('locale')}}@else{{$configData['defaultLanguage']}}@endif"
 data-textdirection="{{$configData['direction'] == 'rtl' ? 'rtl' : 'ltr' }}" dir="{{$configData['direction'] == 'rtl' ? 'rtl' : 'ltr' }}">
  <!-- BEGIN: Head-->

    <head>

     <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta http-equiv="Content-Type" content="text/html" charset="UTF-8">
      <html xmlns="http://www.w3.org/1999/xhtml" dir="rtl">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - {{ setting('app_name') }}</title>
    <link rel="apple-touch-icon" href="{{asset('uploads/favicon.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('uploads/favicon.png')}}">


     <meta name="ws_url" content="{{ env('WS_URL') }}">
    <meta name="user_id" content="{{ Auth::id() }}">

      <meta name="app-url" content="{{ getBaseURL() }}">
  <meta name="file-base-url" content="{{ getFileBaseURL() }}">
@yield('datatable-styles')
    {{-- Include core + vendor Styles --}}
    @include('backend.layouts.component.styles')
    
    @stack('styles') 
    {{-- @include('backend.layouts.component.OneSignal') --}}
    @include('backend.layouts.component.InitJavascript',["userType"=>"admin"])





    </head>
    <!-- END: Head-->

     <!-- BEGIN: Body-->
<body lang="{{ session()->get('locale') }}" class="{{ $configData['direction'] }} lang-{{ session()->get('locale') }} vertical-layout vertical-menu-modern 2-columns
@if($configData['isMenuCollapsed'] == true){{'menu-collapsed'}}@endif
@if($configData['theme'] === 'dark'){{'dark-layout'}} @elseif($configData['theme'] === 'semi-dark'){{'semi-dark-layout'}} @else {{'light-layout'}} @endif
@if($configData['isContentSidebar'] === true) {{'content-left-sidebar'}} @endif @if(isset($configData['navbarType'])){{$configData['navbarType']}}@endif
@if(isset($configData['footerType'])) {{$configData['footerType']}} @endif
{{$configData['bodyCustomClass']}}
@if($configData['mainLayoutType'] === 'vertical-menu-boxicons'){{'boxicon-layout'}}@endif
@if($configData['isCardShadow'] === false){{'no-card-shadow'}}@endif"
data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">

  <div id="app_el" v-cloak>
  <!-- BEGIN: Header-->
  @include('backend.layouts.component.navbar')
  <!-- END: Header-->

  <!-- BEGIN: Main Menu-->
  @include('backend.layouts.component.sidebar')
  <!-- END: Main Menu-->

  <!-- BEGIN: Content-->
  <div class="app-content content">

  {{-- Application page structure --}}
  @if($configData['isContentSidebar'] === true)
    <div class="content-area-wrapper">
      <div class="sidebar-left">
        <div class="sidebar">
            @yield('sidebar-content')
        </div>
      </div>
      <div class="content-right">
          <div class="content-overlay"></div>
        <div class="content-wrapper">
          <div class="content-header row">

          </div>
          <div class="content-body">
            @yield('content')
          </div>
        </div>
      </div>
    </div>
  @else

    {{-- others page structures --}}
    <div class="content-overlay"></div>
    <div class="content-wrapper">
      <div class="content-header row">
        @if($configData['pageHeader']=== true && isset($breadcrumbs))
          @include(backend_dot().'layouts.component.breadcrumbs')
          
        @endif
      </div>
      <div class="content-body default-setting">
        @yield('content')
      </div>
    </div>
  @endif
  </div>

@yield('widgetchatsection')
</div>
  <!-- END: Content-->
  @if($configData['isCustomizer'] === true && isset($configData['isCustomizer']))
  <!-- BEGIN: Customizer-->
  <div class="customizer d-none d-md-block">
    <a class="customizer-close" href="#"><i class="bx bx-x"></i></a>
    <a class="customizer-toggle" href="#"><i class="bx bx-cog bx bx-spin white"></i></a>
    @include(backend_dot().'layouts.widget.customizer-content')
  </div>

  @endif
  @yield('modal')
  <div class="sidenav-overlay"></div>
  <div class="drag-target"></div>
  @yield('datatable-styles')

    @include(backend_dot().'layouts.component.footer')
    @include(backend_dot().'layouts.component.scripts')
@stack('scripts')
</body>
<!-- END: Body-->


</html>
