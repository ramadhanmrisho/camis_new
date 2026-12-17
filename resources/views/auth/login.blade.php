@extends('layouts.appeal-auth', ['authCardClass' => 'appeal-auth-card--compact'])

@section('authTitle', __('Claim Appeal Management Information System'))
@section('authSubtitle', __('CAMIS'))

@section('authDescription', __('Sign in to manage WCF appeals.'))

@section('authForm')
    <form method="POST" action="{{ route('login', [], false) }}">
        @csrf
        @include('auth.field', ['name' => 'email', 'label' => __('Email address'), 'type' => 'email', 'autocomplete' => 'username'])
        @include('auth.field', ['name' => 'password', 'label' => __('Password'), 'type' => 'password', 'autocomplete' => 'current-password'])

        <div class="appeal-auth-options">
            <label>
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}> {{ __('Remember me') }}
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request', [], false) }}">{{ __('Forgot password?') }}</a>
            @endif
        </div>

        <button type="submit" class="appeal-auth-submit">{{ __('Login') }} </button>
    </form>
@endsection
