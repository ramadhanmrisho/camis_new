<?php
use Illuminate\Support\Facades;
?>
@can('workflow-access')
@extends('layouts.app', ['activePage' => 'appeal-application', 'menuParent' => 'appeal-application', 'titlePage' => __('On Progress Appeal Applications')])
@section('content')

    <div class="content">


        <div class="content" style="font-family: 'Times New Roman'">

            <div class="container-fluid">
{{--                <a class=" btn btn-warning"  href="{{route('appeal')}}" >--}}
{{--                    <span class="fa fa-mail-reply"></span> Back--}}
{{--                </a>--}}

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header card-header-success card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-envelope-o"></i>
                                </div>
                                <h5 class="card-title text-success">{{'On progress Appeal Applications'}}</h5>
                            </div>
                            <div class="card-body">
                                <div class="toolbar">
                                    <!--        Here you can write extra buttons/actions for the toolbar              -->
                                </div>
                                <!-- ON PROGRESS APPEAL APPLICATIONS BEGIN-->

                                <div class="material-datatables">
                                    <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                        <thead class="text-primary">
                                        <tr>
                                            <th>SN</th>
                                            <th>Appeal Number</th>
                                            <th>Applicant  Name</th>
                                            <th>Assigned To</th>
                                            <th>Assigned Date</th>
                                            <th>Days up Date</th>
{{--                                            <th class="disabled-sorting text-right">Actions</th>--}}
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
                                                $task=\App\Models\Workflow::where('status','active')->where('action','create')->where('appeal_application_id',$appeal->id)->latest('created_at')->first();;

                                                if($task){$assigned_staff=\App\User::where('id',$task->receiver_id)->first();}
                                            @endphp
                                            <tr>
                                                <td>{{++$n.' .'}}</td>
                                                <td>{{$appeal->appeal_number}}</td>
                                                <td>{{$appeal->applicant->first_name.' '.$appeal->applicant->last_name}}</td>
                                                {{--<td>{{\App\Models\AppealRecommendation::where('appeal_application_id',$appeal->id)->first()->summary_of_appeal}}</td>--}}
                                                {{--<td>{{\App\Models\AppealRecommendation::where('appeal_application_id',$appeal->id)->first()->summary_of_recommendation}}</td>--}}
                                                <td>{{!empty($task) ? $assigned_staff->first_name.' '.$assigned_staff->last_name.'['.\App\Role::where('id',$assigned_staff->role_id)->first()->name.']' : ''}}</td>
                                                <td>{{!empty($task) ? date_format( new DateTime($task->created_at), 'jS F Y') : ''}}</td>
                                                <td>{{!empty($task) ? now()->diffInDays(Carbon\Carbon::parse($task->created_at)) : ''}}</td>
{{--                                                <td class="td-actions text-right">--}}
{{--                                                    <a href="{{route('viewAppeal',['id'=>$appeal->id])}}" rel="tooltip" class="badge badge-info">--}}
{{--                                                        <i class="fa fa-edit"></i> Review--}}
{{--                                                    </a>--}}

{{--                                                </td>--}}
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>


                            <!-- ATTENDED APPEAL-->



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
