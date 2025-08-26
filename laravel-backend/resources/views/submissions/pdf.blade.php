<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Submission Details - {{ $submission->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
        }
        .content {
            margin-bottom: 30px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #eee;
        }
        .info-table td:first-child {
            font-weight: bold;
            width: 30%;
            background-color: #f8f9fa;
        }
        .qr-section {
            text-align: center;
            margin: 30px 0;
            padding: 20px;
            border: 1px solid #ddd;
            background-color: #f8f9fa;
        }
        .qr-section img {
            max-width: 200px;
            border: 1px solid #ccc;
            padding: 10px;
            background-color: white;
        }
        .audit-section {
            margin-top: 30px;
        }
        .audit-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .audit-table th,
        .audit-table td {
            padding: 6px 8px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .audit-table th {
            background-color: #007bff;
            color: white;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Submission Details</h1>
        <p>Generated on {{ now()->format('F d, Y \a\t g:i A') }}</p>
    </div>

    <div class="content">
        <h2>Personal Information</h2>
        <table class="info-table">
            <tr>
                <td>Full Name</td>
                <td>{{ $submission->name }}</td>
            </tr>
            <tr>
                <td>Address</td>
                <td>{{ $submission->address }}</td>
            </tr>
            <tr>
                <td>Contact Number</td>
                <td>{{ $submission->contact_number }}</td>
            </tr>
            <tr>
                <td>Submission Date</td>
                <td>{{ $submission->created_at->format('F d, Y \a\t g:i A') }}</td>
            </tr>
            <tr>
                <td>Submission ID</td>
                <td>#{{ $submission->id }}</td>
            </tr>
        </table>

        @if($submission->qr_code_path && file_exists(storage_path('app/public/' . $submission->qr_code_path)))
            <div class="qr-section">
                <h3>QR Code</h3>
                <img src="{{ storage_path('app/public/' . $submission->qr_code_path) }}" alt="QR Code">
                <p>Scan this QR code to view submission details</p>
            </div>
        @endif

        @if($submission->auditLogs->count() > 0)
            <div class="audit-section">
                <h2>Scan History ({{ $submission->auditLogs->count() }} scans)</h2>
                <table class="audit-table">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>IP Address</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($submission->auditLogs->take(20) as $log)
                            <tr>
                                <td>{{ $log->scanned_at->format('M d, Y g:i A') }}</td>
                                <td>{{ $log->scanner_ip }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $log->action)) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($submission->auditLogs->count() > 20)
                    <p><em>Showing latest 20 scans out of {{ $submission->auditLogs->count() }} total.</em></p>
                @endif
            </div>
        @endif
    </div>

    <div class="footer">
        <p>This document was generated automatically by {{ config('app.name') }}</p>
    </div>
</body>
</html>
