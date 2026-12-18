
<?php
use Illuminate\Support\Facades;
$has_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','new')->where('receiver_id',Auth::id())->exists();
$has_doc_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','request_doc')->where('receiver_id',Auth::id())->exists();
$has_submitted_doc_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','submitted_doc')->where('receiver_id',Auth::id())->exists();
$has_panel_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','panel')->where('receiver_id',Auth::id())->exists();
$has_recomendation_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','recommendation')->where('receiver_id',Auth::id())->exists();
$has_decision_letter_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','decision_letter')->where('receiver_id',Auth::id())->exists();
?>
@can('workflow-access')
@extends('layouts.app', ['activePage' => 'appeal-application', 'menuParent' => 'appeal-application', 'titlePage' => __('Appeal Applications')])
@section('content')
    <div class="content">
        <div class="content" style="font-family: 'Times New Roman'">

            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header card-header-success card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-envelope-o"></i>
                                </div>
                                <h5 class="card-title text-success">{{!is_null($title)?$title:'New Appeal Applications'}}</h5>
                            </div>
                            <div class="card-body">
                                <div class="toolbar">
                                    <!--        Here you can write extra buttons/actions for the toolbar              -->
                                </div>



                                @if ($title=="Requested Documents")


                                    <div class="material-datatables">
                                        <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                            <thead class="text-primary">
                                            <tr>

{{--                                                <td>{{++$n.' .'}}</td>--}}
{{--                                                <td>{{$appeal->appeal_number}}</td>--}}
{{--                                                <td>{{ $appeal->review_number }}</td>--}}
{{--                                                <td>{{$appeal->applicant->first_name.' '.$appeal->applicant->last_name}}</td>--}}
{{--                                                <td>{{!empty($doc)?$doc->document_name:''}}</td>--}}
{{--                                                <td><span class="badge badge-secondary">{{!empty($status)?$status->status:''}}</span></td>--}}
{{--                                                <td><span class="badge badge-warning">{{!is_null(\App\Models\Workflow::where('appeal_application_id',$appeal->id)->where('reply','yes')->where('category','request_doc')->where('receiver_id',\Illuminate\Support\Facades\Auth::id())->first()) ?'Reversed':''}}</span></td>--}}

