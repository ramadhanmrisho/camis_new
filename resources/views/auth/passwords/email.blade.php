@extends('layouts.appeal-auth')

@section('authTitle', __('Forgot Password'))
@section('authDescription', __('Enter your email address to receive a password reset link.'))

@section('authForm')
    <form method="POST" action="{{ route('password.email', [], false) }}">
        @csrf
        @include('auth.field', ['name' => 'email', 'label' => __('Email address'), 'type' => 'email', 'autocomplete' => 'email'])
        <button type="submit" class="appeal-auth-submit">{{ __('Send Password Reset Link') }} <i class="material-icons" aria-hidden="true">arrow_forward</i></button>
        <a class="appeal-auth-return" href="{{ route('login', [], false) }}">{{ __('Back to login') }}</a>
    </form>
@endsection
