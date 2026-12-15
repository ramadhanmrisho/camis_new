@can('workflow-access')
@extends('layouts.app', ['activePage' => 'Officer Decision Form', 'menuParent' => 'decision-form', 'titlePage' => __('Appeal Application')])
@section('content')
    <div class="content">
        <div class="col-md-12">
            <div class="card ">
                <div class="card-header card-header-info card-header-icon">
                    <div class="card-icon">
                        <i class="fa fa-book"></i>
                    </div>
                    <h4 class="card-title">Appeal Recommendation Summary</h4>
                </div>
                <br>
                <div class="card-body ">
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form id="officer-summary-form" method="POST" action="{{route('summary',['id'=>$application_id])}}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="assignment_id" value="{{ $assignmentId }}">

                        <div class="col-md-12">
                            <div class="card ">
                                <div class="card-header card-header-info card-header-text">
                                    <div class="card-text">
                                        <h5 class="card-title">Summary Report Details</h5>
                                    </div>
                                </div>
                                <div class="card-body ">
                                        <div class="row">
                                            <label class="col-sm-2 col-form-label label-checkbox">This appeal requires</label>
                                            <div class="col-sm-10 checkbox-radios">


                                                <div class="form-check form-check-inline">
                                                    <label class="form-check-label">
                                                        <input class="panel form-check-input" type="radio" name="decision_required" id="panelButton" value="Panel" {{ old('decision_required') === 'Panel' ? 'checked' : '' }} required > Panel Of Experts
                                                        <span class="circle">
                                                        <span class="check"></span>
                                                      </span>
                                                    </label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <label class="form-check-label">
                                                        <input class="guidance form-check-input" type="radio" name="decision_required" value="Guidance" {{ old('decision_required') === 'Guidance' ? 'checked' : '' }} required id="guidanceButton"> External Guidance
                                                        <span class="circle">
                                                        <span class="check"></span>
                                                      </span>
                                                    </label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <label class="form-check-label">
                                                        <input class="none form-check-input" type="radio" name="decision_required" value="None" {{ old('decision_required') === 'None' ? 'checked' : '' }} required id="noneButton"> None
                                                        <span class="circle">
                                                        <span class="check"></span>
                                                      </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row" id="panelForm">

                                                <div class="card card-body">
                                                    <label class="card-title fa fa-users"> Proposed Experts details</label>
                                                    <div id="dynamicAddRemove">
                                                        @foreach ((array) old('moreName', ['']) as $key => $name)
                                                            <div class="form-row mb-2" data-expert-row>
                                                                <div class="col-md-3">
                                                                    <input class="form-control" name="moreName[{{ $key }}]" placeholder="Full Name" aria-label="Full name" value="{{ $name }}" required>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <input class="form-control" name="moreDesignation[{{ $key }}]" placeholder="Designation" aria-label="Designation" value="{{ old('moreDesignation.' . $key) }}" required>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <input class="form-control" name="moreInstitution[{{ $key }}]" placeholder="Institution" aria-label="Institution" value="{{ old('moreInstitution.' . $key) }}" required>
                                                                </div>
                                                                <div class="col-sm-3">
                                                                    @if ($loop->first)
                                                                        <button type="button" id="add-btn" class="btn btn-success" aria-label="Add expert"><span class="fa fa-user-plus"></span></button>
                                                                    @else
                                                                        <button type="button" class="btn btn-danger remove-expert">Remove</button>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>

                                                    <div class="row mt-5">

                                                        <div class="col-md-12 mt-5">
                                                            <h4 class="card-title fa fa-edit"> Reason(s) for Requiring Panel</h4>
                                                            <textarea type="text" class="form-control" name="reasons" placeholder="Reasons For Requiring Panel" id="reasons">{{ old('reasons') }}</textarea>
                                                        </div>
                                                        <div class="col-md-12 mt-5">
                                                            <h4 class="card-title fa fa-pencil"> Claim Appeal Summary</h4>
                                                            <textarea  class="form-control" placeholder="Claim Appeal Summary" id="appeal_summary"  name="claim_appeal_summary">{{ old('claim_appeal_summary') }}</textarea>
                                                        </div>

                                                    </div>

                                                    <h4 class="card-title fa fa-folder-open-o mt-4"> Upload Document(if any)</h4>
                                                    <div class="row form-group form-file-upload form-file-multiple mt-5">

                                                        <div class="col-md-6">
                                                            <select class="selectpicker col-md-10" id="panel-attachment-type" data-style="select-with-transition" name="attachment_type_id" title="Document Name" data-size="10" data-color="info">
                                                                <option value="">Select a document type</option>
                                                                @foreach($attachment_types as $type)
                                                                    <option value="{{ $type->id }}" {{ old('attachment_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <input type="file" accept=".pdf,application/pdf" class="inputFileHidden" name="attached_file">
                                                            <div class="input-group">
                                                                <input type="text" class="form-control inputFileVisible" placeholder="Click to Upload(if any)">
                                                                <span class="input-group-btn">
                                                                        <button type="button" class="btn btn-fab btn-round btn-info">
                                                                            <i class="material-icons">attach_file</i>
                                                                        </button>
                                                                    </span>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        <div class="row" id="guidanceForm">

                                            <hr>
                                            <div class="card card-body">
                                                <h4 class="card-title fa fa-building"> Proposed Institution details</h4>
                                                <div class="form-row">
                                                    <div class="col-md-12">
                                                        <input type="text" class="form-control" id="institution" name="institution" placeholder="Institution  Name" value="{{ old('institution') }}" required>
                                                    </div>
                                                </div>

                                                <div class="row mt-5">

                                                    <div class="col-md-12 mt-5">
                                                        <h4 class="card-title fa fa-edit"> Reason(s) for Requiring Guidance</h4>
                                                        <textarea type="text" class="form-control"  name="guidance_reasons" id="guidance_reasons">{{ old('guidance_reasons') }}</textarea>
                                                    </div>
                                                    <div class="col-md-12 mt-5">
                                                        <h4 class="card-title fa fa-pencil"> Claim Appeal Summary</h4>
                                                        <textarea  class="form-control"  name="appeal_summary_guidance" id="appeal_summary_guidance">{{ old('appeal_summary_guidance') }}</textarea>
                                                    </div>

                                                </div>
                                                <h4 class="card-title fa fa-folder-open-o mt-4"> Upload Document(if any)</h4>
                                                <div class="row form-group form-file-upload form-file-multiple mt-5">

                                                    <div class="col-md-6">

                                                        <select class="selectpicker col-md-10" id="guidance-attachment-type" data-style="select-with-transition" name="attachment_type_id" title="Document Name" data-size="10" data-color="info">
                                                            <option value="">Select a document type</option>
                                                            @foreach($attachment_types as $type)
                                                                <option value="{{ $type->id }}" {{ old('attachment_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <input type="file" accept=".pdf,application/pdf" class="inputFileHidden" name="attached_file">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control inputFileVisible" placeholder=" Click to Upload(if any)">
                                                            <span class="input-group-btn">
                                                                        <button type="button" class="btn btn-fab btn-round btn-info">
                                                                            <i class="material-icons">attach_file</i>
                                                                        </button>
                                                                    </span>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        <div class="pull-right row" id="None">
                                        <a class="btn btn-info btn-round" href="{{ route('implement_decision', ['id' => $application_id]) }}">Add Recommendation</a>
                                    </div>


                                </div>
                            </div>
                        </div>

                        <div class="card-footer" align="center">
                            <div class="pull-right col-md-9">
                                <span id="officer-summary-status" class="sr-only" role="status" hidden>Please wait while the summary is submitted.</span>
                                <button type="submit" class="btn btn-fill btn-success" id="submitButton">Submit for Approval</button>
                            </div>
                        </div>
                    </form>



                </div>
            </div>

        </div>
        @endsection

@push('js')
@php
    $summaryErrors = $errors->all();
@endphp
<script>
    $(function () {
        const form = document.getElementById('officer-summary-form');
        const panel = document.getElementById('panelForm');
        const guidance = document.getElementById('guidanceForm');
        const recommendation = document.getElementById('None');
        const experts = document.getElementById('dynamicAddRemove');
        const button = document.getElementById('submitButton');
        const label = button.textContent;
        const status = document.getElementById('officer-summary-status');
        const editors = new WeakMap();
        const errors = @json($summaryErrors);
        const initialExpert = experts.querySelector('[data-expert-row]');
        let nextIndex = Math.max(0, ...Array.from(experts.querySelectorAll('[name^="moreName"]'), function (input) {
            return Number(input.name.match(/\d+/)?.[0]) || 0;
        })) + 1;
        let submitting = false;

        function setSection(section, active) {
            $(section).toggle(active);
            section.querySelectorAll('input[name], select[name], textarea[name]').forEach(function (control) {
                control.disabled = !active;
            });
            $(section).find('.selectpicker').selectpicker('refresh');
        }

        function updateDecision() {
            const mode = form.elements.decision_required.value;
            setSection(panel, mode === 'Panel');
            setSection(guidance, mode === 'Guidance');
            $(recommendation).toggle(mode === 'None');
            button.disabled = !mode || mode === 'None' || submitting;
        }

        $(form).find('[name="decision_required"]').on('change', updateDecision);
        updateDecision();

        experts.addEventListener('click', function (event) {
            if (event.target.closest('.remove-expert')) {
                event.target.closest('[data-expert-row]').remove();
                return;
            }
            if (!event.target.closest('#add-btn') || !initialExpert) return;

            const row = initialExpert.cloneNode(true);
            row.querySelectorAll('input').forEach(function (input) {
                input.name = input.name.replace(/\[.*\]/, '[' + nextIndex + ']');
                input.value = '';
            });
            const remove = row.querySelector('button');
            remove.removeAttribute('id');
            remove.removeAttribute('aria-label');
            remove.className = 'btn btn-danger remove-expert';
            remove.textContent = 'Remove';
            nextIndex++;
            experts.append(row);
            row.querySelector('input').focus();
        });

        form.querySelectorAll('textarea').forEach(function (textarea) {
            if (typeof ClassicEditor !== 'undefined') {
                ClassicEditor.create(textarea)
                    .then(function (editor) { editors.set(textarea, editor); })
                    .catch(function (error) { console.error(error); });
            }
        });

        function reset() {
            submitting = false;
            button.textContent = label;
            status.hidden = true;
            form.removeAttribute('aria-busy');
            updateDecision();
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            const mode = form.elements.decision_required.value;
            if (submitting || (mode !== 'Panel' && mode !== 'Guidance')) return;

            const section = mode === 'Panel' ? panel : guidance;
            const fields = Array.from(section.querySelectorAll('textarea'));
            fields.forEach(function (textarea) {
                const editor = editors.get(textarea);
                if (editor) editor.updateSourceElement();
            });
            if (fields.some(function (field) { return !new DOMParser().parseFromString(field.value, 'text/html').body.textContent.trim(); })) {
                if (typeof swal === 'function') swal({type: 'warning', title: 'Enter the reasons and appeal summary'});
                else fields.find(function (field) { return !field.value.trim(); })?.focus();
                return;
            }

            submitting = true;
            button.disabled = true;

            function submit() {
                button.textContent = 'Please wait…';
                status.hidden = false;
                form.setAttribute('aria-busy', 'true');
                if (typeof swal === 'function') {
                    swal({
                        title: 'Submitting summary',
                        text: status.textContent.trim(),
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        onOpen: function () { swal.showLoading(); }
                    });
                }
                HTMLFormElement.prototype.submit.call(form);
            }

            if (typeof swal !== 'function') {
                submit();
                return;
            }

            swal({
                type: 'question',
                title: 'Submit this summary for approval?',
                text: 'The summary will be sent to DSS.',
                showCancelButton: true,
                confirmButtonText: 'Submit for approval'
            }).then(function (result) {
                if (result.value) submit();
                else reset();
            });
        });

        window.addEventListener('pageshow', function (event) {
            if (!event.persisted || !submitting) return;
            reset();
            if (typeof swal === 'function') swal.close();
        });
        if (errors.length && typeof swal === 'function') {
            swal({type: 'error', title: 'Summary could not be submitted', text: errors.join(' ')});
        }
    });
</script>
@endpush
@else
    @component('errors.unauthorized')
    @endcomponent
@endcan
