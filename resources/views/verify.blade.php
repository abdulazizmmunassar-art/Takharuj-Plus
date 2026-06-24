@extends('auth.layouts.app')


@section('content')
<div class="container ">
    <div class="row justify-content-center">
        <div class="col-md-8 ">
            <div class="card mt-5 ">
                <div class="card-header">{{ __('Please verify code from your phone number to active account') }}</div>

                <div class="card-body ">
                     @if(Session::has('message'))
                    <div class="alert alert-danger">{{Session::get('message')}}</div>
                    @endif
                    <form method="POST" action="{{ route('verify') }}">
                        @csrf


                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('code') }}</label>

                            <div class="col-md-6">
                                <input id="verification_code" type="text" class="form-control{{ $errors->has('verification_code') ? ' is-invalid' : '' }}" name="verification_code" required>

                                @if ($errors->has('verification_code'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('verification_code') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Verify') }}
                                </button>

                           
                            </div>
                        </div>

                     

                       
                    </form>
                </div>
                <div class="card-footer">
                    <a href="">Reduest new code</a>
                    <input type="hidden" name="phone" value="{{request()->phone}}">
                </div>
            </div>
        </div>
    </div>
</div>
@endsection