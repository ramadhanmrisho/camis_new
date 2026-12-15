{{--@can('workflow-access')--}}
@extends('layouts.app', ['activePage' => 'appeal-application', 'menuParent' => 'appeal-application', 'titlePage' => __('Appeal Application')])
@section('content')
    <div class="content mt-4">
        <div>

        </div>
        <div class="container-fluid">
            <div class="col-md-12">
                <div class="card ">
                    <div class="card-body ">
                        <section id="requested-documents" class="mb-4" aria-labelledby="requested-documents-heading">
                            <h4 id="requested-documents-heading" class="card-title">Requested documents</h4>
                            @if (session('document_decision_success'))
                                <div class="alert alert-success" role="status">{{ session('document_decision_success') }}</div>
                            @endif
                            @if ($errors->documentDecision->any())
                                <div class="alert alert-danger" role="alert">
                                    <ul class="mb-0">
                                        @foreach ($errors->documentDecision->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if ($documentRequests->isEmpty())
                                <p class="text-muted mb-0">No documents have been requested for this appeal.</p>
                            @else
                                <div class="table-responsive">
                                    <table class="table mb-0">
                                        <thead>
                                            <tr>
                                                <th scope="col">Document</th>
                                                <th scope="col">Requested by</th>
                                                <th scope="col">Requested on</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($documentRequests as $document)
                                                <tr>
                                                    <th scope="row">{{ $document->document_name }}</th>
                                                    <td>{{ trim(($document->requester->first_name ?? '') . ' ' . ($document->requester->last_name ?? '')) ?: '—' }}</td>
                                                    <td>{{ $document->created_at ? $document->created_at->format('d M Y, H:i') : '—' }}</td>
                                                    <td>
                                                        @switch($document->status)
                                                            @case('pending')
                                                                <span class="badge badge-warning">Awaiting DSS decision</span>
                                                                @break
                                                            @case('approved')
                                                                <span class="badge badge-info">Approved · awaiting WCF upload</span>
                                                                @break
                                                            @case('rejected')
                                                                <span class="badge badge-danger">Rejected</span>
                                                                @break
                                                            @case('uploaded')
                                                                <span class="badge badge-success">Uploaded by WCF</span>
                                                                @break
                                                            @default
                                                                {{ ucfirst($document->status) }}
                                                        @endswitch
                                                    </td>
                                                    <td>
                                                        @if ($pendingDecision && $pendingDecision->id === $document->id)
                                                            <div class="d-flex flex-wrap">
                                                                <form method="POST" action="{{ route('approve_request_doc', ['id' => $application_id]) }}" data-document-decision="approve" class="mr-2">
                                                                    @csrf
                                                                    <input type="hidden" name="requested_document_id" value="{{ $document->id }}">
                                                                    <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                                                </form>
                                                                <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#decline_request_doc">Reject</button>
                                                            </div>
                                                        @elseif ($file = $requestedFiles->get($document->id))
                                                            <a class="btn btn-sm btn-outline-info" href="{{ asset('storage/Attachments/' . rawurlencode($file->path)) }}" target="_blank" rel="noopener">Open document</a>
                                                        @elseif ($document->status === 'uploaded')
                                                            <a class="btn btn-sm btn-link" data-toggle="tab" href="#link3" role="tab">View in Document Centre</a>
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </section>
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
                                <a class="nav-link fa fa-folder-open-o" data-toggle="tab" href="#link3" role="tablist">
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

                            @if(!\App\Models\Workflow::where('appeal_application_id',$application_id)->exists())
                                <div class="tab-pane active" id="link1">
                                    @else
                                        <div class="tab-pane " id="link1">
                                            @endif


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
                                                                        {{ \App\Models\BenefitType::where('id', $selected_benefit_type)->value('name') ?? '—' }}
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

                                        @if(\App\Models\Workflow::where('appeal_application_id',$application_id)->where('category','request_doc')->exists())
                                            <div class="tab-pane active"  id="link2">
                                                @else
                                                    <div class="tab-pane " id="link2">
                                                        @endif
                                                        <div class="col-md-12">
                                                            <?php
                                                            use App\Models\RequestedDocument; ?>
                                                             <ul class="timeline timeline-simple">
                                                                @foreach($workflow as $minute)
                                                                    <?php
                                                                    $sender = $minute->sender;
                                                                    $receiver = $minute->receiver;
                                                                    ?>
                                                                    <li class="timeline-inverted">
                                                                        <div class="timeline-badge info">
                                                                            <i class="fa fa-user"></i>
                                                                        </div>
                                                                        <div class="timeline-panel">
                                                                            <div class="timeline-heading">
                                                                                <span class="badge badge-pill badge-info">{{ trim(($sender->first_name ?? '') . ' ' . ($sender->last_name ?? '')) ?: '—' }} @if ($sender->role->name ?? null) ({{ $sender->role->name }}) @endif</span>
                                                                            </div>
                                                                            <div class="timeline-body">
                                                                                <p>{{$minute->minute}}</p>
                                                                                <p>To: {{ trim(($receiver->first_name ?? '') . ' ' . ($receiver->last_name ?? '')) ?: '—' }}</p>
                                                                                <h6>
                                                                                    <i class="ti-time"></i>Date: {{strtolower(date('d-m-Y H:i:s',strtotime($minute->created_at)))}} @if($minute->reply=="yes")<span class="material-icons" style="color:darkblue;size:100px">reply</span>@endif<br>
                                                                                    @if(!is_null($minute->deadline))
                                                                                        <i class="badge badge-secondary pull-right"> Deadline: {{!is_null($minute->deadline)?date('d-m-Y',strtotime($minute->deadline)):''}}</i>
                                                                                    @endif
                                                                                </h6>
                                                                                <hr>
                                                                                @if(\Illuminate\Support\Facades\Auth::id()===$has_assigned && $last_id==$minute->id)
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

                                                    <div class="tab-pane" id="link3">
                                                        <?php
                                                        $user=\Illuminate\Support\Facades\Auth::user();

                                                        if($user->hasRole('Officer') && !RequestedDocument::where('application_id',$application_id)->exists()):
                                                        ?>
                                                        <div class=" pull-right col-md-4 col-sm-5">
                                                            <button class="btn btn-tumblr" type="button" data-toggle="modal" data-target="#request_doc" >
                                                                <i class="fa fa-paperclip"></i> Request Doc WCF
                                                            </button>
                                                        </div>
                                                            <?php endif;?>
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
                                                                        <td style="padding-left: 7px"> {{strtoupper(!empty($attachment->created_by)? \App\User::where('id',$attachment->created_by)->first()->first_name.' '.\App\User::where('id',$attachment->created_by)->first()->last_name:'Applicant')}}</td>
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
                                                                                   {{ \App\Region::where('id', $appeal_checklist->region_id ?? null)->value('name') ?? '—' }}
                                                                                </td>
                                                                                <td>
                                                                                    {{ \App\District::where('id', $appeal_checklist->district_id ?? null)->value('name') ?? '—' }}
                                                                                </td>
                                                                                <td>
                                                                                    {{ $appeal_checklist->physical_address ?? '—' }}
                                                                                </td>
                                                                                <td>
                                                                                    {{ \App\Models\BenefitType::where('id', $selected_benefit_type)->value('name') ?? '—' }}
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
                                <form class=""  method="POST"  action="{{route('reverse_requestDoc',['id'=>$application_id])}}" enctype="multipart/form-data">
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

                                <form class=""  method="POST"  action="{{route('reply_requestDoc',['id'=>$application_id])}}" enctype="multipart/form-data">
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


                @if ($pendingDecision)
                    <div class="modal fade" id="decline_request_doc" tabindex="-1" role="dialog" aria-labelledby="reject-document-title" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="reject-document-title">Reject document request</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                                </div>
                                <form method="POST" action="{{ route('decline_request_doc', ['id' => $application_id]) }}" data-document-decision="reject">
                                    @csrf
                                    <input type="hidden" name="requested_document_id" value="{{ $pendingDecision->id }}">
                                    <div class="modal-body">
                                        <p>{{ $pendingDecision->document_name }}</p>
                                        <label for="rejection_reason">Reason for rejection</label>
                                        <textarea class="form-control border rounded p-2" name="rejection_reason" id="rejection_reason" rows="4" maxlength="10000" required>{{ old('rejection_reason') }}</textarea>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-danger">Reject request</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif



            </div>
            @endsection



            @push('js')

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
                @php
                    $decisionErrors = $errors->documentDecision->all();
                @endphp
                <script>
                    $(function () {
                        let submitting = false;

                        document.querySelectorAll('[data-document-decision]').forEach(function (form) {
                            const reject = form.dataset.documentDecision === 'reject';
                            const reason = form.elements.rejection_reason;
                            if (reason) {
                                reason.addEventListener('input', function () { reason.setCustomValidity(''); });
                            }

                            form.addEventListener('submit', function (event) {
                                event.preventDefault();
                                if (submitting) return;
                                if (reason && !reason.value.trim()) {
                                    reason.setCustomValidity('Enter a reason for rejecting the request.');
                                    reason.reportValidity();
                                    return;
                                }

                                submitting = true;
                                const buttons = document.querySelectorAll('[data-document-decision] button[type="submit"], [data-target="#decline_request_doc"]');
                                buttons.forEach(function (button) { button.disabled = true; });

                                function save() {
                                    if (typeof swal === 'function') {
                                        swal({
                                            target: reject ? '#decline_request_doc' : 'body',
                                            title: 'Saving decision',
                                            text: 'Please wait…',
                                            showConfirmButton: false,
                                            allowEscapeKey: false,
                                            allowOutsideClick: false,
                                            onOpen: function () { swal.showLoading(); }
                                        });
                                    }
                                    HTMLFormElement.prototype.submit.call(form);
                                }

                                if (typeof swal !== 'function') {
                                    save();
                                    return;
                                }
                                swal({
                                    target: reject ? '#decline_request_doc' : 'body',
                                    type: 'question',
                                    title: reject ? 'Reject this document request?' : 'Approve this document request?',
                                    text: reject ? 'The request will return to the officer.' : 'The request will be sent to WCF for upload.',
                                    confirmButtonText: reject ? 'Reject request' : 'Approve request',
                                    showCancelButton: true
                                }).then(function (result) {
                                    if (result.value) save();
                                    else {
                                        submitting = false;
                                        buttons.forEach(function (button) { button.disabled = false; });
                                    }
                                });
                            });
                        });

                        window.addEventListener('pageshow', function (event) {
                            if (!event.persisted || !submitting) return;
                            submitting = false;
                            document.querySelectorAll('[data-document-decision] button[type="submit"], [data-target="#decline_request_doc"]')
                                .forEach(function (button) { button.disabled = false; });
                            if (typeof swal === 'function') swal.close();
                        });

                        const errors = @json($decisionErrors);
                        const success = @json(session('document_decision_success'));
                        if (typeof swal === 'function') {
                            if (errors.length) swal({type: 'error', title: 'Decision could not be saved', text: errors.join(' ')});
                            else if (success) swal({type: 'success', title: success});
                        }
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
    @endpush
{{--    @else--}}
{{--        @component('errors.unauthorized')--}}
{{--        @endcomponent--}}
{{--    @endcan--}}
