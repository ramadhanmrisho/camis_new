@extends('layouts.app', ['activePage' => 'wcf_dg_mail', 'menuParent' => 'settings', 'titlePage' => __('WCF DG MAIL')])

@section('content')
  <div class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <form method="post" action="{{ route('wcf_dg_mail.store') }}" autocomplete="off" class="form-horizontal">
            @csrf
            @method('post')
            <input  type="hidden" id="guard_name" name="guard_name" value="web">
            <div class="card ">
              <div class="card-header card-header-rose card-header-icon">
                <div class="card-icon">
                  <i class="material-icons">recent_actors</i>
                </div>
                <h4 class="card-title">{{ __('Add Email') }}</h4>
              </div>
              <div class="card-body ">
                <div class="row">
                  <div class="col-md-12 text-right">
                      <a href="{{ route('wcf_dg_mail.index') }}" class="btn btn-sm btn-rose">{{ __('Back to list') }}</a>
                  </div>
                </div>
                <div class="row">
                  <label class="col-sm-2 col-form-label">{{ __('Email') }}</label>
                  <div class="col-sm-7">
                    <div class="form-group{{ $errors->has('mail') ? ' has-danger' : '' }}">
                      <input class="form-control{{ $errors->has('mail') ? ' is-invalid' : '' }}" name="mail" id="input-email" type="mail" placeholder="{{ __('Email') }}" value="{{ old('mail') }}"  />
                      @include('alerts.feedback', ['field' => 'mail'])
                    </div>
                  </div>
                </div>
                <div class="row">
                  <label class="col-sm-2 col-form-label">{{ __('Status') }}</label>
                  <div class="col-sm-7">
                    <div class="form-group{{ $errors->has('status') ? ' has-danger' : '' }}">
                      <select class="selectpicker col-sm-12 pl-0 pr-0" name="status" data-style="select-with-transition" title="" data-size="100">
                        <option value=""  selected="selected"> Choose Status </option>
                        <option value="Active" >Active</option>
                        <option value="Inactive" >Inactive</option>
                      </select>
                      @include('alerts.feedback', ['field' => 'status'])
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-footer ml-auto mr-auto">
                <button type="submit" class="btn btn-rose">{{ __('Save') }}</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection