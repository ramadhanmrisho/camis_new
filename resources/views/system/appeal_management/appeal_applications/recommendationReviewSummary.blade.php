@if ($message)
    <div class="alert alert-warning" role="status">{{ $message }}</div>
@else
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <h4 class="btn btn-info btn-pills card-title ">Claim Compensation Summary</h4>
            <div class="card-body   table-responsive" style="border:solid black 1px">
                <table class="table table-bordered"  style="border: 1px solid black;">
                    <thead class="table-info" style="border: 1px solid black;">
                    <th class="text-center" style="border: 1px solid black;" colspan="2">
                        Decision Summary
                    </th>
                    </thead>
                    <tbody>
                    @if(!empty($review_general_information['claim_number']))
                        <tr>
                            <td>
                                Claim Number
                            </td>
                            <td>
                                {{ $review_general_information['claim_number'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    <tr>
                        <td>
                            Benefit Type
                        </td>
                        <td>
                            {{ $compensation_summary['benefit_type'] ?? '—' }}
                        </td>
                    </tr>

                    @if(!empty($compensation_summary['desicion_type']))
                        <tr>
                            <td>
                                Decision Type
                            </td>
                            <td>
                                {{ $compensation_summary['desicion_type'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($compensation_summary['old_award_date']))
                        <tr>
                            <td>
                                Award Date
                            </td>
                            <td>
                                {{ $compensation_summary['old_award_date'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($compensation_summary['old_letter_reference']))
                        <tr>
                            <td>
                                Reference Letter
                            </td>
                            <td>
                                {{ $compensation_summary['old_letter_reference'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($compensation_summary['old_gme']))
                        <tr>
                            <td>
                                Gross Monthly Earning
                            </td>
                            <td>
                                {{ $compensation_summary['old_gme'] ?? '—' }}
                            </td>
                        </tr>
                    @endif

                    @if(!empty($compensation_summary['old_ed']))
                        <tr>

                            <td>
                                Days Exempted from Duty[ED]
                            </td>
                            <td>
                                {{ $compensation_summary['old_ed'] ?? '—' }}
                            </td>
                        </tr>
                    @endif

                    @if(!empty($compensation_summary['old_ld']))
                        <tr>
                            <td>
                                Days spent on light Duties [LD]
                            </td>
                            <td>
                                {{ $compensation_summary['old_ld'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($compensation_summary['old_rate']))
                        <tr>
                            <td>
                                Disability rate
                            </td>
                            <td>
                                {{ $compensation_summary['old_rate'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($compensation_summary['old_mmi_date']))
                        <tr>
                            <td>
                                Maximum Medical Improvement date [MMI]
                            </td>
                            <td>
                                {{ $compensation_summary['old_mmi_date'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($compensation_summary['old_compensation_amount']))
                        <tr>
                            <td>
                                Compensation Amount
                            </td>
                            <td>
                                {{ $compensation_summary['old_compensation_amount'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    </tbody>
                </table>

            </div>

        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <h4 class="btn btn-info btn-pills card-title ">Review Compensation Summary</h4>
            <div class="card-body   table-responsive" style="border:solid black 1px">
                <table class="table table-bordered"  style="border: 1px solid black;">
                    <thead class="table-info" style="border: 1px solid black;">
                    <th class="text-center" style="border: 1px solid black;" colspan="2">
                        Decision Summary
                    </th>
                    </thead>
                    <tbody>

                    <tr>
                        <td>
                            Review Number
                        </td>
                        <td>
                            {{ $review_decision_summary['review_no'] ?? '—' }}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Claimant
                        </td>
                        <td>
                            {{ $review_decision_summary['review_claimant'] ?? '—' }}
                        </td>
                    </tr>
                    @if(!empty($review_decision_summary['review_application_date']))
                        <tr>
                            <td>
                                Review Application Date
                            </td>
                            <td>
                                {{ $review_decision_summary['review_application_date'] ?? '—' }}
                            </td>
                        </tr>
                    @endif

                    @if(!empty($review_decision_summary['review_receipt_date']))
                        <tr>
                            <td>
                                Receipt Date at WCF
                            </td>
                            <td>
                                {{ $review_decision_summary['review_receipt_date'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($review_decision_summary['review_hearing']))
                        <tr>
                            <td>
                                Hearing Date
                            </td>
                            <td>
                                {{ $review_decision_summary['review_hearing'] ?? '—' }}
                            </td>
                        </tr>
                    @endif

                    @if(!empty($review_decision_summary['review_implication']))
                        <tr>

                            <td>
                                Implication
                            </td>
                            <td>
                                {{ $review_decision_summary['review_implication'] ?? '—' }}
                            </td>
                        </tr>
                    @endif

                    @if(!empty($review_decision_summary['new_compensation_amount']))
                        <tr>
                            <td>
                                Compensation Amount
                            </td>
                            <td>
                                {{ $review_decision_summary['new_compensation_amount'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($review_decision_summary['reviewed_gme']))
                        <tr>
                            <td>
                                Gross Monthly Earning
                            </td>
                            <td>
                                {{ $review_decision_summary['reviewed_gme'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($review_decision_summary['reviewed_ed']))
                        <tr>
                            <td>
                                Days Exempted from Duty[ED]
                            </td>
                            <td>
                                {{ $review_decision_summary['reviewed_ed'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($review_decision_summary['reviewed_ld']))
                        <tr>
                            <td>
                                Days spent on light Duties [LD]
                            </td>
                            <td>
                                {{ $review_decision_summary['reviewed_ld'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($review_decision_summary['reviewed_pd']))
                        <tr>
                            <td>
                                Permanent Disablement Amount
                            </td>
                            <td>
                                {{ $review_decision_summary['reviewed_pd'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($review_decision_summary['reviewed_mmi_date']))
                        <tr>
                            <td>
                                Maximum Medical Improvement date [MMI]
                            </td>
                            <td>
                                {{ $review_decision_summary['reviewed_mmi_date'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($review_decision_summary['new_award_letter_date']))
                        <tr>
                            <td>
                                Award Letter Date
                            </td>
                            <td>
                                {{ $review_decision_summary['new_award_letter_date'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($review_decision_summary['new_reference_no']))
                        <tr>
                            <td>
                                Letter Reference Number
                            </td>
                            <td>
                                {{ $review_decision_summary['new_reference_no'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    </tbody>
                </table>
            </div>

        </div>
    </div>


</div>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <h4 class="btn btn-info btn-pills card-title ">Incident Information</h4>
            <div class="card-body   table-responsive" style="border:solid black 1px">
                <table class="table table-bordered"  style="border: 1px solid black;">
                    <thead class="table-info" style="border: 1px solid black;">
                    <th class="text-center" style="border: 1px solid black;" colspan="2">
                        Incident Summary
                    </th>
                    </thead>
                    <tbody>

                    @if(!empty($incident_summary['incident_type']))
                        <tr>
                            <td>
                                Incident Type
                            </td>
                            <td>
                                {{ $incident_summary['incident_type'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($incident_summary['incident_date']))
                        <tr>
                            <td>
                                Incident Date
                            </td>
                            <td>
                                {{ $incident_summary['incident_date'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($incident_summary['incident_time']))
                        <tr>
                            <td>
                                Incident Time
                            </td>
                            <td>
                                {{ $incident_summary['incident_time'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($incident_summary['reporting_date']))
                        <tr>
                            <td>
                                Reporting Date
                            </td>
                            <td>
                                {{ $incident_summary['reporting_date'] ?? '—' }}
                            </td>
                        </tr>
                    @endif

                    @if(!empty($incident_summary['receipt_date']))
                        <tr>
                            <td>
                                Receipt Date
                            </td>
                            <td>
                                {{ $incident_summary['receipt_date'] ?? '—' }}
                            </td>
                        </tr>
                    @endif

                    @if(!empty($incident_summary['incident_place']))

                        <tr>
                            <td>
                                Incident Place
                            </td>
                            <td>
                                {{ $incident_summary['incident_place'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($incident_summary['body_part_injured']))
                        <tr>
                            <td>
                                Body Part Injured
                            </td>
                            <td>
                                {{ $incident_summary['body_part_injured'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($incident_summary['disease_name']))
                        <tr>
                            <td>
                                Disease Name
                            </td>
                            <td>
                                {{ $incident_summary['disease_name'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($incident_summary['injury_outcome']))
                        <tr>
                            <td>
                                Injury Outcome
                            </td>
                            <td>
                                {{ $incident_summary['injury_outcome'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    @if(!empty($incident_summary['incident_description']))
                        <tr>
                            <td>
                                Incident Description
                            </td>
                            <td>
                                {{ $incident_summary['incident_description'] ?? '—' }}
                            </td>
                        </tr>
                    @endif
                    </tbody>
                </table>

            </div>

        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <h4 class="btn btn-info btn-pills card-title ">General  Information</h4>
            <div class="card-body   table-responsive" style="border:solid black 1px">
                <table class="table table-bordered"  style="border: 1px solid black;">
                    <thead class="table-info" style="border: 1px solid black;">
                    <th class="text-center" style="border: 1px solid black;" colspan="2">
                        Personal Details
                    </th>
                    </thead>
                    <tbody>


                    <tr>
                        <td>
                            Full Name
                        </td>
                        <td>
                            {{ $review_general_information['employee_name'] ?? '—' }}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Employer
                        </td>
                        <td>
                            {{ $review_general_information['employer_name'] ?? '—' }}
                        </td>
                    </tr>
                    @if(!empty($review_general_information['employer_category']))
                        <tr>
                            <td>
                                Employer Category
                            </td>
                            <td>
                                {{ $review_general_information['employer_category'] ?? '—' }}
                            </td>
                        </tr>
                    @endif

                    <tr>
                        <td>
                            Gender
                        </td>
                        <td>
                            {{ $review_general_information['gender'] ?? '—' }}
                        </td>
                    </tr>

                    <tr>
                        <td>
                            Job Title
                        </td>
                        <td>
                            {{ $review_general_information['job_title'] ?? '—' }}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Phone Number
                        </td>
                        <td>
                            {{ $review_general_information['phone'] ?? '—' }}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Date of Birth
                        </td>
                        <td>
                            {{ $review_general_information['dob'] ?? '—' }}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Employee Region
                        </td>
                        <td>
                            {{ $review_general_information['employee_region'] ?? '—' }}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Employee District
                        </td>
                        <td>
                            {{ $review_general_information['employee_district'] ?? '—' }}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Physical  Address
                        </td>
                        <td>
                            {{ $review_general_information['physical_address'] ?? '—' }}
                        </td>
                    </tr>
                    </tbody>
                </table>

            </div>

        </div>
    </div>
</div>
@endif
