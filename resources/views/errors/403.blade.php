@extends('auth.layouts.app')
{{-- title --}}
@section('title','Not-authorized')

@section('code', '403')
@section('message', __('Not-authorized'))
<style type="text/css">
  body.dark-layout.bg-full-screen-image {
    background: url({{asset('images/pages/auth-bg-dark.jpg')}});
}
html body {
    background: url({{asset('images/pages/auth-bg.jpg')}}) no-repeat center center;
    background-size: cover;
}
</style>
{{-- page title --}}

@section('content')
<!-- not authorized start -->
<section class="row flexbox-container">
  <div class="col-xl-7 col-md-8 col-12">
    <div class="card bg-transparent shadow-none">
      <div class="card-content">
        <div class="card-body text-center">
          <img src="{{asset('images/pages/not-authorized.png')}}" class="img-fluid" alt="not authorized" width="400">
          <h1 class="my-2 error-title">!You are not authorized!</h1>
          <p>
              You do not have permission to view this directory or page using
              the credentials that you supplied.
          </p>
          <a href="{{asset('/')}}" class="btn btn-primary round glow mt-2">{{ trans('lang.returnTo') }}</a>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- not authorized end -->
@endsection
