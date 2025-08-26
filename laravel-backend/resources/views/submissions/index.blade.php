@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>My Submissions</h2>
        <a href="{{ route('submissions.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> New Submission
        </a>
    </div>

    @if($submissions->count() > 0)
        <div class="row">
            @foreach($submissions as $submission)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">{{ $submission->name }}</h6>
                            <small class="text-muted">{{ $submission->created_at->format('M d, Y') }}</small>
                        </div>
                        
                        <div class="card-body">
                            <div class="qr-code-container mb-3">
                                @if($submission->qr_code_path)
                                    <img src="{{ $submission->qr_code_url }}" alt="QR Code" class="img-fluid">
                                @else
                                    <div class="text-muted">No QR Code</div>
                                @endif
                            </div>
                            
                            <p class="card-text">
                                <strong>Address:</strong><br>
                                <small>{{ Str::limit($submission->address, 60) }}</small>
                            </p>
                            
                            <p class="card-text">
                                <strong>Contact:</strong><br>
                                <small>{{ $submission->contact_number }}</small>
                            </p>
                            
                            <p class="card-text">
                                <strong>Scans:</strong> 
                                <span class="badge bg-info">{{ $submission->auditLogs->count() }}</span>
                            </p>
                        </div>
                        
                        <div class="card-footer">
                            <div class="btn-group w-100" role="group">
                                <a href="{{ route('submissions.show', $submission) }}" 
                                   class="btn btn-outline-primary btn-sm">View</a>
                                <a href="{{ route('submissions.download-pdf', $submission) }}" 
                                   class="btn btn-outline-success btn-sm">PDF</a>
                                <form action="{{ route('submissions.destroy', $submission) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this submission?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-inbox fa-3x text-muted"></i>
            </div>
            <h4 class="text-muted">No submissions yet</h4>
            <p class="text-muted">Create your first submission to get started.</p>
            <a href="{{ route('submissions.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create First Submission
            </a>
        </div>
    @endif
</div>
@endsection
