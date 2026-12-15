@extends('layouts.app', [
  'class' => 'off-canvas-sidebar',
  'classPage' => 'register-pager',
  'activePage' => 'register',
  'title' => __('application_form.followup_form'),
  'titlePage' => __('application_form.followup_form'),
  'pageBackground' => asset("material").'/img/tz.jpg',

])

@section('content')
    <div class="container" style="font-family: Cambria;">
        @include('layouts.partials.appeal-header')
        <div class="row">
            <div class="col-md-12">
                <div class="card col-md-12 ml-auto mr-auto">
                    <div class="card-header card-header-info text-center">
                        <h5 class="card-title">{{ __('application_form.service') }}

                            <a title="Switch Language to English" href="{{route('localizeFollowupForm',['lang'=>'en'])}}" class="pull-right  mt-3 mr-3"><object data="{{asset('material').'/img/uk.svg' }}" type="image/svg+xml" width="23px"></object>English</a> &nbsp; &nbsp;
                            <a  title="Badili Lugha Kuwa Kiswahili" href="{{route('localizeFollowupForm',['lang'=>'swa'])}}" class="pull-right  mt-3"><object data="{{asset('material').'/img/tz.svg' }}" type="image/svg+xml" width="20x"></object>Swahili</a>&nbsp;
                        </h5>
                    </div>
                    <div class="card-body mt-2">
                        <ul class="nav nav-pills nav-pills-info col-md-12" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#link2" role="tablist">
                                    {{__('application_form.followup')}}
                                </a>
                            </li>


                            @if(request()->segment(2)=="en")
                                <li class="nav-item">
                                    <a class="nav-link"  href="{{route('locale',['lang'=>'en'])}}" role="tablist">
                                        <span class="fa fa-home"></span> {{__('application_form.home')}}
                                    </a>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a class="nav-link"  href="{{route('apply')}}" role="tablist">
                                        <span class="fa fa-home"></span> {{__('application_form.home')}}
                                    </a>
                                </li>
                            @endif
                        </ul>
                            <!-- BEGIN FOLLOWUP FORM-->
                                <div class="row" style="min-height: 650px">
                                    <div class="col-md-6 ml-6" id="followup_form">
                                        <div class="card">
                                            <div class="card-header card-header-info card-header-icon">
                                                <div class="card-icon">
                                                    <i class="material-icons">edit</i>
                                                </div>
                                                <h4 class="card-title">{{__('application_form.followup_form')}}</h4>
                                            </div>
                                            <div class="card-body ">
                                                <form id="appeal-follow-up" method="POST" action="{{ route('appeal_followup') }}">
                                                    @csrf

                                                    <div class="form-group {{ $errors->has('appeal_number') ? ' has-danger' : '' }}">
                                                        <label for="appeal_number" class="bmd-label-floating">{{__('application_form.appeal_number')}}</label>
                                                        <input type="text" class="form-control" id="appeal_number" name="appeal_number" maxlength="255" required>
                                                    </div>

                                                    <div class="form-group {{ $errors->has('phone_number') ? ' has-danger' : '' }}">
                                                        <label for="phone" class="bmd-label-floating">{{__('application_form.phone_number')}}</label>
                                                        <input type="tel" class="form-control" id="phone" name="phone_number" maxlength="30" required>
                                                    </div>


                                                    <div class="form-group mt-4 mb-4 ">
                                                        <div class="captcha">
                                                            <img id="followup-captcha-image" src="{{ captcha_src() }}" alt="{{ __('application_form.captcha') }}">
                                                            <button type="button" class="btn btn-danger" id="reload" aria-label="{{ app()->getLocale() === 'en' ? 'Reload CAPTCHA' : 'Pakia picha mpya ya uthibitisho' }}">
                                                                ↻
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="form-group {{ $errors->has('captcha') ? ' has-danger' : '' }}">

                                                        <input id="captcha" type="text" class="form-control {{ $errors->has('captcha') ? ' is-invalid' : '' }}" placeholder="{{__('application_form.captcha')}}" name="captcha" maxlength="32" autocomplete="off" aria-describedby="captchaError" required>
                                                        <span class="text-danger" id="captchaError" role="status"></span>
                                                    </div>

                                                    <div id="followup-error" class="text-danger mb-2" role="alert" hidden></div>
                                                    <div class="d-flex justify-content-center">
                                                        <button type="submit" id="follow_up_btn" class="btn btn-fill btn-success">{{ __('application_form.submit') }}</button>
                                                    </div>
                                                    <p id="followup-loader" class="text-center" role="status" hidden>
                                                        <i class="fa fa-spinner fa-spin" aria-hidden="true"></i>
                                                        {{ app()->getLocale() === 'en' ? 'Please wait while we check your appeal.' : 'Tafadhali subiri tunapohakiki rufaa yako.' }}
                                                    </p>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 ml-6">
                                        <div class="card">
                                            <div class="card-header card-header-info card-header-icon">
                                                <div class="card-icon">
                                                    <i class="material-icons">autorenew</i>
                                                </div>
                                                <h4 class="card-title">{{__('application_form.status')}}</h4>
                                            </div>
                                            <div class="card-body ">
                                                <div id="follow_up_description">

                                                    <h4>{{__('application_form.kindly')}}</h4><br>
                                                    <br>
                                                    <h5 class="">
                                                        {{__('application_form.enquiry')}}
                                                    </h5>

                                                </div>
                                                <div id="follow_up_content" aria-live="polite" hidden>
                                                    <h3>{{ __('application_form.hellow') }}, <span id="followup-name"></span></h3>
                                                    <h3>{{ __('application_form.stage') }} <span id="followup-stage"></span></h3>
                                                    <a id="followup-wcc6" class="btn btn-sm btn-success" target="_blank" rel="noopener">
                                                        <span class="fa fa-book" aria-hidden="true"></span> {{ __('application_form.download') }}
                                                    </a>
                                                    <a id="followup-decision" class="btn btn-sm btn-warning" target="_blank" rel="noopener" hidden>
                                                        <span class="fa fa-book" aria-hidden="true"></span> {{ __('application_form.decision_letter') }}
                                                    </a>
                                                    <button type="button" id="followup-again" class="btn btn-sm btn-info">
                                                        {{ app()->getLocale() === 'en' ? 'Check another appeal' : 'Fuatilia rufaa nyingine' }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <!-- END FOLLOWUP FORM-->
                    </div>
                </div>
            </div>
        </div>
    </div>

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
