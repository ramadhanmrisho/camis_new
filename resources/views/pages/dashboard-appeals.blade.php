@extends('layouts.app', ['activePage' => 'dashboard', 'menuParent' => 'dashboard', 'titlePage' => __('Executive Dashboard')])

@section('content')
<div class="content">
    <div class="container-fluid">
        <a href="{{ route('home') }}" class="btn btn-info btn-link px-0">
            <i class="material-icons" aria-hidden="true">arrow_back</i> Back to dashboard
        </a>
        <section class="card" aria-labelledby="dashboard-appeals-title">
            <div class="card-header">
                <h1 class="card-title h4" id="dashboard-appeals-title">{{ $title }}</h1>
                <p class="card-category">{{ number_format($appeals->total()) }} {{ \Illuminate\Support\Str::plural('appeal', $appeals->total()) }}</p>
            </div>
            <div class="card-body">
                @if ($appeals->isEmpty())
                    <p class="text-muted mb-0">No appeals in this view.</p>
                @else
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Appeal number</th>
                                    <th scope="col">Applicant name</th>
                                    <th scope="col">Review number</th>
                                    <th scope="col">Current stage</th>
                                    <th scope="col">Received</th>
                                    <th scope="col">Heard</th>
                                    <th scope="col">Decision communicated</th>
                                    <th scope="col" class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($appeals as $appeal)
                                    <tr>
                                        <th scope="row">{{ $appeal->appeal_number ?: '—' }}</th>
                                        <td>{{ implode(' ', array_filter([$appeal->applicant?->first_name, $appeal->applicant?->middle_name, $appeal->applicant?->last_name])) ?: '—' }}</td>
                                        <td>{{ $appeal->review_number ?: '—' }}</td>
                                        <td>{{ $appeal->stages ?? '—' }}</td>
                                        <td>{{ $appeal->created_at?->format('d M Y') ?? '—' }}</td>
                                        <td>{{ $appeal->heard_date ? \Illuminate\Support\Carbon::parse($appeal->heard_date)->format('d M Y') : '—' }}</td>
                                        <td>{{ $appeal->decision_date ? \Illuminate\Support\Carbon::parse($appeal->decision_date)->format('d M Y') : '—' }}</td>
                                        <td class="text-right">
                                            <a class="btn btn-info btn-sm btn-round m-0 text-nowrap"
                                               href="{{ route('viewAppeal', ['id' => $appeal->id]) }}"
                                               aria-label="{{ __('View appeal :number', ['number' => $appeal->appeal_number ?: $appeal->id]) }}">
                                                <i class="material-icons" aria-hidden="true">visibility</i>
                                                {{ __('View') }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $appeals->links('pagination::bootstrap-4') }}
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
