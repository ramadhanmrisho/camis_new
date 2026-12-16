@extends('layouts.app', [
    'class' => 'off-canvas-sidebar',
    'classPage' => 'appeal-reference-page',
    'activePage' => 'register',
    'title' => __('application_form.followup_form'),
    'titlePage' => __('application_form.followup_form'),
    'showGuestBrand' => false,
    'pageBackground' => asset('material/img/tz.jpg'),
])

@push('css')
    <link rel="stylesheet" href="{{ asset('css/appeal-landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/appeal-followup.css') }}">
@endpush

@section('content')
    @php
        $lang = app()->getLocale() === 'en' ? 'en' : 'swa';
    @endphp
    <main class="appeal-landing-reference appeal-followup">
        <div class="application-banner">
            @include('layouts.partials.appeal-header')
        </div>

        <header class="appeal-hero" aria-labelledby="followup-title">
            <div class="appeal-hero-inner">
                <div class="appeal-hero-copy">
                    <span class="appeal-hero-icon" aria-hidden="true"><i class="fa fa-search"></i></span>
                    <h1 id="followup-title">{{ __('application_form.followup_form') }}</h1>
                </div>
                <nav class="appeal-landing-language" aria-label="{{ $lang === 'en' ? 'Navigation and language' : 'Urambazaji na lugha' }}">
                    <a href="{{ route('locale', ['lang' => $lang], false) }}">
                        <i class="fa fa-home" aria-hidden="true"></i> {{ __('application_form.home') }}
                    </a>
                    <a lang="sw" href="{{ route('localizeFollowupForm', ['lang' => 'swa'], false) }}" @if($lang === 'swa') aria-current="page" @endif>
                        <img src="{{ asset('material/img/tz.svg') }}" alt=""> Kiswahili
                    </a>
                    <a lang="en" href="{{ route('localizeFollowupForm', ['lang' => 'en'], false) }}" @if($lang === 'en') aria-current="page" @endif>
                        <img src="{{ asset('material/img/uk.svg') }}" alt=""> English
                    </a>
                </nav>
            </div>
        </header>

        <div class="appeal-help-panel">
            <div class="appeal-help-grid">
                <section class="appeal-help-card" id="followup_form" aria-labelledby="followup-form-title">
                    <h3 id="followup-form-title"><span class="appeal-help-icon" aria-hidden="true"><i class="fa fa-file-text-o"></i></span><span>{{ __('application_form.followup') }}</span></h3>
                    <form id="appeal-follow-up" method="POST" action="{{ route('appeal_followup', [], false) }}">
                        @csrf
                        <div class="appeal-followup-fields">
                            <div>
                                <label for="appeal_number">{{ __('application_form.appeal_number') }}</label>
                                <input type="text" class="form-control" id="appeal_number" name="appeal_number" maxlength="255" required>
                            </div>
                            <div>
                                <label for="phone">{{ __('application_form.phone_number') }}</label>
                                <input type="tel" class="form-control" id="phone" name="phone_number" maxlength="30" required>
                            </div>
                        </div>

                        <div class="appeal-followup-captcha">
                            <div>
                                <img id="followup-captcha-image" src="{{ captcha_src() }}" alt="{{ __('application_form.captcha') }}">
                                <button type="button" class="btn btn-sm btn-info" id="reload" aria-label="{{ $lang === 'en' ? 'Reload CAPTCHA' : 'Pakia picha mpya ya uthibitisho' }}">
                                    <i class="fa fa-refresh" aria-hidden="true"></i>
                                </button>
                            </div>
                            <label for="captcha">{{ __('application_form.captcha') }}</label>
                            <input id="captcha" type="text" class="form-control" name="captcha" maxlength="32" autocomplete="off" aria-describedby="captchaError" required>
                            <span class="text-danger" id="captchaError" role="status"></span>
                        </div>

                        <div id="followup-error" class="text-danger mb-2" role="alert" hidden></div>
                        <button type="submit" id="follow_up_btn" class="btn appeal-action">{{ __('application_form.submit') }}</button>
                        <p id="followup-loader" role="status" hidden>
                            <i class="fa fa-spinner fa-spin" aria-hidden="true"></i>
                            {{ $lang === 'en' ? 'Please wait while we check your appeal.' : 'Tafadhali subiri tunapohakiki rufaa yako.' }}
                        </p>
                    </form>
                </section>

                <section class="appeal-help-card" aria-labelledby="followup-status-title">
                    <h3 id="followup-status-title"><span class="appeal-help-icon" aria-hidden="true"><i class="fa fa-clock-o"></i></span><span>{{ __('application_form.status') }}</span></h3>
                    <div id="follow_up_description">
                        <p>{{ __('application_form.kindly') }}</p>
                        <p>{{ __('apply.communication') }}</p>
                        <address class="appeal-contact-list">
                            <a href="tel:{{ $lang === 'en' ? '+255656587527' : '+255687670224' }}">
                                <i class="fa fa-phone" aria-hidden="true"></i>
                                <span>{{ $lang === 'en' ? 'Phone: +255 656 587 527' : 'Simu: +255 687 670 224' }}</span>
                            </a>
                            <a href="mailto:{{ $lang === 'en' ? 'helpdesk@kazi.go.tz' : 'dss@kazi.go.tz' }}">
                                <i class="fa fa-envelope-o" aria-hidden="true"></i>
                                <span>{{ $lang === 'en' ? 'Email: helpdesk@kazi.go.tz' : 'Barua pepe: dss@kazi.go.tz' }}</span>
                            </a>
                        </address>
                    </div>
                    <div id="follow_up_content" aria-live="polite" hidden>
                        <p>{{ __('application_form.hellow') }}, <strong id="followup-name"></strong></p>
                        <p class="appeal-help-note">{{ __('application_form.stage') }} <strong id="followup-stage"></strong></p>
                        <a id="followup-wcc6" class="btn btn-sm btn-success" target="_blank" rel="noopener">{{ __('application_form.download') }}</a>
                        <a id="followup-decision" class="btn btn-sm btn-warning" target="_blank" rel="noopener" hidden>{{ __('application_form.decision_letter') }}</a>
                        <button type="button" id="followup-again" class="btn btn-sm btn-info">
                            {{ $lang === 'en' ? 'Check another appeal' : 'Fuatilia rufaa nyingine' }}
                        </button>
                    </div>
                </section>
            </div>
        </div>
    </main>
