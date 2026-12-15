@extends('layouts.app', ['activePage' => 'unauthorized', 'menuParent' => 'appeal-application', 'titlePage' => __('Access Denied')])
@section('content')
    <div class="content">
        <div class="content" style="font-family: 'Times New Roman'">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="container text-center">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <br>
                                            <br>
                                            <br>
                                            <h1 class="title">401</h1>
                                            <h2>{{ __('You are not authorized to view this page.')}}</h2>
                                            <h4>{{ __('Please Contact System Support.') }}</h4>
                                        </div>
                                    </div>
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
