@extends('layouts.app', [
    'class' => 'off-canvas-sidebar',
    'classPage' => 'appeal-auth-page',
    'activePage' => 'login',
    'title' => '',
    'showGuestNavigation' => false,
    'pageBackground' => asset('material/img/tz.jpg'),
])

@push('css')
    <link rel="stylesheet" href="{{ asset('css/appeal-auth.css') }}">
@endpush

@section('content')
    <main class="appeal-auth-shell appeal-auth-login">
        <div class="application-banner">
            @include('layouts.partials.appeal-header')
        </div>

        <div class="appeal-auth-stage">
            <section class="appeal-auth-card{{ isset($authCardClass) ? ' '.$authCardClass : '' }}" aria-labelledby="appeal-auth-title">
                <header class="appeal-auth-heading">
                    <span class="appeal-auth-login-emblem">
                        <img src="{{ asset('material/img/pmo1.png') }}" alt="{{ __('Tanzania coat of arms') }}">
                    </span>
                    <div>
                        <h1 id="appeal-auth-title">@yield('authTitle')</h1>
                        @hasSection('authSubtitle')
                            <p><strong>@yield('authSubtitle')</strong></p>
                        @endif
                        <p>@yield('authDescription')</p>
                    </div>
                </header>

                @if (session('status'))
                    <p class="appeal-auth-message" role="status">{{ session('status') }}</p>
                @endif
                @if (session('error'))
                    <p class="appeal-auth-message text-danger" role="alert">{{ session('error') }}</p>
                @endif

                @yield('authForm')

                <aside class="appeal-auth-support" aria-label="{{ __('Help desk') }}">
                    <strong>{{ __('Need help?') }}</strong>
                    <div class="appeal-auth-contacts">
                        <a href="tel:+255 75475167"><i class="material-icons" aria-hidden="true">call</i> +255 754751678</a>
                        <a href="mailto:support@kazi.go.tz"><i class="material-icons" aria-hidden="true">mail_outline</i> support@kazi.go.tz</a>
                    </div>
                </aside>
            </section>
        </div>
    </main>
@endsection

@push('js')
    <script>
        document.querySelectorAll('.appeal-auth-password-toggle').forEach(function (button) {
            button.addEventListener('click', function () {
                const field = document.getElementById(button.getAttribute('aria-controls'));
                const visible = field.type === 'password';
                field.type = visible ? 'text' : 'password';
                button.setAttribute('aria-pressed', String(visible));
                button.querySelector('i').textContent = visible ? 'visibility' : 'visibility_off';
            });
        });
    </script>
@endpush