@endsection

@push('js')
<script>
    $(function () {
        const form = document.getElementById('appeal-follow-up');
        const formCard = document.getElementById('followup_form');
        const submit = document.getElementById('follow_up_btn');
        const reload = document.getElementById('reload');
        const image = document.getElementById('followup-captcha-image');
        const captcha = form.elements.captcha;
        const captchaError = document.getElementById('captchaError');
        const error = document.getElementById('followup-error');
        const loader = document.getElementById('followup-loader');
        const instructions = document.getElementById('follow_up_description');
        const result = document.getElementById('follow_up_content');
        const wcc6 = document.getElementById('followup-wcc6');
        const decision = document.getElementById('followup-decision');
        const isEnglish = @json(app()->getLocale() === 'en');
        const messages = isEnglish ? {
            loading: 'Checking appeal status', success: 'Appeal found',
            mismatch: 'The appeal number and phone number did not match.',
            captcha: 'Enter the characters shown in the new image.',
            image: 'The verification image could not be loaded. Try reloading it.',
            failure: 'The appeal status could not be checked. Please try again.'
        } : {
            loading: 'Inahakiki hali ya rufaa', success: 'Rufaa imepatikana',
            mismatch: 'Namba ya rufaa na namba ya simu hazilingani.',
            captcha: 'Andika herufi zinazoonekana kwenye picha mpya.',
            image: 'Picha ya uthibitisho haikupatikana. Jaribu kuipakia tena.',
            failure: 'Hali ya rufaa haikuweza kuhakikiwa. Tafadhali jaribu tena.'
        };
        const stages = {
            Registered: 'Limepokelewa',
            'Pending Hearing': 'Linasubiri kusikilizwa',
            Heard: 'Limesikilizwa',
            Determined: 'Uamuzi umetolewa',
            'Decision Communicated': 'Limekamilika'
        };
        const captchaBase = image.src.split('?')[0];
        let busy = false;
        let imagePending = !image.complete;
        let imageReady = image.complete && image.naturalWidth > 0;

        function updateControls() {
            submit.disabled = busy || !imageReady;
            reload.disabled = busy || imagePending;
        }

        function refreshCaptcha() {
            imageReady = false;
            imagePending = true;
            captcha.value = '';
            image.src = captchaBase + '?' + Date.now();
            updateControls();
        }

        function showError(message, type) {
            error.textContent = message;
            error.hidden = false;
            if (typeof swal === 'function') swal({type: type, text: message});
        }

        image.addEventListener('load', function () {
            imageReady = true;
            imagePending = false;
            updateControls();
        });
        image.addEventListener('error', function () {
            imageReady = false;
            imagePending = false;
            captchaError.textContent = messages.image;
            updateControls();
        });
        if (!imageReady && !imagePending) captchaError.textContent = messages.image;
        updateControls();

        reload.addEventListener('click', function () {
            captchaError.textContent = '';
            refreshCaptcha();
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (busy || !imageReady) return;
            busy = true;
            error.hidden = true;
            captchaError.textContent = '';
            loader.hidden = false;
            form.setAttribute('aria-busy', 'true');
            updateControls();

            if (typeof swal === 'function') {
                swal({
                    title: messages.loading,
                    text: loader.textContent.trim(),
                    showConfirmButton: false,
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    onOpen: function () { swal.showLoading(); }
                });
            }

            $.ajax({
                url: form.action,
                type: 'POST',
                data: $(form).serialize(),
                dataType: 'json',
                headers: {Accept: 'application/json'},
                timeout: 15000
            }).done(function (data) {
                if (!data.success) {
                    refreshCaptcha();
                    showError(messages.mismatch, 'warning');
                    return;
                }

                const stage = isEnglish ? data.response : (stages[data.response] || data.response);
                document.getElementById('followup-name').textContent = data.name;
                document.getElementById('followup-stage').textContent = stage;
                wcc6.href = data.wcc6_url;
                decision.hidden = !data.decision_url;
                if (data.decision_url) decision.href = data.decision_url;
                else decision.removeAttribute('href');

                formCard.hidden = true;
                instructions.hidden = true;
                result.hidden = false;
                if (typeof swal === 'function') swal({type: 'success', title: messages.success, text: stage});
            }).fail(function (response) {
                refreshCaptcha();
                const invalidCaptcha = response.status === 422 && response.responseJSON?.errors?.captcha;
                if (invalidCaptcha) captchaError.textContent = messages.captcha;
                showError(invalidCaptcha ? messages.captcha : messages.failure, 'error');
            }).always(function () {
                busy = false;
                loader.hidden = true;
                form.removeAttribute('aria-busy');
                updateControls();
            });
        });

        document.getElementById('followup-again').addEventListener('click', function () {
            form.reset();
            error.hidden = true;
            captchaError.textContent = '';
            instructions.hidden = false;
            result.hidden = true;
            formCard.hidden = false;
            refreshCaptcha();
            form.elements.appeal_number.focus();
        });
    });
</script>
@endpush
