@extends('layouts.app', [
  'class' => 'off-canvas-sidebar',
  'classPage' => 'register-pager',
  'activePage' => 'register',
  'title' => __(''),
  'pageBackground' => asset("material").'/img/tz.jpg',

])




@section('content')
    <?php
    use App\Models\SubjectMatter;
    use App\Models\BenefitType;
    ?>

    <div class="container" style="font-family: Cambria;">
        @include('layouts.partials.appeal-header', ['headerLocale' => 'en'])
        <div class="row">
            <div class="col-md-12">
                <div class="card col-md-12 ml-auto mr-auto">
                    <div class="card-header card-header-info text-center">
                        <h4 class="card-title">{{ __('Appeal Application Services') }}</h4>

                    </div>
                    <div class="card-body mt-2">
                        <ul class="nav nav-pills nav-pills-info col-md-12" role="tablist">

                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#link3" role="tablist">
                                    DIRECTIONS & HELP DESK SUPPORT
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link " data-toggle="tab"  href="#link1" role="tablist">
                                    New Claim Appeal Application
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#link2" role="tablist">
                                    Appeal Application Follow up
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content tab-space">

                            <!-- BEGIN HOW TO APPLY -->
                            <div class="tab-pane active " id="link3" style="height: 650px; font-family: 'Bell MT'">
                                Welcome to the claim appeal online application service. This service allows you to submit and follow up on your claim appeal application.                          <br/>
                                <br /> Dramatically visualize customer directed convergence without revolutionary ROI. Collaboratively administrate empowered markets via plug-and-play networks. Dynamically procrastinate B2C users after installed base benefits.
                                <br/>
                                <br/> Your most Welcome.

                                <div>
                                    <p>Choose Option by Clicking button below</p>
                                    <ul class="nav nav-pills nav-pills-info col-md-12" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link btn btn-success " data-toggle="tab"  href="#link1" role="tablist">
                                                <span class="icon-spacer-left"><i class="fa fa-edit"></i></span> New Claim Appeal Application
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link btn btn-info" data-toggle="tab" href="#link2" role="tablist">
                                                <span class="icon-spacer-left"><i class="fa fa-question"></i></span> Appeal Application Follow up
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- END HOW TO APPLY-->

                            <!-- BEGIN APPLICATION FORM-->
                            <div class="tab-pane " id="link1">
                                <div class="container-fluid">
                                    <div class="col-md-12 mr-auto ml-auto">
                                        <!--      Wizard container        -->

                                        @php


                                            $lang=request()->segment(2);

                                        @endphp
                                        <div class="wizard-container">
                                            <div class="card card-wizard" data-color="blue" id="wizardProfile">
                                                <form class="form" method="POST" action="{{ route('registration',['lang'=>$lang]) }}" enctype="multipart/form-data">
                                                @csrf
                                                <!--        You can switch " data-color="primary" "  with one of the next bright colors: "green", "orange", "red", "blue"       -->
                                                    <div class="card-header text-center">
                                                        <h4 class="card-title">
                                                            <i class="fa fa-edit"></i>
                                                            Appeal Application Form
                                                        </h4>
                                                        <h5 class="card-description"></h5>
                                                    </div>

                                                    <div class="wizard-navigation">
                                                        <ul class="nav nav-pills">
                                                            <li class="nav-item">
                                                                <a class="nav-link active"  aria-current="page" href="#application_info" data-toggle="tab" role="tab">
                                                                    Application Information
                                                                </a>
                                                            </li>
                                                            <hr>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="#account" data-toggle="tab" role="tab">
                                                                    Applicant Information
                                                                </a>
                                                            </li>
                                                            <hr>
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="#address" data-toggle="tab" role="tab">
                                                                    Supporting Documents
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>

                                                    <div class="card-body" >
                                                        <div class="tab-content" >
                                                            <div class="tab-pane active"  id="application_info">
                                                                <h5 class="info-text"></h5>
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="input-group form-control-lg">
                                                                            <div class="input-group-prepend">
                                                                          <span class="input-group-text">
                                                                            <i class="fa fa-book"></i>
                                                                          </span>
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <label for="letter_reference_number" class="bmd-label-floating" style="color:deepskyblue">Review Letter Reference Number <b style="color: red">*</b></label>
                                                                                <input type="text" class="form-control" id="letter_reference_number" name="letter_reference_number" required>
                                                                                @include('alerts.feedback', ['field' => 'letter_reference_number'])
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="input-group form-control-lg">
                                                                            <div class="input-group-prepend">
                                                                          <span class="input-group-text">
                                                                            <i class="fa fa-calendar"></i>
                                                                          </span>
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <label for="claim_review_decision_date" style="color:deepskyblue">Review Letter Date<b style="color: red">*</b></label>
                                                                                <input type="text" class="form-control datepicker"  id="claim_review_decision_date" required  name="claim_review_decision_date">
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="input-group form-control-lg">
                                                                            <div class="input-group-prepend">
                                                                          <span class="input-group-text">
                                                                            <i class="fa fa-calendar"></i>
                                                                          </span>
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <label for="receipt_date" style="color:deepskyblue">Receipt Date <b style="color: red">*</b></label>
                                                                                <input type="text" class="form-control datepicker"  id="receipt_date" required  name="receipt_date">
                                                                            </div>
                                                                        </div>

                                                                    </div>

                                                                    <div class="row col-md-12">
                                                                        <div class="col-md-6">
                                                                            <div class="input-group form-control-lg">
                                                                                <div class="input-group-prepend">
                                                                          <span class="input-group-text">

                                                                          </span>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label for="summary_of_decision_agreed" class="bmd-label-floating" style="color:deepskyblue">Summary of Decision Aggrieved<b style="color: red">*</b></label>
                                                                                    <textarea  class="form-control" rows="4" id="reasons_for_appeal" required  name="summary_of_decision_agreed"></textarea>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="input-group form-control-lg">
                                                                                <div class="input-group-prepend">
                                                                          <span class="input-group-text">
                                                                          </span>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label for="exampleInput11" class="bmd-label-floating" style="color:deepskyblue">Reason(s) for Appeal to Minister<b style="color: red">*</b></label>
                                                                                    <textarea  class="form-control" rows="4" id="reasons_for_appeal" required  name="reasons_for_appeal"></textarea>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>


                                                                    <div class="col-md-4">
                                                                        <div class="input-group form-control-lg">
                                                                            <div class="input-group-prepend">

                                                                            </div>
                                                                            <div class="form-group">
                                                                                <label for="benefit_types" class="bmd-label-floating" style="color:deepskyblue">Choose Subject Matter <b style="color: red">*</b></label>
                                                                                <select class="selectpicker" style="display:inline-block" name="benefit_types" data-style="select-with-transition" id="subject_matter" required>
                                                                                    <option value="" selected hidden style="color:deepskyblue"></option>
                                                                                    @foreach($benefit_types as  $benefit_type)
                                                                                        <option value="{{$benefit_type->id}}" class="subject_matter" data-color="info">{{$benefit_type->name}}</option>
                                                                                    @endforeach

                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-8">
                                                                        <div class="input-group form-control-lg">
                                                                            <div class="input-group-prepend">
                                                                          <span class="input-group-text">

                                                                          </span>
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <div class="form-check subject1" id="dynamicAddRemove" style="color:deepskyblue">
                                                                                    <label class="form-check-label" required>
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>

                                                            <div class="tab-pane" id="account">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="row">
                                                                            <div class="col-sm-4">
                                                                                <div class="input-group form-control-sm">
                                                                                    <div class="form-group">
                                                                                        <label for="exampleInput1" class="bmd-label-floating">Applicant Type <b style="color: red">*</b></label>
                                                                                        <select class="selectpicker"  id="applicant_type" style="display:inline-block" name="applicant_type" data-style="select-with-transition"  data-size="100" required>
                                                                                            <option value="" >Select Applicant Type</option>
                                                                                            <option value="Appellant" >Appellant</option>
                                                                                            <option value="On Behalf Of Appellant">On Behalf Of Appellant</option>


                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row" id="applicant">
                                                                                <div class="col-md-4">
                                                                                    <div class="input-group form-control-lg">
                                                                                        <div class="input-group-prepend">
                                                                                          <span class="input-group-text">
                                                                                            <i class="fa fa-mobile-phone"></i>
                                                                                          </span>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label for="phone_number" class="bmd-label-floating" style="color:deepskyblue">Phone Number<b style="color: red">*</b></label>
                                                                                            <input type="number" class="form-control" id="phone_number" name="phone_number" required="true">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="input-group form-control-lg">
                                                                                        <div class="input-group-prepend">
                                                                                          <span class="input-group-text">
                                                                                            <i class="fa fa-map-marker"></i>
                                                                                          </span>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label for="physical_address"  class="bmd-label-floating" style="color:deepskyblue">Physical Address<b style="color: red">*</b></label>
                                                                                            <input type="text" class="form-control" id="physical_address"  name="physical_address" required="true">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-4">


                                                                                    <div class="input-group form-control-lg">
                                                                                        <div class="input-group-prepend">
                                                                                          <span class="input-group-text">
                                                                                            <i class="fa fa-map-pin"></i>
                                                                                          </span>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <select class="selectpicker" style="display:inline-block" name="region_id" data-style="select-with-transition" id="region_id" required="true">
                                                                                                <option value="" selected hidden style="color:deepskyblue">Select Region</option>
                                                                                                @foreach($regions as  $region)
                                                                                                    <option value="{{$region->id}}" class="region_id" data-color="info">{{$region->name}}</option>
                                                                                                @endforeach
                                                                                            </select>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="input-group form-control-lg">
                                                                                        <div class="input-group-prepend">
                                                                                          <span class="input-group-text">
                                                                                            <i class="fa fa-envelope"></i>
                                                                                          </span>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label for="email" class="bmd-label-floating" style="color:deepskyblue">Email Address</label>
                                                                                            <input type="email" class="form-control" id="email" name="email">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-4">
                                                                                    <div class="input-group form-control-lg">
                                                                                        <div class="input-group-prepend">
                                                                                            <span class="input-group-text">
                                                                                            <i class="fa fa-map-marker"></i>
                                                                                          </span>
                                                                                        </div>
                                                                                        <div class="form-control">
                                                                                            <div class="d-flex flex-column mb-4 fv-row">
                                                                                                <select   class="pmd-select2" style="display:inline-block" name="rep_district_id" data-style="select-with-transition" id="district_id" title="District" required>
                                                                                                    <option value="">{{__('application_form.district')}}</option>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="input-group form-control-lg">
                                                                                        <div class="input-group-prepend">
                                                                                              <span class="input-group-text">
                                                                                                <i class="fa fa-address-book-o"></i>
                                                                                              </span>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label for="postal_address"  class="bmd-label-floating" style="color:deepskyblue">Postal Address</label>
                                                                                            <input type="text" class="form-control" id="postal_address" name="postal_address">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                            </div>


                                                                            <div class="row" id="representative">
                                                                                <div class="col-md-4">
                                                                                    <div class="input-group form-control-lg">
                                                                                        <div class="input-group-prepend">
                                                                                          <span class="input-group-text">
                                                                                            <i class="fa fa-user"></i>
                                                                                          </span>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label for="first_name" style="color:deepskyblue" class="bmd-label-floating">First Name<b style="color: red">*</b></label>
                                                                                            <input type="text" class="form-control" id="rep_first_name" name="first_name" required>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="input-group form-control-lg">
                                                                                        <div class="input-group-prepend">
                                                                                          <span class="input-group-text">
                                                                                            <i class="fa fa-mobile-phone"></i>
                                                                                          </span>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label for="phone_number" class="bmd-label-floating" style="color:deepskyblue">Phone Number<b style="color: red">*</b></label>
                                                                                            <input type="number" class="form-control" id="phone_number" name="rep_phone_number" required="true">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="input-group form-control-lg">
                                                                                        <div class="input-group-prepend">
                                                                                          <span class="input-group-text">
                                                                                            <i class="fa fa-map-marker"></i>
                                                                                          </span>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label for="physical_address"  class="bmd-label-floating" style="color:deepskyblue">Physical Address<b style="color: red">*</b></label>
                                                                                            <input type="text" class="form-control" id="physical_address"  name="rep_physical_address" required="true">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-4">
                                                                                    <div class="input-group form-control-lg">
                                                                                        <div class="input-group-prepend">
                                                                                          <span class="input-group-text">
                                                                                            <i class="fa fa-user"></i>
                                                                                          </span>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label for="middle_name"  class="bmd-label-floating" style="color:deepskyblue">Middle Name</label>
                                                                                            <input type="text" class="form-control" id="middle_name" name="middle_name" >
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="input-group form-control-lg">
                                                                                        <div class="input-group-prepend">
                                                                                          <span class="input-group-text">
                                                                                            <i class="fa fa-map-pin"></i>
                                                                                          </span>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <select class="selectpicker" style="display:inline-block" name="region_id" data-style="select-with-transition" id="region_id" required="true">
                                                                                                <option value="" selected hidden style="color:deepskyblue">Select Region</option>
                                                                                                @foreach($regions as  $region)
                                                                                                    <option value="{{$region->id}}" class="region_id" data-color="info">{{$region->name}}</option>
                                                                                                @endforeach
                                                                                            </select>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="input-group form-control-lg">
                                                                                        <div class="input-group-prepend">
                                                                                          <span class="input-group-text">
                                                                                            <i class="fa fa-envelope"></i>
                                                                                          </span>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label for="email" class="bmd-label-floating" style="color:deepskyblue">Email Address</label>
                                                                                            <input type="email" class="form-control" id="email" name="rep_email">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-4">
                                                                                    <div class="input-group form-control-lg">
                                                                                        <div class="input-group-prepend">
                                                                                          <span class="input-group-text">
                                                                                            <i class="fa fa-user"></i>
                                                                                          </span>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label for="last_name" class="bmd-label-floating" style="color:deepskyblue">Last Name[Surname]<b style="color: red">*</b></label>
                                                                                            <input type="text" class="form-control" id="first_name"  name="rep_last_name" required>
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="input-group form-control-lg">
                                                                                        <div class="input-group-prepend">
                                                                                            <span class="input-group-text">
                                                                                            <i class="fa fa-map-marker"></i>
                                                                                          </span>
                                                                                        </div>


                                                                                        <div class="form-group">
                                                                                            <div class="d-flex flex-column mb-4 fv-row">
                                                                                                <select   class="pmd-select2" style="display:inline-block" name="rep_district_id" data-style="select-with-transition" id="district_id" title="District" required>
                                                                                                    <option value="">{{__('application_form.district')}}</option>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>

                                                                                    </div>
                                                                                    <div class="input-group form-control-lg">
                                                                                        <div class="input-group-prepend">
                                                                                              <span class="input-group-text">
                                                                                                <i class="fa fa-address-book-o"></i>
                                                                                              </span>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label for="postal_address"  class="bmd-label-floating" style="color:deepskyblue">Postal Address</label>
                                                                                            <input type="text" class="form-control" id="postal_address" name="rep_postal_address">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="tab-pane" id="address">
                                                                <div class="form-group form-file-upload form-file-multiple">
                                                                    <input type="file" multiple="" class="inputFileHidden" name="attached_file">
                                                                    <div class="input-group">
                                                                        <input type="text" class="form-control inputFileVisible" placeholder="Other Supporting Documents(if any)">
                                                                        <span class="input-group-btn">
                                                                        <button type="button" class="btn btn-fab btn-round btn-info">
                                                                            <i class="material-icons">attach_file</i>
                                                                        </button>
                                                                    </span>
                                                                    </div>
                                                                </div>
                                                                <div class="form-check mt-4 pull-left">
                                                                    <label class="form-check-label">
                                                                        <input class="form-check-input" type="checkbox" name="policy" value="1" {{ old('policy', 1) ? 'checked' : '' }} >
                                                                        <span class="form-check-sign">
                                                                  <span class="check"></span>
                                                                </span>
                                                                        {{ __('I agree with the ') }} <a href="#">{{ __('terms and conditions') }}</a>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer">
                                                        <div class="mr-auto">
                                                            <input type="button" class="btn btn-previous btn-fill btn-default btn-wd disabled" name="previous" value="Previous">
                                                        </div>
                                                        <div class="ml-auto">
                                                            <input type="button" class="btn btn-next btn-fill btn-success btn-wd" name="next" value="Next">
                                                            <input  type="submit" class="btn btn-finish btn-fill btn-success btn-wd" name="finish" value="Finish" style="display: none;">
                                                        </div>
                                                        <div class="clearfix"></div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <!-- wizard container -->
                                    </div>
                                </div>

                            </div>
                            <!-- END APPLICATION FORM-->



                            <!-- BEGIN FOLLOWUP FORM-->
                            <div class="tab-pane" id="link2">
                                <div class="row" style="height: 650px">
                                    <div class="col-md-6 ml-6">
                                        <div class="card">
                                            <div class="card-header card-header-info card-header-icon">
                                                <div class="card-icon">
                                                    <i class="material-icons">edit</i>
                                                </div>
                                                <h4 class="card-title">Appeal Followup Form</h4>
                                            </div>
                                            <div class="card-body ">
                                                <form>

                                                    <div class="form-group {{ $errors->has('appeal_number') ? ' has-danger' : '' }}">
                                                        <label for="appeal_number" class="bmd-label-floating">Appeal Number</label>
                                                        <input type="text" class="form-control" id="appeal_number" name="appeal_number">
                                                    </div>

                                                    <div class="form-group {{ $errors->has('phone_number') ? ' has-danger' : '' }}">
                                                        <label for="examplePass" class="bmd-label-floating">Phone Number</label>
                                                        <input type="number" class="form-control" id="phone" name="phone">
                                                    </div>


                                                    <div class="form-group mt-4 mb-4 ">
                                                        <div class="captcha">
                                                            <span>{!! captcha_img() !!}</span>
                                                            <button type="button" class="btn btn-danger" class="reload" id="reload">
                                                                ↻
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="form-group {{ $errors->has('captcha') ? ' has-danger' : '' }}">

                                                        <input id="captcha" type="text" class="form-control {{ $errors->has('captcha') ? ' is-invalid' : '' }}" placeholder="Enter Captcha" name="captcha">
                                                        <span class="text-danger" id="captchaError"></span>
                                                    </div>

                                                </form>
                                                <div class="d-flex justify-content-center">
                                                    <button type="submit" id="follow_up_btn"  onclick="followup()" class="btn btn-fill btn-success">Submit</button>
                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-md-6 ml-6">
                                        <div class="card">
                                            <div class="card-header card-header-info card-header-icon">
                                                <div class="card-icon">
                                                    <i class="material-icons">autorenew</i>
                                                </div>
                                                <h4 class="card-title">Appeal Status</h4>
                                            </div>
                                            <div class="card-body ">
                                                <div id="follow_up_description">

                                                    <h4 class="badge badge-warning">Kindly fill all the fields and click submit to track your appeal application.</h4><br>
                                                    <br>
                                                    <h5 class="">
                                                        For any enquiry and clarification, please contact us through our toll-free numbers ................. or dss@wcf.go.tz
                                                    </h5>

                                                </div>
                                                <div id="follow_up_content">

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- END FOLLOWUP FORM-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection


