
@can('workflow-access')
@extends('layouts.app', ['activePage' => 'appeal-application', 'menuParent' => 'appeal-application', 'titlePage' => __('Appeal Application')])
@section('content')
@php
    $workflowSuccess = session('minister_decision_success') ?? session('summary_forward_success') ?? session('officer_summary_success');
    $workflowError = $errors->ministerDecision->first() ?: $errors->summaryForward->first() ?: $errors->officerSummary->first();
@endphp
@if ($workflowSuccess)
    <div class="alert alert-success mx-4 mt-3" role="status">{{ $workflowSuccess }}</div>
@endif
@if ($workflowError)
    <div class="alert alert-danger mx-4 mt-3" role="alert">{{ $workflowError }}</div>
@endif

<br>
<br>
    <div class="content mt-4">
        <div>

        </div>
        <div class="container-fluid">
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
                        </ul>
                        <div class="tab-content tab-space">


                                           <div class="tab-pane " id="link1">
                                            <div class="float-center"><iframe src ="{{ route('wcc6',['id'=>$application_id]) }}" width="650px" height="650px"></iframe></div>
                                        </div>

                                            <div class="tab-pane active"  id="link2">


                                                @if($initiate_workflow)
                                                <a href="{{route('officerDecision',['id'=>$application_id])}}" type="button" class="btn btn-info" > Recommend</a>
                                                @endif
                                                        <div class="col-md-12">

                                                            <?php
                                                            $i=0?>

                                                            <ul class="timeline timeline-simple">
                                                                @foreach($workflow as $minute)

                                                                    <?php
                                                                    ++$i;
                                                                    $sender=\App\User::where('id',$minute->sender_id)->first();
                                                                    $receiver=\App\User::where('id',$minute->receiver_id)->first();
                                                                    ?>

                                                                    <li class="timeline-inverted">
                                                                        <div class="timeline-badge info">
                                                                            <i class="fa fa-user"></i>
                                                                        </div>
                                                                        @if($minute->id==$last_id)
                                                                        <div class="timeline-panel col-md-5">
                                                                            <h6 class="text-info">SUMMARY</h6><hr>
                                                                            @if ($panelSummary)
                                                                                <p><strong>Status:</strong> {{ ucfirst($panelSummary->status) }}</p>
                                                                            @endif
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
                                                                            @if(($panelSummary && $panelSummary->requirement_type === 'Guidance') && $minute->category=="panel")
                                                                                <p class="fa fa-home"> <b>Guiding Institution Name</b>: {{$panelSummary->institution_name}}</p>
                                                                                <hr>
                                                                            @endif

                                                                            @if($panelSummary && $minute->category=="panel")
                                                                                <p class="fa fa-edit"> <b>Reason(s) for requiring Panel/External guidance</b></p>

                                                                                <ul> <li>{{$panelSummary->reasons_for_requiring}}</li></ul>
                                                                            <hr>
                                                                            @endif

                                                                            @if($panelSummary && $minute->category=="panel")
                                                                                <p class="fa fa-book"> <b>Claim Appeal Summary</b></p>
                                                                                <ul> <li>{{$panelSummary->claim_appeal_summary}}</li></ul>
                                                                            <hr>
                                                                            @endif
                                                                        </div>
                                                                        @endif

                                                                        @if($minute->id==$last_id)
                                                                        <div class="timeline-panel col-md-5 pull-left">
                                                                            @else
                                                                                <div class="timeline-panel col-md-12">
                                                                                    @endif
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
                                                                                @if((\Illuminate\Support\Facades\Auth::id()===$has_assigned||\Illuminate\Support\Facades\Auth::id()===$has_assigned_to_recommend) && $minute->id==$last_id)
                                                                                    <div class="dropdown pull-left">
                                                                                        <button type="button" class="btn btn-round btn-success dropdown-toggle" data-toggle="dropdown">
                                                                                            <i class="fa fa-edit"></i>
                                                                                            <span class="caret"></span>
                                                                                        </button>
                                                                                        <ul class="dropdown-menu dropdown-menu col-md-12" role="menu" data-color="info">


