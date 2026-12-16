@extends('layouts.appeal-auth')

@section('authTitle', __('Reset Password'))
@section('authDescription', __('Choose a new password for your account.'))

@section('authForm')
    <form method="POST" action="{{ route('password.update', [], false) }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        @include('auth.field', ['name' => 'email', 'label' => __('Email address'), 'type' => 'email', 'autocomplete' => 'email', 'value' => $email ?? ''])
        @include('auth.field', ['name' => 'password', 'label' => __('New password'), 'type' => 'password', 'autocomplete' => 'new-password'])
        @include('auth.field', ['name' => 'password_confirmation', 'label' => __('Confirm password'), 'type' => 'password', 'autocomplete' => 'new-password'])
        <button type="submit" class="appeal-auth-submit">{{ __('Reset Password') }} <i class="material-icons" aria-hidden="true">arrow_forward</i></button>
    </form>
@endsection
