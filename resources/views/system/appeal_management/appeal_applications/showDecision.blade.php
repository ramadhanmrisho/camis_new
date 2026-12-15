@can('workflow-access')
@extends('layouts.app', ['activePage' => 'attended-appeal-application', 'menuParent' => 'attended-appeal-application', 'titlePage' => __(' Appeal Application')])
@section('content')
    <div class="content mt-4">
        <div classs="container-fluid">
            <div class="col-md-12">
                <div class="card ">
                    <div class="card-body ">
                        <ul class="nav nav-pills nav-pills-warning" role="tablist">
                            <li class="nav-item" >

                                <a class="nav-link active fa fa-edit" data-toggle="tab" href="#link1" role="tablist">
                                    WCC 6 Form
                                </a>

                            </li>

                            <li class="nav-item">
                                <a class="nav-link  fa fa-folder-open-o" data-toggle="tab" href="#link3" role="tablist">
                                    Document Centre
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link fa fa-gavel" data-toggle="tab" href="#link4" role="tablist">
                                    Appeal Checklist
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link fa fa-gavel" data-toggle="tab" href="#link5" role="tablist">
                                    Appeal Compensation  Summary
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content tab-space">

                            <div class="tab-pane active" id="link1">
                                <div class="row">
                                    <div class="col-md-6"><iframe src ="{{ route('wcc6',['id'=>$application_id]) }}" width="455px" height="650px"></iframe></div>
                                    <div class="col-md-6">
                                        <div class="card">
                                            <h4 class="btn btn-info btn-pills card-title "> Applicant Details</h4>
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
                                                            First Name
                                                        </td>
                                                        <td>
                                                            {{$applicant->first_name}}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            Middle Name
                                                        </td>
                                                        <td>
                                                            {{$applicant->middle_name}}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            Last Name
                                                        </td>
                                                        <td>
                                                            {{$applicant->last_name}}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            Phone Number
                                                        </td>
                                                        <td>
                                                            {{$applicant->phone_number}}
                                                        </td>
                                                    </tr>

                                                    <tr>

                                                        <td>
                                                            Region
                                                        </td>
                                                        <td>
                                                            {{$applicant->region_id}}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>
                                                            District
                                                        </td>
                                                        <td>
                                                            {{$applicant->district_id}}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            Physical Address
                                                        </td>
                                                        <td>
                                                            {{$applicant->physical_address}}
                                                        </td>
                                                    </tr>

                                                    <tr><td class="table-info text-center" colspan="2" style="border: 1px solid black;">Benefit Details</td></tr>
                                                    <tr>
                                                        <td>
                                                            {{\App\Models\BenefitType::where('id',$selected_benefit_type)->first()->name}}
                                                        </td>
                                                        <td>
                                                            <table class="table table-borderless">
                                                                <tr>
                                                                    @foreach($selected_subject_matters as $subject)
                                                                        <td>{{\App\Models\SubjectMatter::where('id',$subject->subject_matter_id)->first()->name}}</td>
                                                                    @endforeach</tr>
                                                            </table>
                                                        </td>

                                                    </tr>
                                                    </tbody>
                                                </table>

                                            </div>

                                        </div>
                                    </div>
                                </div>
                                @if($has_representative)
                                    <div class="col-md-6 pull-right">
                                        <div class="card">
                                            <h4 class="btn btn-info btn-pills card-title "> Representative Details</h4>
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
                                                            First Name
                                                        </td>
                                                        <td>
                                                            {{$representative->first_name}}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            Last Name
                                                        </td>
                                                        <td>
                                                            {{$representative->last_name}}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>
                                                            Phone Number
                                                        </td>
                                                        <td>
                                                            {{$representative->phone_number}}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            Region
                                                        </td>
                                                        <td>
                                                            {{\App\Region::where('id',$representative->region_id)->first()->name}}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>
                                                            District
                                                        </td>
                                                        <td>
                                                            {{\App\District::where('id',$representative->district_id)->first()->name}}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            Physical Address
                                                        </td>
                                                        <td>
                                                            {{$representative->physical_address}}
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </div>
                                @endif
                            </div>


                            <div class="tab-pane " id="link3">

                                <br>
                                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                    <table class="table table-hover table-striped table-bordered">
                                        <?php
                                        $n=0;
                                        ?>
                                        <thead class="table-info">
                                        <th>
                                            S/N
                                        </th>
                                        <th>
                                            Document Name
                                        </th>
                                        <th>
                                            Uploaded By
                                        </th>
                                        <th>
                                            Action
                                        </th>
                                        </thead>
                                        @foreach($attachments as $attachment)
                                            <tr>
                                                <td>{{++$n}}.</td>
                                                <td style="padding-left: 7px"> {{strtoupper($attachment->attachmentTypes->name)}}</td>
                                                <td style="padding-left: 7px"> {{strtoupper(!empty($attachment->created_by)?\App\User::where('id',$attachment->created_by)->first()->last_name:'Applicant')}}</td>
                                                <td>
                                                    <a data-toggle="modal" data-target="#attachment_modal-{{$attachment->attachment_type_id}}" href=""  class="btn btn-outline-primary border border-primary rounded">
                                                        View
                                                    </a>
                                                    <!-- iframe Modal-->
                                                    <div class="modal fade" id="attachment_modal-{{$attachment->attachment_type_id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">

                                                                <div class="float-center"><iframe src ="{{URL::to(asset('storage/Attachments/'.$attachment->path))}}" width="550px" height="550px"></iframe></div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <!-- End iframe Modal-->

                                                    <a href="{{URL::to(asset('storage/Attachments/'.$attachment->path))}}" target="_blank" class="btn btn-outline-primary border border-primary rounded">
                                                        View on browser
                                                    </a>
                                                </td>

                                            </tr>
                                        @endforeach

                                    </table>

                                </div>

                            </div>

                            <div class="tab-pane" id="link4">
                                <div class="col-md-12">
                                    <div class="card">

                                        <h4 class="btn btn-info btn-pills card-title "> Appeal Checklist</h4>
                                        <div class="card-body table-full-width  table-responsive" style="border:solid black 1px">
                                            <br>

                                            <table class="table table-bordered" style="border: 1px solid black;">
                                                <thead class="table-info" style="border: 1px solid black;">
                                                <th style="border: 1px solid black;">
                                                    Region
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    District
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    Physical Address
                                                </th>
                                                <th style="border: 1px solid black;">
                                                    Benefit Type
                                                </th>
                                                <th rowspan="2" style="border: 1px solid black;">
                                                    Subject Matters
                                                </th>
                                                </thead>
                                                <tbody>

                                                <tr>
                                                    <td>
                                                        {{\App\Region::where('id',$appeal_checklist->region_id)->first()->name}}
                                                    </td>
                                                    <td>
                                                        {{\App\District::where('id',$appeal_checklist->district_id)->first()->name}}
                                                    </td>
                                                    <td>
                                                        {{$appeal_checklist->physical_address}}
                                                    </td>
                                                    <td>
                                                        {{\App\Models\BenefitType::where('id',$selected_benefit_type)->first()->name}}
                                                    </td>
                                                    <td>
                                                        <table class="table table-borderless">
                                                            <tr>
                                                                @foreach($selected_subject_matters as $subject)
                                                                    <td>{{\App\Models\SubjectMatter::where('id',$subject->subject_matter_id)->first()->name}}</td>
                                                                @endforeach</tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane" id="link5">
                                @if(\App\Models\AppealImplication::where('appeal_application_id',$application_id)->exists())
                                    <p class="fa fa-bar-chart"><b> Appeal Implication:</b></p>

                                    <h5>Benefit Type: {{\App\Models\BenefitType::where('id',$selected_benefit_type)->first()->name}}</h5>
                                    <table class="table table-bordered" style="border: 1px solid black;">
                                        <thead class="table-info">
                                        <th>
                                            SN
                                        </th>
                                        <th>
                                            Subject Matter
                                        </th>
                                        <th>
                                            Value
                                        </th>
                                        <th>
                                            Implication
                                        </th>
                                        </thead>
                                        <?php
                                        $sn=0;
                                        ?>

                                        @foreach($appeal_implication as $implication)
                                            <?php
                                            ++$sn;
                                            ?>
                                            <tr>
                                                <td>{{$sn}}</td>
                                                <td>{{\App\Models\SubjectMatter::where('id',$implication->subject_matter_id)->first()->name}}</td>
                                                <td>{{$implication->subject_matter_value}}</td>
                                                <td>{{$implication->implication}}</td>
                                            </tr>
                                        @endforeach
                                    </table>
                                @endif
                                     <br>

                                    <h6 class="text-info fa fa-edit"> APPEAL RECOMMENDATION SUMMARY</h6><hr>
                                    @if(\App\Models\AppealRecommendation::where('appeal_application_id',$application_id)->exists())
                                        <p class="fa fa-tags mt-3"> <b>Claim Appeal Summary</b></p>
                                        <ul><li>{{\App\Models\AppealRecommendation::where('appeal_application_id',$application_id)->first()->summary_of_appeal}}</li></ul>
                                        <hr>
                                        <p class="fa fa-edit"> <b>Observation Summary</b></p>
                                        <ul> <li>{{\App\Models\AppealRecommendation::where('appeal_application_id',$application_id)->first()->summary_of_observation}}</li></ul>
                                        <hr>
                                        <p class="fa fa-gavel"> <b>Recommendation Summary</b></p>
                                        <ul> <li>{{\App\Models\AppealRecommendation::where('appeal_application_id',$application_id)->first()->summary_of_recommendation}}</li></ul>
                                        <hr>
                                    @endif

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@else
    @component('errors.unauthorized')
    @endcomponent
@endcan
