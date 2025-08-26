<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AuditController extends Controller
{
    /**
     * Log QR code scan audit.
     */
    public function logScan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'submission_id' => 'required|exists:submissions,id',
            'metadata' => 'nullable|array',
        ]);

        $submission = Submission::findOrFail($validated['submission_id']);

        $auditLog = AuditLog::create([
            'submission_id' => $submission->id,
            'action' => 'qr_scanned',
            'metadata' => $validated['metadata'] ?? [],
            'scanned_at' => now(),
            'scanner_ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Scan logged successfully',
            'data' => [
                'audit_log_id' => $auditLog->id,
                'submission' => [
                    'id' => $submission->id,
                    'name' => $submission->name,
                    'address' => $submission->address,
                    'contact_number' => $submission->contact_number,
                    'created_at' => $submission->created_at,
                ],
                'scanned_at' => $auditLog->scanned_at,
            ]
        ], 201);
    }

    /**
     * Get submission details by ID (for QR code scanning).
     */
    public function getSubmission(Request $request, $id): JsonResponse
    {
        $submission = Submission::with('user:id,name,email')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $submission->id,
                'name' => $submission->name,
                'address' => $submission->address,
                'contact_number' => $submission->contact_number,
                'user' => $submission->user,
                'created_at' => $submission->created_at,
                'qr_code_url' => $submission->qr_code_url,
            ]
        ]);
    }

    /**
     * Get audit logs for a submission.
     */
    public function getAuditLogs(Request $request, $submissionId): JsonResponse
    {
        $submission = Submission::findOrFail($submissionId);
        
        $auditLogs = $submission->auditLogs()
            ->latest('scanned_at')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $auditLogs
        ]);
    }
}
