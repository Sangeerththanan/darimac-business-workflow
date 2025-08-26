@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Dashboard</h4>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5>Welcome, {{ Auth::user()->name }}!</h5>
                            <p class="text-muted">Manage your submissions and generate QR codes for easy sharing.</p>
                            
                            <div class="row mt-4">
                                <div class="col-md-6 mb-3">
                                    <div class="card bg-primary text-white">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h4>{{ Auth::user()->submissions->count() }}</h4>
                                                    <p class="mb-0">Total Submissions</p>
                                                </div>
                                                <div class="align-self-center">
                                                    <i class="fas fa-file-alt fa-2x"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <div class="card bg-success text-white">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h4>{{ Auth::user()->submissions->sum(function($submission) { return $submission->auditLogs->count(); }) }}</h4>
                                                    <p class="mb-0">Total Scans</p>
                                                </div>
                                                <div class="align-self-center">
                                                    <i class="fas fa-qrcode fa-2x"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Quick Actions</h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('submissions.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus"></i> New Submission
                                        </a>
                                        <a href="{{ route('submissions.index') }}" class="btn btn-outline-primary">
                                            <i class="fas fa-list"></i> View All Submissions
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if(Auth::user()->submissions->count() > 0)
                        <div class="mt-4">
                            <h5>Recent Submissions</h5>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Contact</th>
                                            <th>Created</th>
                                            <th>Scans</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach(Auth::user()->submissions->take(5) as $submission)
                                            <tr>
                                                <td>{{ $submission->name }}</td>
                                                <td>{{ $submission->contact_number }}</td>
                                                <td>{{ $submission->created_at->format('M d, Y') }}</td>
                                                <td>
                                                    <span class="badge bg-info">{{ $submission->auditLogs->count() }}</span>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="{{ route('submissions.show', $submission) }}" class="btn btn-outline-primary">View</a>
                                                        <a href="{{ route('submissions.download-pdf', $submission) }}" class="btn btn-outline-success">PDF</a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if(Auth::user()->submissions->count() > 5)
                                <p class="text-muted">Showing 5 most recent submissions. <a href="{{ route('submissions.index') }}">View all</a></p>
                            @endif
                        </div>
                    @else
                        <div class="text-center mt-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No submissions yet</h5>
                            <p class="text-muted">Get started by creating your first submission.</p>
                            <a href="{{ route('submissions.create') }}" class="btn btn-primary">Create First Submission</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
