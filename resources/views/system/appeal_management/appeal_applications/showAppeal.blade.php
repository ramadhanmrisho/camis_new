@extends('layouts.app', ['activePage' => 'appeal-application', 'menuParent' => 'appeal-application', 'titlePage' => __('New Appeal Application')])
@section('content')
@php
    $showWorkflowTab = auth()->user()->can('workflow-access')
        && $workflow->isNotEmpty();
@endphp
<div class="content mt-4">
<div>

</div>
    <div class="container-fluid">
        @if (session('workflow_success'))
            <div class="alert alert-success" role="status">{{ session('workflow_success') }}</div>
        @endif
        @if ($errors->workflow->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->workflow->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="col-md-12">
            <div class="card ">
                <div class="card-body ">
                    <ul class="nav nav-pills nav-pills-warning" role="tablist">
                        @if ($showWorkflowTab)
                            <li class="nav-item">
                                <a class="nav-link active fa fa-users" data-toggle="tab" href="#link2" role="tab">Workflow</a>
                            </li>
                        @endif
                        <li class="nav-item" >
                            @if(!$showWorkflowTab)
                            <a class="nav-link active fa fa-edit" data-toggle="tab" href="#link1" role="tablist">
                                WCC 6 Form
                            </a>
                            @else
                                <a class="nav-link  fa fa-edit" data-toggle="tab" href="#link1" role="tablist">
                                    WCC 6 Form
                                </a>
                            @endif
                        </li>

                        <li class="nav-item">
                            <a class="nav-link fa fa-folder-open-o" data-toggle="tab" href="#link3" role="tablist">
                                Document Centre
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fa fa-user" data-toggle="tab" href="#link4" role="tablist">
                                Applicant Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a  href="#link5" data-toggle="tab" class="nav-link fa fa-gavel" role="tablist">
                                Review Compensation summary
                            </a>
                        </li>
                    </ul>



                    <div class="tab-content tab-space">

                        @if(!$showWorkflowTab)

                            <div class="tab-pane active" id="link1">
                        @else
                                    <div class="tab-pane " id="link1">
                        @endif
                                        <div class="row">
                                        <div class="col-md-6"><iframe src ="{{ route('wcc6',['id'=>$application_id]) }}" width="455px" height="650px"></iframe></div>
                                        <div class="col-md-6">
                                            @if ($can_start_workflow && auth()->user()->can('workflow-access') && auth()->user()->hasRole('Minister'))
                                                <button type="button" class="pull-right btn btn-success" data-toggle="modal" data-target="#exampleModalLong">
                                                    <i class="fa fa-edit" aria-hidden="true"></i> Assign
                                                </button>
                                            @endif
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
                                                                    @php
                                                                        $district=\App\District::where('id',$representative->district_id)->first();
                                                                    @endphp

                                                                    @if(!empty($district))
                                                                    {{$district->name}}
                                                                    @endif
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
                            @if($showWorkflowTab)
                                <div class="tab-pane active"  id="link2">
                             @else
                                <div class="tab-pane " id="link2">
                                    @endif
                            <div class="col-md-12">
                                    <ul class="timeline timeline-simple">
                                        @foreach ($workflow as $minute)
                                        <li class="timeline-inverted">
                                            <div class="timeline-badge info">
                                                <i class="fa fa-user"></i>
                                            </div>
                                            <div class="timeline-panel">
                                                <div class="timeline-heading">
                                                    <span class="badge badge-pill badge-info">{{ trim(($minute->sender->first_name ?? '') . ' ' . ($minute->sender->last_name ?? '')) ?: 'Unknown sender' }} @if ($minute->sender->role->name ?? null) ({{ $minute->sender->role->name }}) @endif</span>
                                                </div>
                                                <div class="timeline-body">
                                                    <p>{{$minute->minute}}</p>
                                                    <p>To: {{ trim(($minute->receiver->first_name ?? '') . ' ' . ($minute->receiver->last_name ?? '')) ?: 'Unknown recipient' }}</p>
                                                    <h6>
                                                        <i class="ti-time"></i>Date: {{strtolower(date('d-m-Y H:i:s',strtotime($minute->created_at)))}} @if($minute->reply=="yes")<span class="material-icons" style="color:darkblue;size:100px">reply</span>@endif<br>
                                                        @if(!is_null($minute->deadline))
                                                        <i class="badge badge-secondary pull-right"> Deadline: {{!is_null($minute->deadline)?date('d-m-Y',strtotime($minute->deadline)):''}}</i>
                                                        @endif
                                                    </h6>
                                                    <hr>
                                                    @if (!$workflow_complete && (int) auth()->id() === (int) $has_assigned && $last_id === $minute->id)
                                                        <div class="dropdown pull-left">
                                                            <button type="button" class="btn btn-round btn-success dropdown-toggle" data-toggle="dropdown">
                                                                <i class="fa fa-edit"></i>
                                                                <span class="caret"></span>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-right col-md-12" role="menu" data-color="info">

                                                                @if($minute->reply=="no")
                                                                <li>
                                                                    <a href="#here" data-toggle="modal" data-target="#reverseForm"><span class="fa fa-mail-reply"> Reverse</span></a>
                                                                </li>
                                                                @endif


                                                                @if($minute->reply=="yes")
                                                                <li>
                                                                    <a href="#here" data-toggle="modal" data-target="#replyForm"><span class="fa fa-address-book-o"> Reply</span></a>
                                                                </li>
                                                                @endif

                                                                <?php
                                                                $user=\Illuminate\Support\Facades\Auth::user();

                                                                if($user->hasRole('Permanent Secretary') && $minute->reply=="no"):
                                                                ?>
                                                                <li>
                                                                    <a href="#assign_to" data-toggle="modal" data-target="#assign_to"><span class="fa fa-address-book"></span> Forward to DSS</a>
                                                                </li>
                                                                <?php endif;?>


                                                                <?php
                                                                $user=\Illuminate\Support\Facades\Auth::user();

                                                                if($user->hasRole('DSS')  && $minute->reply=="no"):
                                                                ?>

                                                                <li>
                                                                    <a href="#assign_to_officer" data-toggle="modal" data-target="#assign_to_officer"><span class="fa fa-address-book"></span> Assign Officer</a>
                                                                </li>

                                                                <?php endif;?>

                                                                <?php
                                                                $user=\Illuminate\Support\Facades\Auth::user();

                                                                if($user->hasRole('Officer')):
                                                                ?>

                                                                <li>
                                                                    <a href="{{route('attend',['id'=>$application_id])}}"><span class="fa fa-pencil">Attend </span></a>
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
                            <div class="tab-pane" id="link3">


                                @if($attachments->isEmpty())

                                    <h4 class="text-center">No any attachment Found !</h4>
                                @else
                                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">

                                                <table class="table table-hover table-striped table-bordered">
                                                    <thead class="table">
                                                    <?php
                                                    $n=0;
                                                    ?>
                                                    @foreach($attachments as $attachment)
                                                        <tr>
                                                            <td>{{++$n}}.</td>
                                                            <td style="padding-left: 7px"> {{strtoupper($attachment->attachmentTypes->name)}}</td>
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
                                @endif
                            </div>
                            <div class="tab-pane" id="link4">
                                <div class="row">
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
                                                            @php
                                                                $district=\App\District::where('id',$representative->district_id)->first();
                                                            @endphp

                                                            @if(!empty($district))
                                                                {{$district->name}}
                                                            @endif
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

                        </div>

                               <div class="tab-pane" id="link5">


                                   @if ($review_summary_message)
                                       <div class="alert alert-warning" role="status">{{ $review_summary_message }}</div>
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
                                                               {{ $review_general_information['claim_number'] }}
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
                                                               {{$compensation_summary['desicion_type']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                       @if(!empty($compensation_summary['old_award_date']))
                                                       <tr>
                                                           <td>
                                                               Award Date
                                                           </td>
                                                           <td>
                                                               {{$compensation_summary['old_award_date']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                       @if(!empty($compensation_summary['old_letter_reference']))
                                                       <tr>
                                                           <td>
                                                               Reference Letter
                                                           </td>
                                                           <td>
                                                               {{$compensation_summary['old_letter_reference']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                       @if(!empty($compensation_summary['old_gme']))
                                                       <tr>
                                                           <td>
                                                               Gross Monthly Earning
                                                           </td>
                                                           <td>
                                                               {{$compensation_summary['old_gme']}}
                                                           </td>
                                                       </tr>
                                                       @endif

                                                       @if(!empty($compensation_summary['old_ed']))
                                                       <tr>

                                                           <td>
                                                               	Days Exempted from Duty[ED]
                                                           </td>
                                                           <td>
                                                               {{$compensation_summary['old_ed']}}
                                                           </td>
                                                       </tr>
                                                       @endif

                                                       @if(!empty($compensation_summary['old_ld']))
                                                       <tr>
                                                           <td>
                                                               Days spent on light Duties [LD]
                                                           </td>
                                                           <td>
                                                               {{$compensation_summary['old_ld']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                       @if(!empty($compensation_summary['old_rate']))
                                                       <tr>
                                                           <td>
                                                               Disability rate
                                                           </td>
                                                           <td>
                                                               {{$compensation_summary['old_rate']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                       @if(!empty($compensation_summary['old_mmi_date']))
                                                       <tr>
                                                           <td>
                                                             Maximum Medical Improvement date [MMI]
                                                           </td>
                                                           <td>
                                                               {{$compensation_summary['old_mmi_date']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                       @if(!empty($compensation_summary['old_compensation_amount']))
                                                       <tr>
                                                           <td>
                                                               Compensation Amount
                                                           </td>
                                                           <td>
                                                               {{$compensation_summary['old_compensation_amount']}}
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
                                                               {{$review_decision_summary['review_application_date']}}
                                                           </td>
                                                       </tr>
                                                       @endif

                                                       @if(!empty($review_decision_summary['review_receipt_date']))
                                                       <tr>
                                                           <td>
                                                               Receipt Date at WCF
                                                           </td>
                                                           <td>
                                                               {{$review_decision_summary['review_receipt_date']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                     @if(!empty($review_decision_summary['review_hearing']))
                                                       <tr>
                                                           <td>
                                                               Hearing Date
                                                           </td>
                                                           <td>
                                                               {{$review_decision_summary['review_hearing']}}
                                                           </td>
                                                       </tr>
                                                     @endif

                                                       @if(!empty($review_decision_summary['review_implication']))
                                                       <tr>

                                                           <td>
                                                               Implication
                                                           </td>
                                                           <td>
                                                               {{$review_decision_summary['review_implication']}}
                                                           </td>
                                                       </tr>
                                                       @endif

                                                       @if(!empty($review_decision_summary['new_compensation_amount']))
                                                       <tr>
                                                           <td>
                                                               Compensation Amount
                                                           </td>
                                                           <td>
                                                               {{$review_decision_summary['new_compensation_amount']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                       @if(!empty($review_decision_summary['reviewed_gme']))
                                                       <tr>
                                                           <td>
                                                               Gross Monthly Earning
                                                           </td>
                                                           <td>
                                                               {{$review_decision_summary['reviewed_gme']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                       @if(!empty($review_decision_summary['reviewed_ed']))
                                                       <tr>
                                                           <td>
                                                               Days Exempted from Duty[ED]
                                                           </td>
                                                           <td>
                                                               {{$review_decision_summary['reviewed_ed']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                       @if(!empty($review_decision_summary['reviewed_ld']))
                                                       <tr>
                                                           <td>
                                                               Days spent on light Duties [LD]
                                                           </td>
                                                           <td>
                                                               {{$review_decision_summary['reviewed_ld']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                      @if(!empty($review_decision_summary['reviewed_pd']))
                                                       <tr>
                                                           <td>
                                                               Permanent Disablement Amount
                                                           </td>
                                                           <td>
                                                               {{$review_decision_summary['reviewed_pd']}}
                                                           </td>
                                                       </tr>
                                                      @endif
                                                       @if(!empty($review_decision_summary['reviewed_mmi_date']))
                                                       <tr>
                                                           <td>
                                                               Maximum Medical Improvement date [MMI]
                                                           </td>
                                                           <td>
                                                               {{$review_decision_summary['reviewed_mmi_date']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                       @if(!empty($review_decision_summary['new_award_letter_date']))
                                                       <tr>
                                                           <td>
                                                               Award Letter Date
                                                           </td>
                                                           <td>
                                                               {{$review_decision_summary['new_award_letter_date']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                       @if(!empty($review_decision_summary['new_reference_no']))
                                                       <tr>
                                                           <td>
                                                                Letter Reference Number
                                                           </td>
                                                           <td>
                                                               {{$review_decision_summary['new_reference_no']}}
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
                                                               {{$incident_summary['incident_type']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                     @if(!empty($incident_summary['incident_date']))
                                                       <tr>
                                                           <td>
                                                               Incident Date
                                                           </td>
                                                           <td>
                                                               {{$incident_summary['incident_date']}}
                                                           </td>
                                                       </tr>
                                                     @endif
                                                      @if(!empty($incident_summary['incident_time']))
                                                       <tr>
                                                           <td>
                                                               Incident Time
                                                           </td>
                                                           <td>
                                                               {{$incident_summary['incident_time']}}
                                                           </td>
                                                       </tr>
                                                      @endif
                                                       @if(!empty($incident_summary['reporting_date']))
                                                       <tr>
                                                           <td>
                                                               Reporting Date
                                                           </td>
                                                           <td>
                                                               {{$incident_summary['reporting_date']}}
                                                           </td>
                                                       </tr>
                                                       @endif

                                                       @if(!empty($incident_summary['receipt_date']))
                                                       <tr>
                                                           <td>
                                                               Receipt Date
                                                           </td>
                                                           <td>
                                                               {{$incident_summary['receipt_date']}}
                                                           </td>
                                                       </tr>
                                                       @endif

                                                       @if(!empty($incident_summary['incident_place']))

                                                       <tr>
                                                           <td>
                                                              Incident Place
                                                           </td>
                                                           <td>
                                                               {{$incident_summary['incident_place']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                       @if(!empty($incident_summary['body_part_injured']))
                                                       <tr>
                                                           <td>
                                                               Body Part Injured
                                                           </td>
                                                           <td>
                                                               {{$incident_summary['body_part_injured']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                       @if(!empty($incident_summary['disease_name']))
                                                       <tr>
                                                           <td>
                                                               Disease Name
                                                           </td>
                                                           <td>
                                                               {{$incident_summary['disease_name']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                       @if(!empty($incident_summary['injury_outcome']))
                                                       <tr>
                                                           <td>
                                                               Injury Outcome
                                                           </td>
                                                           <td>
                                                               {{$incident_summary['injury_outcome']}}
                                                           </td>
                                                       </tr>
                                                       @endif
                                                       @if(!empty($incident_summary['incident_description']))
                                                       <tr>
                                                           <td>
                                                               Incident Description
                                                           </td>
                                                           <td>
                                                               {{ $incident_summary['incident_description'] }}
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
                                                               {{$review_general_information['employer_category']}}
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


                               </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    @can('workflow-access')
               <!-- Task assignment Modal -->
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

                    <form data-workflow-title="Assign appeal"  method="POST"  action="{{route('minister_assignment',['id'=>$application_id])}}">
                        @csrf
                        <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">
                                  <i class="fa fa-user"></i>
                              </span>
                            </div>
                            <select class="selectpicker col-md-10" id="initial-recipient" required data-style="select-with-transition" name="receiver_id" title="Select Staff" data-size="10" data-color="info">
                                @foreach($staffs as $staff)
                                    <option value="{{ $staff->id }}" {{ old('receiver_id') == $staff->id ? 'selected' : '' }}>{{ $staff->name }}</option>
                                @endforeach
                            </select>

                        </div>
                        <div class="form-group ml-3 mt-4">
                            <h6><span class="fa fa-edit" style="color:deepskyblue">Message</span></h6>

                            <textarea class="form-group" name="minute" id="message" rows="4">{{ old('minute') }}</textarea>
                        </div>

                        <div class="form-group ml-3 mt-4">
                            <label for="assignment-deadline" style="color:deepskyblue">Deadline</label>
                            <input type="text" class="form-control datepicker"  id="assignment-deadline" value="{{ old('deadline') }}"   name="deadline">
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

                            <form data-workflow-title="Return appeal to the previous sender"  method="POST"  action="{{route('reverse',['id'=>$application_id])}}">
                                @csrf
                                <input type="hidden" name="workflow_step_id" value="{{ $last_id }}">

                                <div class="form-group ml-3 mt-4">
                                    <h6><span class="fa fa-edit" style="color:deepskyblue">Message</span></h6>

                                    <textarea class="form-group required" name="reply_message" id="reply_message" rows="4">{{ old('reply_message') }}</textarea>
                                </div>
                                <div class="text-center mt-4">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-info" >Submit</button>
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

                            <form data-workflow-title="Send reply"  method="POST"  action="{{route('reply',['id'=>$application_id])}}">
                                @csrf
                                <input type="hidden" name="workflow_step_id" value="{{ $last_id }}">

                                <div class="form-group ml-3 mt-4">
                                    <h6><span class="fa fa-edit" style="color:deepskyblue">Message</span></h6>

                                    <textarea class="form-group required" name="reply_message" id="reverse_message" rows="4">{{ old('reply_message') }}</textarea>
                                </div>
                                <div class="text-center mt-4">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-info" >Submit</button>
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

                            <form data-workflow-title="Forward appeal to DSS"  method="POST"  action="{{route('assignToDSS',['id'=>$application_id])}}">
                                @csrf
                                <input type="hidden" name="workflow_step_id" value="{{ $last_id }}">

                                <div class="form-group ml-3 mt-4">
                                    <h6><span class="fa fa-edit" style="color:deepskyblue">Minute</span></h6>

                                    <textarea class="form-group" name="minute_to" id="minute_to" rows="4">{{ old('minute_to') }}</textarea>
                                </div>

                                <div class="form-group ml-3 mt-4">
                                    <label for="dss-deadline" style="color:deepskyblue">Deadline</label>
                                    <input type="text" class="form-control datepicker"  id="dss-deadline" value="{{ old('deadline') }}"   name="deadline">
                                </div>

                                <div class="text-center mt-4">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-info" >Submit</button>

                                </div>
                            </form>

                        </div>


                    </div>

                </div>
            </div>
            <!-- End Task assignment Modal -->


            <!-- Assign to Officer  Modal -->
            <div class="modal fade" id="assign_to_officer" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header card-header card-header-info card-header-icon">
                            <h5 class="modal-title" id="exampleModalLongTitle">Minute</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">

                            <form data-workflow-title="Forward appeal to an officer"  method="POST"  action="{{route('assignToOfficer',['id'=>$application_id])}}">
                                @csrf
                                <input type="hidden" name="workflow_step_id" value="{{ $last_id }}">

                                <div class="form-group ml-3">
                                    <h6><span class="fa fa-user text-info"> Officer Selection</span></h6>

                                        <div class="col-sm-10 checkbox-radios">
                                            <div class="form-check form-check-inline">
                                                <label class="form-check-label">
                                                    <input class="auto form-check-input" type="radio" name="selection_mode" id="autoButton" value="auto" {{ old('selection_mode', 'auto') === 'auto' ? 'checked' : '' }}> Auto-Selection
                                                    <span class="circle">
                                                        <span class="check"></span>
                                                      </span>
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <label class="form-check-label">
                                                    <input class="manual form-check-input" type="radio" name="selection_mode" value="manual" id="manualButton" {{ old('selection_mode') === 'manual' ? 'checked' : '' }}> Manual-Selection
                                                    <span class="circle">
                                                        <span class="check"></span>
                                                      </span>
                                                </label>
                                            </div>
                                        </div>

                                            <div class="input-group" id="manualForm">
                                                <select class="selectpicker col-md-10" id="officer-recipient" data-style="select-with-transition" name="receiver_id" title="Select Officer"  data-color="info">
                                                    @foreach($officers as $officer)
                                                        <option value="{{$officer->id}}" {{ old('receiver_id') == $officer->id ? 'selected' : '' }}>  {{$officer->first_name.' '.$officer->last_name}}</option>
                                                    @endforeach
                                                </select>

                                            </div>

                                </div>

                                <div class="form-group ml-3 mt-4">
                                    <h6><span class="fa fa-edit text-info">Message</span></h6>

                                    <textarea class="form-group" name="minute_to_officer" id="minute_to_officer" rows="4">{{ old('minute_to_officer') }}</textarea>
                                </div>

                                <div class="form-group ml-3 mt-4">
                                    <label for="officer-deadline" class="text-info">Deadline</label>
                                    <input type="text" class="form-control datepicker"  id="officer-deadline" value="{{ old('deadline') }}"   name="deadline" >
                                </div>

                                <div class="text-center mt-4">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-info" >Submit</button>
                                </div>
                            </form>

                        </div>


                    </div>

                </div>
            </div>
            <!-- End Task assignment Modal -->
    @endcan

</div>
    @endsection



@can('workflow-access')
@push('js')
    @php
        $workflowErrors = $errors->workflow->all();
    @endphp
    <script>
        $(function () {
            md.initFormExtendedDatetimepickers();

            const officer = document.getElementById('officer-recipient');
            function updateOfficerSelection() {
                const manual = document.getElementById('manualButton').checked;
                officer.disabled = !manual;
                officer.required = manual;
                $('#manualForm').toggle(manual);
                $(officer).selectpicker('refresh');
            }
            $('[name="selection_mode"]').on('change', updateOfficerSelection);
            updateOfficerSelection();

            const editors = new WeakMap();
            document.querySelectorAll('[data-workflow-title] textarea').forEach(function (textarea) {
                if (typeof ClassicEditor !== 'undefined') {
                    ClassicEditor.create(textarea)
                        .then(function (editor) { editors.set(textarea, editor); })
                        .catch(function (error) { console.error(error); });
                }
            });

            document.querySelectorAll('[data-workflow-title]').forEach(function (form) {
                let submitting = false;
                const button = form.querySelector('[type="submit"]');
                const alertTarget = '#' + form.closest('.modal').id;
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    if (submitting) return;
                    submitting = true;
                    button.disabled = true;

                    function send() {
                        const editor = editors.get(form.querySelector('textarea'));
                        if (editor) editor.updateSourceElement();
                        if (typeof swal === 'function') {
                            swal({
                                target: alertTarget,
                                title: 'Saving workflow',
                                text: 'Please wait…',
                                allowEscapeKey: false,
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                onOpen: function () { swal.showLoading(); }
                            });
                        }
                        HTMLFormElement.prototype.submit.call(form);
                    }

                    if (typeof swal !== 'function') {
                        if (window.confirm(form.dataset.workflowTitle + '?')) send();
                        else {
                            submitting = false;
                            button.disabled = false;
                        }
                        return;
                    }

                    swal({
                        type: 'question',
                        target: alertTarget,
                        title: form.dataset.workflowTitle + '?',
                        showCancelButton: true,
                        confirmButtonText: 'Continue'
                    }).then(function (result) {
                        if (result.value) send();
                        else {
                            submitting = false;
                            button.disabled = false;
                        }
                    });
                });

                window.addEventListener('pageshow', function (event) {
                    if (!event.persisted) return;
                    submitting = false;
                    button.disabled = false;
                    if (typeof swal === 'function') swal.close();
                });
            });

            if (typeof swal !== 'function') return;
            const errors = @json($workflowErrors);
            const success = @json(session('workflow_success'));
            if (errors.length) {
                swal({type: 'error', title: 'Workflow update failed', text: errors.join(' ')});
            } else if (success) {
                swal({type: 'success', title: success});
            }
        });
    </script>
@endpush
@endcan
