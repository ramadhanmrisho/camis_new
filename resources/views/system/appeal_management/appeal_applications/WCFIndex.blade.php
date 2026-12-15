<?php
use Illuminate\Support\Facades;
$has_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','new')->where('receiver_id',Auth::id())->exists();
$has_doc_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','request_doc')->where('receiver_id',Auth::id())->exists();
?>

@can('wcf-access')
@extends('layouts.app', ['activePage' => 'Appeal-Applications', 'menuParent' => 'appeal-application', 'titlePage' => __('Appeal Applications')])
@section('content')
    <div class="content">
        <div class="content" style="font-family: 'Times New Roman'">
            <div class="container-fluid">
                @if (session('document_upload_success'))
                    <div class="alert alert-success" role="status">{{ session('document_upload_success') }}</div>
                @endif

                <div class="row">

                    <style>
                        .text-blue{
                            color: #0c7cd5;
                        }
                        .card-header-blue{
                            color: #0c7cd5;
                        }
                    </style>

                    <style>
                        .card-header-r{
                            color: darkblue;
                        }
                    </style>
                    <a  href="{{route('categoryIndexWCF',['title'=>'requested_doc']) }}" class="col-lg-3 col-md-4 col-sm-4">
                        <div class="card card-stats">
                            <div class="card-header btn-tumblr card-header-icon ">
                                <div class="card-icon">
                                    <i class="fa fa-paperclip"></i>
                                </div>
                                @if(\App\Models\RequestedDocument::where('status','approved')->count()>0)
                                    <h6 class="card-title"><span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b>{{\App\Models\RequestedDocument::where('status','approved')->count()}}</b></span></h6>
                                @endif

                            </div>
                            <div class="card-footer">
                                <div class="stats">
                                    <i class="fa fa-folder-open text-blue"> Requested Documents</i>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a  href="{{route('categoryIndexWCF',['title'=>'submitted_doc']) }}" class="col-lg-3 col-md-4 col-sm-4">
                        <div class="card card-stats">
                            <div class="card-header card-header-info card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-folder-open"></i>
                                </div>
                                @if(\App\Models\RequestedDocument::where('status','uploaded')->count()>0)
                                    <h6 class="card-title"><span class=" col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b>{{\App\Models\RequestedDocument::where('status','uploaded')->get()->count()}}</b></span></h6>
                                @endif

                            </div>
                            <div class="card-footer">
                                <div class="stats">
                                    <i class="fa fa-folder-open text-success"> Submitted Documents</i>
                                </div>
                            </div>
                        </div>
                    </a>


                    <a  href="{{route('appealDecisionIndex') }}" class="col-lg-3 col-md-4 col-sm-4">
                        <div class="card card-stats">
                            <div class="card-header card-header-success card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-check-square-o"></i>
                                </div>
                                @if(\App\Models\AppealApplication::where('status','completed')->count()>0)
                                    <h6 class="card-title"><span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b>{{\App\Models\AppealApplication::where('status','completed')->where('stages','Decision Communicated')->get()->count()}}</b></span></h6>
                                @endif

                            </div>
                            <div class="card-footer">
                                <div class="stats">
                                    <i class="fa fa-check text-success"> Appeal Decisions</i>
                                </div>
                            </div>
                        </div>
                    </a>

                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header card-header-success card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-envelope-o"></i>
                                </div>
                                <h5 class="card-title text-success">{{$title}}</h5>
                            </div>
                            <div class="card-body">
                                <div class="toolbar">
                                    <!--  Here you can write extra buttons/actions for the toolbar        -->
                                </div>



                                @if ($title=="Requested Documents" || $title=="Submitted Documents")

                                <div class="material-datatables">
                                    <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                        <thead class="text-primary">
                                        <tr>
                                            <th>Appeal Number</th>
                                            <th>Review Number</th>
                                            <th>Applicant Name</th>
                                            <th>Document Name</th>
                                            <th>Status</th>

                                            <th class="disabled-sorting text-right">Actions</th>
                                        </tr>
                                        </thead>
                                        <tfoot class="text-primary">

                                        </tfoot>
                                        <tbody>

                                        @foreach($newAppeals as $appeal)

                                            @php
                                                $appeal_exist=\App\Models\AppealApplication::where('id',$appeal->application_id)->first();
                                                 $req_doc=\App\Models\RequestedDocument::where('application_id',$appeal->application_id)->first();
                                            @endphp
                                            <tr>
                                                <td>{{!empty($appeal_exist)?$appeal_exist->appeal_number:""}}</td>
                                                <td>{{!empty($appeal_exist)?$appeal_exist->review_number:""}}</td>
                                                <td>{{$appeal_exist->applicant->first_name.' '.$appeal_exist->applicant->last_name}}</td>
                                                <td>{{$req_doc->document_name}}</td>
                                                <td><span class="badge badge-secondary">{{!empty($req_doc)?$req_doc->status:""}}</span></td>
                                                <td class="td-actions text-right">
                                                    <?php
                                                    $req_doc=\App\Models\RequestedDocument::where('application_id',$appeal->application_id)->first();

                                                    if($req_doc->status=="approved"):?>
                                                    <a href="{{route('uploadDocForm',['id'=>$appeal_exist->id])}}"   rel="tooltip" class="badge badge-success">
                                                        <i class="fa fa-upload"></i> Upload
                                                    </a>
                                                        <?php endif;?>

                                                        <?php if($req_doc->status=="uploaded"):
                                                        $attachment= \App\Models\ApplicationAttachment::where('application_id',$appeal->application_id)->where('uploaded_by','wcf')->first();
                                                        ?>

