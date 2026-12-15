@extends('layouts.app', ['activePage' => 'dashboard', 'menuParent' => 'dashboard', 'titlePage' => __('Executive Dashboard')])

@section('content')
@php
    $canViewAppeals = auth()->user()->can('workflow-access');
    $cards = [
        ['registered', 'Registered', $stages['registered']['count'], 'info', 'material-icons', 'folder_open', 'Total Registered Appeals'],
        ['heard', 'Heard', $stages['heard']['count'], 'primary', 'fa fa-slideshare', '', 'Total Heard Appeals'],
        ['completed', 'Completed', $stages['completed']['count'], 'success', 'fa fa-check-square-o', '', 'Decision Communicated'],
        ['all', 'Total', $total, 'info', 'fa fa-building', '', 'Total Received Appeals'],
    ];
    $activityLabels = ['Received', 'Heard', 'Decision Communicated'];
@endphp
<style>
    .executive-dashboard .dashboard-heading { margin-bottom: 1.25rem; }
    .executive-dashboard .dashboard-heading h1 { font-size: 1.85rem; font-weight: 600; margin: 0 0 .25rem; }
    .executive-dashboard .dashboard-heading p { color: #526071; margin: 0; }
    .executive-dashboard .summary-card { color: inherit; display: flex; transition: box-shadow .18s, transform .18s; }
    .executive-dashboard a.summary-card:hover, .executive-dashboard a.summary-card:focus-visible {
        box-shadow: 0 8px 20px rgba(30, 48, 67, .16); transform: translateY(-3px);
    }
    .executive-dashboard a.summary-card:focus-visible,
    .executive-dashboard .stage-link:focus-visible { outline: 2px solid #00838f; outline-offset: 4px; }
    .executive-dashboard .summary-card .card-category { color: #526071; }
    .executive-dashboard .summary-card .card-title { font-weight: 500; font-variant-numeric: tabular-nums; }
    .executive-dashboard .summary-card .stats { color: #526071; }
    .executive-dashboard .summary-arrow { color: #007e8b; margin-left: .35rem; }
    .executive-dashboard .report-card { margin-top: .6rem; }
    .executive-dashboard .report-card h2 { font-size: 1.15rem; font-weight: 600; margin: 0; }
    .executive-dashboard .report-card .card-category { color: #526071; }
    .executive-dashboard .stage-link { display: block; color: #344354; border-radius: 4px; }
    .executive-dashboard a.stage-link:hover .stage-label { text-decoration: underline; }
    .executive-dashboard .stage-values { display: flex; justify-content: space-between; gap: 1rem; }
    .executive-dashboard .stage-values strong { font-variant-numeric: tabular-nums; }
    .executive-dashboard .stage-track { background: #e9edf1; height: .5rem; border-radius: 1rem; overflow: hidden; margin-top: .35rem; }
    .executive-dashboard .stage-fill { display: block; height: 100%; border-radius: inherit; }
    .executive-dashboard .activity-chart { height: 230px; }
    .executive-dashboard .ct-label { color: #526071; fill: #526071; }
    .executive-dashboard .ct-series-a .ct-bar, .executive-dashboard .ct-series-a .ct-line,
    .executive-dashboard .ct-series-a .ct-point { stroke: #4285f4; }
    .executive-dashboard .ct-series-b .ct-bar, .executive-dashboard .ct-series-b .ct-line,
    .executive-dashboard .ct-series-b .ct-point { stroke: #db4437; }
    .executive-dashboard .ct-series-c .ct-bar, .executive-dashboard .ct-series-c .ct-line,
    .executive-dashboard .ct-series-c .ct-point { stroke: #f4b400; }
    .executive-dashboard .activity-legend { display: flex; flex-wrap: wrap; gap: .45rem 1rem; padding: 0; margin: .75rem 0 0; list-style: none; color: #526071; }
    .executive-dashboard .legend-swatch { display: inline-block; width: .65rem; height: .65rem; border-radius: 2px; margin-right: .3rem; }
    .executive-dashboard .chart-values summary { cursor: pointer; color: #00727e; }
    @media (prefers-reduced-motion: reduce) {
        .executive-dashboard .summary-card { transition: none; }
    }
</style>
<div class="content executive-dashboard">
    <div class="container-fluid">
        <header class="dashboard-heading">

            <p>All appeals by current stage and activity for financial year {{ $financialYear }}.</p>
        </header>

        <div class="row">
            @foreach ($cards as [$key, $label, $count, $color, $iconClass, $icon, $caption])
                <div class="col-12 col-sm-6 col-xl-3">
                    @if ($canViewAppeals)
                        <a class="card card-stats summary-card" href="{{ route('dashboard.appeals', ['stage' => $key]) }}">
                    @else
                        <div class="card card-stats summary-card">
                    @endif
                        <div class="card-header card-header-{{ $color }} card-header-icon">
                            <div class="card-icon"><i class="{{ $iconClass }}" aria-hidden="true">{{ $icon }}</i></div>
                            <p class="card-category">{{ $label }}</p>
                            <h2 class="card-title h3">{{ number_format($count) }}</h2>
                        </div>
                        <div class="card-footer">
                            <span class="stats">{{ $caption }}</span>
                            @if ($canViewAppeals)
                                <i class="material-icons summary-arrow" aria-hidden="true">arrow_forward</i>
                            @endif
                        </div>
                    @if ($canViewAppeals)
                        </a>
                    @else
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="row">
            <section class="col-lg-7 d-flex" aria-labelledby="quarterly-heading">
                <div class="card report-card w-100">
                    <div class="card-header">
                        <h2 id="quarterly-heading">Quarterly activity</h2>
                        <p class="card-category">Financial year {{ $financialYear }} · July to June</p>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead><tr><th scope="col">Quarter</th>@foreach ($activityLabels as $label)<th scope="col">{{ $label }}</th>@endforeach</tr></thead>
                                <tbody>
                                    @foreach ($quarters as $values)
                                        <tr><th scope="row">Q{{ $loop->iteration }}</th>@foreach ($values as $value)<td>{{ number_format($value) }}</td>@endforeach</tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
            <section class="col-lg-5 d-flex" aria-labelledby="stage-heading">
                <div class="card report-card w-100">
                    <div class="card-header">
                        <h2 id="stage-heading">Appeals by current stage</h2>
                        <p class="card-category">{{ number_format($total) }} appeals across all years</p>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            @foreach ($stages as $key => $stage)
                                @php($share = $total > 0 ? 100 * $stage['count'] / $total : 0)
                                <li class="mb-3">
                                    @if ($canViewAppeals)
                                        <a class="stage-link" href="{{ route('dashboard.appeals', ['stage' => $key]) }}">
                                    @else
                                        <div class="stage-link">
                                    @endif
                                        <span class="stage-values"><span class="stage-label">{{ $stage['label'] }}</span><strong>{{ number_format($stage['count']) }}</strong></span>
                                        <span class="stage-track d-block" aria-hidden="true">
                                            <span class="stage-fill bg-{{ $stage['color'] }}" style="width: {{ $share }}%"></span>
                                        </span>
                                    @if ($canViewAppeals)
                                        </a>
                                    @else
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </section>
        </div>

        <section class="card report-card" aria-labelledby="trend-heading">
            <div class="card-header">
                <h2 id="trend-heading">Monthly trend</h2>
                <p class="card-category">Received, heard and decisions communicated by month</p>
            </div>
            <div class="card-body">
                <div id="appeal-month-chart" class="ct-chart activity-chart" aria-hidden="true"></div>
                <ul class="activity-legend">
                    @foreach (array_combine($activityLabels, ['#4285f4', '#db4437', '#f4b400']) as $label => $color)
                        <li><span class="legend-swatch" style="background-color: {{ $color }}" aria-hidden="true"></span>{{ $label }}</li>
                    @endforeach
                </ul>
                <details class="chart-values mt-3">
                    <summary>View monthly figures</summary>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead><tr><th scope="col">Month</th>@foreach ($activityLabels as $label)<th scope="col">{{ $label }}</th>@endforeach</tr></thead>
                            <tbody>
                                @foreach ($months as $index => $month)
                                    <tr><th scope="row">{{ $month }}</th>@foreach ($series as $values)<td>{{ $values[$index] === null ? '—' : number_format($values[$index]) }}</td>@endforeach</tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </details>
            </div>
        </section>
    </div>
</div>
@endsection

@push('js')
<script>
    if (window.Chartist) {
        const series = @json($series);
        const options = {low: 0, fullWidth: true, axisY: {onlyInteger: true, offset: 40}};
        new Chartist.Line('#appeal-month-chart', {
            labels: @json($months),
            series: series
        }, {...options, lineSmooth: false, chartPadding: {right: 25}}, [
            ['screen and (max-width: 600px)', {axisX: {labelInterpolationFnc: (month, index) => index % 2 === 0 ? month : ''}}]
        ]);
    }
</script>
@endpush