{{--                                                <td class="td-actions text-right">--}}
{{--                                                    @if(!empty($doc))--}}
{{--                                                    <a href="{{route('showRequestedDoc',['id'=>$appeal->id])}}" rel="tooltip" class="badge badge-info">--}}
{{--                                                        <i class="fa fa-eye"></i> Preview--}}
{{--                                                    </a>--}}
{{--                                                    @endif--}}
{{--                                                </td>--}}

                                                <th>SN</th>
                                                <th>Appeal Number</th>
                                                <th>Review Number</th>
                                                <th>Applicant  Name</th>
                                                <th>Document Name</th>
                                                <th>Status</th>
                                                <th></th>


                                                <th class="disabled-sorting text-right">Actions</th>

                                            </tr>
                                            </thead>
                                            <tfoot class="text-primary">
                                            {{--                                        <tr>--}}
                                            {{--                                            <th>Appeal Number</th>--}}
                                            {{--                                            <th>Applicant Name</th>--}}
                                            {{--                                            <th>Summary of decision Aggrieved</th>--}}
                                            {{--                                            <th>Reasons for Appeal</th>--}}
                                            {{--                                            <th class="disabled-sorting text-right">Actions</th>--}}
                                            {{--                                        </tr>--}}
                                            </tfoot>
                                            <tbody>
                                            @php
                                                $n=0;
                                            @endphp
                                            @foreach($newAppeals as $appeal)
                                                @php
                                                    $doc=\App\Models\RequestedDocument::where('application_id',$appeal->id)->first();
                                                    $status=\App\Models\RequestedDocument::where('application_id',$appeal->id)->first();
                                                @endphp

                                                <tr>
                                                    <td>{{++$n.' .'}}</td>
                                                    <td>{{$appeal->appeal_number}}</td>
                                                    <td>{{ $appeal->review_number }}</td>
                                                    <td>{{$appeal->applicant->first_name.' '.$appeal->applicant->last_name}}</td>
                                                    <td>{{!empty($doc)?$doc->document_name:''}}</td>

                                                    <td><span class="badge badge-secondary">{{!empty($status)?$status->status:''}}</span></td>
                                                    <td><span class="badge badge-warning">{{!is_null(\App\Models\Workflow::where('appeal_application_id',$appeal->id)->where('reply','yes')->where('category','request_doc')->where('receiver_id',\Illuminate\Support\Facades\Auth::id())->first()) ?'Reversed':''}}</span></td>


                                                    <td class="td-actions text-right">
                                                        @if(!empty($doc))
                                                            <a href="{{route('showRequestedDoc',['id'=>$appeal->id])}}" rel="tooltip" class="badge badge-info">
                                                                <i class="fa fa-eye"></i> Preview
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            <!-- SUBMITTED DOC-->

                                @if ($title=="Submitted Documents")
                                    <div class="material-datatables">
                                        <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                            <thead class="text-primary">
                                            <tr>
                                                <th>SN</th>
                                                <th>Appeal Number</th>
                                                <th>Applicant Name</th>
                                                <th>Document Name</th>
                                                <th>Status</th>



                                                <td><span class="badge badge-secondary">{{!empty($status)?$status->status:""}}</span></td>

                                                <td class="td-actions text-right">
                                                @if(!empty($dock))
                                                    <a href="{{route('showSubmittedDoc',['id'=>$appeal->id])}}" rel="tooltip" class="badge badge-info">
                                                        <i class="fa fa-eye"></i> Preview
                                                    </a>
                                                    @endif
                                                </td>

                                                <th class="disabled-sorting text-right">Actions</th>

                                            </tr>
                                            </thead>
                                            <tfoot class="text-primary">
                                            {{--                                        <tr>--}}
                                            {{--                                            <th>Appeal Number</th>--}}
                                            {{--                                            <th>Applicant Name</th>--}}
                                            {{--                                            <th>Summary of decision Aggrieved</th>--}}
                                            {{--                                            <th>Reasons for Appeal</th>--}}
                                            {{--                                            <th class="disabled-sorting text-right">Actions</th>--}}
                                            {{--                                        </tr>--}}
                                            </tfoot>
                                            <tbody>
                                            @php
                                                $n=0;
                                            @endphp
                                            @foreach($newAppeals as $appeal)

                                                @php
                                                    $dock=\App\Models\RequestedDocument::where('application_id',$appeal->id)->first();
                                                    $status=\App\Models\RequestedDocument::where('application_id',$appeal->id)->first();
                                                @endphp
                                                <tr>
                                                    <td>{{++$n.' .'}}</td>
                                                    <td>{{$appeal->appeal_number}}</td>
                                                    <td>{{$appeal->applicant->first_name.' '.$appeal->applicant->last_name}}</td>

                                                    <td>{{!empty($dock)?$dock->document_name:''}}</td>

                                                    <td><span class="badge badge-secondary">{{!empty($status)?$status->status:""}}</span></td>

                                                    <td class="td-actions text-right">

                                                        <a href="{{route('showSubmittedDoc',['id'=>$appeal->id])}}" rel="tooltip" class="badge badge-info">
                                                            <i class="fa fa-eye"></i> Preview
                                                        </a>

                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif

                            <!-- SUBMITTED DOC-->


                                @if ($title=="New Appeal Applications")

                                    <div class="material-datatables">
                                        <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                            <thead class="text-primary">
                                            <tr>
                                                <th>S/N</th>
                                                <th>Appeal Number</th>
                                                <th>Applicant  Name</th>
                                                <th>Summary of Decision </th>
                                                <th>Reason of Appeal </th>
                                                <th></th>

                                                <th class="disabled-sorting text-right">Actions</th>
                                            </tr>
                                            </thead>
                                            <tfoot class="text-primary">
                                            {{--                                        <tr>--}}
                                            {{--                                            <th>Appeal Number</th>--}}
                                            {{--                                            <th>Applicant Name</th>--}}
                                            {{--                                            <th>Summary of decision Aggrieved</th>--}}
                                            {{--                                            <th>Reasons for Appeal</th>--}}
                                            {{--                                            <th class="disabled-sorting text-right">Actions</th>--}}
                                            {{--                                        </tr>--}}
                                            </tfoot>
                                            <tbody>
                                            @php
                                                $n=0;
                                            @endphp
                                            @foreach($newAppeals as $appeal)
                                                <tr>
                                                    <td>{{++$n.' .'}}</td>
                                                    <td>{{$appeal->appeal_number}}</td>
                                                    <td>{{$appeal->applicant->first_name.' '.$appeal->applicant->last_name}}</td>
                                                    <td>{{$appeal->summary_of_decision_agreed}}</td>
                                                    <td>{{$appeal->reasons_for_appeal}}</td>
                                                    <td><span class="badge badge-danger">{{!is_null(\App\Models\Workflow::where('appeal_application_id',$appeal->id)->where('reply','yes')->where('receiver_id',\Illuminate\Support\Facades\Auth::id())->first()) ?'Reversed':''}}</span></td>

                                                    <td class="td-actions text-right">
                                                        <a href="{{route('viewAppeal',['id'=>$appeal->id])}}" rel="tooltip" class="badge badge-info" data-appeal-preview>
                                                            <i class="fa fa-eye"></i> Preview
                                                        </a>
                                                    </td>

                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif


                                @if ($title=="Copied Appeal Applications")

                                    <div class="material-datatables">
                                        <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                            <thead class="text-primary">
                                            <tr>
                                                <th>S/N</th>
                                                <th>Appeal Number</th>
                                                <th>Applicant  Name</th>
                                                <th>Summary of Decision </th>
                                                <th>Reason of Appeal </th>
                                                <th></th>

                                                <th class="disabled-sorting text-right">Actions</th>
                                            </tr>
                                            </thead>
                                            <tfoot class="text-primary">
                                            {{--                                        <tr>--}}
                                            {{--                                            <th>Appeal Number</th>--}}
                                            {{--                                            <th>Applicant Name</th>--}}
                                            {{--                                            <th>Summary of decision Aggrieved</th>--}}
                                            {{--                                            <th>Reasons for Appeal</th>--}}
                                            {{--                                            <th class="disabled-sorting text-right">Actions</th>--}}
                                            {{--                                        </tr>--}}
                                            </tfoot>
                                            <tbody>
                                            @php
                                                $n=0;
                                            @endphp
                                            @foreach($newAppeals as $appeal)
                                                <tr>
                                                    <td>{{++$n.' .'}}</td>
                                                    <td>{{$appeal->appeal_number}}</td>
                                                    <td>{{$appeal->applicant->first_name.' '.$appeal->applicant->last_name}}</td>
                                                    <td>{{$appeal->summary_of_decision_agreed}}</td>
                                                    <td>{{$appeal->reasons_for_appeal}}</td>
                                                    <td><span class="badge badge-danger">{{!is_null(\App\Models\Workflow::where('appeal_application_id',$appeal->id)->where('reply','yes')->where('receiver_id',\Illuminate\Support\Facades\Auth::id())->first()) ?'Reversed':''}}</span></td>
                                                    <td class="td-actions text-right">

                                                        <a href="{{route('viewAppeal',['id'=>$appeal->id])}}" rel="tooltip" class="badge badge-info" data-appeal-preview>
                                                            <i class="fa fa-eye"></i> Preview
                                                        </a>

                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif


                            <!-- PANEL BEGIN-->


                                @if ($title=="Appeal Requiring Panel/External Guidance")

                                    <div class="material-datatables">
                                        <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                            <thead class="text-primary">
                                            <tr>
                                                <th>SN</th>
                                                <th>Appeal Number</th>
                                                <th>Applicant  Name</th>
                                                <th>Claim Appeal Summary</th>
                                                <th>Reason(s) for Requiring Panel of Experts/Guidance</th>

                                                <th class="disabled-sorting text-right">Actions</th>
                                            </tr>
                                            </thead>
                                            <tfoot class="text-primary">
                                            {{--                                        <tr>--}}
                                            {{--                                            <th>Appeal Number</th>--}}
                                            {{--                                            <th>Applicant Name</th>--}}
                                            {{--                                            <th>Summary of decision Aggrieved</th>--}}
                                            {{--                                            <th>Reasons for Appeal</th>--}}
                                            {{--                                            <th class="disabled-sorting text-right">Actions</th>--}}
                                            {{--                                        </tr>--}}
                                            </tfoot>
                                            <tbody>
                                            @php
                                                $n=0;
                                            @endphp
                                            @foreach($newAppeals as $appeal)
                                                @php
                                                    $a_exist=\App\Models\SummaryReport::where('appeal_application_id',$appeal->id)->first();
                                                     $req=\App\Models\SummaryReport::where('appeal_application_id',$appeal->id)->first();
                                                @endphp
                                                <tr>
                                                    <td>{{++$n.' .'}}</td>
                                                    <td>{{$appeal->appeal_number}}</td>
                                                    <td>{{$appeal->applicant->first_name.' '.$appeal->applicant->last_name}}</td>
                                                    <td>{{!empty($a_exist)?$a_exist->claim_appeal_report:''}}</td>
                                                    <td>{{!empty($req)?$req->reasons_for_requiring:''}}</td>

                                                    <td class="td-actions text-right">
                                                        @if(!empty($a_exist))
                                                            <a href="{{route('showSubmittedDoc',['id'=>$appeal->id])}}" rel="tooltip" class="badge badge-info">
                                                                <i class="fa fa-eye"></i> Preview
                                                            </a>
                                                        @endif
                                                    </td>

                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif

                            <!-- PANEL END-->

                                <!-- RECOMMENDATION BEGIN-->
                                @if($title=="Appeal Requiring Recommendations")

                                    <div class="material-datatables">
                                        <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                            <thead class="text-primary">
                                            <tr>
                                                <th>SN</th>
                                                <th>Appeal Number</th>
                                                <th>Applicant  Name</th>
                                                <th>Summary of Appeal</th>
                                                <th>Summary of Recommendations</th>

                                                <th class="disabled-sorting text-right">Actions</th>
                                            </tr>
                                            </thead>
                                            <tfoot class="text-primary">
                                            {{--                                        <tr>--}}
                                            {{--                                            <th>Appeal Number</th>--}}
                                            {{--                                            <th>Applicant Name</th>--}}
                                            {{--                                            <th>Summary of decision Aggrieved</th>--}}
                                            {{--                                            <th>Reasons for Appeal</th>--}}
                                            {{--                                            <th class="disabled-sorting text-right">Actions</th>--}}
                                            {{--                                        </tr>--}}
                                            </tfoot>
                                            <tbody>
                                            @php
                                                $n=0;
                                            @endphp
                                            @foreach($newAppeals as $appeal)
                                                @php

                                                    $exist=$appeal->latestRecommendation;

                                                @endphp
                                                <tr>
                                                    <td>{{++$n.' .'}}</td>
                                                    <td>{{$appeal->appeal_number}}</td>
                                                    <td>{{ trim(($appeal->applicant->first_name ?? '') . ' ' . ($appeal->applicant->last_name ?? '')) }}</td>
                                                    <td>{{!empty($exist) ? $exist->summary_of_appeal : ''}}</td>
                                                    <td>{{!empty($exist) ? $exist->summary_of_recommendation : ''}}</td>

                                                    <td class="td-actions text-right">
                                                        @if(!empty($exist))
                                                            <a href="{{route('showRecommendation',['id'=>$appeal->id])}}" rel="tooltip" class="badge badge-info">
                                                                <i class="fa fa-eye"></i> Review
                                                            </a>
                                                        @endif
                                                    </td>

                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif

                            <!-- RECOMMENDATION END-->

                                <!-- DECISION LETTER BEGIN-->
                                @if ($title=="Appeal Requiring Decision Letter")

                                    <div class="material-datatables">
                                        <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                            <thead class="text-primary">
                                            <tr>
                                                <th>SN</th>
                                                <th>Appeal Number</th>
                                                <th>Applicant  Name</th>
                                                <th>Summary of Appeal</th>
                                                <th>Summary of Recommendations</th>

                                                <th class="disabled-sorting text-right">Actions</th>
                                            </tr>
                                            </thead>
                                            <tfoot class="text-primary">
                                            {{--                                        <tr>--}}
                                            {{--                                            <th>Appeal Number</th>--}}
                                            {{--                                            <th>Applicant Name</th>--}}
                                            {{--                                            <th>Summary of decision Aggrieved</th>--}}
                                            {{--                                            <th>Reasons for Appeal</th>--}}
                                            {{--                                            <th class="disabled-sorting text-right">Actions</th>--}}
                                            {{--                                        </tr>--}}
                                            </tfoot>
                                            <tbody>
                                            @php
                                                $n=0;
                                            @endphp
                                            @foreach($newAppeals as $appeal)
                                                @php
                                                    $exist=\App\Models\AppealRecommendation::where('appeal_application_id',$appeal->id)->first();
                                                @endphp
                                                <tr>
                                                    <td>{{++$n.' .'}}</td>
                                                    <td>{{$appeal->appeal_number}}</td>
                                                    <td>{{$appeal->applicant->first_name.' '.$appeal->applicant->last_name}}</td>
                                                    {{--<td>{{\App\Models\AppealRecommendation::where('appeal_application_id',$appeal->id)->first()->summary_of_appeal}}</td>--}}
                                                    {{--<td>{{\App\Models\AppealRecommendation::where('appeal_application_id',$appeal->id)->first()->summary_of_recommendation}}</td>--}}
                                                    <td>{{!empty($exist) ? $exist->summary_of_appeal : ''}}</td>
                                                    <td>{{!empty($exist) ? $exist->summary_of_recommendation : ''}}</td>
                                                    <td class="td-actions text-right">
                                                        @if(!empty($exist))
                                                            <a href="{{route('showDecisionLetter',['id'=>$appeal->id])}}" rel="tooltip" class="badge badge-info">
                                                                <i class="fa fa-eye"></i> Review
                                                            </a>
                                                        @endif


                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif

                            <!-- DECISION LETTER END-->


                                <!-- ATTENDED APPEAL APPLICATIONS BEGIN-->


                                @if ($title=="Attended Appeal Applications")

                                    <div class="material-datatables">
                                        <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                            <thead class="text-primary">
                                            <tr>
                                                <th>SN</th>
                                                <th>Appeal Number</th>
                                                <th>Applicant  Name</th>
                                                <th>Summary of Appeal</th>
                                                <th>Summary of Recommendations</th>

                                                <th class="disabled-sorting text-right">Actions</th>
                                            </tr>
                                            </thead>
                                            <tfoot class="text-primary">
                                            {{--                                        <tr>--}}
                                            {{--                                            <th>Appeal Number</th>--}}
                                            {{--                                            <th>Applicant Name</th>--}}
                                            {{--                                            <th>Summary of decision Aggrieved</th>--}}
                                            {{--                                            <th>Reasons for Appeal</th>--}}
                                            {{--                                            <th class="disabled-sorting text-right">Actions</th>--}}
                                            {{--                                        </tr>--}}
                                            </tfoot>
                                            <tbody>
                                            @php
                                                $n=0;
                                            @endphp
                                            @foreach($newAppeals as $appeal)
                                                @php
                                                    $exist=\App\Models\AppealRecommendation::where('appeal_application_id',$appeal->id)->first();
                                                @endphp
                                                <tr>
                                                    <td>{{++$n.' .'}}</td>
                                                    <td>{{$appeal->appeal_number}}</td>
                                                    <td>{{$appeal->applicant->first_name.' '.$appeal->applicant->last_name}}</td>
                                                    {{--<td>{{\App\Models\AppealRecommendation::where('appeal_application_id',$appeal->id)->first()->summary_of_appeal}}</td>--}}
                                                    {{--<td>{{\App\Models\AppealRecommendation::where('appeal_application_id',$appeal->id)->first()->summary_of_recommendation}}</td>--}}
                                                    <td>{{!empty($exist) ? $exist->summary_of_appeal : ''}}</td>
                                                    <td>{{!empty($exist) ? $exist->summary_of_recommendation : ''}}</td>
                                                    <td class="td-actions text-right">
                                                        @if(!empty($exist))
                                                            <a href="{{route('showAttended',['id'=>$appeal->id])}}" rel="tooltip" class="badge badge-info">
                                                                <i class="fa fa-eye"></i> Preview
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                            @endif

                            <!-- ATTENDED APPEAL-->



                                <!-- COMPLETED  APPEAL APPLICATIONS BEGIN-->


                                @if ($title=="Completed Appeal Applications")

                                    <div class="material-datatables">
                                        <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                            <thead class="text-primary">
                                            <tr>
                                                <th>SN</th>
                                                <th>Appeal Number</th>
                                                <th>Applicant  Name</th>
                                                <th>Summary of Appeal</th>
                                                <th>Summary of Recommendations</th>

                                                <th class="disabled-sorting text-right">Actions</th>
                                            </tr>
                                            </thead>
                                            <tfoot class="text-primary">
                                            {{--                                        <tr>--}}
                                            {{--                                            <th>Appeal Number</th>--}}
                                            {{--                                            <th>Applicant Name</th>--}}
                                            {{--                                            <th>Summary of decision Aggrieved</th>--}}
                                            {{--                                            <th>Reasons for Appeal</th>--}}
                                            {{--                                            <th class="disabled-sorting text-right">Actions</th>--}}
                                            {{--                                        </tr>--}}
                                            </tfoot>
                                            <tbody>
                                            @php
                                                $n=0;
                                            @endphp
                                            @foreach($newAppeals as $appeal)
                                                @php
                                                    $exist=\App\Models\AppealRecommendation::where('appeal_application_id',$appeal->id)->first();
                                                @endphp
                                                <tr>
                                                    <td>{{++$n.' .'}}</td>
                                                    <td>{{$appeal->appeal_number}}</td>
                                                    <td>{{$appeal->applicant->first_name.' '.$appeal->applicant->last_name}}</td>
                                                    {{--<td>{{\App\Models\AppealRecommendation::where('appeal_application_id',$appeal->id)->first()->summary_of_appeal}}</td>--}}
                                                    {{--<td>{{\App\Models\AppealRecommendation::where('appeal_application_id',$appeal->id)->first()->summary_of_recommendation}}</td>--}}
                                                    <td>{{!empty($exist) ? $exist->summary_of_appeal : ''}}</td>
                                                    <td>{{!empty($exist) ? $exist->summary_of_recommendation : ''}}</td>
                                                    <td class="td-actions text-right">
                                                        @if(!empty($exist))
                                                            <a href="{{route('showAttended',['id'=>$appeal->id])}}" rel="tooltip" class="badge badge-info">
                                                                <i class="fa fa-eye"></i> View More
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif

                                <!-- COMPLETED APPEAL END-->



                            </div>
                            <!-- end content-->
                        </div>
                        <!--  end card  -->
                    </div>
                    <!-- end col-md-12 -->
                </div>
            </div>
        </div>
    </div>