{{--                                                        <a data-toggle="modal" data-target="#attachment_modal-{{$attachment->attachment_type_id}}" href=""  class="btn btn-outline-primary border border-primary rounded">--}}
{{--                                                            View--}}
{{--                                                        </a>--}}
{{--                                                        <!-- iframe Modal-->--}}
{{--                                                        <div class="modal fade" id="attachment_modal-{{$attachment->attachment_type_id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">--}}
{{--                                                            <div class="modal-dialog" role="document">--}}
{{--                                                                <div class="modal-content">--}}
{{--                                                                    <div class="float-center"><iframe src ="{{URL::to(asset('storage/Attachments/'.$attachment->path))}}" width="550px" height="550px"></iframe></div>--}}
{{--                                                                </div>--}}
{{--                                                            </div>--}}
{{--                                                        </div>--}}
{{--                                                        <!-- End iframe Modal-->--}}

                                                        <a href="{{URL::to(asset('storage/Attachments/'.$attachment->path))}}" target="_blank" class="btn btn-outline-primary border border-primary rounded">
                                                            View Document
                                                        </a>


                                                        @endif
                                                </td>

                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <?php endif;?>




                                @if ($title=="Completed Appeal Applications")

                                <div class="material-datatables">
                                    <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                        <thead class="text-primary">
                                        <tr>
                                            <th>SN</th>
                                            <th>Appeal Number</th>
                                            <th>Review Number</th>
                                            <th>Applicant  Name</th>
                                            <th>Summary of Appeal</th>
                                            <th>Summary of Recommendations</th>

                                            <th class="disabled-sorting text-right">Actions</th>
                                        </tr>
                                        </thead>
                                        <tfoot class="text-primary">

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
                                                <td>{{$appeal->review_number}}</td>
                                                <td>{{$appeal->applicant->first_name.' '.$appeal->applicant->last_name}}</td>
                                                {{--<td>{{\App\Models\AppealRecommendation::where('appeal_application_id',$appeal->id)->first()->summary_of_appeal}}</td>--}}
                                                {{--<td>{{\App\Models\AppealRecommendation::where('appeal_application_id',$appeal->id)->first()->summary_of_recommendation}}</td>--}}
                                                <td>{{!empty($exist) ? $exist->summary_of_appeal : ''}}</td>
                                                <td>{{!empty($exist) ? $exist->summary_of_recommendation : ''}}</td>
                                                <td class="td-actions text-right">
                                                    <a href="{{route('showAppealDecision',['id'=>$appeal->id])}}" rel="tooltip" class="badge badge-info">
                                                        <i class="fa fa-eye"></i> View More
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @endif

                            </div>
                            <!-- end content-->
                        </div>
                        <!--  end card  -->


                    </div>

                    </div>



                </div>
            </div>
        </div>
@endsection

@push('js')
    @if (session('document_upload_success'))
        <script>
            if (typeof swal === 'function') {
                swal({type: 'success', title: @json(session('document_upload_success'))});
            }
        </script>
    @endif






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

    <script>
        var options="";
        $('#exampleModalLong').modal(options)
    </script>
@endpush
@else
    @component('errors.unauthorized')
    @endcomponent
@endcan
