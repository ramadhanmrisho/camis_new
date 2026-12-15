@can('workflow-access')
@extends('layouts.app', ['activePage' => 'Recommendation Summary', 'menuParent' => 'Implementation Form', 'titlePage' => __('Appeal Application')])
@section('content')

    <div class="content">
        @if ($errors->any())
            <div class="alert alert-danger alert-with-icon" data-notify="container">
                <i class="material-icons" data-notify="icon">notifications</i>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <i class="material-icons">close</i>
                </button>
                <span data-notify="icon" class="now-ui-icons ui-1_bell-53"></span>
                <span data-notify="message">
                     <ul>
                    @foreach ($errors->all() as $error)
                             <li>{{ $error }}</li>
                         @endforeach
                </ul>
                </span>
            </div>

        @endif
        <div class="col-md-12">
            <div class="card ">
                <div class="card-header card-header-info card-header-icon">
                    <div class="card-icon">
                        <i class="fa fa-book"></i>
                    </div>
                    <h4 class="card-title">Recommendation Details</h4>
                </div>
                <br>
                <div class="card-body ">
                    <form id="implementation-form" method="POST" action="{{route('submit_recommendations',['id'=>$application_id])}}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="workflow_step_id" value="{{ $workflowStepId }}">

                        <div class="col-md-12">
                            <div class="card ">
                                <div class="card-header card-header-info card-header-text">
                                    <div class="card-text">
                                        <h5 class="card-title">Recommendation Summary</h5>
                                    </div>
                                </div>
                                <div class="card-body ">


                                        @if ($attachment_types->isNotEmpty())
                                            <div class="card card-body">
                                                <h4 class="card-title fa fa-folder-open-o mt-4"> Upload Documents (optional)</h4>
                                                <div class="card card-body" id="dynamicAddRemove">
                                                    @foreach ((array) old('moreAttachmentsId', [0 => '']) as $key => $selectedType)
                                                        <div class="row mt-4" data-attachment-row>
                                                            <div class="col-md-4 ml-3">
                                                                <select class="form-select form-select-solid col-md-10" name="moreAttachmentsId[{{ $key }}]" aria-label="Document name">
                                                                    <option value="">Select Document Name</option>
                                                                    @foreach ($attachment_types as $type)
                                                                        <option value="{{ $type->id }}" {{ $selectedType == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4 ml-3">
                                                                <input type="file" name="attached_file[{{ $key }}]" class="form-control inputFileVisible" aria-label="PDF attachment" accept=".pdf,application/pdf">
                                                            </div>
                                                            <div class="col-md-2">
                                                                @if ($loop->first)
                                                                    <button type="button" id="add-btn" class="btn btn-success" aria-label="Add document"><span class="fa fa-plus"></span></button>
                                                                @else
                                                                    <button type="button" class="btn btn-danger remove-attachment">Remove</button>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                            <div class="row mt-5">
                                                <div class="col-md-12 mt-5">
                                                    <h4 class="card-title fa fa-edit"> Summary of Appeal </h4>
                                                    <textarea type="text" class="form-control" id="summary_of_appeal" name="summary_of_appeal">{{ old('summary_of_appeal') }}</textarea>
                                                </div>
                                                <div class="col-md-12 mt-5">
                                                    <h4 class="card-title fa fa-pencil"> Summary of Observations</h4>
                                                    <textarea  class="form-control"  id="observation_summary"  name="observation_summary">{{ old('observation_summary') }}</textarea>
                                                </div>

                                                <div class="col-md-12 mt-5">
                                                    <h4 class="card-title fa fa-pencil"> Summary of recommendations </h4>
                                                    <textarea  class="form-control"  id="recommendation_summary"  name="recommendation_summary">{{ old('recommendation_summary') }}</textarea>
                                                </div>

                                            </div>
                                    <h3 class="card-title fa fa-edit mt-2 ml-3"> Appeal Implication</h3>
                                    <table class="table table-bordered ml-3" style="border: 1px solid black;">
                                        <thead class="table-info" style="border: 1px solid black;">
                                        <tr>
                                        <th style="border: 1px solid black;">
                                            Subject Matters
                                        </th>
                                        <th style="border: 1px solid black;">
                                            Observed Value
                                        </th>
                                        <th style="border: 1px solid black;">
                                            Implication
                                        </th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse ($selected_subject_matters as $subject)
                                            <tr>
                                                <td>{{ $subject->name }}</td>
                                                <td><input type="text" class="form-control" aria-label="{{ $subject->name }} observed value" name="subject_matter_value[{{ $subject->id }}]" placeholder="Enter the value" value="{{ old('subject_matter_value.' . $subject->id) }}" required></td>
                                                <td><input type="text" class="form-control" aria-label="{{ $subject->name }} implication" name="implication[{{ $subject->id }}]" placeholder="Enter Implication" value="{{ old('implication.' . $subject->id) }}" required></td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="3">No officer subject matters have been recorded for this appeal.</td></tr>
                                        @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer" align="center">
                            <div class="pull-right col-md-9">

                                <span id="implementation-status" class="sr-only" role="status" hidden>Please wait while the recommendation is submitted.</span>
                                <button type="submit" class="btn btn-fill btn-success" {{ $selected_subject_matters->isEmpty() ? 'disabled' : '' }}>Submit for Approval</button>

                            </div>
                        </div>
                    </form>
            </div>

                </div>
            </div>

        </div>

        @endsection



@push('js')
@php
    $implementationErrors = $errors->all();
@endphp
<script>
    $(function () {
        const form = document.getElementById('implementation-form');
        const button = form.querySelector('[type="submit"]');
        const originalLabel = button.textContent;
        const status = document.getElementById('implementation-status');
        const rows = document.getElementById('dynamicAddRemove');
        const editors = new WeakMap();
        const errors = @json($implementationErrors);
        let submitting = false;

        if (rows) {
            const firstRow = rows.querySelector('[data-attachment-row]');
            let nextIndex = Math.max(0, ...Array.from(rows.querySelectorAll('select'), function (select) {
                return Number(select.name.match(/\d+/)?.[0]) || 0;
            })) + 1;

            rows.addEventListener('click', function (event) {
                if (event.target.closest('.remove-attachment')) {
                    event.target.closest('[data-attachment-row]').remove();
                } else if (event.target.closest('#add-btn') && firstRow) {
                    const row = firstRow.cloneNode(true);
                    row.querySelectorAll('select, input').forEach(function (control) {
                        control.name = control.name.replace(/\[.*\]/, '[' + nextIndex + ']');
                        control.value = '';
                    });
                    nextIndex++;
                    const remove = row.querySelector('button');
                    remove.removeAttribute('id');
                    remove.removeAttribute('aria-label');
                    remove.className = 'btn btn-danger remove-attachment';
                    remove.textContent = 'Remove';
                    rows.append(row);
                    row.querySelector('select').focus();
                }
            });
        }

        const fields = Array.from(form.querySelectorAll('textarea'));
        fields.forEach(function (textarea) {
            if (typeof ClassicEditor !== 'undefined') {
                ClassicEditor.create(textarea)
                    .then(function (editor) { editors.set(textarea, editor); })
                    .catch(function (error) { console.error(error); });
            }
        });

        function reset() {
            submitting = false;
            button.disabled = false;
            button.textContent = originalLabel;
            status.hidden = true;
            form.removeAttribute('aria-busy');
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (submitting) return;

            fields.forEach(function (textarea) {
                const editor = editors.get(textarea);
                if (editor) editor.updateSourceElement();
            });
            const empty = fields.find(function (field) {
                return !new DOMParser().parseFromString(field.value, 'text/html').body.textContent.trim();
            });
            if (empty) {
                if (typeof swal === 'function') swal({type: 'warning', title: 'Complete all three summaries'});
                else if (editors.has(empty)) editors.get(empty).editing.view.focus();
                else empty.focus();
                return;
            }

            const incomplete = Array.from(form.querySelectorAll('[data-attachment-row]')).some(function (row) {
                const chosenType = row.querySelector('select').value;
                const file = row.querySelector('input').files[0];
                return Boolean(chosenType) !== Boolean(file) || (file && (!/\.pdf$/i.test(file.name) || file.size > 5 * 1024 * 1024));
            });
            if (incomplete) {
                if (typeof swal === 'function') swal({type: 'warning', title: 'Choose a document type and PDF up to 5 MB for each upload'});
                else form.querySelector('[data-attachment-row] select')?.focus();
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
                        title: 'Submitting recommendation',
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
                submit();
                return;
            }
            swal({
                type: 'question',
                title: 'Submit this recommendation?',
                text: 'The recommendation will be sent to DSS for approval.',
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
            swal({type: 'error', title: 'Recommendation could not be submitted', text: errors.join(' ')});
        }
    });
</script>
@endpush
@else
    @component('errors.unauthorized')
    @endcomponent
@endcan
