@extends('auth.layouts.app')
{{-- title --}}
@section('title','404')

@section('code', '404')
@section('message', __('Not Found'))
<style type="text/css">
  body.dark-layout.bg-full-screen-image {
    background: url({{asset('images/pages/auth-bg-dark.jpg')}});
}
html body {
    background: url({{asset('images/pages/auth-bg.jpg')}}) no-repeat center center;
    background-size: cover;
}
</style>
   <!-- error 404 -->
   @section('content')
                <section class="row flexbox-container">
                    <div class="col-xl-6 col-md-7 col-9">
                        <div class="card bg-transparent shadow-none">
                            <div class="card-content">
                                <div class="card-body text-center bg-transparent miscellaneous">
                                    <h1 class="error-title"> @yield('code', __('Oh no')) . :(</h1>
                                    <p class="pb-3">
                                        {{ trans('lang.notFound') }}</p>
                                    <img class="img-fluid" src="{{asset('images/pages/404.png')}}" alt="404 error">
                                    <a href="{{ URL::previous() }}" class="btn btn-primary round glow mt-3">{{ trans('lang.returnTo') }} </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- error 404 end -->
@endsection