@endsection

@push('js')

    <script>
        (function () {
            let loadingLink;
            let originalLabel;
            let modalOpen = false;

            document.addEventListener('click', function (event) {
                const link = event.target.closest('a[data-appeal-preview]');
                if (!link || event.defaultPrevented || event.button !== 0 ||
                    event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

                if (loadingLink) {
                    event.preventDefault();
                    return;
                }

                loadingLink = link;
                originalLabel = link.innerHTML;
                link.textContent = @json(__('Please wait…'));
                link.setAttribute('aria-busy', 'true');

                if (typeof swal === 'function') {
                    modalOpen = true;
                    swal({
                        title: @json(__('Please wait…')),
                        text: @json(__('Loading appeal details.')),
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        onOpen: function () { swal.showLoading(); }
                    });
                }
            });

            window.addEventListener('pageshow', function () {
                if (!loadingLink) return;
                loadingLink.innerHTML = originalLabel;
                loadingLink.removeAttribute('aria-busy');
                loadingLink = null;
                if (modalOpen) swal.close();
                modalOpen = false;
            });
        })();
    </script>

    <script>
        $(document).ready(function() {
            // Javascript method's body can be found in assets/js/demos.js
            md.initDashboardPageCharts();
            md.initVectorMap();

        });
    </script>
    <script>
        $(document).ready(function() {
            $('#datatables').DataTable({
                "pagingType": "full_numbers",
                "lengthMenu": [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"]
                ],
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search Appeals",
                }
            });

            var table = $('#datatable').DataTable();

            // Edit record
            table.on('click', '.edit', function() {
                $tr = $(this).closest('tr');
                var data = table.row($tr).data();
                alert('You press on Row: ' + data[0] + ' ' + data[1] + ' ' + data[2] + '\'s row.');
            });

            // Delete a record
            table.on('click', '.remove', function(e) {
                $tr = $(this).closest('tr');
                table.row($tr).remove().draw();
                e.preventDefault();
            });

            //Like record
            table.on('click', '.like', function() {
                alert('You clicked on Like button');
            });
        });
    </script>
@endpush
@else
    @component('errors.unauthorized')
    @endcomponent
@endcan
