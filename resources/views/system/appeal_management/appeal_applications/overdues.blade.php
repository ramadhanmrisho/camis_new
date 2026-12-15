<?php

use Illuminate\Support\Facades;

?>
@can('workflow-access')
@extends('layouts.app', ['activePage' => 'overdue-appeal-application', 'menuParent' => 'appeal-application', 'titlePage' => __('Overdue Appeal Applications')])

@section('content')

    <div class="content">
        @if ($errors->any())
            <div class="alert alert-danger alert-with-icon" data-notify="container">
                <i class="material-icons" data-notify="icon">notifications</i>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <i class="material-icons">close</i>
                </button>
                <span data-notify="icon" class="now-ui-icons ui-1_bell-53"></span>
                <span data-notify="message">
                     <ul>
                         @foreach ($errors->all() as $error)
                             <li>{{$error}}</li>
                         @endforeach
                </ul>
                </span>
            </div>
        @endif

        <div class="content" style="font-family: 'Times New Roman'">

            <div class="container-fluid">
                {{--                <a class=" btn btn-warning"  href="{{route('appeal')}}" >--}}
                {{--                    <span class="fa fa-mail-reply"></span> Back--}}
                {{--                </a>--}}

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header card-header-warning card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-envelope"></i>
                                </div>
                                <h5 class="card-title text-danger">{{'Overdue Appeal Applications'}}</h5>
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
                                            <th>Due Date[Deadline]</th>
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
                                                $task=\App\Models\Workflow::where('status','active')->where('action','create')->where('appeal_application_id',$appeal->id)->latest('created_at')->first();

                                                if($appeal){$assigned_staff=\App\User::where('id',$appeal->receiver_id)->first();}
                                                $applicant=\App\Models\Applicant::where('id',$appeal->applicant_id)->first();
                                            @endphp
                                            <tr>
                                                <td>{{++$n.' .'}}</td>
                                                <td>{{$appeal->appeal_number}}</td>
                                                <td>{{$applicant->first_name.' '.$applicant->last_name}}</td>
                                                <td><span class="badge badge-danger">{{!empty($appeal) ? $assigned_staff->first_name.' '.$assigned_staff->last_name.'['.\App\Role::where('id',$assigned_staff->role_id)->first()->name.']' : ''}}</span></td>
                                                <td>{{!empty($appeal) ? date_format( new DateTime($appeal->created_at), 'jS F Y') : ''}}</td>
                                                <td>{{!empty($appeal) ? date_format( new DateTime($appeal->deadline), 'jS F Y') : ''}}</td>
                                                <td>{{!empty($appeal) ? now()->diffInDays(Carbon\Carbon::parse($appeal->created_at)) : ''}}</td>
                                                @if($appeal->sender_id==Facades\Auth::id())

                                                    <td class="td-actions text-right">
                                                        <a href="#" data-toggle="modal" data-target="#ReassignForm"><span class="badge badge-success">
                                                                                                                <i class="fa fa-edit"></i> Re Assign</span></a>
                                                    </td>
                                                @endif
                                            </tr>
                                            <!-- Task Reassignment Modal-->
                                            <div class="modal fade" id="ReassignForm" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header card-header card-header-info card-header-icon">
                                                            <h5 class="modal-title" id="exampleModalLongTitle">Task Reassignment</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form class=""  method="POST"  action="{{route('reassign',['id'=>$appeal->appeal_application_id])}}" enctype="multipart/form-data">
                                                                @csrf
                                                                <div class="input-group">
                                                                    <div class="input-group-prepend">
                                                                      <span class="input-group-text"><i class="fa fa-user"></i>
                                                                      </span>
                                                                    </div>
                                                                    <select class="select2-multiple form-control col-md-10" id="receiver_id" data-style="select-with-transition" name="staff_name" title="Select Staff" data-size="10" data-color="info">
                                                                        <option value="">Select Staff</option>
                                                                        @foreach($officers as $officer)
                                                                            <option data-color="info" value="{{$officer->id}}">  {{$officer->first_name.' '.$officer->last_name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="form-group ml-3 mt-4">
                                                                    <h6><span class="fa fa-edit" style="color:deepskyblue">Message</span></h6>
                                                                    <textarea class="form-group required" name="message" id="message" rows=4"></textarea>
                                                                </div>
                                                                <div class="form-group ml-3 mt-4">
                                                                    <label for="deadline" style="color:deepskyblue">Deadline</label>
                                                                    <input type="text" class="form-control datepicker"  id="deadline"   name="deadline">
                                                                </div>
                                                                <div class="text-center mt-4">
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                    <button type="submit" class="btn btn-info" onclick="return confirm('Are you sure you want to Re-assign?')" >Submit</button>
                                                                </div>
                                                            </form>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Reassignment Modal-->
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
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
            // Select2 Multiple
            $('.select2-multiple').select2({
                placeholder: "Select",
                allowClear: true
            });

        });

    </script>
    <script>
        var options="";
        $('#exampleModalLong').modal(options)
    </script>


    <script>
        ClassicEditor
            .create( document.querySelector( '#message' ) )
            .catch( error => {
                console.error( error );
            } );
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
        $(document).ready(function() {
            // initialise Datetimepicker and Sliders
            md.initFormExtendedDatetimepickers();
        });
    </script>
@endpush
@else
    @component('errors.unauthorized')
    @endcomponent
@endcan
