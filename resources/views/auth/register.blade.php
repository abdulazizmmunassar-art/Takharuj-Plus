@extends('auth.layouts.app')
{{-- page title --}}
@section('title','Register Page')
{{-- page scripts --}}
@section('page-styles')
<link rel="stylesheet" type="text/css" href="{{asset('css/pages/authentication.css')}}">
@endsection

@section('content')
<!-- register section starts -->

<section class="row flexbox-container">
  <div class="col-xl-8 col-10">
 <div class="card bg-authentication mb-0">
      <div class="row m-0">
        <!-- register section left -->
        <div class="col-md-6 col-12 px-0">
          <div class="card disable-rounded-right mb-0     d-flex justify-content-center">
            <div class="card-header">
              <div class="card-title">
                <h4 class="text-center">{{ trans('lang.createNewAccount') }}</h4>
              </div>
            </div>


            <div class="text-center">
            {{--   <p> <small> Please enter your details to sign up and be part of our great community</small>
              </p> --}}
            </div>
            <div class="card-content">
              <div class="card-body">
                <form method="POST" action="{{ route('register') }}">
                  @csrf
                  <div class="form-group mb-50">
                    <label class="text-bold-600" for="name">{{ trans('lang.name') }}</label>
                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="{{ trans('lang.name') }}">
                    @error('name')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>
                  <div class="form-group mb-50">
                    <label class="text-bold-600" for="email">{{ trans('lang.email') }}</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="{{ trans('lang.email') }}">
                    @error('email')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>
              <div class="form-group mb-50">
                    <label class="text-bold-600" for="phone">{{ trans('lang.phone') }}</label>
                    <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" required autocomplete="phone" placeholder="{{ trans('lang.phone') }}">
                    @error('phone')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>
                  <div class="form-group mb-2">
                    <label class="text-bold-600" for="password">{{ trans('auth.placeholders.password') }}</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="{{ trans('auth.placeholders.password') }}">
                    @error('password')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                  </div>
                  <div class="form-group mb-2">
                    <label class="text-bold-600" for="password-confirm">{{ trans('auth.confirm_password') }}</label>
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="{{ trans('auth.confirm_password') }}">
                  </div>
                  <button type="submit" class="btn btn-primary glow position-relative w-100">{{ trans('auth.register') }}<i
                    id="icon-arrow" class="bx bx-right-arrow-alt"></i></button>
                </form>
                <hr>
                <div class="text-center"><small class="mr-25">{{ trans('auth.registration.have_membership') }}</small>
                  <a href="{{asset('login')}}"><small>{{ trans('lang.Login') }}</small> </a>

                  </div>
                  <hr>
                  <div class="text-center">
                  <ul class="list-inline social colored text-center">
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
</ul>

                </div>

              </div>
            </div>
          </div>
        </div>
        <!-- image section right -->
        <div class="col-md-6 d-md-block d-none text-center align-self-center p-3">
            <img class="img-fluid" src="{{asset('images/pages/register.png')}}" alt="branding logo">
        </div>
      </div>
    </div>
  </div>
</section>
<!-- register section endss -->
@endsection
