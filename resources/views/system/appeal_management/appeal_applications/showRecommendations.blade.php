@can('workflow-access')
@extends('layouts.app', ['activePage' => 'appeal-application', 'menuParent' => 'appeal-application', 'titlePage' => __('Appeal Application')])
@section('content')


    <div class="content mt-4">
        <div class="container-fluid">
            @if ($errors->recommendationForward->any())
                <div class="alert alert-danger" role="alert">{{ $errors->recommendationForward->first() }}</div>
            @endif
            <div class="col-md-12">
                <div class="card ">
                    <div class="card-body ">
                        <ul class="nav nav-pills nav-pills-warning" role="tablist">
                            @can('workflow-access')
                            <li class="nav-item">
                                <a class="nav-link active  fa fa-users" data-toggle="tab" href="#link2" role="tablist">
                                    Workflow
                                </a>
                            </li>
                            @endcan
                            <li class="nav-item" >

                                <a class="nav-link  fa fa-edit" data-toggle="tab" href="#link1" role="tablist">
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
                                    Review Compensation summary
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content tab-space">


                            <div class="tab-pane " id="link1">
                                <div class="row">
                                    <div class="col-md-6"><iframe title="WCC-6 form" data-preview-src="{{ route('wcc6', ['id' => $application_id]) }}" width="455px" height="650px"></iframe></div>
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
                                                            {{ $selected_benefit_name ?? '—' }}
                                                        </td>
                                                        <td>
                                                            <table class="table table-borderless">
                                                                <tr>
                                                                    @foreach($selected_subject_matters as $subject)
                                                                        <td>{{ $subjectNames[$subject->subject_matter_id] ?? '—' }}</td>
                                                                    @endforeach

                                                                </tr>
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
                                                            {{ $regions[$representative->region_id ?? null] ?? '—' }}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>
                                                            District
                                                        </td>
                                                        <td>
                                                            {{ $districts[$representative->district_id ?? null] ?? '—' }}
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


                            @can('workflow-access')
                            <div class="tab-pane active"  id="link2">

                                <div class="col-md-12">

                                    <?php
                                    $i=0?>

                                    <ul class="timeline timeline-simple">
                                        @foreach($workflow as $minute)

                                            <?php
                                            ++$i;
                                            $sender = $minute->sender;
                                            $receiver = $minute->receiver;
                                            ?>
                                            <li class="timeline-inverted">
                                                <div class="timeline-badge info">
                                                    <i class="fa fa-user"></i>
                                                </div>
                                                @if($last_id==$minute->id)
                                                <div class="timeline-panel col-md-5">
                                                    <h6 class="text-info">SUMMARY</h6><hr>
                                                    @if($recommendationSummary && $minute->category=="recommendation")
                                                        <p class="fa fa-tags mt-3"> <b>Claim Appeal Summary</b></p>
                                                        <ul><li>{{$recommendationSummary->summary_of_appeal}}</li></ul>
                                                        <hr>
                                                        <p class="fa fa-edit"> <b>Observation Summary</b></p>
                                                        <ul> <li>{{$recommendationSummary->summary_of_observation}}</li></ul>
                                                        <hr>
                                                        <p class="fa fa-gavel"> <b>Recommendation Summary</b></p>
                                                        <ul> <li>{{$recommendationSummary->summary_of_recommendation}}</li></ul>
                                                        <hr>
                                                    @endif
                                                    @if($appeal_implication->isNotEmpty() && $minute->category=="recommendation")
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
                                                                    <td>{{ $subjectNames[$implication->subject_matter_id] ?? '—' }}</td>

                                                                    <td>{{$implication->subject_matter_value}}</td>
                                                                    <td>{{$implication->implication}}</td>
                                                                </tr>
                                                            @endforeach
                                                        </table>
                                                        </p>
                                                    @endif
                                                </div>
                                                @endif
                                                @if($minute->id==$last_id)
                                                    <div class="timeline-panel col-md-5 pull-left">
                                                        @else
                                                            <div class="timeline-panel col-md-12">
                                                                @endif
                                                    <div class="timeline-heading">
                                                        <span class="badge badge-pill badge-info">{{$sender->first_name.' '.$sender->last_name.' ('.($sender->role->name ?? '—').') '}}</span>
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

                                                        @if((\Illuminate\Support\Facades\Auth::id()===$has_assigned||\Illuminate\Support\Facades\Auth::id()===$has_assigned_to_recommend) && $last_id==$minute->id)
                                                            <div class="dropdown pull-left">
                                                                <button type="button" class="btn btn-round btn-success dropdown-toggle" data-toggle="dropdown">
                                                                    <i class="fa fa-edit"></i>
                                                                    <span class="caret"></span>
                                                                </button>
                                                                <ul class="dropdown-menu dropdown-menu-right col-md-12" role="menu" data-color="info">

                                                                    @if($minute->reply=="no")
{{--                                                                    <li>--}}
{{--                                                                        <a href="" ><span class="fa fa-mail-reply"> Reverse</span></a>--}}
{{--                                                                    </li>--}}
                                                                    @endif

                                                                        <?php
                                                                        $user=\Illuminate\Support\Facades\Auth::user();

                                                                        if($user->hasRole('Officer') && $minute->reply=="no"):
                                                                        ?>
{{--                                                                            <li>--}}
{{--                                                                                <a href="" data-toggle="modal" data-target="#update_recommendation"><span class="fa fa-edit">Add Recommendation</span></a>--}}
{{--                                                                            </li>--}}

                                                                        <li>
                                                                            <a href="{{route('implement_decision',['id'=>$application_id])}}" ><span class="fa fa-pencil">Recommend</span></a>
                                                                        </li>
                                                                        <?php endif;?>

                                                                        <?php
                                                                        $user=\Illuminate\Support\Facades\Auth::user();

                                                                        if($user->hasRole('Officer') && $minute->reply=="yes"):
                                                                        ?>
                                                                        <li>
                                                                            <a href="" data-toggle="modal" data-target="#update_recommendation"><span class="fa fa-edit">Update Recommendation</span></a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="#here" data-toggle="modal" data-target="#replyForm"><span class="fa fa-mail-reply"> Reply</span></a>
                                                                        </li>


                                                                        <?php endif;?>



                                                                        <?php


                                                                        if($user->hasRole('DSS') && $minute->reply=="no"):
                                                                        ?>


                                                                        <li>
                                                                            <a href="#here" data-toggle="modal" data-target="#reverseForm"><span class="fa fa-mail-reply"> Reverse</span></a>
                                                                        </li>

                                                                            <li>
                                                                                <a href="" data-toggle="modal" data-target="#recommend_to_ps"><span class="fa fa-edit"> Forward to PS</span></a>
                                                                            </li>
                                                                        <?php endif;?>

                                                                        <?php


                                                                        if($user->hasRole('DSS') && $minute->reply=="yes"):
                                                                        ?>
                                                                        <li>
                                                                            <a href="#here" data-toggle="modal" data-target="#replyForm"><span class="fa fa-mail-reply"> Reply</span></a>
                                                                        </li>
                                                                        <?php endif;?>





                                                                        <?php

                                                                        if($user->hasRole('Permanent Secretary') && $minute->reply=="no"):
                                                                        ?>
                                                                        <li>
                                                                            <a href="#here" data-toggle="modal" data-target="#reverseForm"><span class="fa fa-mail-reply"> Reverse</span></a>
                                                                        </li>

                                                                            <li>
                                                                                <a href="" data-toggle="modal" data-target="#recommendation_to_minister"><span class="fa fa-edit"> Forward to Minister</span></a>
                                                                            </li>
                                                                        <?php endif;?>


                                                                        <?php

                                                                        if($user->hasRole('Permanent Secretary') && $minute->reply=="yes"):
                                                                        ?>
                                                                        <li>
                                                                            <a href="#here" data-toggle="modal" data-target="#replyForm"><span class="fa fa-mail-reply"> Reply</span></a>
                                                                        </li>
                                                                        <?php endif;?>


                                                                        <?php
                                                                        if($user->hasRole('Minister') && $minute->reply=="no"):
                                                                        ?>
                                                                        <li>
                                                                            <a href="#here" data-toggle="modal" data-target="#reverseForm"><span class="fa fa-mail-reply"> Reverse</span></a>
                                                                        </li>
                                                                            <li>
                                                                                <a href="{{route('approveRecommendation',['id'=>$application_id])}}" data-confirm="{{ __('Are you sure you want to approve?') }}"><span class="fa fa-check"> Approve</span></a>
                                                                            </li>

                                                                            <li>
                                                                                <a href="" data-toggle="modal" data-target="#decline"><span class="fa fa-close"> Decline</span></a>
                                                                            </li>
                                                                        <?php endif;?>



                                                                </ul>
                                                            </div>
                                                        @endif

                                                    </div>
                                                </div>

                                            </li>
                                        @endforeach
                                    </ul>

                                </div>
                            </div>
                            @endcan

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
                                                <td style="padding-left: 7px"> {{ strtoupper($attachment->attachmentTypes->name ?? 'Document') }}</td>
                                                <td style="padding-left: 7px"> {{ $attachment->uploader->last_name ?? ($attachment->uploaded_by === 'client' ? 'Applicant' : 'Uploader unavailable') }}</td>
                                                <td>
                                                    <a data-toggle="modal" data-target="#attachment_modal-{{$attachment->id}}" href=""  class="btn btn-outline-primary border border-primary rounded">
                                                        View
                                                    </a>
                                                    <!-- iframe Modal-->
                                                    <div class="modal fade" id="attachment_modal-{{$attachment->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">

                                                                <div class="float-center"><iframe title="Document preview" data-preview-src="{{ asset('storage/Attachments/' . rawurlencode($attachment->path)) }}" width="550px" height="550px"></iframe></div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <!-- End iframe Modal-->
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
                                                        {{ $regions[$appeal_checklist->region_id ?? null] ?? '—' }}
                                                    </td>
                                                    <td>
                                                        {{ $districts[$appeal_checklist->district_id ?? null] ?? '—' }}
                                                    </td>
                                                    <td>
                                                        {{ $appeal_checklist->physical_address ?? '—' }}
                                                    </td>
                                                    <td>
                                                        {{ $selected_benefit_name ?? '—' }}
                                                    </td>
                                                    <td>
                                                        <table class="table table-borderless">
                                                            <tr>
                                                            <tr>
                                                                @foreach($selected_subject_matters as $subject)
                                                                    <td>{{ $subjectNames[$subject->subject_matter_id] ?? '—' }}</td>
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


                                <!-- API DETAILS-->
                                <div id="recommendation-review-summary" data-url="{{ route('recommendation.reviewSummary', ['id' => $application_id]) }}"
                                     role="status" aria-live="polite">
                                    <p class="text-muted mb-0">Loading review summary…</p>
                                </div>


                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Task as Modal -->
        <div class="modal fade" id="exampleModalLong" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header card-header card-header-info card-header-icon">
                        <h5 class="modal-title" id="exampleModalLongTitle">Minute</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <form class=""  method="POST"  action="{{route('minister_assignment',['id'=>$application_id])}}" enctype="multipart/form-data">
                            @csrf
                            <div class="input-group">
                                <div class="input-group-prepend">
                              <span class="input-group-text">
                                  <i class="fa fa-user"></i>
                              </span>
                                </div>
                                <select class="selectpicker col-md-10" id="receiver_id" data-style="select-with-transition" name="receiver_id" title="Select Staff" data-size="10" data-color="info">
                                    @foreach($staffs as $staff)
                                        <option data-color="info" value="{{$staff->id}}">  {{$staff->first_name}} {{$staff->last_name}}</option>
                                    @endforeach
                                </select>

                            </div>
                            <div class="form-group ml-3 mt-4">
                                <h6><span class="fa fa-edit" style="color:deepskyblue">Message</span></h6>

                                <textarea class="form-group" name="minute" id="message" rows=4"></textarea>
                            </div>

                            <div class="form-group ml-3 mt-4">
                                <label for="receipt_date" style="color:deepskyblue">Deadline<b style="color: red">*</b></label>
                                <input type="text" class="form-control datepicker"  id="deadline" required  name="deadline">
                            </div>

                            <div class="text-center mt-4">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-info">Submit</button>
                            </div>
                        </form>

                    </div>


                </div>

            </div>
        </div>
        <!-- End Task assignment Modal -->

        <!-- Reverse Modal-->
        <div class="modal fade" id="reverseForm" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header card-header card-header-info card-header-icon">
                        <h5 class="modal-title" id="exampleModalLongTitle">Reverse for Clarification</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <form class=""  method="POST"  action="{{route('reverseRecommendation',['id'=>$application_id])}}" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group ml-3 mt-4">
                                <h6><span class="fa fa-edit" style="color:deepskyblue">Message</span></h6>

                                <textarea class="form-group required" name="reply_message" id="reply_message" rows=4"></textarea>
                            </div>
                            <div class="text-center mt-4">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-info" data-confirm="{{ __('Are you sure you want to submit?') }}" >Submit</button>
                            </div>
                        </form>

                    </div>


                </div>

            </div>
        </div>
        <!-- End Reverse Modal-->

        <!-- Reply Modal-->
        <div class="modal fade" id="replyForm" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header card-header card-header-info card-header-icon">
                        <h5 class="modal-title" id="exampleModalLongTitle">Reply Message</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <form class=""  method="POST"  action="{{route('replyRecommendation',['id'=>$application_id])}}" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group ml-3 mt-4">
                                <h6><span class="fa fa-edit" style="color:deepskyblue">Message</span></h6>

                                <textarea class="form-group required" name="reply_message" id="reverse_message" rows=4"></textarea>
                            </div>
                            <div class="text-center mt-4">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-info" data-confirm="{{ __('Are you sure you want to submit?') }}" >Submit</button>
                            </div>
                        </form>

                    </div>


                </div>

            </div>
        </div>
        <!-- End Reply Modal-->



        <!-- Decision Modal-->
        <div class="modal fade" id="DecisionForm" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header card-header card-header-info card-header-icon">
                        <h5 class="modal-title" id="exampleModalLongTitle">Reply Message</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <form class=""  method="POST"  action="{{route('reply_requestDoc',['id'=>$application_id])}}" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group ml-3 mt-4">
                                <h6><span class="fa fa-edit" style="color:deepskyblue">Message</span></h6>

                                <textarea class="form-group required" name="reply_message" id="reverse_message" rows=4"></textarea>
                            </div>
                            <div class="text-center mt-4">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-info" data-confirm="{{ __('Are you sure you want to submit?') }}" >Submit</button>
                            </div>
                        </form>

                    </div>


                </div>

            </div>
        </div>
        <!-- End Decision Modal-->

        <!-- General Task assignment Modal -->
        <div class="modal fade" id="assign_to" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header card-header card-header-info card-header-icon">
                        <h5 class="modal-title" id="exampleModalLongTitle">Minute</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <form class=""  method="POST"  action="{{route('assignToDSS',['id'=>$application_id])}}" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group ml-3 mt-4">
                                <h6><span class="fa fa-edit" style="color:deepskyblue">Minute</span></h6>

                                <textarea class="form-group" name="minute_to" id="minute_to" rows=4"></textarea>
                            </div>

                            <div class="form-group ml-3 mt-4">
                                <label for="receipt_date" style="color:deepskyblue">Deadline<b style="color: red">*</b></label>
                                <input type="text" class="form-control datepicker"  id="deadline" required  name="deadline">
                            </div>

                            <div class="text-center mt-4">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-info" data-confirm="{{ __('Are you sure you want to submit?') }}" >Submit</button>

                            </div>
                        </form>

                    </div>


                </div>

            </div>
        </div>
        <!-- End Task assignment Modal -->



        <!-- Update Recommendation Modal-->
        <div class="modal fade" id="update_recommendation" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header card-header card-header-info card-header-icon">
                        <h5 class="modal-title" id="update_recommendation">Add Recommendation</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form   method="POST"  action="{{route('update_recommendation',['id'=>$application_id])}}" enctype="multipart/form-data">
                            @csrf
                            <div class="col-md-12 mt-5">
                                <h4 class="card-title fa fa-pencil"> Recommendation Summary</h4>
                                @php
                                    $recommendation_summary=$recommendationSummary;
                                @endphp
                                <textarea  class="form-control"     name="summary_of_recommendation"> @if($recommendation_summary){{$recommendation_summary->summary_of_recommendation}} @endif</textarea>
                            </div>



                            <div class="text-center mt-4">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-info" data-confirm="{{ __('Are you sure you want to save?') }}" >Save</button>
                            </div>
                        </form>

                    </div>


                </div>

            </div>
        </div>
        <!-- End Update Summary Modal-->


        <!-- RECOMMEND TO PS-->
        <div class="modal fade" id="recommend_to_ps" tabindex="-1" role="dialog" aria-labelledby="recommend-to-ps-title" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header card-header card-header-info card-header-icon">
                        <h5 class="modal-title" id="recommend-to-ps-title">Minute</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <form method="POST" action="{{ route('recommendation_to_ps', ['id' => $application_id]) }}">
                            <input type="hidden" name="workflow_step_id" value="{{ $last_id }}">
                            @csrf

                            <div class="form-group ml-3 mt-4">
                                <h6><span class="fa fa-edit" style="color:deepskyblue">Minute</span></h6>

                                <textarea class="form-group required" name="recommended_message" id="recommended_message" rows="4">{{ is_string(old('recommended_message')) ? old('recommended_message') : '' }}</textarea>
                            </div>
                            <div class="text-center mt-4">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-info" data-confirm="{{ __('Forward this recommendation to the Permanent Secretary?') }}" >Forward</button>
                            </div>
                        </form>

                    </div>


                </div>

            </div>
        </div>
        <!-- END RECOMMEND TO PS-->


        <!-- RECOMMEND TO MINISTER-->
        <div class="modal fade" id="recommendation_to_minister" tabindex="-1" role="dialog" aria-labelledby="recommend-to-minister-title" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header card-header card-header-info card-header-icon">
                        <h5 class="modal-title" id="recommend-to-minister-title">Minute</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <form method="POST" action="{{ route('recommendation_to_minister', ['id' => $application_id]) }}">
                            <input type="hidden" name="workflow_step_id" value="{{ $last_id }}">
                            @csrf

                            <div class="form-group ml-3 mt-4">
                                <h6><span class="fa fa-edit" style="color:deepskyblue">Minute</span></h6>

                                <textarea class="form-group required" name="recommended_message_to_minister" id="recommended_message_to_minister" rows="4">{{ is_string(old('recommended_message_to_minister')) ? old('recommended_message_to_minister') : '' }}</textarea>
                            </div>
                            <div class="text-center mt-4">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-info" data-confirm="{{ __('Forward this recommendation to the Minister?') }}" data-loading="{{ __('Please wait…') }}">{{ __('Forward') }}</button>
                            </div>
                        </form>

                    </div>


                </div>

            </div>
        </div>
        <!-- END RECOMMEND TO MINISTER-->





        <!-- Minister Rejection Modal-->
        <div class="modal fade" id="decline" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header card-header card-header-info card-header-icon">
                        <h5 class="modal-title" id="exampleModalLongTitle">Reason</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <form class=""  method="POST"  action="{{route('declinePanel',['id'=>$application_id])}}" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group ml-3 mt-4">
                                <h6><span class="fa fa-edit" style="color:deepskyblue">Decline Reason</span></h6>

                                <textarea class="form-group required" name="decline_reason" id="decline_reason" rows=4"></textarea>
                            </div>
                            <div class="text-center mt-4">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-info" data-confirm="{{ __('Are you sure you want to submit?') }}" >Submit</button>
                            </div>
                        </form>

                    </div>


                </div>

            </div>
        </div>
        <!-- End  Modal-->

    </div>