{{--                                                                                            @if($panelSummary)--}}
{{--                                                                                               <li>--}}
{{--                                                                                                <a href="{{route('officerDecision',['id'=>$application_id])}}" ><span class="fa fa-edit"> Recommend</span></a>--}}
{{--                                                                                               </li>--}}
{{--                                                                                            @endif   --}}

                                                                                                @if($panelSummary )
                                                                                                @if($panelSummary->status=="Approved")
                                                                                                <li>
                                                                                                    <a href="{{route('implement_decision',['id'=>$application_id])}}" ><span class="fa fa-pencil">Recommend</span></a>
                                                                                                </li>
                                                                                                @endif
                                                                                            @endif









                                                                                                <?php
                                                                                                $user=\Illuminate\Support\Facades\Auth::user();
                                                                                                if($user->hasRole('Officer') && $minute->reply=="yes" && $panelSummary):
                                                                                                ?>

                                                                                                    <li>
                                                                                                        <a href="" data-toggle="modal" data-target="#update_summary"><span class="fa fa-edit">Update Summary</span></a>
                                                                                                    </li>


                                                                                                <li>
                                                                                                    <a href="#here" data-toggle="modal" data-target="#replyForm"><span class="fa fa-edit"> Reply</span></a>
                                                                                                </li>

                                                                                              <?php endif;?>

{{--                                                                                                <li>--}}
{{--                                                                                                    <a href="" data-toggle="modal" data-target="#update_summary"><span class="fa fa-edit">Update Summary</span></a>--}}
{{--                                                                                                </li>--}}



                                                                                                <?php
                                                                                                $user=\Illuminate\Support\Facades\Auth::user();
                                                                                                if($user->hasRole('DSS') && $minute->reply=="no"):
                                                                                                ?>
                                                                                                <li>
                                                                                                    <a href="#here" data-toggle="modal" data-target="#reverseForm"><span class="fa fa-mail-reply"> Reverse</span></a>
                                                                                                </li>

                                                                                                <li>
                                                                                                    <a href="" data-toggle="modal" data-target="#recommend_to_ps"><span class="fa fa-edit"> Recommend to PS</span></a>
                                                                                                </li>

                                                                                                <?php endif;?>

                                                                                            <?php
                                                                                            $user=\Illuminate\Support\Facades\Auth::user();
                                                                                            if($user->hasRole('DSS') && $minute->reply=="yes"):
                                                                                            ?>
                                                                                            <li>
                                                                                                <a href="#here" data-toggle="modal" data-target="#replyForm"><span class="fa fa-mail-reply"> Reply</span></a>
                                                                                            </li>

                                                                                            <?php endif;?>



                                                                                                <?php
                                                                                                $user=\Illuminate\Support\Facades\Auth::user();

                                                                                                if($user->hasRole('Permanent Secretary') && $minute->reply=="no"):
                                                                                                ?>

