@extends('layouts.app', [
    'class' => 'off-canvas-sidebar',
    'classPage' => 'appeal-reference-page',
    'activePage' => 'register',
    'title' => __('apply.service'),
    'showGuestBrand' => false,
    'pageBackground' => asset('material/img/tz.jpg'),
])

@push('css')
    <link rel="stylesheet" href="{{ asset('css/appeal-landing.css') }}">
@endpush

@section('content')
    @php
        $lang = app()->getLocale() === 'en' ? 'en' : 'swa';
    @endphp
    <main class="appeal-landing-reference">
        <div class="application-banner">
            @include('layouts.partials.appeal-header')
        </div>

        <section class="appeal-hero" aria-labelledby="appeal-landing-title">
            <div class="appeal-hero-inner">
                <div class="appeal-hero-copy">
                    <span class="appeal-hero-icon" aria-hidden="true"><i class="fa fa-balance-scale"></i></span>
                    <div>
                        <h1 id="appeal-landing-title">{{ __('apply.service') }}</h1>
                        <p>{{ $lang === 'en' ? 'Submit your WCF appeal online quickly and securely.':'Wasilisha ombi la rufaa za WCF kwa urahisi,haraka na kwa usalama.' }}</p>
                    </div>
                </div>
                <nav class="appeal-landing-language" aria-label="{{ $lang === 'en' ? 'Language' : 'Lugha' }}">
                    <a lang="sw" href="{{ route('locale', ['lang' => 'swa'], false) }}" @if($lang === 'swa') aria-current="page" @endif>
                        <img src="{{ asset('material/img/tz.svg') }}" alt=""> Kiswahili
                    </a>
                    <a lang="en" href="{{ route('locale', ['lang' => 'en'], false) }}" @if($lang === 'en') aria-current="page" @endif>
                        <img src="{{ asset('material/img/uk.svg') }}" alt=""> English
                    </a>
                </nav>
            </div>
        </section>

        <section class="appeal-help-panel" aria-labelledby="appeal-help-title">
            <h2 class="appeal-help-pill" id="appeal-help-title"><i class="fa fa-info-circle" aria-hidden="true"></i> {{ __('apply.directions') }}</h2>

            @if ($receipt = session('appeal_receipt'))
                <div class="alert alert-success" role="status">
                    {{ $lang === 'en' ? 'Appeal submitted successfully.' : 'Rufaa imewasilishwa kwa mafanikio.' }}
                    <strong>{{ $receipt['number'] }}</strong>
                    <a href="{{ $receipt['wcc6_url'] }}" class="btn btn-sm btn-success" target="_blank" rel="noopener">
                        {{ $lang === 'en' ? 'Open WCC-6 PDF' : 'Fungua PDF ya WCC-6' }}
                    </a>
                </div>
            @endif

            <div class="appeal-help-grid">
                <section class="appeal-help-card">
                    <h3><span class="appeal-help-icon" aria-hidden="true"><i class="fa fa-file-text-o"></i></span><span>{{ __('apply.description') }}</span></h3>
                    <p>{{ __('apply.Welcome') }}</p>
                    <p class="appeal-help-note"><i class="fa fa-info-circle" aria-hidden="true"></i>{{ __('apply.choose') }}</p>
                    <div class="appeal-landing-actions">
                        <a class="appeal-action appeal-action-new" href="{{ route('localizeApplicationForm', ['lang' => $lang], false) }}">
                            <i class="fa fa-pencil-square-o" aria-hidden="true"></i> {{ __('apply.new') }}
                        </a>
                        <a class="appeal-action" href="{{ route('localizeFollowupForm', ['lang' => $lang], false) }}">
                            <i class="fa fa-search" aria-hidden="true"></i> {{ __('apply.followup') }}
                        </a>
                    </div>
                </section>
                <section class="appeal-help-card">
                    <h3><span class="appeal-help-icon" aria-hidden="true"><i class="fa fa-phone"></i></span><span>{{ __('apply.contacts') }}</span></h3>
                    <p>{{ __('apply.communication') }}</p>
                    <address class="appeal-contact-list">
                        <a href="tel:+255687670224"><i class="fa fa-phone" aria-hidden="true"></i><span>{{ $lang === 'en' ? 'Phone' : 'Simu' }}: +255 687 670 224</span></a>
                        <a href="mailto:dss@kazi.go.tz"><i class="fa fa-envelope-o" aria-hidden="true"></i><span>{{ $lang === 'en' ? 'Email' : 'Barua pepe' }}: dss@kazi.go.tz</span></a>
                        <div><i class="fa fa-calendar" aria-hidden="true"></i><span>{{ $lang === 'en' ? 'Monday–Friday' : 'Jumatatu–Ijumaa' }}: 08:00–16:30</span></div>
                    </address>
                </section>
            </div>
        </section>
    </main>
@endsection

@if (session()->has('appeal_receipt'))
    @push('js')
        <script>
            if (typeof swal === 'function') {
                swal({
                    type: 'success',
                    title: @json(app()->getLocale() === 'en' ? 'Appeal submitted successfully' : 'Rufaa imewasilishwa kwa mafanikio'),
                    text: @json((app()->getLocale() === 'en' ? 'Appeal number: ' : 'Namba ya rufaa: ') . session('appeal_receipt.number')),
                    confirmButtonText: @json(app()->getLocale() === 'en' ? 'Open WCC-6 PDF' : 'Fungua PDF ya WCC-6'),
                    showCancelButton: true,
                    cancelButtonText: @json(app()->getLocale() === 'en' ? 'Close' : 'Funga')
                }).then(function (result) {
                    if (result.value) {
                        window.location.assign(@json(session('appeal_receipt.wcc6_url')));
                    }
                });
            }
        </script>
    @endpush
@endif
