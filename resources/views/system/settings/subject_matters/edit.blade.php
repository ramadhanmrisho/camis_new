@extends('layouts.app', ['activePage' => 'subject_matter', 'menuParent' => 'settings', 'titlePage' => __('subject_matters')])

@section('content')
  <div class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <form method="post" action="{{ route('subject_matter.update', $subjectMatter) }}" autocomplete="off" class="form-horizontal">
            @csrf
            @method('put')

            <div class="card ">
              <div class="card-header card-header-rose card-header-icon">
                <div class="card-icon">
                  <i class="material-icons">recent_actors</i>
                </div>
                <h4 class="card-title">{{ __('Edit Subject Matter') }}</h4>
              </div>
              <div class="card-body ">
                <div class="row">
                  <div class="col-md-12 text-right">
                      <a href="{{ route('subject_matter.index') }}" class="btn btn-sm btn-rose">{{ __('Back to list') }}</a>
                  </div>
                </div>
                  <div class="row">
                      <label class="col-sm-2 col-form-label">{{ __('Name') }}</label>
                      <div class="col-sm-7">
                          <div class="form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
                              <input class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" name="name" id="input-name" type="text" placeholder="{{ __('Name') }}" value="{{ old('name',$subjectMatter->name) }}" required="true" aria-required="true"/>
                              @include('alerts.feedback', ['field' => 'name'])
                          </div>
                      </div>
                  </div>
                  <div class="row">
                      <label class="col-sm-2 col-form-label">{{ __('Benefit Types') }}</label>
                      <div class="col-sm-7">
                          <div class="form-group{{ $errors->has('benefit_type_id') ? ' has-danger' : '' }}">
                              <select class="selectpicker col-sm-12 pl-0 pr-0" name="benefit_type_id" data-style="select-with-transition" title="" data-size="100">
                                  <option value=""  selected="selected"> Choose Selection </option>
                                  @foreach($benefit_types as $benefit_type)
                                      <option value="{{$benefit_type->id}}" @if (old('benefit_type_id') == $benefit_type->id) selected="selected" @endif>{{$benefit_type->name}}</option>
                                  @endforeach
                              </select>
                              @include('alerts.feedback', ['field' => 'benefit_type_id'])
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
