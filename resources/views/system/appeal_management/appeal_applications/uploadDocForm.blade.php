@can('wcf-access')
@extends('layouts.app', ['activePage' => 'Upload Requested Document', 'menuParent' => 'Upload-Document', 'titlePage' => __('Upload Requested Document')])
@section('content')

    <div class="content">
        <div class="col-md-12">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="card ">
                <div class="card-header card-header-info card-header-icon">
                    <div class="card-icon">
                        <i class="fa fa-book"></i>
                    </div>
                    <h4 class="card-title">Upload  Document</h4>
                </div>
                <br>
                <div class="card-body">
                   <div class="row">
                       <div class="col-md-6">
                           @if ($document)
                           <form id="requested-document-upload" method="POST"  action="{{route('uploadRequestedDoc',['id'=>$id])}}" enctype="multipart/form-data">
                               @csrf
                               <input type="hidden" name="requested_document_id" value="{{ $document->id }}">
                               <div class="form-group ml-3 mt-4">
                                   <select class="col-md-10" id="Document_Name" data-style="select-with-transition" name="Document_Name" aria-label="Document name" required title="Document Name" data-size="10" data-color="info">
                                       <option value="{{ $document->attachment_type_id }}">{{ $document->document_name }}</option>
                                   </select>
                               </div>

                               <div class="row ml-3 mt-4">
                                   <input type="file" name="attached_file" id="attachment-attachment" aria-label="PDF document" accept=".pdf,application/pdf" required />
                               </div>

                               <div>

                               </div>

                               <div class="text-center mt-4 pull-center">

                                   <span id="upload-document-status" class="sr-only" role="status" hidden>Please wait while the document uploads.</span>
                                   <button type="submit" class="btn btn-info">Submit</button>
                               </div>
                           </form>
                           @else
                               <p class="text-muted">There is no approved document waiting to be uploaded for this appeal.</p>
                               <a href="{{ route('WCFIndex') }}" class="btn btn-info">Back to requested documents</a>
                           @endif
                       </div>

                       <div class="col-md-6">
                           <div class="alert alert-info text-center">
                               <span>Document Preview</span>
                           </div>
                           <div class="wrapper">
                               <embed id="pdfviewer" title="PDF preview" type="application/pdf" width="100%" height="500px">
{{--                               <div id="docxviewerx" style="overflow: auto;height: 600px; width: 100%; background: #323232; padding: 4px;">--}}
                                   <div id="pager" style="background: white; zoom: 60%;"></div>
                               </div>
                           </div>
                       </div>
                   </div>
                </div>
            </div>
        </div>
        @endsection
@push('js')
@php
    $uploadErrors = $errors->all();
@endphp
<script>
    $(function () {
        const errors = @json($uploadErrors);
        if (errors.length && typeof swal === 'function') {
            swal({type: 'error', title: 'Document could not be uploaded', text: errors.join(' ')});
        }

        const form = document.getElementById('requested-document-upload');
        if (!form) return;

        const fileInput = form.elements.attached_file;
        const button = form.querySelector('[type="submit"]');
        const originalLabel = button.textContent;
        const status = document.getElementById('upload-document-status');
        const viewer = document.getElementById('pdfviewer');
        let previewUrl;
        let submitting = false;

        fileInput.addEventListener('change', function () {
            viewer.removeAttribute('src');
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            previewUrl = null;

            const file = fileInput.files[0];
            const valid = file && /\.pdf$/i.test(file.name) && file.size <= 5 * 1024 * 1024;
            fileInput.setCustomValidity(file && !valid ? 'Select a PDF file up to 5 MB.' : '');
            if (valid) {
                previewUrl = URL.createObjectURL(file);
                viewer.src = previewUrl;
            } else if (file) {
                fileInput.reportValidity();
            }
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (submitting) return;
            submitting = true;
            button.disabled = true;

            function reset() {
                submitting = false;
                button.disabled = false;
                button.textContent = originalLabel;
                status.hidden = true;
                form.removeAttribute('aria-busy');
            }

            function upload() {
                button.textContent = 'Please wait…';
                status.hidden = false;
                form.setAttribute('aria-busy', 'true');
                if (typeof swal === 'function') {
                    swal({
                        title: 'Uploading document',
                        text: status.textContent.trim(),
                        showConfirmButton: false,
                        allowEscapeKey: false,
                        allowOutsideClick: false,
                        onOpen: function () { swal.showLoading(); }
                    });
                }
                HTMLFormElement.prototype.submit.call(form);
            }

            if (typeof swal === 'function') {
                swal({
                    type: 'question',
                    title: 'Upload this PDF?',
                    text: fileInput.files[0].name,
                    showCancelButton: true,
                    confirmButtonText: 'Upload'
                }).then(function (result) {
                    if (result.value) upload();
                    else reset();
                });
            } else {
                upload();
            }
        });

        window.addEventListener('pageshow', function (event) {
            if (!event.persisted || !submitting) return;
            submitting = false;
            button.disabled = false;
            button.textContent = originalLabel;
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
