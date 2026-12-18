@can('registry')
@extends('layouts.app', ['activePage' => 'Claim Appeal Application Form', 'menuParent' => 'appeal-application', 'titlePage' => __('Appeal Registration Form')])

@push('css')
    <link rel="stylesheet" href="{{ asset('css/manual-appeal.css') }}">
@endpush

@section('content')
<div class="content">
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body manual-appeal-body">
                <form id="manual-appeal-form" method="POST" action="{{ route('physicalApplication') }}" enctype="multipart/form-data">
                    @csrf

                    <section class="manual-appeal-section" aria-labelledby="decision-heading">
                        <h4 id="decision-heading" class="manual-appeal-heading">Review decision</h4>
                        <div class="form-row">
                            @foreach (['letter_reference_number' => 'Letter reference number', 'claim_review_decision_date' => 'Review letter date', 'receipt_date' => 'Date received'] as $field => $label)
                                <div class="manual-appeal-field col-12 col-md-4">
                                    <label for="{{ $field }}">{{ $label }}</label>
                                    <input id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}"
                                           class="manual-appeal-control{{ $field === 'letter_reference_number' ? '' : ' datepicker' }}"
                                           @if ($field !== 'letter_reference_number') placeholder="MM/DD/YYYY" @endif required>
                                </div>
                            @endforeach
                        </div>
                        <div class="form-row">
                            @foreach (['summary_of_decision_agreed' => 'Summary of the decision being appealed', 'reasons_for_appeal' => 'Reasons for appeal'] as $field => $label)
                                <div class="manual-appeal-field col-12 col-md-6">
                                    <label for="{{ $field }}">{{ $label }}</label>
                                    <textarea id="{{ $field }}" name="{{ $field }}" class="manual-appeal-control" rows="4" required>{{ old($field) }}</textarea>
                                </div>
                            @endforeach
                        </div>
                        <div class="form-row">
                            <div class="manual-appeal-field col-12 col-md-4">
                                <label for="benefit_types">Benefit type</label>
                                <select id="benefit_types" name="benefit_types" class="manual-appeal-control" required>
                                    <option value="">Select a benefit type</option>
                                    @foreach ($benefit_types as $benefit)
                                        <option value="{{ $benefit->id }}" data-multiple="{{ $benefit->selection_type === 'Multiple Selection' ? 'true' : 'false' }}"
                                            {{ old('benefit_types') == $benefit->id ? 'selected' : '' }}>{{ $benefit->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <fieldset class="manual-appeal-field col-12 col-md-8">
                                <legend class="h6">Subject matters</legend>
                                <div id="manual-subjects" aria-live="polite">Select a benefit type to see its subject matters.</div>
                            </fieldset>
                        </div>
                    </section>

                    <section class="manual-appeal-section" aria-labelledby="contact-heading">
                        <h4 id="contact-heading" class="manual-appeal-heading">Applicant details</h4>
                        <div class="form-row">
                            <div class="manual-appeal-field col-12 col-md-4">
                                <label for="applicant_type">Who is submitting?</label>
                                <select id="applicant_type" name="applicant_type" class="manual-appeal-control" required>
                                    <option value="">Select an applicant type</option>
                                    <option value="Appellant" {{ old('applicant_type') === 'Appellant' ? 'selected' : '' }}>Appellant</option>
                                    <option value="On Behalf Of Appellant" {{ old('applicant_type') === 'On Behalf Of Appellant' ? 'selected' : '' }}>Representative</option>
                                </select>
                            </div>
                        </div>

                        @foreach (['Appellant', 'On Behalf Of Appellant'] as $applicantType)
                            @php
                                $representative = $applicantType === 'On Behalf Of Appellant';
                                $regionField = $representative ? 'rep_region_id' : 'applicant_region_id';
                                $districtField = $representative ? 'rep_district_id' : 'district_id';
                            @endphp
                            <fieldset class="manual-appeal-contact" data-applicant-type="{{ $applicantType }}" hidden disabled>
                                <legend class="h6">{{ $representative ? 'Representative contact details' : 'Appellant contact details' }}</legend>
                                @if ($representative)
                                    <div class="form-row">
                                        @foreach (['first_name' => 'First name', 'middle_name' => 'Middle name (optional)', 'rep_last_name' => 'Last name'] as $field => $label)
                                            <div class="manual-appeal-field col-12 col-md-4">
                                                <label for="{{ $field }}">{{ $label }}</label>
                                                <input id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}" class="manual-appeal-control"
                                                       @if ($field !== 'middle_name') required @endif>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                <div class="form-row">
                                    @php
                                        $phone = $representative ? 'rep_phone_number' : 'phone_number';
                                        $email = $representative ? 'rep_email' : 'applicant_email';
                                    @endphp
                                    <div class="manual-appeal-field col-12 col-md-6">
                                        <label for="{{ $phone }}">Phone number</label>
                                        <input id="{{ $phone }}" name="{{ $phone }}" type="tel" value="{{ old($phone) }}" class="manual-appeal-control" required>
                                    </div>
                                    <div class="manual-appeal-field col-12 col-md-6">
                                        <label for="{{ $email }}">Email (optional)</label>
                                        <input id="{{ $email }}" name="{{ $email }}" type="email" value="{{ old($email) }}" class="manual-appeal-control">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="manual-appeal-field col-12 col-md-6">
                                        <label for="{{ $regionField }}">Region</label>
                                        <select id="{{ $regionField }}" name="{{ $regionField }}" class="manual-appeal-control" data-district="{{ $districtField }}" required>
                                            <option value="">Select a region</option>
                                            @foreach ($regions as $region)
                                                <option value="{{ $region->id }}" {{ old($regionField) == $region->id ? 'selected' : '' }}>{{ $region->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="manual-appeal-field col-12 col-md-6">
                                        <label for="{{ $districtField }}">District</label>
                                        <select id="{{ $districtField }}" name="{{ $districtField }}" data-selected="{{ old($districtField) }}" class="manual-appeal-control" required>
                                            <option value="">Select a district</option>
                                        </select>
                                        <button type="button" class="btn btn-link px-0" data-retry-district hidden>Retry loading districts</button>
                                    </div>
                                </div>
                                <div class="form-row">
                                    @php($prefix = $representative ? 'rep_' : '')
                                    @foreach (['physical_address' => 'Physical address', 'postal_address' => 'Postal address (optional)'] as $field => $label)
                                        <div class="manual-appeal-field col-12 col-md-6">
                                            <label for="{{ $prefix . $field }}">{{ $label }}</label>
                                            <input id="{{ $prefix . $field }}" name="{{ $prefix . $field }}" value="{{ old($prefix . $field) }}"
                                                   class="manual-appeal-control" @if ($field === 'physical_address') required @endif>
                                        </div>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endforeach
                    </section>

                    <section class="manual-appeal-section" aria-labelledby="attachment-heading">
                        <h4 id="attachment-heading" class="manual-appeal-heading">Supporting document</h4>
                        <div class="form-row">
                            <div class="manual-appeal-field col-12 col-md-6">
                                <label for="Document_Name">Document type</label>
                                <select id="Document_Name" name="Document_Name" class="manual-appeal-control">
                                    <option value="">Select a document type</option>
                                    @foreach ($attachment_types as $type)
                                        <option value="{{ $type->id }}" {{ old('Document_Name') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="manual-appeal-field col-12 col-md-6">
                                <label for="manual-pdf">Attachment (optional)</label>
                                <input type="file" name="attached_file" id="manual-pdf" accept=".pdf,application/pdf" class="manual-appeal-control-file" aria-describedby="attachment-help">
                                <small id="attachment-help" class="form-text text-muted">PDF only, up to 2 MB.</small>
                            </div>
                        </div>
                        <iframe id="manual-pdf-preview" title="Attachment preview" width="100%" height="350" class="border rounded" hidden></iframe>
                    </section>

                    <div class="border-top pt-3 d-flex flex-wrap align-items-center justify-content-between">
                        <a href="{{ route('registry_index') }}" class="btn btn-link">Back to applications</a>
                        <p id="manual-submit-status" class="mb-0" role="status" hidden>
                            <i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Please wait while we save the appeal.
                        </p>
                        <button type="submit" class="btn btn-success">Save application</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    $(function () {
        const form = document.getElementById('manual-appeal-form');
        $(form).find('.datepicker').datetimepicker({
            format: 'MM/DD/YYYY',
            useCurrent: false,
            icons: {
                previous: 'fa fa-chevron-left',
                next: 'fa fa-chevron-right'
            }
        });

        const type = form.elements.applicant_type;
        const sections = form.querySelectorAll('[data-applicant-type]');
        function showContactFields() {
            sections.forEach(function (section) {
                const active = section.dataset.applicantType === type.value;
                section.hidden = section.disabled = !active;
            });
        }
        type.addEventListener('change', showContactFields);
        showContactFields();

        form.querySelectorAll('[data-district]').forEach(function (region) {
            const district = document.getElementById(region.dataset.district);
            const initialRegion = region.value;
            const retry = district.parentElement.querySelector('[data-retry-district]');
            let request;

            function loadDistricts() {
                const id = region.value;
                if (request) request.abort();
                retry.hidden = true;
                district.replaceChildren(new Option(id ? 'Loading districts…' : 'Select a district', ''));
                if (!id) return;

                request = $.getJSON(@json(url('getdistricts')) + '/' + id)
                    .done(function (options) {
                        if (region.value !== id) return;
                        district.options[0].text = 'Select a district';
                        $.each(options, function (key, name) {
                            district.add(new Option(name, key, false, id === initialRegion && String(key) === district.dataset.selected));
                        });
                    })
                    .fail(function (_, status) {
                        if (status === 'abort' || region.value !== id) return;
                        district.options[0].text = 'Unable to load districts';
                        retry.hidden = false;
                    });
            }
            region.addEventListener('change', loadDistricts);
            retry.addEventListener('click', loadDistricts);
            loadDistricts();
        });

        const benefit = form.elements.benefit_types;
        const subjects = document.getElementById('manual-subjects');
        const initialBenefit = benefit.value;
        @php($savedSubjects = array_values((array) old('subject_matter', [])))
        const savedSubjects = @json($savedSubjects).map(String);
        let subjectsLoading = false;
        let subjectRequest;
        function loadSubjects() {
            const id = benefit.value;
            if (subjectRequest) subjectRequest.abort();
            const multiple = benefit.selectedOptions[0].dataset.multiple === 'true';
            subjectsLoading = Boolean(id);
            subjects.textContent = id ? 'Loading subject matters…' : 'Select a benefit type to see its subject matters.';
            if (!id) return;

            subjectRequest = $.getJSON(@json(url('getsubjects')) + '/' + id)
                .done(function (options) {
                    if (benefit.value !== id) return;
                    subjects.textContent = options.length ? '' : 'No subject matters are available for this benefit.';
                    options.forEach(function (option) {
                        const label = document.createElement('label');
                        label.className = 'd-block';
                        const input = document.createElement('input');
                        input.type = multiple ? 'checkbox' : 'radio';
                        input.name = multiple ? 'subject_matter[]' : 'subject_matter';
                        input.value = option.id;
                        input.required = !multiple;
                        input.checked = id === initialBenefit && savedSubjects.includes(String(option.id));
                        label.append(input, ' ' + option.name);
                        subjects.append(label);
                    });
                })
                .fail(function (_, status) {
                    if (status === 'abort' || benefit.value !== id) return;
                    const retry = document.createElement('button');
                    retry.type = 'button';
                    retry.className = 'btn btn-link px-0';
                    retry.textContent = 'Retry loading subject matters';
                    retry.addEventListener('click', loadSubjects);
                    subjects.replaceChildren(retry);
                })
                .always(function () {
                    if (benefit.value === id) subjectsLoading = false;
                });
        }
        benefit.addEventListener('change', loadSubjects);
        loadSubjects();

        const upload = form.elements.attached_file;
        const documentType = form.elements.Document_Name;
        const preview = document.getElementById('manual-pdf-preview');
        let previewUrl;
        upload.addEventListener('change', function () {
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            const file = upload.files[0];
            documentType.required = Boolean(file);
            const valid = file && /\.pdf$/i.test(file.name) && file.size <= 2 * 1024 * 1024;
            upload.setCustomValidity(file && !valid ? 'Select a PDF file up to 2 MB.' : '');
            preview.hidden = !valid;
            if (valid) {
                preview.src = previewUrl = URL.createObjectURL(file);
            } else {
                preview.removeAttribute('src');
            }
        });

        const button = form.querySelector('[type="submit"]');
        const status = document.getElementById('manual-submit-status');
        let submitting = false;
        form.addEventListener('submit', function (event) {
            if (submitting) {
                event.preventDefault();
                return;
            }
            if (subjectsLoading) {
                event.preventDefault();
                if (typeof swal === 'function') swal({type: 'info', text: 'Please wait for the subject matters to load.'});
                return;
            }
            if (!subjects.querySelector('input:checked')) {
                event.preventDefault();
                if (typeof swal === 'function') swal({type: 'warning', text: 'Select a subject matter before saving.'});
                else window.alert('Select a subject matter before saving.');
                return;
            }

            submitting = true;
            button.disabled = true;
            button.textContent = 'Please wait…';
            status.hidden = false;
            form.setAttribute('aria-busy', 'true');
            if (typeof swal === 'function') {
                swal({
                    title: 'Please wait',
                    text: 'Saving your appeal application.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    onOpen: function () { swal.showLoading(); }
                });
            }
        });

        window.addEventListener('pageshow', function (event) {
            if (!event.persisted) return;
            submitting = false;
            button.disabled = false;
            button.textContent = 'Save application';
            status.hidden = true;
            form.removeAttribute('aria-busy');
            if (typeof swal === 'function') swal.close();
        });
    });
</script>
@endpush
@else
    @component('errors.unauthorized')
    @endcomponent
@endcan
