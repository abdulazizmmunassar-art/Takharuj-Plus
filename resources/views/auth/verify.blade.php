@extends('auth.layouts.app')

@section('content')

<section class="row flexbox-container">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card">
       {{--  <div class="card-header  pb-1">{{ __('Verify Your Email Address') }}</div> --}}
        <div class="card-header  pb-1">{{ __('تحقق من عنوان بريدك الإلكتروني') }}</div>

        <div class="card-body">
          @if (session('resent'))
            <div class="alert alert-success" role="alert">
             {{--  {{ __('A fresh verification link has been sent to your email address.') }} --}}
              {{ __('تم إرسال رابط تحقق جديد إلى عنوان بريدك الإلكتروني.') }}
            </div>
          @endif

        {{--   {{ __('Before proceeding, please check your email for a verification link.') }} --}}
          {{ __('قبل المتابعة ، يرجى التحقق من بريدك الإلكتروني للحصول على رابط التحقق.') }}
       {{--    {{ __('If you did not receive the email') }}, --}}
          {{ __('إذا لم تتلق البريد الإلكتروني') }},
          <br>
          <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
            @csrf
            <button type="submit" class="btn btn-link glow position-relative w-100 align-baseline">{{ __('auth.emails.password.reset_link') }}</button>.
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</section>
@endsection
