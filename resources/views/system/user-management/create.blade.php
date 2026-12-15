@can('user-management')
@extends('layouts.app', ['activePage' => 'user-management', 'menuParent' => 'laravel', 'titlePage' => __('User Management')])

@section('content')
  <div class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <form id="add-user-form" method="post" enctype="multipart/form-data" action="{{ route('user.store') }}" autocomplete="off" class="form-horizontal">
            @csrf
            @method('post')

            <div class="card ">
              <div class="card-header card-header-rose card-header-icon">
                <div class="card-icon">
                  <i class="material-icons">person</i>
                </div>
                <h4 class="card-title">{{ __('Add User') }}</h4>
              </div>
              <div class="card-body ">
                <div class="row">
                  <div class="col-md-12 text-right">
                      <a href="{{ route('user.index') }}" class="btn btn-sm btn-rose">{{ __('Back to list') }}</a>
                  </div>
                </div>

                <div class="row">
                  <label class="col-sm-2 col-form-label">{{ __('First Name *') }}</label>
                  <div class="col-sm-7">
                    <div class="form-group{{ $errors->has('first_name') ? ' has-danger' : '' }}">
                      <input class="form-control{{ $errors->has('first_name') ? ' is-invalid' : '' }}" name="first_name" id="input-first_name" type="text" placeholder="{{ __('First Name') }}" value="{{ old('first_name') }}" required="true" aria-required="true"/>
                      @include('alerts.feedback', ['field' => 'first_name'])
                    </div>
                  </div>
                </div>
                <div class="row">
                  <label class="col-sm-2 col-form-label">{{ __('Middle Name') }}</label>
                  <div class="col-sm-7">
                    <div class="form-group{{ $errors->has('middle_name') ? ' has-danger' : '' }}">
                      <input class="form-control{{ $errors->has('middle_name') ? ' is-invalid' : '' }}" name="middle_name" id="input-middle_name" type="text" placeholder="{{ __('Middle Name') }}" value="{{ old('middle_name') }}"  aria-required="true"/>
                      @include('alerts.feedback', ['field' => 'middle_name'])
                    </div>
                  </div>
                </div>
                <div class="row">
                  <label class="col-sm-2 col-form-label">{{ __('Last Name *') }}</label>
                  <div class="col-sm-7">
                    <div class="form-group{{ $errors->has('last_name') ? ' has-danger' : '' }}">
                      <input class="form-control{{ $errors->has('last_name') ? ' is-invalid' : '' }}" name="last_name" id="input-last_name" type="text" placeholder="{{ __('Last Name') }}" value="{{ old('last_name') }}" required="true" aria-required="true"/>
                      @include('alerts.feedback', ['field' => 'last_name'])
                    </div>
                  </div>
                </div>
                <div class="row">
                  <label class="col-sm-2 col-form-label">{{ __('Email *') }}</label>
                  <div class="col-sm-7">
                    <div class="form-group{{ $errors->has('email') ? ' has-danger' : '' }}">
                      <input class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" id="input-email" type="email" placeholder="{{ __('Email') }}" value="{{ old('email') }}" required />
                      @include('alerts.feedback', ['field' => 'email'])
                    </div>
                  </div>
                </div>
                <div class="row">
                  <label class="col-sm-2 col-form-label">{{ __('Phone Number *') }}</label>
                  <div class="col-sm-7">
                    <div class="form-group{{ $errors->has('phone_number') ? ' has-danger' : '' }}">
                      <input class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="phone_number" id="input-phone" type="number" placeholder="{{ __('Phone') }}" value="{{ old('phone_number') }}" required />
                      @include('alerts.feedback', ['field' => 'phone_number'])
                    </div>
                  </div>
                </div>
                <div class="row">
                  <label class="col-sm-2 col-form-label">{{ __('Check Number *') }}</label>
                  <div class="col-sm-7">
                    <div class="form-group{{ $errors->has('check_number') ? ' has-danger' : '' }}">
                      <input class="form-control{{ $errors->has('check_number') ? ' is-invalid' : '' }}" name="check_number" id="input-check_number" type="number" placeholder="{{ __('Check Number') }}" value="{{ old('check_number') }}" required />
                      @include('alerts.feedback', ['field' => 'check_number'])
                    </div>
                  </div>
                </div>
                <div class="row">
                  <label class="col-sm-2 col-form-label">{{ __('Role *') }}</label>
                  <div class="col-sm-7">
                    <div class="form-group{{ $errors->has('role_id') ? ' has-danger' : '' }}">
                      <select class="selectpicker col-sm-12 pl-0 pr-0" name="role_id" data-style="select-with-transition" title="" data-size="100">
                        <option value=""  > Choose Role </option>
                        @foreach($roles as $role)
                            <option value="{{$role->id}}" @if (old('role_id') == $role->id) selected="selected" @endif>{{$role->name}}</option>
                        @endforeach
                      </select>
                      @include('alerts.feedback', ['field' => 'role_id'])
                    </div>
                  </div>
                </div>
                <div class="row">
                  <label class="col-sm-2 col-form-label">{{ __('Department *') }}</label>
                  <div class="col-sm-7">
                    <div class="form-group{{ $errors->has('department_id') ? ' has-danger' : '' }}">
                      <select class="selectpicker col-sm-12 pl-0 pr-0" name="department_id" data-style="select-with-transition" title="" data-size="100">
                        <option value=""  > Choose Department </option>
                        @foreach($departments as $department)
                          <option value="{{$department->id}}" @if (old('department_id') == $department->id) selected="selected" @endif>{{$department->name}}</option>
                        @endforeach
                      </select>
                      @include('alerts.feedback', ['field' => 'department_id'])
                    </div>
                  </div>
                </div>
                <div class="row">
                  <label class="col-sm-2 col-form-label">{{ __('Status *') }}</label>
                  <div class="col-sm-7">
                    <div class="form-group{{ $errors->has('status') ? ' has-danger' : '' }}">
                      <select class="selectpicker col-sm-12 pl-0 pr-0" name="status" data-style="select-with-transition" title="" data-size="100">
                        <option value=""> Choose Status </option>
                        <option value="Enabled" {{ old('status') === 'Enabled' ? 'selected' : '' }}>Enabled</option>
                        <option value="Disabled" {{ old('status') === 'Disabled' ? 'selected' : '' }}>Disabled</option>
                      </select>
                      @include('alerts.feedback', ['field' => 'status'])
                    </div>
                  </div>
                </div>
                {{--<div class="row">
                  <label class="col-sm-2 col-form-label" for="input-password">{{ __(' Password') }}</label>
                  <div class="col-sm-7">
                    <div class="form-group{{ $errors->has('password') ? ' has-danger' : '' }}">
                      <input class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" input type="password" name="password" id="input-password" placeholder="{{ __('Password') }}" />
                      @include('alerts.feedback', ['field' => 'password'])
                    </div>
                  </div>
                </div>
                <div class="row">
                  <label class="col-sm-2 col-form-label" for="input-password-confirmation">{{ __('Confirm Password') }}</label>
                  <div class="col-sm-7">
                    <div class="form-group">
                      <input class="form-control" name="password_confirmation" id="input-password-confirmation" type="password" placeholder="{{ __('Confirm Password') }}" />
                    </div>
                  </div>
                </div>--}}
              </div>
              <div class="card-footer ml-auto mr-auto">
                <span id="add-user-status" class="sr-only" role="status" hidden>{{ __('Please wait while the user is created.') }}</span>
                <button type="submit" class="btn btn-rose">{{ __('Add User') }}</button>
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
    $createErrors = $errors->all();
@endphp
<script>
    $(function () {
        const form = document.getElementById('add-user-form');
        const button = form.querySelector('[type="submit"]');
        const status = document.getElementById('add-user-status');
        const originalLabel = button.textContent;
        const errors = @json($createErrors);
        let submitting = false;

        form.addEventListener('submit', function (event) {
            if (submitting) {
                event.preventDefault();
                return;
            }

            submitting = true;
            button.disabled = true;
            button.textContent = 'Please wait…';
            status.hidden = false;
            form.setAttribute('aria-busy', 'true');
            if (typeof swal === 'function') {
                swal({
                    title: 'Creating user',
                    text: status.textContent.trim(),
                    showConfirmButton: false,
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    onOpen: function () { swal.showLoading(); }
                });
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

        if (errors.length && typeof swal === 'function') {
            swal({type: 'error', title: 'User could not be created', text: errors.join(' ')});
        }
    });
</script>
@endpush
@else
    @component('errors.unauthorized')
    @endcomponent
@endcan
