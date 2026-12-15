<div class="card  ml-3">
    <div class="card-body">
        <div class="row">
            <h4 class="form-section ml-3"><i class="fa fa-edit"></i>{{ __(' Application Information') }}</h4>
            <form class="row mt-4" >
                <form class="form" method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="col-md-3" style="color:deepskyblue">

                        <div class="form-group" >
                            <label for="letter_reference_number" style="color:deepskyblue"> Letter Reference Number <b style="color: red">*</b></label>
                            <input type="text" class="form-control" id="letter_reference_number" required="true" name="letter_reference_number">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="claim_review_decision_date" style="color:deepskyblue"> Letter Date<b style="color: red">*</b></label>
                            <input type="text" class="form-control datepicker"  id="claim_review_decision_date" required="true" name="claim_review_decision_date">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="receipt_date" style="color:deepskyblue"> Receipt Date<b style="color: red">*</b></label>
                            <input type="text" class="form-control datepicker"  id="receipt_date" required="true" name="receipt_date">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="summary_of_decision_agreed" style="color:deepskyblue"> Summary of decision aggrieved<b style="color: red">*</b></label>
                            <textarea  class="form-control" rows="5" id="summary_of_decision_agreed" required="true" name="summary_of_decision_agreed"></textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">

                            <label for="reasons_for_appeal" style="color:deepskyblue"  data-toggle="tooltip" data-placement="left" title="Tooltip on left"> Reasons for Appeal to Minister<b style="color: red">*</b></label>
                            <textarea  class="form-control" rows="5" id="reasons_for_appeal" required="true" name="reasons_for_appeal"></textarea>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="input-group">

                            <select class="selectpicker" style="display:inline-block" name="benefit_types" data-style="select-with-transition" id="subject_matter" required="true">
                                <option value="" selected hidden style="color:deepskyblue">Choose Subject Matter</option>
                                @foreach($benefit_types as  $benefit_type)
                                    <option value="{{$benefit_type->id}}" class="subject_matter" data-color="info">{{$benefit_type->name}}</option>
                                @endforeach

                            </select>
                        </div>
                    </div>

                    <div class="form-check subject1" id="dynamicAddRemove" style="color:deepskyblue">
                        <label class="form-check-label" >

                        </label>
                    </div>

        </div>
        <!-- BEGIN APPLICANT INFORMATION-->
        <h4 class="form-section ml-2 mt-5"><i class="fa fa-user"></i>{{ __(' Applicant  Information') }}</h4>


        <div class="input-group">
            <select class="selectpicker"  id="applicant_type" style="display:inline-block" name="applicant_type" data-style="select-with-transition" title="Applicant Type" data-size="100" required="true">
                <option value="" selected hidden>Applicant Type</option>
                <option value="Appellant" >Appellant</option>
                <option value="On Behalf Of Appellant">On Behalf Of Appellant</option>
            </select>
        </div>

        <div class="row" id="applicant">
            <div class="col-sm-4 ">


                <div class="form-group">
                    <label for="phone_number" style="color:deepskyblue" class="bmd-label-floating">Phone Number<b style="color: red">*</b></label>
                    <input type="number" class="form-control" id="phone_number" required="true">
                </div>
                <div class="form-group">
                    <label for="physical_address" style="color:deepskyblue" class="bmd-label-floating">Physical Address<b style="color: red">*</b></label>
                    <input type="text" class="form-control" id="physical_address" required="true">
                </div>
            </div>
            <div class="col-sm-4">


                <div class="form-group">
                    <label for="region" style="color:deepskyblue"> Region<b style="color: red">*</b></label>
                    <select class="selectpicker" style="display:inline-block" name="region_id" data-style="select-with-transition" id="region_id" required="true">
                        <option value="" selected hidden style="color:deepskyblue">Select Region</option>
                        @foreach($regions as  $region)
                            <option value="{{$region->id}}" class="region_id" data-color="info">{{$region->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="physical_address" style="color:deepskyblue" class="bmd-label-floating">Postal Address</label>
                    <input type="text" class="form-control" id="physical_address">

                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">

                    <div class="d-flex flex-column mb-8 fv-row">
                        <!--begin::Label-->
                        <label >
                        </label>
                        <span style="color:deepskyblue" >District<b style="color: red">*</b></span>

                        <!--end::Label-->
                        <select   class="pmd-select2" style="display:inline-block" name="district_id" data-style="select-with-transition" id="district_id" required="true">
                            <option value="">Select District</option>
                        </select>
                    </div>

                </div>


                <div class="form-group">
                    <label for="email" class="bmd-label-floating" style="color:deepskyblue">Email Address</label>
                    <input type="email" class="form-control" id="email">
                </div>
            </div>

        </div>
        <div class="row" id="representative">
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="first_name" style="color:deepskyblue" class="bmd-label-floating">First Name<b style="color: red">*</b></label>
                    <input type="text" class="form-control" id="first_name" required="true">
                </div>

                <div class="form-group">
                    <label for="phone_number" style="color:deepskyblue" class="bmd-label-floating">Phone Number<b style="color: red">*</b></label>
                    <input type="number" class="form-control" id="phone_number" required="true">
                </div>
                <div class="form-group">
                    <label for="physical_address" style="color:deepskyblue" class="bmd-label-floating">Physical Address<b style="color: red">*</b></label>
                    <input type="text" class="form-control" id="physical_address" required="true">
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="middle_name" style="color:deepskyblue" class="bmd-label-floating">Middle Name</label>
                    <input type="text" class="form-control" id="first_name" >
                </div>

                <div class="form-group">
                    <label for="region" style="color:deepskyblue"> Region<b style="color: red">*</b></label>
                    <select class="selectpicker" style="display:inline-block" name="region_id" data-style="select-with-transition" id="region_id" required="true">
                        <option value="" selected hidden style="color:deepskyblue">Select Region</option>
                        @foreach($regions as  $region)
                            <option value="{{$region->id}}" class="region_id" data-color="info">{{$region->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="physical_address" style="color:deepskyblue" class="bmd-label-floating">Postal Address</label>
                    <input type="text" class="form-control" id="physical_address" required="true">
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="last_name" style="color:deepskyblue" class="bmd-label-floating">Last Name[Surname]<b style="color: red">*</b></label>
                    <input type="text" class="form-control" id="first_name" required="true">
                </div>
                <div class="form-group">
                    <div class="d-flex flex-column mb-8 fv-row">
                        <!--begin::Label-->
                        <label >
                        </label>
                        <span style="color:deepskyblue" >District<b style="color: red">*</b></span>

                        <!--end::Label-->
                        <select   class="pmd-select2" style="display:inline-block" name="district_id" data-style="select-with-transition" id="district_id" required="true">
                            <option value="">Select District</option>
                        </select>
                    </div>

                </div>
                <div class="form-group">
                    <label for="email" class="bmd-label-floating" style="color:deepskyblue">Email Address</label>
                    <input type="email" class="form-control" id="eamil">
                </div>
            </div>

        </div>

        <!-- END APPLICANT INFORMATION-->
        <div class="form-check mt-4 pull-left">
            <label class="form-check-label">
                <input class="form-check-input" type="checkbox" name="policy" value="1" {{ old('policy', 1) ? 'checked' : '' }} >
                <span class="form-check-sign">
                                                                  <span class="check"></span>
                                                                </span>
                {{ __('I agree with the ') }} <a href="#">{{ __('terms and conditions') }}</a>
            </label>
        </div>

        <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-success btn-round">{{ __('Submit Application') }}</button>
        </div>
        </form>

    </div>
</div>