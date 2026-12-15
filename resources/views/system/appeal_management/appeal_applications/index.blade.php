<?php

use Illuminate\Support\Facades;

$has_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','new')->where('receiver_id',Auth::id())->exists();
$has_doc_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','request_doc')->where('receiver_id',Auth::id())->exists();
$has_submitted_doc_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','submitted_doc_by_wcf')->where('receiver_id',Auth::id())->exists();
$has_panel_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','panel')->where('receiver_id',Auth::id())->exists();
$has_recomendation_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','recommendation')->where('receiver_id',Auth::id())->exists();
$has_decision_letter_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','decision_letter')->where('receiver_id',Auth::id())->exists();
$has_copied=\App\Models\CopiedWorkflow::where('status','active')->where('action','view')->where('receiver_id',Auth::id())->exists();

?>
@can('workflow-access')
@extends('layouts.app', ['activePage' => 'appeal-application', 'menuParent' => 'appeal-application', 'titlePage' => __('Appeal Applications')])


@section('content')
    <div class="content">
        <div class="content" style="font-family: 'Times New Roman'">
            <div class="container-fluid">
                @if ($workflowSuccess = session('decision_letter_success') ?? session('recommendation_forward_success') ?? session('implementation_success'))
                    <div class="alert alert-success" role="status">{{ $workflowSuccess }}</div>
                @endif
                @if ($errors->implementation->any())
                    <div class="alert alert-danger" role="alert">{{ $errors->implementation->first() }}</div>
                @endif

                <div class="row">
                    <a  href="{{route('appealIndex',['status'=>"new"])}}" class="col-lg-3 col-md-6 col-sm-6">
                        <div class="card card-stats">
                            <div class="card-header card-header-info card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-envelope"></i>
                                </div>

                                @if(\App\Models\AppealApplication::where('status','on progress')->count()>0 && $has_task)



                                    <h6 class="card-title"><span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b>
                                                 <?php
                                                        $all_new_tasks=\App\Models\Workflow::all()->where('status','active')->where('category','new')->where('action','create')->where('receiver_id',Auth::id());
                                                         $counter=0;

                                                foreach($all_new_tasks as $new_task){++$counter;}
                                                echo $counter;
                                                ?>
                                            </b></span></h6>
                                @endif

                                @if(\App\Models\AppealApplication::where('status','received')->count()>0 && Auth::user()->role()->first()->name=='Minister')
                                    <h6 class="card-title"><span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b>{{\App\Models\AppealApplication::where('status','received')->get()->count()}}</b></span></h6>
                                @endif
                            </div>
                            <div class="card-footer">
                                <div class="stats">
                                    <i class="fa fa-envelope text-info"> New Appeal Applications</i>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a  href="{{route('appealIndex',['status'=>'recommendation'])}}" class="col-lg-3 col-md-6 col-sm-8">
                        <div class="card card-stats">
                            <div class="card-header card-header-success card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-edit"></i>
                                </div>

                                @if(\App\Models\AppealApplication::where('status','on progress')->count()>0 && $has_recomendation_task)
{{--                                    <h6 class="card-title"><span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b>{{\App\Models\AppealApplication::where('status','on progress')->where('id',\App\Models\Workflow::where('status','active')->where('category','recommendation')->where('action','create')->where('receiver_id',Auth::id())->first()->appeal_application_id)->get()->count()}}</b></span></h6>--}}

                                    <h6 class="card-title"><span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b>
                                                 <?php
                                                $all_recommendation_tasks=\App\Models\Workflow::all()->where('status','active')->where('category','recommendation')->where('action','create')->where('receiver_id',Auth::id());
                                                $recommendation_counter=0;

                                                foreach($all_recommendation_tasks as $recommendation_task){++$recommendation_counter;}
                                                echo $recommendation_counter;
                                                ?>
                                            </b></span></h6>
                                @endif
                            </div>
                            <div class="card-footer">
                                <div class="stats">
                                    <i class="fa fa-edit text-success">Appeal Requiring Recommendation</i>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a  href="{{route('appealIndex',['status'=>'panel'])}}" class="col-lg-3 col-md-6 col-sm-6">
                        <div class="card card-stats">
                            <div class="card-header card-header-secondary card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-slideshare"></i>
                                </div>

                                @if(\App\Models\AppealApplication::where('status','on progress')->count()>0 && $has_panel_task)
{{--                                    <h6 class="card-title"><span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b>{{\App\Models\AppealApplication::where('status','on progress')->where('id',\App\Models\Workflow::where('status','active')->where('category','panel')->where('action','create')->where('receiver_id',Auth::id())->first()->appeal_application_id)->get()->count()}}</b></span></h6>--}}
                                    <h6 class="card-title"><span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b>
                                                     <?php
                                                $all_panel_tasks=\App\Models\Workflow::all()->where('status','active')->where('category','panel')->where('action','create')->where('receiver_id',Auth::id());
                                                $panel_counter=0;

                                                foreach($all_panel_tasks as $request_doc_task){++$panel_counter;}
                                                echo $panel_counter;
                                                ?>
                                            </b></span></h6>
                                @endif
                            </div>
                            <div class="card-footer">
                                <div class="stats">
                                    <i class="fa fa-slideshare text-secondary"> Requiring Panel/External Guidance</i>
                                </div>
                            </div>
                        </div>
                    </a>
                    <style>
                        .text-blue{
                            color: #0c7cd5;
                        }
                        .card-header-blue{
                            color: #0c7cd5;
                        }
                    </style>
                    <a  href="{{route('appealIndex',['status'=>'decision_letter'])}}" class="col-lg-3 col-md-6 col-sm-6">
                        <div class="card card-stats">
                            <div class="card-header card-header-primary card-header-icon" >
                                <div class="card-icon">
                                    <i class="fa fa-file-text"></i>
                                </div>

                                @if(\App\Models\AppealApplication::where('status','on progress')->count()>0 && $has_decision_letter_task)
{{--                                    <h6 class="card-title"><span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b>{{\App\Models\AppealApplication::where('status','on progress')->where('id',\App\Models\Workflow::where('status','active')->where('category','decision_letter')->where('action','create')->where('receiver_id',Auth::id())->first()->appeal_application_id)->get()->count()}}</b></span></h6>--}}

                                    <h6 class="card-title"><span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b>
                                                 <?php
                                                $all_decision_letter_tasks=\App\Models\Workflow::all()->where('status','active')->where('category','decision_letter')->where('action','create')->where('receiver_id',Auth::id());
                                                $decision_letter_counter=0;

                                                foreach($all_decision_letter_tasks as $decision_letter_task){++$decision_letter_counter;}
                                                echo $decision_letter_counter;
                                                ?>
                                            </b></span></h6>

                                @endif
                            </div>
                            <div class="card-footer">
                                <div class="stats">
                                    <i class="fa fa-calendar-check-o text-primary"> Appeal Requiring Decision Letter</i>
                                </div>
                            </div>
                        </div>
                    </a>
                    <style>
                       .card-header-r{
                           color: darkblue;
                       }
                    </style>
                    <a  href="{{route('appealIndex',['status'=>'request_doc'])}}" class="col-lg-3 col-md-4 col-sm-4">
                        <div class="card card-stats">
                            <div class="card-header btn-tumblr card-header-icon ">
                                <div class="card-icon">
                                    <i class="fa fa-folder-open-o"></i>
                                </div>
                                @if(\App\Models\AppealApplication::where('status','on progress')->count()>0 && $has_doc_task)
                                    <h6 class="card-title"><span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b>
                                                     <?php
                                                $all_requested_doc_tasks=\App\Models\Workflow::all()->where('status','active')->where('category','request_doc')->where('action','create')->where('receiver_id',Auth::id());
                                                $request_doc_counter=0;

                                                foreach($all_requested_doc_tasks as $request_doc_task){++$request_doc_counter;}
                                                echo $request_doc_counter;
                                                ?>
                                            </b></span></h6>
                                @endif


                            </div>
                            <div class="card-footer">
                                <div class="stats">
                                    <i class="fa fa-folder-open-o text-blue"> Requested Documents</i>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a  href="{{route('appealIndex',['status'=>'submitted_doc_by_wcf'])}}" class="col-lg-3 col-md-4 col-sm-4">
                        <div class="card card-stats">
                            <div class="card-header card-header-info card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-book"></i>
                                </div>

                                @if(\App\Models\AppealApplication::where('status','on progress')->count()>0 && $has_submitted_doc_task)



                                    <h6 class="card-title"><span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b>
                                                     <?php
                                                         $all_submitted_doc_tasks=\App\Models\Workflow::all()->where('status','active')->where('category','submitted_doc_by_wcf')->where('action','create')->where('receiver_id',Auth::id());
                                                          $doc_counter=0;

                                                foreach($all_submitted_doc_tasks as $doc_task){++$doc_counter;}
                                                echo $doc_counter;
                                                ?>


                                            </b></span></h6>
                                @endif
                            </div>
                            <div class="card-footer">
                                <div class="stats">
                                    <i class="fa fa-book text-success"> Submitted Documents</i>
                                </div>
                            </div>
                        </div>
                    </a>
{{--                    <a  href="{{route('appealIndex',['status'=>'on progress'])}}" class="col-lg-3 col-md-4 col-sm-4">--}}
{{--                        <div class="card card-stats">--}}
{{--                            <div class="card-header card-header-success card-header-icon">--}}
{{--                                <div class="card-icon">--}}
{{--                                    <i class="fa fa-spinner"></i>--}}
{{--                                </div>--}}