@endsection



@push('js')

    <script>
        $(function () {
            const summary = $('#recommendation-review-summary');
            let loading = false;
            let loaded = false;

            function loadSummary() {
                if (loaded || loading) return;
                loading = true;
                summary.text('Loading review summary…').attr('aria-busy', 'true');
                $.ajax({url: summary.data('url'), dataType: 'html', timeout: 12000})
                    .done(function (html) {
                        summary.html(html);
                        loaded = true;
                    })
                    .fail(function () {
                        summary.empty().append(
                            $('<p class="text-muted">').text('Unable to load the review summary.'),
                            $('<button type="button" class="btn btn-sm btn-outline-info">').text('Retry').on('click', loadSummary)
                        );
                    })
                    .always(function () {
                        loading = false;
                        summary.removeAttr('aria-busy');
                    });
            }

            function loadFrames(container) {
                $(container).find('iframe[data-preview-src]').each(function () {
                    this.src = this.dataset.previewSrc;
                    this.removeAttribute('data-preview-src');
                });
            }

            $('a[data-toggle="tab"][href="#link5"]').on('shown.bs.tab', loadSummary);
            $('a[data-toggle="tab"][href="#link1"]').on('shown.bs.tab', function () {
                loadFrames('#link1');
            });
            $(document).on('shown.bs.modal', '.modal', function () {
                loadFrames(this);
                if (typeof ClassicEditor === 'undefined') return;
                $(this).find('textarea[id]').each(function () {
                    if (this.dataset.editorStarted) return;
                    this.dataset.editorStarted = 'true';
                    ClassicEditor.create(this).catch(function (error) { console.error(error); });
                });
            });
        });
    </script>

    <script>
        var options="";
        $('#exampleModalLong').modal(options)
    </script>

    <script>
        $(document).ready(function() {
            // initialise Datetimepicker and Sliders
            md.initFormExtendedDatetimepickers();
        });
    </script>


    @if ($errors->recommendationForward->any())
        <script>
            $(function () {
                swal({type: 'error', title: @json($errors->recommendationForward->first())});
            });
        </script>
    @endif

    <script>
        $(function () {
            function confirmAction(trigger, action) {
                if (trigger.dataset.confirming) return;
                trigger.dataset.confirming = 'true';

                swal({
                    type: 'warning',
                    title: trigger.dataset.confirm,
                    target: trigger.closest('.modal') || 'body',
                    showCancelButton: true,
                    focusCancel: true,
                    keydownListenerCapture: true,
                    confirmButtonText: trigger.textContent.trim(),
                    cancelButtonText: @json(__('Cancel'))
                }).then(function (result) {
                    if (result.value) {
                        action();
                    } else {
                        delete trigger.dataset.confirming;
                    }
                });
            }

            $('button[type="submit"][data-confirm]').each(function () {
                const button = this;
                $(button.form).on('submit', function (event) {
                    event.preventDefault();
                    const form = this;
                    confirmAction(button, function () {
                        button.disabled = true;
                        if (button.dataset.loading) {
                            swal({
                                title: button.dataset.loading,
                                target: button.closest('.modal') || 'body',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                keydownListenerCapture: true,
                                showConfirmButton: false
                            });
                            swal.showLoading();
                        }
                        HTMLFormElement.prototype.submit.call(form);
                    });
                });
            });

            $('a[data-confirm]').on('click', function (event) {
                event.preventDefault();
                const link = this;
                confirmAction(link, function () {
                    window.location.assign(link.href);
                });
            });
        });
    </script>
@endpush
@else
    @component('errors.unauthorized')
    @endcomponent
@endcan


