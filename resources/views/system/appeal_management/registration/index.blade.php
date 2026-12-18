@can('registry')
@extends('layouts.app', ['activePage' => 'appeal-applications', 'menuParent' => 'appeal-application', 'titlePage' => __('Appeal Applications')])
@section('content')
        <div class="content" style="font-family: 'Times New Roman'">

            <div class="container-fluid">

                @if ($registeredAppeal = session('registered_appeal_number'))
                    <div class="alert alert-success" role="status">
                        Appeal registered successfully. Appeal number <strong>{{ $registeredAppeal }}</strong>.
                    </div>
                @endif

                <div class="row">

                    <div class="col-md-12">
                        <div class="float-right">
                            <a href="{{route('manual_registration')}}" class="fa fa-plus btn btn-success mt-4 ml-10" >
                                Register New Application
                            </a>
                        </div>
                        <div class="card">
                            <div class="card-header card-header-success card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-envelope-o"></i>
                                </div>
                                <h5 class="card-title text-success">New Appeal Applications</h5>
                            </div>
                            <div class="card-body">
                                <div class="toolbar">
                                    <!--        Here you can write extra buttons/actions for the toolbar              -->
                                </div>
                                <div class="material-datatables">
                                    <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                        <thead class="text-primary">
                                        <tr>

                                            <th>Appeal Number</th>
                                            <th>Applicant Name</th>
                                            <th>Summary of decision Aggrieved</th>
                                            <th>Reasons for Appeal</th>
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
                                        @foreach($newAppeals as $appeal)
                                            <tr>

                                                <td>{{$appeal->appeal_number}}</td>
                                                <td>{{$appeal->applicant->first_name.' '.$appeal->applicant->last_name}}</td>
                                                <td>{{$appeal->summary_of_decision_agreed}}</td>
                                                <td>{{$appeal->reasons_for_appeal}}</td>
                                                <td class="td-actions text-right">
                                                    <a href="{{route('viewAppeal',['id'=>$appeal->id])}}" rel="tooltip" class="btn btn-info">
                                                        <i class="fa fa-eye"></i> Preview
                                                    </a>

                                                </td>
                                            </tr>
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
@endsection

@push('js')
    @if (session()->has('registered_appeal_number'))
        <script>
            if (typeof swal === 'function') {
                swal({
                    type: 'success',
                    title: 'Appeal registered successfully',
                    text: @json('Appeal number ' . session('registered_appeal_number')),
                    confirmButtonText: 'Done',
                    confirmButtonColor: '#2e7d32'
                });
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
@endpush

@else
    @component('errors.unauthorized')

    @endcomponent
@endcan