{{--                                                                                                <li>--}}
{{--                                                                                                    <a href="" data-toggle="modal" data-target="#update_summary"><span class="fa fa-edit">Update Summary</span></a>--}}
{{--                                                                                                </li>--}}
                                                                                                <li>
                                                                                                    <a href="#here" data-toggle="modal" data-target="#reverseForm"><span class="fa fa-mail-reply"> Reverse</span></a>
                                                                                                </li>

                                                                                                <li>
                                                                                                    <a href="" data-toggle="modal" data-target="#recommend_to_minister"><span class="fa fa-edit"> Recommend to Minister</span></a>
                                                                                                </li>
                                                                                                <?php endif;?>


                                                                                            <?php
                                                                                            $user=\Illuminate\Support\Facades\Auth::user();
                                                                                            if($user->hasRole('Permanent Secretary') && $minute->reply=="yes"):
                                                                                            ?>
                                                                                            <li>
                                                                                                <a href="#here" data-toggle="modal" data-target="#replyForm"><span class="fa fa-mail-reply"> Reply</span></a>
                                                                                            </li>

                                                                                            <?php endif;?>



                                                                                                <?php
                                                                                                $user=\Illuminate\Support\Facades\Auth::user();

                                                                                                if($user->hasRole('Minister') && $minute->reply=="no"):
                                                                                                ?>

                                                                                                <li>
                                                                                                    <a href="#here" data-toggle="modal" data-target="#reverseForm"><span class="fa fa-mail-reply"> Reverse</span></a>
                                                                                                </li>
                                                                                                @if ($minute->id === $panelStepId && ($panelSummary->status ?? null) === 'pending')
                                                                                                    <li>
                                                                                                        <a href="#decline" data-toggle="modal" data-target="#decline"><span class="fa fa-close"> Reject</span></a>
                                                                                                    </li>
                                                                                                    <li>
                                                                                                        <form method="POST" action="{{ route('ministerApproval', ['id' => $application_id]) }}" data-minister-decision="approve">
                                                                                                            @csrf
                                                                                                            <input type="hidden" name="panel_step_id" value="{{ $panelStepId }}">
                                                                                                            <span class="sr-only" data-forward-status role="status" hidden>Please wait while the decision is saved.</span>
                                                                                                            <button type="submit" class="dropdown-item"><span class="fa fa-check"> Approve</span></button>
                                                                                                        </form>
                                                                                                    </li>
                                                                                                @endif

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
                                                                        <td style="padding-left: 7px">
                                                                            @if ($attachment->uploader)
                                                                                {{ implode(' ', array_filter([$attachment->uploader->first_name, $attachment->uploader->middle_name, $attachment->uploader->last_name])) }}
                                                                            @elseif ($attachment->uploaded_by === 'client')
                                                                                Applicant
                                                                            @else
                                                                                Uploader unavailable
                                                                            @endif
                                                                        </td>
                                                                        <td>

                                                                            <!-- iframe Modal-->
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
                                <form class=""  method="POST"  action="{{route('reverse_panel',['id'=>$application_id])}}" enctype="multipart/form-data">
                                    @csrf

                                    <div class="form-group ml-3 mt-4">
                                        <h6><span class="fa fa-edit" style="color:deepskyblue">Message</span></h6>

                                        <textarea class="form-group required" name="reply_message" id="reply_message" rows=4"></textarea>
                                    </div>
                                    <div class="text-center mt-4">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-info" onclick="return confirm('Are you sure you want to submit?')" >Submit</button>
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

                                <form class=""  method="POST"  action="{{route('reply_panel',['id'=>$application_id])}}" enctype="multipart/form-data">
                                    @csrf

                                    <div class="form-group ml-3 mt-4">
                                        <h6><span class="fa fa-edit" style="color:deepskyblue">Message</span></h6>

                                        <textarea class="form-group required" name="reply_message" id="reverse_message" rows=4"></textarea>
                                    </div>
                                    <div class="text-center mt-4">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-info" onclick="return confirm('Are you sure you want to submit?')" >Submit</button>
                                    </div>
                                </form>

                            </div>


                        </div>

                    </div>
                </div>
                <!-- End Reply Modal-->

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
                                        <button type="submit" class="btn btn-info" onclick="return confirm('Are you sure you want to submit?')" >Submit</button>

                                    </div>
                                </form>

                            </div>


                        </div>

                    </div>
                </div>
                <!-- End Task assignment Modal -->

                <!-- Request Doc  Modal -->
                <div class="modal fade" id="request_doc" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header card-header card-header-info card-header-icon">
                                <h5 class="modal-title" id="exampleModalLongTitle">Document Details</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">

                                <form class=""  method="POST"  action="{{route('RequestDoc',['id'=>$application_id])}}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="input-group ml-3">
                                            <div class="input-group-prepend">
                                            </div>
                                            <select class="selectpicker col-md-10" id="receiver_id" data-style="select-with-transition" name="attachment_type_id" title="Document Name" data-size="10" data-color="info">
                                                @foreach($attachment_types as $type)
                                                    <option  value="{{$type->id}}"> {{$type->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12 form-group  mt-4">
                                        <h6><span class="fa fa-edit" style="color:deepskyblue">Message</span></h6>

                                        <textarea class="form-group col-md-10" name="doc_description" id="doc_description" rows=4"></textarea>
                                    </div>

                                    <div class="text-center mt-4">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-info" onclick="return confirm('Are you sure you want to submit?')" >Submit</button>
                                    </div>
                                </form>

                            </div>


                        </div>

                    </div>
                </div>
                <!-- End Request Doc  Modal -->


                <!-- Decline  Request Doc Modal -->
                <div class="modal fade" id="decline_request_doc" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header card-header card-header-info card-header-icon">
                                <h5 class="modal-title" id="exampleModalLongTitle">Decline Reason</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">

                                <form class=""  method="POST"  action="{{route('decline_request_doc',['id'=>$application_id])}}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group ml-3 mt-4">
                                        <h6><span class="fa fa-edit" style="color:deepskyblue">Reason</span></h6>

                                        <textarea class="form-group" name="rejection_reason" id="rejection_reason" rows=4"></textarea>
                                    </div>


                                    <div class="text-center mt-4">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-info" onclick="return confirm('Are you sure you want to submit?')" >Submit</button>

                                    </div>
                                </form>

                            </div>


                        </div>

                    </div>
                </div>
                <!-- End Decline Request Doc Modal-->



                <!-- RECOMMEND TO PS-->
                <div class="modal fade" id="recommend_to_ps" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header card-header card-header-info card-header-icon">
                                <h5 class="modal-title" id="exampleModalLongTitle">Minute</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">

                                <form data-summary-recipient="Permanent Secretary" method="POST"  action="{{route('recommend_to_ps',['id'=>$application_id])}}">
                                    @csrf
                                    <input type="hidden" name="panel_step_id" value="{{ $panelStepId }}">

                                    <div class="form-group ml-3 mt-4">
                                        <h6><span class="fa fa-edit" style="color:deepskyblue">Minute</span></h6>

                                        <textarea class="form-group required" name="recommended_message" id="recommended_message" rows="4" aria-label="Minute">{{ old('recommended_message') }}</textarea>
                                    </div>
                                    <div class="text-center mt-4">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <span class="sr-only" data-forward-status role="status" hidden>Please wait while the summary is forwarded.</span>
                                        <button type="submit" class="btn btn-info" >Submit</button>
                                    </div>
                                </form>

                            </div>
                        </div>

                    </div>
                </div>
                <!-- END RECOMMEND TO PS-->


                <!-- RECOMMEND TO MINISTER-->
                <div class="modal fade" id="recommend_to_minister" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header card-header card-header-info card-header-icon">
                                <h5 class="modal-title" id="exampleModalLongTitle">Minute</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">

                                <form data-summary-recipient="Minister" method="POST"  action="{{route('recommend_to_minister',['id'=>$application_id])}}">
                                    @csrf
                                    <input type="hidden" name="panel_step_id" value="{{ $panelStepId }}">

                                    <div class="form-group ml-3 mt-4">
                                        <h6><span class="fa fa-edit" style="color:deepskyblue">Minute</span></h6>

                                        <textarea class="form-group required" name="recommended_message_to_minister" id="recommended_message_to_minister" rows="4" aria-label="Minute">{{ old('recommended_message_to_minister') }}</textarea>
                                    </div>
                                    <div class="text-center mt-4">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <span class="sr-only" data-forward-status role="status" hidden>Please wait while the summary is forwarded.</span>
                                        <button type="submit" class="btn btn-info" >Submit</button>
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

                                <form data-minister-decision="reject" method="POST"  action="{{route('declinePanel',['id'=>$application_id])}}">
                                    @csrf
                                    <input type="hidden" name="panel_step_id" value="{{ $panelStepId }}">

                                    <div class="form-group ml-3 mt-4">
                                        <h6><span class="fa fa-edit" style="color:deepskyblue">Decline Reason</span></h6>

                                        <textarea class="form-group required" name="decline_reason" id="decline_reason" rows="4" aria-label="Reason for rejection">{{ old('decline_reason') }}</textarea>
                                    </div>
                                    <div class="text-center mt-4">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <span class="sr-only" data-forward-status role="status" hidden>Please wait while the decision is saved.</span>
                                        <button type="submit" class="btn btn-info">Reject</button>
                                    </div>
                                </form>

                            </div>


                        </div>

                    </div>
                </div>
                <!-- End  Modal-->



        <!-- Update Summary Modal-->
        <div class="modal fade" id="update_summary" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header card-header card-header-info card-header-icon">
                        <h5 class="modal-title" id="update_summary">Update Summary</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form   method="POST"  action="{{route('update_summary',['id'=>$application_id])}}" enctype="multipart/form-data">
                            @csrf
                            <div class="col-md-12 mt-5">
                                <h4 class="card-title fa fa-pencil"> Claim Appeal Summary</h4>
                                <textarea  class="form-control"     name="claim_appeal_summary">@if($panelSummary){{$panelSummary->claim_appeal_summary}}@endif</textarea>
                            </div>


                            <div class="row form-group form-file-upload form-file-multiple mt-5">

                                <div class="col-md-6">
                                    <select class="selectpicker col-md-10" id="attachment_type_id" data-style="select-with-transition" name="attachment_type_id" title="Document Name" data-size="10" data-color="info">
                                        @foreach($attachment_types as $type)
                                            <option  value="{{$type->id}}"> {{$type->name}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <input type="file" multiple="" class="inputFileHidden" name="attached_file">
                                    <div class="input-group">
                                        <input type="text" class="form-control inputFileVisible" placeholder="Click to Upload(if any)">
                                        <span class="input-group-btn">
                                                                        <button type="button" class="btn btn-fab btn-round btn-info">
                                                                            <i class="material-icons">attach_file</i>
                                                                        </button>
                                                                    </span>
                                    </div>
                                </div>

                            </div>
                            <div class="text-center mt-4">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-info" onclick="return confirm('Are you sure you want to save?')" >Save</button>
                            </div>
                        </form>

                    </div>


                </div>

            </div>
        </div>
        <!-- End Update Summary Modal-->

            </div>
            @endsection



            @push('js')
                @if ($workflowSuccess || $workflowError)
                    <script>
                        if (typeof swal === 'function') {
                            const error = @json($workflowError);
                            const success = @json($workflowSuccess);
                            swal(error ? {type: 'error', title: error} : {type: 'success', title: success});
                        }
                    </script>
                @endif


                <script>
                    ClassicEditor
                        .create( document.querySelector( '#message' ) )
                        .catch( error => {
                            console.error( error );
                        } );
                </script>

                <script>
                    ClassicEditor
                        .create( document.querySelector( '#doc_description' ) )
                        .catch( error => {
                            console.error( error );
                        } );
                </script>

                <script>
                    ClassicEditor
                        .create( document.querySelector( '#reverse_message' ) )
                        .catch( error => {
                            console.error( error );
                        } );
                </script>
                <script>
                    ClassicEditor
                        .create( document.querySelector( '#reply_message' ) )
                        .catch( error => {
                            console.error( error );
                        } );
                </script>
                <script>
                    ClassicEditor
                        .create( document.querySelector( '#minute_to' ) )
                        .catch( error => {
                            console.error( error );
                        } );
                </script>
                <script>
                    ClassicEditor
                        .create( document.querySelector( '#minute_to_officer' ) )
                        .catch( error => {
                            console.error( error );
                        } );
                </script>
                <script>
                    ClassicEditor
                        .create( document.querySelector( '#rejection_reason' ) )
                        .catch( error => {
                            console.error( error );
                        } );
                </script>
                <script>
                    $(function () {
                        document.querySelectorAll('[data-summary-recipient], [data-minister-decision]').forEach(function (form) {
                            const textarea = form.querySelector('textarea');
                            const button = form.querySelector('[type="submit"]');
                            const status = form.querySelector('[data-forward-status]');
                            const label = button.textContent;
                            const modal = form.closest('.modal');
                            const target = modal ? '#' + modal.id : 'body';
                            const decision = form.dataset.ministerDecision;
                            const reject = decision === 'reject';
                            let editor;
                            let submitting = false;

                            if (textarea && typeof ClassicEditor !== 'undefined') {
                                ClassicEditor.create(textarea).then(function (instance) {
                                    editor = instance;
                                }).catch(function (error) { console.error(error); });
                            }

                            function reset() {
                                submitting = false;
                                button.disabled = false;
                                button.textContent = label;
                                status.hidden = true;
                                form.removeAttribute('aria-busy');
                            }

                            form.addEventListener('submit', function (event) {
                                event.preventDefault();
                                if (submitting) return;
                                if (editor) editor.updateSourceElement();
                                const message = textarea ? new DOMParser().parseFromString(textarea.value, 'text/html').body.textContent.trim() : '';
                                if (textarea && !message) {
                                    if (typeof swal === 'function') {
                                        swal({target: target, type: 'warning', title: reject ? 'Enter a reason for rejection' : 'Enter a minute'});
                                    } else {
                                        textarea.focus();
                                    }
                                    return;
                                }

                                submitting = true;
                                button.disabled = true;

                                function forward() {
                                    status.hidden = false;
                                    button.textContent = 'Please wait…';
                                    form.setAttribute('aria-busy', 'true');
                                    if (typeof swal === 'function') {
                                        swal({
                                            target: target,
                                            title: decision ? 'Saving decision' : 'Forwarding summary',
                                            text: status.textContent.trim(),
                                            showConfirmButton: false,
                                            allowEscapeKey: false,
                                            allowOutsideClick: false,
                                            onOpen: function () { swal.showLoading(); }
                                        });
                                    }
                                    HTMLFormElement.prototype.submit.call(form);
                                }

                                if (typeof swal !== 'function') {
                                    forward();
                                    return;
                                }

                                swal({
                                    target: target,
                                    type: 'question',
                                    title: decision ? (reject ? 'Reject this summary?' : 'Approve this summary?') : 'Forward this summary?',
                                    text: decision
                                        ? (reject ? 'The summary will return to the Permanent Secretary.' : 'The summary will return to the officer.')
                                        : 'Recipient: ' + form.dataset.summaryRecipient,
                                    showCancelButton: true,
                                    confirmButtonText: decision ? (reject ? 'Reject summary' : 'Approve summary') : 'Forward summary'
                                }).then(function (result) {
                                    if (result.value) forward();
                                    else reset();
                                });
                            });

                            window.addEventListener('pageshow', function (event) {
                                if (!event.persisted || !submitting) return;
                                reset();
                                if (typeof swal === 'function') swal.close();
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


                <script>

                    function Reload(){
                        window.location.reload();
                    }
                </script>
    @endpush
@else
    @component('errors.unauthorized')
    @endcomponent
@endcan