{{--                                @if(\App\Models\AppealApplication::where('status','on progress')->count()>0)--}}
{{--                                    <h6 class="card-title"><span class="col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: darkblue"><b>{{\App\Models\AppealApplication::where('status','on progress')->get()->count()}}</b></span></h6>--}}
{{--                                @endif--}}
{{--                            </div>--}}
{{--                            <div class="card-footer">--}}
{{--                                <div class="stats">--}}
{{--                                    <i class="fa fa-refresh text-success"> On progress</i>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </a>--}}
                    <a  href="{{route('appealIndex',['status'=>'copied'])}}" class="col-lg-3 col-md-4 col-sm-4">
                        <div class="card card-stats">
                            <div class="card-header card-header-success card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-envelope-open"></i>
                                </div>

                                @if(\App\Models\AppealApplication::where('status','on progress')->count()>0 && $has_copied)
{{--                                    <h6 class="card-title"><span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b>{{\App\Models\AppealApplication::where('status','on progress')->where('id',\App\Models\CopiedWorkflow::where('status','active')->where('action','view')->where('receiver_id',Auth::id())->first()->appeal_application_id)->get()->count()}}</b></span></h6>--}}

                                    <h6 class="card-title"><span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b>
                                                     <?php
                                                $all_copied_tasks=\App\Models\CopiedWorkflow::all()->where('status','active')->where('action','view')->where('receiver_id',Auth::id());
                                                $copied_counter=0;

                                                foreach($all_copied_tasks as $copied_task){++$copied_counter;}
                                                echo $copied_counter;
                                                ?>

                                            </b></span></h6>

                                @endif
                            </div>
                            <div class="card-footer">
                                <div class="stats">
                                    <i class="fa fa-refresh text-success"> Copied</i>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a  href="{{route('attendedAppealIndex',['status'=>'attended'])}}" class="col-lg-3 col-md-4 col-sm-4">
                        <div class="card card-stats">
                            <div class="card-header card-header-success card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-check-square-o"></i>
                                </div>
                                <?php
                                $assigned=\App\Models\Workflow::where('status','completed')->where('action','create')->where('receiver_id',Auth::id())->select('appeal_application_id')->groupBy('appeal_application_id')->get()->count();
                                ?>

                                <h6 class="card-title"><span class="col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: darkblue"><b><?=$assigned?></b></span></h6>
                            </div>
                            <div class="card-footer">
                                <div class="stats">
                                    <i class="fa fa-check text-success"> Attended</i>
                                </div>
                            </div>
                        </div>
                    </a>
            </div>
        </div>
    </div>
    </div>
@endsection

@push('js')
    @if ($workflowSuccess || $errors->implementation->any())
        @php
            $implementationError = $errors->implementation->first();
        @endphp
        <script>
            if (typeof swal === 'function') {
                const success = @json($workflowSuccess);
                const error = @json($implementationError);
                swal(error ? {type: 'error', title: error} : {type: 'success', title: success});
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
@endpush
@else
    @component('errors.unauthorized')

    @endcomponent
@endcan

