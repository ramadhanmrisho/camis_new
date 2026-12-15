@can('workflow-access')
@extends('layouts.app', ['activePage' => 'Upload Decision Letter', 'menuParent' => 'Upload-Letter', 'titlePage' => __('Upload Decision Letter')])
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
                    <h4 class="card-title">Upload Form</h4>
                </div>
                <br>
                <div class="card-body ">
                    <div class="row">
                        <div class="col-md-5">
                            <form id="decision-letter-upload" method="POST"  action="{{route('uploadDecisionLetter',['id'=>$id])}}" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group ml-3 mt-4">
                                    <select class="col-md-10" id="Document_Name" data-style="select-with-transition" name="Document_Name" title="Document Name" data-size="10" data-color="info" required>
                                        <option value="" >Select Document Name</option>
                                        @foreach($attachment_types as $attachment_type)
                                            <option data-color="info" value="{{$attachment_type->id}}" @if (old('Document_Name') == $attachment_type->id) selected @endif>  {{$attachment_type->name}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="row ml-3 mt-4">

                                    <input type="file" name="attached_file" id="attachment-attachment" accept="application/pdf,.pdf" required>
                                </div>

                                <div class="text-center mt-4 pull-center">

                                    <button type="submit" class="btn btn-info fa fa-upload"> Upload </button>
                                </div>
                            </form>
                        </div>

                        <div class="col-md-7">


                            <div class="alert alert-info text-center">
                                <span>Letter Preview</span>
                            </div>
                            <div class="wrapper">
                                <embed id="pdfviewer" type="application/pdf" width="100%" height="500px">
                            </div>
                        </div>
                    </div>

                </div>



            </div>
        </div>

    </div>







@endsection



@push('js')
    <script type="application/javascript">
        const form = document.getElementById('decision-letter-upload');
        const input = document.getElementById('attachment-attachment');
        const preview = document.getElementById('pdfviewer');
        let previewUrl;
        let submitting = false;

        input.addEventListener('change', function () {
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            const file = input.files[0];
            previewUrl = file && /\.pdf$/i.test(file.name) ? URL.createObjectURL(file) : null;
            if (previewUrl) {
                preview.src = previewUrl;
            } else {
                preview.removeAttribute('src');
            }
        });

        @if ($errors->any())
            swal({type: 'error', title: @json($errors->first())});
        @endif

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (submitting) return;
            submitting = true;

            swal({
                type: 'warning',
                title: @json(__('Upload this decision letter?')),
                text: @json(__('This will complete the appeal.')),
                showCancelButton: true,
                focusCancel: true,
                confirmButtonText: @json(__('Upload')),
                cancelButtonText: @json(__('Cancel'))
            }).then(function (result) {
                if (!result.value) {
                    submitting = false;
                    return;
                }

                form.querySelector('button[type="submit"]').disabled = true;
                swal({
                    title: @json(__('Please wait…')),
                    text: @json(__('Uploading the decision letter.')),
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false
                });
                swal.showLoading();
                HTMLFormElement.prototype.submit.call(form);
            });
        });
    </script>
@endpush
@else
    @component('errors.unauthorized')
    @endcomponent
@endcan
