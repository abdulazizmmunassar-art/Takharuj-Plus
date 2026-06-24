@extends('auth.layouts.app')

{{-- title --}}
@section('title',trans('lang.signedInToControl').' | '.setting('app_short_description'))
{{-- page scripts --}}
@section('page-styles')
<link rel="stylesheet" type="text/css" href="{{asset('css/pages/authentication.css')}}">
@endsection

@section('content')
<!-- login page start -->
<section id="auth-login" class="row flexbox-container">
  <div class="col-xl-8 col-11">
    <div class="card bg-authentication mb-0">
      <div class="row m-0">

        <!-- left section-login -->
        <div class="col-md-6 col-12 px-0">

          <div class="card disable-rounded-right mb-0 p-2 h-100 d-flex justify-content-center">
            <div class="card-header pb-1">
              <div class="card-title">
                {{-- <h4 class="text-center mb-2">Welcome Back </h4> --}}
              </div>
            </div>
            <div class="card-content">
              <div class="card-body">
         <div class="text-center">
                  {{-- <ul class="list-inline social colored text-center">
    <li class="list-inline-item">
        <a href="{{ route('social.login', ['provider' => 'facebook']) }}" class="facebook">
            <i class="bx bxl-facebook"></i>
        </a>
    </li>
    <li class="list-inline-item">
        <a href="{{ route('social.login', ['provider' => 'google']) }}" class="google">
            <i class="bx bxl-google"></i>
        </a>
    </li>
    <li class="list-inline-item">
        <a href="{{ route('social.login', ['provider' => 'twitter']) }}" class="twitter">
            <i class="bx bxl-twitter"></i>
        </a>
    </li>
</ul> --}}

                </div>
                <div class="divider">
                  <div class="divider-text text-uppercase text-muted">
                    <small>{{ trans('lang.signedInToControl') }}</small>
                  </div>
                </div>
                {{-- form  --}}
                <form method="POST" action="{{ route('login') }}">
                  @csrf
                  <div class="form-group mb-50">
                    <label class="text-bold-600" for="email">{{ trans('lang.email') }}</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}"  autocomplete="email" autofocus placeholder="{{ trans('lang.email') }}">
                    @error('email')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>
                  <div class="form-group">
                    <label class="text-bold-600" for="password">{{ trans('auth.placeholders.password') }}</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password"  autocomplete="current-password" placeholder="{{ trans('auth.placeholders.password') }}">
                    @error('password')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                     @enderror
                  </div>
                  <div class="form-group d-flex flex-md-row flex-column justify-content-between align-items-center">
                    <div class="text-left">
                      <div class="checkbox checkbox-sm">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                          <small>{{ trans('lang.keepMeSignedIn') }}</small>
                        </label>
                      </div>
                    </div>
                    {{-- <div class="text-right">
                      <a href="{{ route('password.request') }}" class="card-link"><small>{{ trans('lang.forgotPassword') }}?</small></a>
                    </div> --}}
                  </div>
                  <button type="submit" class="btn btn-primary glow w-100 position-relative">{{ trans('lang.signIn') }}
                    <i id="icon-arrow" class="bx bx-right-arrow-alt"></i>
                  </button>
                </form>
                <hr>
                {{-- <div class="text-center">
                  <small class="mr-25">{{ trans('auth.do_you_have_account') }}</small>
                  <a href="{{route('register')}}"><small>{{ trans('lang.createNewAccount') }}</small></a>
                </div> --}}
              </div>
            </div>
          </div>
        </div>
        <!-- right section image -->
        <div class="col-md-6 d-md-block d-none text-center align-self-center p-3">
          <div class="card-content">
            <img class="img-fluid" src="{{ asset('images/pages/login.png')}}" alt="branding logo">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- login page ends -->
@endsection
<!-- $FIELD_NAME_TITLE$ Field -->

{{-- <div class="container pageContainer">
    <passport-clients></passport-clients>
    <passport-authorized-clients></passport-authorized-clients>
    <passport-personal-access-tokens></passport-personal-access-tokens>
</div>
@endsection


@section('page_js')
    <script type="text/javascript">
        var CSRF_TOKEN = "{{ csrf_token() }}";
        $(document).ready(function(e){
            console.log("Api Page Loaded...");
            var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        });
    </script>
@endsection --}}
