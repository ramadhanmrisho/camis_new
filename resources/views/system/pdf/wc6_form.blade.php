<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WCC-6</title>
    <style>
        body { font-family: "DejaVu Serif", serif; font-size: 11pt; }
        header, footer { text-align: center; }
        header img { width: 160px; }
        .form-number { text-align: right; font-weight: bold; }
        .answer { white-space: pre-wrap; overflow-wrap: break-word; }
        footer { margin-top: 32px; page-break-inside: avoid; }
    </style>
</head>
<body>
    <header>
        <img alt="Workers Compensation Fund" src="file://{{ public_path('images/iso-logo.png') }}">
        <p class="form-number">WCC-6</p>
        <h1>WORKERS COMPENSATION FUND</h1>
        <h2>APPEAL TO THE MINISTER</h2>
        <p><em>(Made under Regulation 29)</em></p>
        <p>(Appeal against the Director General's decision)</p>
    </header>

    <ol>
        <li><strong>Name and Address of the Appellant</strong><p class="answer">{{ $data['name'] }} {{ $data['address'] }}</p></li>
        <li><strong>Claim Number</strong><p class="answer">{{ $data['claim_number'] }}</p></li>
        <li><strong>Summary of the decision aggrieved with (attach copy of such decision)</strong><p class="answer">{{ $data['summary'] }}</p></li>
        <li><strong>Reasons for appeal to the Minister</strong><p class="answer">{{ $data['reason'] }}</p></li>
    </ol>

    <footer>
        <p><u>{{ $data['name'] }}</u></p>
        <p>Signature of the Appellant</p>
        <p>Date: <u>{{ $data['date'] }}</u></p>
    </footer>
</body>
</html>
