@extends('layouts.app', [
  'class' => 'off-canvas-sidebar',
  'classPage' => 'register-page',
  'activePage' => 'register',
  'title' => __('Appeal Management Portal'),
  'pageBackground' => asset("material").'/img/tz1.jpg',

])

@section('content')

<div class="container">

    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-center card">
                <div class="card-header card-header-info text-center">
                    <h4 class="card-title">{{ __('Appeal Application Services') }}</h4>

                </div>
                <div class="card-body mt-2">
                    <ul class="nav nav-pills nav-pills-info" role="tablist">

                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#link1" role="tablist">
                                HOW TO APPLY
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link " data-toggle="tab" href="#link2" role="tablist">
                                New Appeal Application
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#link3" role="tablist">
                               Appeal Application Follow up
                            </a>
                        </li>

                    </ul>
                    <div class="tab-content tab-space">
                        <div class="tab-pane active" id="link1" style="height:300px">
                            Welcome to the claim appeal online application service. This service allows you to submit and follow up on your claim appeal application.                          <br/>
                            <br /> Dramatically visualize customer directed convergence without revolutionary ROI. Collaboratively administrate empowered markets via plug-and-play networks. Dynamically procrastinate B2C users after installed base benefits.
                            <br/>
                            <br/> Your most Welcome.
                        </div>
                        <div class="tab-pane" id="link2" style="height:400px">
                            <div class="row">
                                <div class="col-md-10 ml-auto mr-auto">
                                    <h4 class="form-section card-title text-center">{{ __('Appeal Application Form') }}</h4>
                                    <div class="card card-signup mt-2">
                                        <h4 class="form-section ml-2"><i class="fa fa-edit"></i>{{ __(' Application Information') }}</h4>
                                        <div class="card-body">
                                            <form class="row">

                                                    <form class="form" method="POST" action="{{ route('register') }}">
                                                        @csrf
                                                        <div class="col-md-6">
                                                        <div class="has-default{{ $errors->has('name') ? ' has-danger' : '' }} mb-3">
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                  <span class="input-group-text">
                                                                    <i class="material-icons">edit</i>
                                                                  </span>
                                                                </div>

                                                                <input type="text" name="name" class="form-control" placeholder="{{ __('Claim Number...') }}" value="{{ old('name') }}" required>
                                                                @if ($errors->has('name'))
                                                                    <div id="name-error" class="error text-danger pl-3" for="name" style="display: block;">
                                                                        <strong class="errors-field-name">{{ $errors->first('name') }}</strong>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="has-default{{ $errors->has('email') ? ' has-danger' : '' }} mb-3">
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                  <span class="input-group-text">
                                                                    <i class="material-icons">mail</i>
                                                                  </span>
                                                                </div>
                                                                <input type="text" class="form-control" name="email" placeholder="{{ __('Email...') }}" value="{{ old('email') }}" required>
                                                                @if ($errors->has('email'))
                                                                    <div id="email-error" class="error text-danger pl-3" for="name" style="display: block;">
                                                                        <strong class="errors-field-email">{{ $errors->first('email') }}</strong>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input class="form-check-input" type="checkbox" name="policy" value="1" {{ old('policy', 1) ? 'checked' : '' }} >
                                                                <span class="form-check-sign">
                                                                  <span class="check"></span>
                                                                </span>
                                                                {{ __('I agree with the ') }} <a href="#">{{ __('terms and conditions') }}</a>
                                                            </label>
                                                        </div>
                                                       </div>

                                                <div class="col-md-6">
                                                    <div class="has-default{{ $errors->has('email') ? ' has-danger' : '' }} mb-3">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                              <span class="input-group-text">
                                                                <i class="material-icons">recent_actors</i>
                                                              </span>
                                                            </div>
                                                            <select class="selectpicker" style="display:inline-block" name="user_type" data-style="select-with-transition" title="" data-size="100">
                                                                <option value="" selected hidden>{{ __('Applicant Type') }}</option>
                                                                <option value="1" @if (old('user_type') == '1') selected="selected" @endif>{{ __('Claimant') }}</option>
                                                                <option value="2" @if (old('user_type') == '2') selected="selected" @endif>{{ __('On Behalf of Claimant') }}</option>
                                                            </select>
                                                            @if ($errors->has('user_type'))
                                                                <div id="email-error" class="error text-danger pl-3" for="name" style="display: block;">
                                                                    <strong class="errors-field-user">{{ $errors->first('user_type') }}</strong>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <div class="form-group form-file-upload form-file-multiple">
                                                        <input type="file" multiple="" class="inputFileHidden">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control inputFileVisible" placeholder="Award Letter">
                                                            <span class="input-group-btn">
                                                                <button type="button" class="btn btn-fab btn-round btn-primary">
                                                                    <i class="material-icons">attach_file</i>
                                                                </button>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>

                                        </div>


                                        <div class="d-flex justify-content-center">
                                            <button type="submit" class="btn btn-info btn-round">{{ __('Submit Application') }}</button>
                                        </div>
                                        </form>
                                    </div>

                                </div>

                            </div>
                        </div>
                        <div class="tab-pane" id="link3" style="height:400px">
                            Collaboratively administrate empowered markets via plug-and-play networks. Dynamically procrastinate B2C users after installed base benefits.
                            <br />
                            <br /> Dramatically visualize customer directed convergence without revolutionary ROI. Collaboratively administrate empowered markets via plug-and-play networks. Dynamically procrastinate B2C users after installed base benefits.
                            <br/>
                            <br/> This is very nice.
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
  </div>

@endsection

@push('js')
  <script>
    $(document).ready(function() {
      md.checkFullPageBackgroundImage();
    });
  </script>
@endpush
