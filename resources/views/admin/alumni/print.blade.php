<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Alumni Report — MCC Alumni Tracker</title>
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
    <style>
        body { padding: 24px; font-size: 12px; }
        .report-header { border-bottom: 2px solid #333; margin-bottom: 18px; padding-bottom: 10px; }
        @media print { .no-print { display: none; } }
    </style>
</head>

<body onload="window.print()">
    <div class="report-header clearfix">
        <img src="{{ asset('assets/img/logo.png') }}" alt="" height="52" class="pull-left" style="margin-right:12px">
        <h3 style="margin:0">Madridejos Community College — Alumni Report</h3>
        <small class="text-muted">Generated {{ now()->format('F j, Y g:i A') }} — {{ number_format($alumni->count()) }} record(s)</small>
    </div>

    <table class="table table-bordered table-condensed">
        <thead>
            <tr>
                <th>#</th><th>Student ID</th><th>Name</th><th>Email</th>
                <th>Course</th><th>Batch</th><th>Status</th><th>Company</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($alumni as $index => $person)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $person->studentid }}</td>
                    <td>{{ $person->full_name }}</td>
                    <td>{{ $person->email }}</td>
                    <td>{{ $courses[$person->course] ?? '' }}</td>
                    <td>{{ $batches[$person->batch] ?? '' }}</td>
                    <td>{{ $person->work_status }}</td>
                    <td>{{ $person->company }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <button onclick="window.print()" class="btn btn-primary no-print">Print</button>
</body>

</html>
