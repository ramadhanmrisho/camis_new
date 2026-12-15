@extends('layouts.app', ['activePage' => 'Attend Form', 'menuParent' => 'attend-form', 'titlePage' => __('Appeal Application')])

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
            <div class="card-body p-3 p-md-4">
                <h4 class="card-title">Appeal checklist</h4>
                <p class="text-muted">{{ $appeal->appeal_number }}</p>

                <form id="appeal-checklist" method="POST" action="{{ route('checklist', ['id' => $appeal->id]) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="workflow_step_id" value="{{ $stepId }}">

                    <section class="mb-4" aria-labelledby="location-heading">
                        <h5 id="location-heading" class="border-bottom pb-2 mb-3">Applicant address</h5>
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="mb-3">
                                    <label for="region_id" class="d-block text-dark mb-2">Region</label>
                                    <select class="custom-select" name="region_id" id="region_id" required>
                                        <option value="">Select a region</option>
                                        @foreach ($regions as $region)
                                            <option value="{{ $region->id }}" {{ old('region_id') == $region->id ? 'selected' : '' }}>{{ $region->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="mb-3">
                                    <label for="district_id" class="d-block text-dark mb-2">District</label>
                                    <select class="custom-select" name="district_id" id="district_id" data-selected="{{ old('district_id') }}" required disabled>
                                        <option value="">Select a region first</option>
                                    </select>
                                    <span id="district-status" class="sr-only" role="status"></span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <label for="physical_address" class="d-block text-dark mb-2">Physical address</label>
                            <input type="text" class="form-control border rounded px-3" id="physical_address" name="physical_address" value="{{ old('physical_address') }}" maxlength="1000" required>
                        </div>
                    </section>

                    <section class="mb-4" aria-labelledby="review-heading">
                        <h5 id="review-heading" class="border-bottom pb-2 mb-3">Benefit and subject matters</h5>
                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="benefit_types" class="d-block text-dark mb-2">Benefit</label>
                                <select class="custom-select" name="benefit_types" id="benefit_types" required>
                                    <option value="">Select a benefit</option>
                                    @foreach ($benefit_types as $benefit)
                                        <option value="{{ $benefit->id }}" data-multiple="{{ $benefit->selection_type === 'Multiple Selection' ? 'true' : 'false' }}"
                                                {{ old('benefit_types') == $benefit->id ? 'selected' : '' }}>{{ $benefit->name }}</option>
                                    @endforeach
                                </select>
                                @if ($benefit_types->isEmpty())
                                    <small class="form-text text-muted">This appeal has no benefit recorded.</small>
                                @endif
                            </div>
                            <fieldset class="col-12 col-md-6 mb-3">
                                <legend class="h6 mb-2">Subject matters</legend>
                                <div id="checklist-subjects" aria-live="polite"></div>
                            </fieldset>
                        </div>
                    </section>

                    @if ($appeal->source === 'physical')
                        <section class="mb-4" aria-labelledby="attachment-heading">
                            <h5 id="attachment-heading" class="border-bottom pb-2 mb-3">Supporting document</h5>
                            <label for="attached_file">Signed WCC-6 (optional)</label>
                            <input type="file" class="form-control-file" id="attached_file" name="attached_file" accept=".pdf,application/pdf" aria-describedby="wcc6-help">
                            <small id="wcc6-help" class="form-text text-muted">PDF only, up to 2 MB.</small>
                        </section>
                    @endif

                    <div class="border-top pt-3 d-flex flex-wrap justify-content-between align-items-center">
                        <a class="btn btn-link" href="{{ route('viewAppeal', ['id' => $appeal->id]) }}">Back to appeal</a>
                        <span id="checklist-status" role="status" hidden><i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Please wait while the checklist is saved.</span>
                        <button type="submit" class="btn btn-success" {{ $benefit_types->isEmpty() ? 'disabled' : '' }}>Save and continue</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
@php
    $previousSubjects = array_values((array) old('subject_matter', []));
    $checklistErrors = $errors->all();
@endphp
<script>
    $(function () {
        const form = document.getElementById('appeal-checklist');
        const region = form.elements.region_id;
        const district = form.elements.district_id;
        const districtStatus = document.getElementById('district-status');
        const benefit = form.elements.benefit_types;
        const subjects = document.getElementById('checklist-subjects');
        const button = form.querySelector('[type="submit"]');
        const status = document.getElementById('checklist-status');
        const initialRegion = region.value;
        const initialBenefit = benefit.value;
        const previousSubjects = @json($previousSubjects).map(String);
        const availableSubjects = @json($subjects);
        const errors = @json($checklistErrors);
        let submitting = false;

        function loadDistricts() {
            const id = region.value;
            district.disabled = !id;
            districtStatus.textContent = '';
            district.replaceChildren(new Option(id ? 'Loading districts…' : 'Select a region first', ''));
            if (!id) return;

            $.getJSON(@json(url('getdistricts')) + '/' + id)
                .done(function (options) {
                    if (region.value !== id) return;
                    const count = Object.keys(options).length;
                    const message = count ? 'Select a district' : 'No districts available';
                    district.options[0].text = message;
                    districtStatus.textContent = message;
                    $.each(options, function (key, name) {
                        district.add(new Option(name, key, false, id === initialRegion && String(key) === district.dataset.selected));
                    });
                })
                .fail(function () {
                    if (region.value !== id) return;
                    const message = 'Could not load districts. Reselect region.';
                    district.options[0].text = message;
                    districtStatus.textContent = message;
                });
        }

        function showSubjects() {
            const id = benefit.value;
            const options = availableSubjects[id] || [];
            subjects.textContent = id ? 'No subject matters found for this benefit.' : 'Select a benefit to see its subject matters.';
            if (!options.length) return;

            subjects.textContent = '';
            const multiple = benefit.selectedOptions[0].dataset.multiple === 'true';
            options.forEach(function (option) {
                const label = document.createElement('label');
                label.className = 'd-block';
                const input = document.createElement('input');
                input.type = multiple ? 'checkbox' : 'radio';
                input.name = multiple ? 'subject_matter[]' : 'subject_matter';
                input.value = option.id;
                input.required = !multiple;
                input.checked = id === initialBenefit && previousSubjects.includes(String(option.id));
                label.append(input, ' ' + option.name);
                subjects.append(label);
            });
        }

        region.addEventListener('change', loadDistricts);
        benefit.addEventListener('change', showSubjects);
        loadDistricts();
        showSubjects();

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (submitting) return;
            if (!subjects.querySelector('input:checked')) {
                if (typeof swal === 'function') {
                    swal({type: 'warning', title: 'Select a subject matter'});
                }
                return;
            }

            submitting = true;
            button.disabled = true;

            function save() {
                status.hidden = false;
                form.setAttribute('aria-busy', 'true');
                if (typeof swal === 'function') {
                    swal({
                        title: 'Saving checklist',
                        text: status.textContent.trim(),
                        showConfirmButton: false,
                        allowEscapeKey: false,
                        allowOutsideClick: false,
                        onOpen: function () { swal.showLoading(); }
                    });
                }
                HTMLFormElement.prototype.submit.call(form);
            }

            if (typeof swal !== 'function') {
                save();
                return;
            }

            swal({
                type: 'question',
                title: 'Save this checklist?',
                text: 'You’ll continue to the document request form.',
                showCancelButton: true,
                confirmButtonText: 'Save and continue'
            }).then(function (result) {
                if (result.value) save();
                else {
                    submitting = false;
                    button.disabled = false;
                }
            });
        });

        window.addEventListener('pageshow', function (event) {
            if (!event.persisted || !submitting) return;
            submitting = false;
            button.disabled = false;
            status.hidden = true;
            form.removeAttribute('aria-busy');
            if (typeof swal === 'function') swal.close();
        });

        if (errors.length && typeof swal === 'function') {
            swal({type: 'error', title: 'Checklist could not be saved', text: errors.join(' ')});
        }
    });
</script>
@endpush
