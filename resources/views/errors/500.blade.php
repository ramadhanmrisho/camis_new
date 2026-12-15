@extends('errors.layout', ['classPage' => 'error-page', 'activePage' => '500', 'title' => __('CAMIS'), 'pageBackground' => asset("material").'/img/tz-flag.png'])

@section('content')
  <div class="container text-center">
    <div class="row">
      <div class="col-md-12">
        <h1 class="title">500</h1>
        <h2>{{ __('Something went wrong:'}}(</h2>
        <h4>{{ __('Please Contact System Support ')}}</h4>
        <h5>{{ __('Phone:0718087578 , Email:dsss@kazi.go.tz')}}</h5>
      </div>
    </div>
  </div>
@endsection
