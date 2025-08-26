@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Submission Details</h4>
                    <div>
                        <a href="{{ route('submissions.download-pdf', $submission) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-download"></i> Download PDF
                        </a>
                        <a href="{{ route('submissions.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5>Personal Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td>{{ $submission->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Address:</strong></td>
                                    <td>{{ $submission->address }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Contact Number:</strong></td>
                                    <td>{{ $submission->contact_number }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Created:</strong></td>
                                    <td>{{ $submission->created_at->format('F d, Y \a\t g:i A') }}</td>
                                </tr>
                            </table>

                            <h5 class="mt-4">Scan History</h5>
                            @if($submission->auditLogs->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Date & Time</th>
                                                <th>IP Address</th>
                                                <th>User Agent</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($submission->auditLogs->take(10) as $log)
                                                <tr>
                                                    <td>{{ $log->scanned_at->format('M d, Y g:i A') }}</td>
                                                    <td>{{ $log->scanner_ip }}</td>
                                                    <td>{{ Str::limit($log->user_agent, 50) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @if($submission->auditLogs->count() > 10)
                                    <p class="text-muted">Showing latest 10 scans out of {{ $submission->auditLogs->count() }} total.</p>
                                @endif
                            @else
                                <p class="text-muted">No scans recorded yet.</p>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <div class="qr-code-container">
                                <h5>QR Code</h5>
                                @if($submission->qr_code_path)
                                    <img src="{{ $submission->qr_code_url }}" alt="QR Code" class="img-fluid mb-3">
                                    <p class="text-muted small">Scan this QR code to view submission details</p>
                                @else
                                    <div class="alert alert-warning">QR Code not available</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
