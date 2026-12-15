@can('workflow-access')
@extends('layouts.app', ['activePage' => 'attended-appeal-application', 'menuParent' => 'attended-appeal-application', 'titlePage' => __(' Appeal Application')])
@section('content')
    <div class="content mt-4">


        <div class="container-fluid">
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
                                <a class="nav-link   fa fa-users" data-toggle="tab" href="#link2" role="tablist">
                                    Workflows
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

                            <div class="tab-pane " id="link1">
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

                            <div class="tab-pane"  id="link2">
                                <div class="col-md-12" id="accordion" role="tablist">
                                    <div class="card card-collapse">
                                        <div class="card-header" role="tab" id="headingOne">
                                            <h5 class="mb-0 ml-3">
                                                <a data-toggle="collapse"  href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                                    <span class="badge badge-success">New appeal workflow </span>
                                                    <i class="material-icons">keyboard_arrow_down</i>
                                                </a>
                                            </h5>
                                        </div>

                                        <div id="collapseOne" class="collapse " role="tabpanel" aria-labelledby="headingOne" data-parent="#accordion">
                                            <div class="card-body">
                                                <div class="col-md-12">
                                                    <?php
                                                    $i=0?>
                                                    <ul class="timeline timeline-simple">
                                                        @foreach($new_workflow as $minute)
                                                            <?php
                                                            ++$i;
                                                            $sender=\App\User::where('id',$minute->sender_id)->first();
                                                            $receiver=\App\User::where('id',$minute->receiver_id)->first();
                                                            ?>
                                                            <li class="timeline-inverted">
                                                                <div class="timeline-badge info">
                                                                    <i class="fa fa-user"></i>
                                                                </div>
                                                                <div class="timeline-panel">
                                                                    <div class="timeline-heading">
                                                                        <span class="badge badge-pill badge-info">{{$sender->first_name.' '.$sender->last_name.' ('.$sender->role()->first()->name.') '}}</span>
                                                                    </div>
                                                                    <div class="timeline-body">
                                                                        <p>{{$minute->minute}}</p>
                                                                        <p>To: {{$receiver->first_name.' '.$receiver->last_name}}</p>
                                                                        <h6>
                                                                            <i class="ti-time"></i>Date: {{strtolower(date('d-m-Y H:i:s',strtotime($minute->created_at)))}} @if($minute->reply=="yes")<span class="material-icons" style="color:darkblue;size:100px">reply</span>@endif<br>
                                                                            @if(!is_null($minute->deadline))
                                                                                <i class="badge badge-secondary pull-right"> Deadline: {{!is_null($minute->deadline)?date('d-m-Y',strtotime($minute->deadline)):''}}</i>
                                                                            @endif
                                                                        </h6>

                                                                    </div>
                                                                </div>
                                                            </li>
                                                        @endforeach
                                                    </ul>

                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-12" id="accordion" role="tablist">
                                    <div class="card card-collapse">
                                        <div class="card-header" role="tab" id="headingTwo">
                                            <h5 class="mb-0 ml-3">
                                                <a data-toggle="collapse" href="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                                                    <span class="badge badge-success"> Panel/External Guidance workflow </span>
                                                    <i class="material-icons">keyboard_arrow_down</i>
                                                </a>
                                            </h5>
                                        </div>

                                        <div id="collapseTwo" class="collapse " role="tabpanel" aria-labelledby="headingOne" data-parent="#accordion">
                                            <div class="card-body">
                                                <div class="col-md-12">

                                                    <?php
                                                    $i=0?>

                                                    @if(!empty($panel_workflow))
                                                    <ul class="timeline timeline-simple">
                                                        @foreach($panel_workflow as $minute)

                                                            <?php
                                                            ++$i;
                                                            $sender=\App\User::where('id',$minute->sender_id)->first();
                                                            $receiver=\App\User::where('id',$minute->receiver_id)->first();
                                                            ?>
                                                            <li class="timeline-inverted">
                                                                <div class="timeline-badge info">
                                                                    <i class="fa fa-user"></i>
                                                                </div>

                                                                <div class="timeline-panel col-md-5">
                                                                    <h6 class="text-info">SUMMARY</h6><hr>
                                                                    @if(\App\Models\PanelistMember::where('appeal_application_id',$application_id)->exists() && $minute->category=="panel")
                                                                        <p><b>Panelist Members:</b></p>
                                                                        <table class="table table-bordered" style="border: 1px solid black;">
                                                                            <thead class="table-info">

                                                                            <th>
                                                                                SN
                                                                            </th>
                                                                            <th>
                                                                                Full Name
                                                                            </th>
                                                                            <th>
                                                                                Designation
                                                                            </th>
                                                                            <th>
                                                                                Institution Name
                                                                            </th>
                                                                            </thead>
                                                                            <?php
                                                                            $panelist=\App\Models\PanelistMember::where('appeal_application_id',$application_id)->get();
                                                                            $sn=0;
                                                                            ?>

                                                                            @foreach($panelist as $member)
                                                                                <?php
                                                                                ++$sn;
                                                                                ?>
                                                                                <tr>

                                                                                    <td>{{$sn}}</td>
                                                                                    <td>{{$member->full_name}}</td>
                                                                                    <td>{{$member->designation}}</td>
                                                                                    <td>{{$member->institution}}</td>
                                                                                </tr>
                                                                            @endforeach
                                                                        </table>
                                                                        </p>
                                                                    @endif
                                                                    @if(\App\Models\SummaryReport::where('appeal_application_id',$application_id)->where('requirement_type','Guidance')->exists() && $minute->category=="panel")
                                                                        <p class="fa fa-home"> <b>Guiding Institution Name</b>: {{\App\Models\SummaryReport::where('appeal_application_id',$application_id)->first()->institution_name}}</p>
                                                                        <hr>
                                                                    @endif

                                                                    @if(\App\Models\SummaryReport::where('appeal_application_id',$application_id)->exists() && $minute->category=="panel")
                                                                        <p class="fa fa-edit"> <b>Reason(s) for requiring Panel/External guidance</b></p>

                                                                        <ul> <li>{{\App\Models\SummaryReport::where('appeal_application_id',$application_id)->first()->reasons_for_requiring}}</li></ul>
                                                                        <hr>
                                                                    @endif

                                                                    @if(\App\Models\SummaryReport::where('appeal_application_id',$application_id)->exists() && $minute->category=="panel")
                                                                        <p class="fa fa-book"> <b>Claim Appeal Summary</b></p>
                                                                        <ul> <li>{{\App\Models\SummaryReport::where('appeal_application_id',$application_id)->first()->claim_appeal_summary}}</li></ul>
                                                                        <hr>
                                                                    @endif
                                                                </div>
                                                                <div class="timeline-panel col-md-5">
                                                                    <div class="timeline-heading">
                                                                        <span class="badge badge-pill badge-info">{{$sender->first_name.' '.$sender->last_name.' ('.$sender->role()->first()->name.') '}}</span>
                                                                    </div>
                                                                    <div class="timeline-body">
                                                                        <p>{{$minute->minute}}</p>
                                                                        <p>To: {{$receiver->first_name.' '.$receiver->last_name}}</p>
                                                                        <h6>
                                                                            <i class="ti-time"></i>Date: {{strtolower(date('d-m-Y H:i:s',strtotime($minute->created_at)))}} @if($minute->reply=="yes")<span class="material-icons" style="color:darkblue;size:100px">reply</span>@endif<br>
                                                                            @if(!is_null($minute->deadline))
                                                                                <i class="badge badge-secondary pull-right"> Deadline: {{!is_null($minute->deadline)?date('d-m-Y',strtotime($minute->deadline)):''}}</i>
                                                                            @endif
                                                                        </h6>
                                                                        <hr>



                                                                    </div>
                                                                </div>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                        @endif
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="col-md-12" id="accordion" role="tablist">
                                    <div class="card card-collapse">
                                        <div class="card-header" role="tab" id="headingOne">
                                            <h5 class="mb-0 ml-3">
                                                <a data-toggle="collapse" href="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                                    <span class="badge badge-success"> Recommendation workflow </span>
                                                    <i class="material-icons">keyboard_arrow_down</i>
                                                </a>
                                            </h5>
                                        </div>

                                        <div id="collapse1" class="collapse " role="tabpanel" aria-labelledby="headingOne" data-parent="#accordion">
                                            <div class="card-body">
                                                <div class="col-md-12">

                                                    <?php
                                                    $i=0?>

                                                    <ul class="timeline timeline-simple">
                                                        @foreach($recommendation_workflow as $minute)

                                                            <?php
                                                            ++$i;
                                                            $sender=\App\User::where('id',$minute->sender_id)->first();
                                                            $receiver=\App\User::where('id',$minute->receiver_id)->first();
                                                            ?>
                                                            <li class="timeline-inverted">
                                                                <div class="timeline-badge info">
                                                                    <i class="fa fa-user"></i>
                                                                </div>
                                                                <div class="timeline-panel col-md-5">
                                                                    <h6 class="text-info">SUMMARY</h6><hr>
                                                                    @if(\App\Models\AppealRecommendation::where('appeal_application_id',$application_id)->exists() && $minute->category=="recommendation")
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
                                                                    @if(\App\Models\AppealImplication::where('appeal_application_id',$application_id)->exists() && $minute->category=="recommendation")
                                                                        <p class="fa fa-bar-chart"><b> Appeal Implication:</b></p>
                                                                        <p>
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
                                                                        </p>
                                                                    @endif
                                                                </div>

                                                                <div class="timeline-panel col-md-5">
                                                                    <div class="timeline-heading">
                                                                        <span class="badge badge-pill badge-info">{{$sender->first_name.' '.$sender->last_name.' ('.$sender->role()->first()->name.') '}}</span>
                                                                    </div>
                                                                    <div class="timeline-body">
                                                                        <p> {{$minute->minute}}</p>
                                                                        <p>To: {{$receiver->first_name.' '.$receiver->last_name}}</p>
                                                                        <h6>
                                                                            <i class="ti-time"></i>Date: {{strtolower(date('d-m-Y H:i:s',strtotime($minute->created_at)))}} @if($minute->reply=="yes")<span class="material-icons" style="color:darkblue;size:100px">reply</span>@endif<br>
                                                                            @if(!is_null($minute->deadline))
                                                                                <i class="badge badge-secondary pull-right"> Deadline: {{!is_null($minute->deadline)?date('d-m-Y',strtotime($minute->deadline)):''}}</i>
                                                                            @endif
                                                                        </h6>
                                                                        <hr>


                                                                    </div>
                                                                </div>

                                                            </li>
                                                        @endforeach
                                                    </ul>

                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </div>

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
@push('js')
@endpush
@else
    @component('errors.unauthorized')
    @endcomponent
@endcan
