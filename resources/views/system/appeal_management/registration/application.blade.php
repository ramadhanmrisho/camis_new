@extends('layouts.app', [
  'class' => 'off-canvas-sidebar',
  'classPage' => 'register-pager appeal-reference-page appeal-application-page',
  'activePage' => 'register',
  'title' => __(''),
  'pageBackground' => asset("material").'/img/tz.jpg',

])




@push('css')
    <link rel="stylesheet" href="{{ asset('css/appeal-landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/appeal-application.css') }}">
@endpush

@section('content')


    <div class="container appeal-landing-reference" id="contents">

        @php
            $lang = app()->getLocale() === 'en' ? 'en' : 'swa';
        @endphp
        <div class="application-banner">
            @include('layouts.partials.appeal-header')
        </div>
        <header class="appeal-hero" aria-labelledby="appeal-form-heading">
            <div class="appeal-hero-inner appeal-form-title">
                <div class="appeal-hero-copy">
                    <span class="appeal-hero-icon" aria-hidden="true"><i class="fa fa-pencil-square-o"></i></span>
                    <h1 id="appeal-form-heading">{{ __('application_form.form') }}</h1>
                </div>
                <nav class="appeal-landing-language" aria-label="{{ $lang === 'en' ? 'Navigation and language' : 'Urambazaji na lugha' }}">
                    <a class="appeal-home-link" href="{{ route('locale', ['lang' => 'swa'], false) }}">
                        <i class="material-icons" aria-hidden="true">home</i> {{ __('application_form.home') }}
                    </a>
                    <a lang="sw" href="{{ route('localizeApplicationForm', ['lang' => 'swa'], false) }}" @if($lang === 'swa') aria-current="page" @endif>
                        <img src="{{ asset('material/img/tz.svg') }}" alt=""> Kiswahili
                    </a>
                    <a lang="en" href="{{ route('localizeApplicationForm', ['lang' => 'en'], false) }}" @if($lang === 'en') aria-current="page" @endif>
                        <img src="{{ asset('material/img/uk.svg') }}" alt=""> English
                    </a>
                </nav>
            </div>
        </header>

    <div class="row">
        <div class="col-md-12">
            <div class="card col-md-12 ml-auto mr-auto appeal-form-shell">
                @if (session('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif

                <div class="card-body mt-2">
        <div class="tab-content tab-space">
        <!-- BEGIN APPLICATION FORM-->
            <div class="tab-pane active" id="link1">
                <div class="container-fluid px-0">
                    <div class="col-md-12 px-0">
                        <!--      Wizard container        -->
                        <div class="wizard-container">
                            <div class="card card-wizard" data-color="blue" id="wizardProfile">
                                <form id="appeal-registration-form" class="form" method="POST" action="{{ route('registration', ['lang' => $lang], false) }}" enctype="multipart/form-data">
                                @csrf
                                <!--        You can switch " data-color="primary" "  with one of the next bright colors: "green", "orange", "red", "blue"       -->
                                    <div class="wizard-navigation">
                                        <ul class="nav nav-pills">
                                            <li class="nav-item">
                                                <a class="nav-link active"  aria-selected="true" href="#application_info" data-toggle="tab" role="tab">
                                                    <i class="material-icons" aria-hidden="true">description</i>{{__('application_form.application')}}
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="#account" data-toggle="tab" role="tab">
                                                    <i class="material-icons" aria-hidden="true">person_outline</i>{{__('application_form.applicant')}}
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="#document"  data-toggle="tab" role="tab">

                                                    <i class="material-icons" aria-hidden="true">check_circle_outline</i>{{__('application_form.documents')}}

                                                </a>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="card-body appeal-wizard-body">
                <div id="appeal-submission-errors" class="alert alert-danger appeal-validation-alert" role="alert" {{ $errors->any() ? '' : 'hidden' }}>
                    <i class="material-icons" aria-hidden="true">error_outline</i>
                    <button type="button" class="close" aria-label="Close">
                        <i class="material-icons">close</i>
                    </button>
                    <div>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                                        <div class="tab-content" >
                                            <div class="tab-pane active"  id="application_info">
                                                <h5 class="appeal-step-heading"><i class="material-icons" aria-hidden="true">description</i>{{ __('application_form.application') }}</h5>

                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="input-group form-control-lg">
                                                            <div class="input-group-prepend">
                                                          <span class="input-group-text">
                                                            <i class="fa fa-book"></i>
                                                          </span>
                                                            </div>
                                                            <div class="form-group">

                                                                <label for="letter_reference_number"  style="color:deepskyblue">{{__('application_form.letter_reference_number')}}  <b style="color: red">*</b></label>
                                                                <div class="form-label-addon d-flex align-items-center align-self-start">
                                                                    <a class="btn btn-link p-0" role="button"
                                                                       data-container="body" data-toggle="popover"
                                                                       data-placement="right" data-content="&lt;div class=&quot;no-overflow&quot;&gt;&lt;p&gt;{{__('application_form.tittle1')}}&lt;/p&gt;&lt;/div&gt; "
                                                                       data-html="true" tabindex="0" data-trigger="focus">
                                                                        <i class="icon fa fa-question-circle text-info fa-fw "  title="{{__('application_form.tittle1')}}" role="img" aria-label="Help with Name"></i>
                                                                    </a>
                                                                </div>
                                                                <input type="text" class="form-control" id="letter_reference_number" placeholder="{{ $lang === 'en' ? 'Enter reference number' : 'Ingiza kumbukumbu namba' }}" name="letter_reference_number" value="{{ old('letter_reference_number') }}" required>
                                                                @include('alerts.feedback', ['field' => 'letter_reference_number'])
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="input-group form-control-lg">
                                                            <div class="input-group-prepend">
                                                          <span class="input-group-text">
                                                            <i class="fa fa-calendar"></i>
                                                          </span>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="claim_review_decision_date" style="color:deepskyblue">{{__('application_form.review_letter_date')}}<b style="color: red">*</b></label>
                                                                <div class="form-label-addon d-flex align-items-center">
                                                                    <a class="btn btn-link p-0" role="button"
                                                                       data-container="body" data-toggle="popover"
                                                                       data-placement="right" data-content="&lt;div class=&quot;no-overflow&quot;&gt;&lt;p&gt;{{__('application_form.tittle2')}}&lt;/p&gt;&lt;/div&gt; "
                                                                       data-html="true" tabindex="0" data-trigger="focus">
                                                                        <i class="icon fa fa-question-circle text-info fa-fw "  title="{{__('application_form.tittle2')}}" role="img" aria-label="Help with Name"></i>
                                                                    </a>
                                                                </div>
                                                                <input type="text" class="form-control datepicker"  id="claim_review_decision_date" placeholder="{{ $lang === 'en' ? 'Choose a date' : 'Chagua tarehe' }}" required  name="claim_review_decision_date" value="{{ old('claim_review_decision_date') }}">
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="input-group form-control-lg">
                                                            <div class="input-group-prepend">
                                                          <span class="input-group-text">
                                                            <i class="fa fa-calendar"></i>
                                                          </span>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="receipt_date" style="color:deepskyblue">{{__('application_form.receipt_date')}} <b style="color: red">*</b></label>
                                                                <div class="">
                                                                    <a class="btn btn-link p-0" role="button"
                                                                       data-container="body" data-toggle="popover"
                                                                       data-placement="right" data-content="&lt;div class=&quot;no-overflow&quot;&gt;&lt;p&gt;{{__('application_form.tittle3')}}&lt;/p&gt;&lt;/div&gt; "
                                                                       data-html="true" tabindex="0" data-trigger="focus">
                                                                        <i class="icon fa fa-question-circle text-info fa-fw "  title="{{__('application_form.tittle3')}}" role="img" aria-label="Help with Name"></i>
                                                                    </a>
                                                                </div>
                                                                <input type="text" class="form-control datepicker"  id="receipt_date" placeholder="{{ $lang === 'en' ? 'Choose a date' : 'Chagua tarehe' }}" required  name="receipt_date" value="{{ old('receipt_date') }}">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row mx-0 w-100">
                                                        <div class="col-md-6">
                                                            <div class="input-group form-control-lg">
                                                                <div class="input-group-prepend">
                                                          <span class="input-group-text">

                                                          </span>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="summary_of_decision_agreed" class="bmd-label-floating" style="color:deepskyblue">{{__('application_form.summary')}}<b style="color: red">*</b></label>
                                                                    <textarea  class="form-control" rows="3" id="summary_of_decision_agreed" required name="summary_of_decision_agreed">{{ old('summary_of_decision_agreed') }}</textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="input-group form-control-lg ">
                                                                <div class="input-group-prepend">
                                                          <span class="input-group-text">
                                                          </span>
                                                                </div>
                                                                <div class="form-group ">
                                                                    <label for="reasons_for_appeal"  class="bmd-label-floating" style="color:deepskyblue">{{__('application_form.reason')}}<b style="color: red">*</b></label>
                                                                    <textarea  class="form-control" rows="3" id="reasons_for_appeal" required  name="reasons_for_appeal" >{{ old('reasons_for_appeal') }}</textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-5 appeal-subject-group">
                                                        <label for="subject_matter">{{ __('application_form.subject_matter') }} <b style="color: red">*</b></label>
                                                        <div class="appeal-select-field">
                                                            <select class="form-control appeal-native-select" name="benefit_types" id="subject_matter" required>
                                                                <option value="" @if(!old('benefit_types')) selected @endif disabled>{{ __('application_form.benefit_type') }}</option>
                                                                @foreach ($benefit_types as $benefit_type)
                                                                    <option value="{{ $benefit_type->id }}" data-selection="{{ $benefit_type->selection_type }}" @if(old('benefit_types') == $benefit_type->id) selected @endif>
                                                                        {{ $lang === 'en' ? $benefit_type->name : $benefit_type->name_swa }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7">
                                                        <div class="appeal-subject-options" id="dynamicAddRemove" aria-live="polite"></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane" id="account">
                                                <h5 class="appeal-step-heading"><i class="material-icons" aria-hidden="true">person_outline</i>{{ __('application_form.applicant') }}</h5>

                                                <div class="row appeal-applicant-grid">
                                                    <div class="col-sm-6 col-lg-4">
                                                        <label for="applicant_type">{{ __('application_form.applicant_type') }} <b class="text-danger">*</b></label>
                                                        <div class="appeal-select-field">
                                                            <select class="form-control appeal-native-select" id="applicant_type" name="applicant_type" required>
                                                                <option value="" disabled @if(!old('applicant_type')) selected @endif>{{ __('application_form.select_applicant_type') }}</option>
                                                                <option value="Appellant" @if(old('applicant_type') === 'Appellant') selected @endif>{{ __('application_form.appellant') }}</option>
                                                                <option value="On Behalf Of Appellant" @if(old('applicant_type') === 'On Behalf Of Appellant') selected @endif>{{ __('application_form.on_behalf') }}</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                                @php
                                                    $applicantFields = [
                                                        'applicant' => [
                                                            ['phone_number', 'phone', 'tel', true],
                                                            ['applicant_email', 'email', 'email', false],
                                                            ['physical_address', 'physical_address', 'text', true],
                                                            ['applicant_region_id', 'region_label', 'region', true],
                                                            ['district_id', 'district_label', 'district', true],
                                                            ['postal_address', 'postal', 'text', false],
                                                        ],
                                                        'representative' => [
                                                            ['first_name', 'fname', 'text', true],
                                                            ['middle_name', 'mname', 'text', false],
                                                            ['rep_last_name', 'lname', 'text', true],
                                                            ['rep_phone_number', 'phone', 'tel', true],
                                                            ['rep_email', 'email', 'email', false],
                                                            ['rep_physical_address', 'physical_address', 'text', true],
                                                            ['rep_region_id', 'region_label', 'region', true],
                                                            ['rep_district_id', 'district_label', 'district', true],
                                                            ['rep_postal_address', 'postal', 'text', false],
                                                        ],
                                                    ];
                                                @endphp

                                                @foreach ($applicantFields as $group => $fields)
                                                    <div class="row appeal-applicant-grid" id="{{ $group }}">
                                                        @foreach ($fields as [$name, $label, $type, $required])
                                                            <div class="col-sm-6 col-lg-4">
                                                                <label for="{{ $name }}">
                                                                    {{ __('application_form.' . $label) }} @if($required)<b class="text-danger">*</b>@endif
                                                                </label>
                                                                @if ($type === 'region' || $type === 'district')
                                                                    <div class="appeal-select-field">
                                                                        <select class="form-control appeal-native-select" id="{{ $name }}" name="{{ $name }}" required>
                                                                            <option value="">{{ __('application_form.' . $type) }}</option>
                                                                            @if ($type === 'region')
                                                                                @foreach ($regions as $region)
                                                                                    <option value="{{ $region->id }}" @if(old($name) == $region->id) selected @endif>{{ $region->name }}</option>
                                                                                @endforeach
                                                                            @endif
                                                                        </select>
                                                                    </div>
                                                                @else
                                                                    <input class="form-control" type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name) }}" @if($required) required @endif>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endforeach
                                            </div>

                                            <div class="tab-pane" id="document">
                                                <h5 class="appeal-step-heading"><i class="material-icons" aria-hidden="true">check_circle_outline</i>{{ __('application_form.documents') }}</h5>

                                                <div class="row appeal-attachment-grid">
                                                    <div class="col-sm-5">
                                                        <label for="Document_Name">{{ __('application_form.document_name') }}</label>
                                                        <div class="appeal-select-field">
                                                            <select class="form-control appeal-native-select" id="Document_Name" name="Document_Name">
                                                                <option value="">{{ __('application_form.document_name') }}</option>
                                                                @foreach ($attachment_types as $attachment_type)
                                                                    <option value="{{ $attachment_type->id }}" @if(old('Document_Name') == $attachment_type->id) selected @endif>{{ $attachment_type->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-7">
                                                        <label for="pdf-file">{{ $lang === 'en' ? 'Supporting PDF' : 'Nyaraka ya PDF' }}</label>
                                                        <input class="appeal-file-input" type="file" name="attached_file" id="pdf-file" accept=".pdf,application/pdf" aria-describedby="appeal-pdf-help">
                                                        <small class="form-text text-muted" id="appeal-pdf-help">{{ $lang === 'en' ? 'Optional · PDF up to 2 MB. Choose a document type if you attach a file.' : 'Si lazima · PDF isiyozidi MB 2. Chagua aina ya nyaraka ukiambatisha faili.' }}</small>
                                                    </div>
                                                </div>

                                                <iframe id="pdf-preview" title="{{ __('application_form.documentPreview') }}" width="100%" height="350" hidden></iframe>

                                                <div class="appeal-attachment-consent">
                                                    <input type="checkbox" id="appeal-policy" name="policy" value="1" required {{ old('policy', $errors->any() ? 0 : 1) ? 'checked' : '' }}>
                                                    <label for="appeal-policy">
                                                        {{ $lang === 'en' ? 'I agree to the' : 'Ninakubali' }}
                                                        <a href="#terms" data-toggle="modal">{{ $lang === 'en' ? 'terms and conditions' : 'vigezo na masharti' }}</a>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer appeal-wizard-footer">
                                        <div class="mr-auto">
                                            <button type="button" class="btn btn-previous btn-fill btn-default btn-wd disabled" name="previous">
                                                <i class="material-icons" aria-hidden="true">arrow_back</i> {{ __('application_form.previous') }}
                                            </button>
                                        </div>
                                        <div class="ml-auto">
                                            <button type="button" class="btn btn-next btn-fill btn-success btn-wd" name="next">
                                                {{ __('application_form.next') }} <i class="material-icons" aria-hidden="true">arrow_forward</i>
                                            </button>
                                            <button type="submit" class="btn btn-finish btn-fill btn-success btn-wd" name="finish" style="display: none;">
                                                {{ __('application_form.finish') }} <i class="material-icons" aria-hidden="true">check</i>
                                            </button>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                    <p id="appeal-submission-status" class="text-center" role="status" hidden>
                                        <i class="fa fa-spinner fa-spin" aria-hidden="true"></i>
                                        {{ $lang === 'en' ? 'Please wait while we submit your appeal.' : 'Tafadhali subiri wakati rufaa yako inawasilishwa.' }}
                                    </p>
                                </form>
                            </div>
                        </div>
                        <!-- wizard container -->
                    </div>
                </div>

            </div>
            <!-- END APPLICATION FORM-->

            </div>
        </div>

    </div>
        </div>
    </div>

        <!-- Terms and condition Modal-->
        <div class="modal fade" id="terms" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header card-header card-header-info card-header-icon">
                        <h5 class="modal-title" id="exampleModalLongTitle">Terms and Condition</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <p>The system should allow employer, employee or any other person on behalf of employee to
                            register an Appeal application by filling the defined fields and upload any supporting documents
                        </p>

                    </div>


                </div>

            </div>
        </div>
        <!-- End Terms and condition Modal-->
    </div>


@endsection


@push('js')

    <script>
        $(function () {
            const form = document.getElementById('appeal-registration-form');
            const wizard = $('#wizardProfile');
            const panes = Array.from(form.querySelectorAll('.tab-content > .tab-pane'));
            const submitButton = form.querySelector('[type="submit"]');
            const status = document.getElementById('appeal-submission-status');
            const errorAlert = document.getElementById('appeal-submission-errors');
            const errorList = errorAlert.querySelector('ul');
            const benefit = form.elements.benefit_types;
            const subjects = $('#dynamicAddRemove');
            const isEnglish = @json($lang === 'en');
            @php
                $oldSubjects = array_values((array) old('subject_matter', []));
            @endphp
            const oldSubjects = @json($oldSubjects).map(String);
            const originalBenefit = benefit.value;
            let subjectRequest;
            let submitting = false;
            let loadingAlert = false;
            let redirecting = false;

            if (typeof $.fn?.selectpicker === 'function') {
                $(form).find('select.appeal-native-select').selectpicker({
                    liveSearch: true,
                    liveSearchNormalize: true,
                    liveSearchPlaceholder: @json($lang === 'en' ? 'Search options' : 'Tafuta chaguo'),
                    noneResultsText: @json($lang === 'en' ? 'No matching options' : 'Hakuna chaguo linalolingana'),
                    style: 'appeal-search-toggle',
                    width: '100%',
                    size: 6
                });
            }

            function loadSubjects() {
                if (subjectRequest) subjectRequest.abort();
                const id = benefit.value;
                subjects.empty();
                if (!id) return;

                const isMultiple = benefit.selectedOptions[0].dataset.selection === 'Multiple Selection';
                subjectRequest = $.getJSON(@json(url('getsubjects')) + '/' + id)
                    .done(function (options) {
                        for (const option of options) {
                            const input = $('<input>', {
                                name: isMultiple ? 'subject_matter[]' : 'subject_matter',
                                type: isMultiple ? 'checkbox' : 'radio',
                                value: option.id
                            }).prop('checked', id === originalBenefit && oldSubjects.includes(String(option.id)));
                            $('<label class="d-block">').append(input, document.createTextNode(' ' +
                                (isEnglish ? option.name : option.name_swa))).appendTo(subjects);
                        }
                    })
                    .always(function () { subjectRequest = null; });
            }

            $(benefit).on('change', loadSubjects);
            loadSubjects();

            $('#applicant_type').on('change', function () {
                const isAppellant = this.value === 'Appellant';
                const isRepresentative = this.value === 'On Behalf Of Appellant';

                $('#applicant').toggle(isAppellant).find(':input[name]').prop('disabled', !isAppellant);
                $('#representative').toggle(isRepresentative).find(':input[name]').prop('disabled', !isRepresentative);
                if (typeof $.fn?.selectpicker === 'function') {
                    $('#applicant, #representative').find('select.appeal-native-select').selectpicker('refresh');
                }
            }).trigger('change');

            function showErrors(messages) {
                errorList.replaceChildren();
                for (const message of messages) {
                    const item = document.createElement('li');
                    item.textContent = message;
                    errorList.append(item);
                }
                errorAlert.hidden = !messages.length;
            }

            const attachment = form.elements.attached_file;
            const documentName = form.elements.Document_Name;
            const preview = document.getElementById('pdf-preview');
            let previewUrl;

            function validateAttachment() {
                const file = attachment.files[0];
                documentName.required = Boolean(file);
                attachment.required = Boolean(documentName.value);
                attachment.setCustomValidity(!file ? '' : !/\.pdf$/i.test(file.name)
                    ? @json($lang === 'en' ? 'Choose a PDF file.' : 'Chagua faili la PDF.')
                    : file.size > 2 * 1024 * 1024
                        ? @json($lang === 'en' ? 'The PDF must be 2 MB or smaller.' : 'Faili la PDF lisizidi MB 2.')
                        : '');
            }

            attachment.addEventListener('change', function () {
                validateAttachment();
                if (previewUrl) URL.revokeObjectURL(previewUrl);
                const file = attachment.files[0];
                previewUrl = file && attachment.validity.valid ? URL.createObjectURL(file) : null;
                preview.hidden = !previewUrl;
                if (previewUrl) {
                    preview.src = previewUrl;
                } else {
                    preview.removeAttribute('src');
                }
            });
            documentName.addEventListener('change', validateAttachment);

            function showField(field) {
                const index = panes.indexOf(field.closest('.tab-pane'));
                if (index !== -1) wizard.bootstrapWizard('show', index);
                if (field.getClientRects().length) {
                    field.focus();
                } else {
                    $(field).closest('.bootstrap-select').find('button.dropdown-toggle').trigger('focus');
                }
            }

            function setStepComplete(pane, complete) {
                if (pane) {
                    form.querySelector('.wizard-navigation a[href="#' + pane.id + '"]')?.classList.toggle('is-complete', complete);
                }
            }

            $(form).on('input change', 'input[name], select[name], textarea[name]', function () {
                setStepComplete(this.closest('.tab-pane'), false);
            });

            function validateSteps(count) {
                validateAttachment();
                for (const pane of panes.slice(0, count)) {
                    const invalid = Array.from(pane.querySelectorAll('input, select, textarea'))
                        .find(field => field.willValidate && !field.validity.valid);
                    if (invalid) {
                        setStepComplete(pane, false);
                        showErrors([invalid.validationMessage]);
                        showField(invalid);
                        return false;
                    }
                    if (pane.id === 'application_info' && !subjects.find(':checked').length) {
                        setStepComplete(pane, false);
                        if (!subjectRequest && !subjects.find(':input').length) loadSubjects();
                        showErrors([subjectRequest
                            ? @json($lang === 'en' ? 'Please wait for the subject matters to load, then try again.' : 'Tafadhali subiri mada zipakie, kisha ujaribu tena.')
                            : @json($lang === 'en' ? 'Select at least one subject matter.' : 'Chagua angalau mada moja.')]);
                        showField(subjects.find(':input').get(0) || benefit);
                        return false;
                    }
                    setStepComplete(pane, true);
                }

                return true;
            }

            demo.initMaterialWizard(function (target) {
                if (submitting) return false;
                if (target <= wizard.bootstrapWizard('currentIndex')) return true;
                const valid = validateSteps(target);
                if (valid) showErrors([]);
                return valid;
            });
            form.noValidate = true;
            wizard.addClass('active');

            function showServerErrors(errors) {
                showErrors(Object.values(errors).flat());
                for (const key of Object.keys(errors)) {
                    const name = key.split('.')[0];
                    const field = name === 'subject_matter' ? benefit : form.elements.namedItem(name);
                    if (field instanceof HTMLElement) {
                        setStepComplete(field.closest('.tab-pane'), false);
                        showField(field);
                        return;
                    }
                }
            }

            function setBusy(busy) {
                submitting = busy;
                submitButton.disabled = busy;
                status.hidden = !busy;
                if (busy) {
                    form.setAttribute('aria-busy', 'true');
                } else {
                    form.removeAttribute('aria-busy');
                    if (loadingAlert) swal.close();
                    loadingAlert = false;
                }
            }

            errorAlert.querySelector('.close').addEventListener('click', function () {
                errorAlert.hidden = true;
            });

            async function renewSession() {
                const response = await fetch(window.location.href, {cache: 'no-store'});
                if (!response.ok) throw new Error('Session renewal failed');
                const page = new DOMParser().parseFromString(await response.text(), 'text/html');
                const token = page.querySelector('#appeal-registration-form input[name="_token"]');
                if (!token?.value) throw new Error('Missing form token');
                form.elements._token.value = token.value;
            }

            function sendAppeal() {
                return fetch(form.action, {
                    method: 'POST',
                    headers: {'Accept': 'application/json'},
                    body: new FormData(form)
                });
            }

            form.addEventListener('submit', async function (event) {
                event.preventDefault();
                if (submitting) return;
                if (wizard.bootstrapWizard('currentIndex') < panes.length - 1) {
                    wizard.bootstrapWizard('next');
                    return;
                }
                if (!validateSteps(panes.length)) return;

                showErrors([]);
                setBusy(true);
                try {
                    if (typeof swal === 'function' && typeof swal.showLoading === 'function') {
                        swal({
                            title: @json($lang === 'en' ? 'Submitting appeal' : 'Rufaa inawasilishwa'),
                            text: status.textContent.trim(),
                            showConfirmButton: false,
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        });
                        loadingAlert = true;
                        swal.showLoading();
                    }

                    let response = await sendAppeal();
                    if (response.status === 419) {
                        await renewSession();
                        response = await sendAppeal();
                    }

                    const result = await response.json();
                    if (response.status === 422 && result.errors) {
                        showServerErrors(result.errors);
                    } else if (response.ok && result.redirect) {
                        window.location.assign(result.redirect);
                        redirecting = true;
                    } else {
                        throw new Error('Submission response was unsuccessful');
                    }
                } catch (error) {
                    showErrors([@json($lang === 'en' ? 'Could not confirm submission. Please try again.' : 'Uwasilishaji haukuweza kuthibitishwa. Tafadhali jaribu tena.')]);
                } finally {
                    if (!redirecting) {
                        setBusy(false);
                        if (!errorAlert.hidden) errorAlert.scrollIntoView({block: 'nearest'});
                    }
                }
            });

            window.addEventListener('pageshow', function (event) {
                if (event.persisted) {
                    redirecting = false;
                    setBusy(false);
                }
            });

            const initialErrors = @json($errors->getMessages());
            if (Object.keys(initialErrors).length) showServerErrors(initialErrors);

            md.initFormExtendedDatetimepickers();
        });
    </script>
    <script>
        $(function () {
            [
                ['applicant_region_id', 'district_id', @json(old('district_id'))],
                ['rep_region_id', 'rep_district_id', @json(old('rep_district_id'))]
            ].forEach(function ([regionName, districtName, oldDistrict]) {
                const region = $('[name="' + regionName + '"]');
                const district = $('[name="' + districtName + '"]');
                const oldRegion = region.val();
                let request;

                function refreshDistrict() {
                    if (typeof $.fn?.selectpicker === 'function') {
                        district.selectpicker('refresh');
                    }
                }

                region.on('change', function () {
                    if (request) request.abort();
                    const id = this.value;
                    district.empty().append(new Option(@json(__('application_form.district')), ''));
                    refreshDistrict();

                    if (!id) return;
                    request = $.getJSON(@json(url('getdistricts')) + '/' + id)
                        .done(function (options) {
                            $.each(options, function (key, name) {
                                district.append(new Option(name, key, false, id === oldRegion && key === String(oldDistrict)));
                            });
                            refreshDistrict();
                        })
                        .always(function () { request = null; });
                }).trigger('change');
            });
        });
    </script>

@endpush