@push('js')
    <script type="text/javascript">
        $(document).ready(function() {
            $('select[name="benefit_types"]').on('change', function() {
                var BenefitID = $(this).val();

                $.ajax({
                    url: '/getselections/'+BenefitID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        selection_type = data;
                        Benefit(selection_type)
                    }
                });

                function Benefit(selection_type){
                    let i = 0;
                    if(BenefitID) {
                        $.ajax({
                            url: '/getsubjects/'+BenefitID,
                            type: "GET",
                            dataType: "json",
                            success:function(data) {
                                $('#dynamicAddRemove').empty();
                                $.each(data, function(key, value) {


                                    if (selection_type==="Single Selection"){
                                        $('#dynamicAddRemove').append(' <br> '+ '<input  name="subject_matter" type="radio" required value="'+ key +'"/>'+ value );
                                    }
                                    else{
                                        ++i;
                                        $('#dynamicAddRemove').append(' <br> '+ '<input  name="subject_matter['+i+']" type="checkbox"  value="'+ key +'"/>'+ value );
                                    }
                                });
                            }
                        });
                    }else{
                        $('#dynamicAddRemove').empty();
                    }
                }


            });
        });
    </script>

    <script>
        $(document).ready(function() {
            // Initialise the wizard
            demo.initMaterialWizard();
            setTimeout(function() {
                $('.card.card-wizard').addClass('active');
            }, 600);
        });

        $(document).ready(function() {
            // initialise Datetimepicker and Sliders
            md.initFormExtendedDatetimepickers();
        });
        $(document).ready(function(){
            $("#representative").hide();
            $("#applicant").hide();
            $("#follow_up_content").hide();
            $("#follow_up_description").show();

            $('#applicant_type').on('change', function() {
                if( $(event.target).val() === 'Appellant')
                {
                    $("#applicant").show();
                    $("#representative").hide();
                }
                else if($(event.target).val() ==='On Behalf Of Appellant'){
                    $("#representative").show();
                    $("#applicant").hide();
                }
            });
        });
    </script>


    <script type="text/javascript">
        $(document).ready(function() {
            $('select[name="region_id"]').on('change', function() {
                var regionID = $(this).val();
                if(regionID) {
                    $.ajax({
                        url: '/getdistricts/'+regionID,
                        type: "GET",
                        dataType: "json",
                        success:function(data) {
                            $('select[name="district_id"]').empty();
                            $.each(data, function(key, value) {
                                $('select[name="district_id"]').append('<option value="'+ key +'">'+ value +'</option>');
                            });


                        }
                    });
                }else{
                    $('select[name="district_id"]').empty();
                }
            });
        });
    </script>


    <script type="text/javascript">
        $(document).ready(function() {
            $('select[name="region_id"]').on('change', function() {
                var regionID = $(this).val();
                if(regionID) {
                    $.ajax({
                        url: '/getdistricts/'+regionID,
                        type: "GET",
                        dataType: "json",
                        success:function(data) {
                            $('select[name="rep_district_id"]').empty();
                            $.each(data, function(key, value) {
                                $('select[name="rep_district_id"]').append('<option value="'+ key +'">'+ value +'</option>');
                            });


                        }
                    });
                }else{
                    $('select[name="rep_district_id"]').empty();
                }
            });
        });
    </script>

    <script type="text/javascript">
        /*BEGIN SOURCE CODE TO FOLLOW UP*/
        function followup() {
            /* $("#addSector").prop('disabled', true);
             $(".indicator-progress").toggle(true);
             $(".indicator-label").hide();*/
            var phone = $("#phone").val();
            var appeal_number = $("#appeal_number").val();
            var captcha = $("#captcha").val();
            var formData = new FormData()
            formData.append('phone_number', phone);
            formData.append('appeal_number', appeal_number);
            formData.append('captcha', captcha);

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                url: '{{ route('appeal_followup') }}',

                data: formData,
                type: 'POST',
                contentType: false,
                processData: false,

                success: function(data) {
                    if (typeof data === 'string') data = JSON.parse(data);
                    if(data.success==true){
                        // swal('Correct Information', { icon: "success" });
                        $('#captchaError').text('');
                        $("#follow_up_description").hide();
                        $("#follow_up_content").show();
                        $("#follow_up_content").html("<div>" +
                            "<h3 align='left'>Hellow, "+data.name+"<h3>"+
                            "<h3 align='left'>Your appeal application status is <h3>"+
                            "<h3 align='left'>"+data.response+"</h3>"+
                            "<a href='wcc6_applicant/"+data.id+"'"+" class='btn btn-sm btn-success pull-center' target='_blank'>Download WCC6 Form</a>"+
                            "</div>");
                    } else if(data.success==false){
                        swal('Invalid Details', { icon: "warning" })
                        $("#follow_up_content").hide();
                        $("#follow_up_description").show();
                    }

                },
                error: function (data) {
                    console.log(data);
                    $('#captchaError').text(data.responseJSON.errors.captcha);
                    return false;
                }
            });
        }
        /*END FOLLOW UP CODE*/
    </script>
    <script type="text/javascript">
        $('#reload').click(function () {
            $.ajax({
                type: 'GET',
                url: 'reload-captcha',
                success: function (data) {
                    $(".captcha span").html(data.captcha);
                }
            });
        });
    </script>



@endpush



