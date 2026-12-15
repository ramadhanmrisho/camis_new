@extends('layouts.app', ['activePage' => 'Attend Form', 'menuParent' => 'attend-form', 'titlePage' => __('Appeal Application')])

@section('content')
<div class="content">
    <div class="container-fluid">
        @if ($success = session('document_request_success') ?? session('checklist_success'))
            <div class="alert alert-success" role="status">{{ $success }}</div>
        @endif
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
                <h4 class="card-title">Request a document from WCF</h4>
                <p class="text-muted">{{ $appeal->appeal_number }}</p>

                @if ($openRequest)
                    <div class="alert alert-info" role="status">
                        <strong>{{ $openRequest->document_name }}</strong>
                        <span>{{ $openRequest->status === 'approved' ? 'Approved and awaiting upload.' : 'Awaiting DSS approval.' }}</span>
                    </div>
                    <a class="btn btn-link" href="{{ route('viewAppeal', ['id' => $appeal->id]) }}">Back to appeal</a>
                @else
                    <form id="document-request-form" method="POST" action="{{ route('RequestDoc', ['id' => $appeal->id]) }}">
                        @csrf

                        <div class="row">
                            <div class="col-12 col-lg-8">
                                <div class="mb-4">
                                    <label for="attachment_type_id" class="d-block text-dark mb-2">Document type</label>
                                    <select class="custom-select @error('Document_name') is-invalid @enderror" id="attachment_type_id" name="Document_name" required>
                                        <option value="">Select a document type</option>
                                        @foreach ($attachmentTypes as $type)
                                            <option value="{{ $type->id }}" {{ old('Document_name') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($attachmentTypes->isEmpty())
                                        <small class="form-text text-muted">No active document types are available.</small>
                                    @endif
                                </div>

                                <div class="form-group mb-4">
                                    <label for="doc_description" class="d-block text-dark mb-2">Message to DSS</label>
                                    <textarea class="form-control border rounded px-3 py-2 @error('doc_description') is-invalid @enderror"
                                              id="doc_description" name="doc_description" rows="5" maxlength="10000" required>{{ old('doc_description') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="border-top pt-3 d-flex flex-wrap align-items-center justify-content-between">
                            <a class="btn btn-link" href="{{ route('viewAppeal', ['id' => $appeal->id]) }}">Back to appeal</a>
                            <span id="document-request-status" role="status" hidden>
                                <i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Please wait while the document request is sent.
                            </span>
                            <button type="submit" class="btn btn-success" {{ $attachmentTypes->isEmpty() ? 'disabled' : '' }}>Send to DSS</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
@php
    $requestErrors = $errors->all();
    $successMessage = session('document_request_success') ?? session('checklist_success');
@endphp
<script>
    $(function () {
        const errors = @json($requestErrors);
        const success = @json($successMessage);
        if (typeof swal === 'function') {
            if (errors.length) {
                swal({type: 'error', title: 'Document request could not be sent', text: errors.join(' ')});
            } else if (success) {
                swal({type: 'success', title: success});
            }
        }

        const form = document.getElementById('document-request-form');
        if (!form) return;

        const button = form.querySelector('[type="submit"]');
        const status = document.getElementById('document-request-status');
        const documentType = form.elements.Document_name;
        const message = form.elements.doc_description;
        let submitting = false;

        message.addEventListener('input', function () {
            message.setCustomValidity('');
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (submitting) return;
            if (!message.value.trim()) {
                message.setCustomValidity('Enter a message to DSS.');
                message.reportValidity();
                return;
            }

            submitting = true;
            button.disabled = true;

            function send() {
                status.hidden = false;
                form.setAttribute('aria-busy', 'true');
                if (typeof swal === 'function') {
                    swal({
                        title: 'Sending document request',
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
                send();
                return;
            }

            swal({
                type: 'question',
                title: 'Send this request to DSS?',
                text: documentType.selectedOptions[0].text,
                showCancelButton: true,
                confirmButtonText: 'Send request'
            }).then(function (result) {
                if (result.value) {
                    send();
                } else {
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
    });
</script>
@endpush
