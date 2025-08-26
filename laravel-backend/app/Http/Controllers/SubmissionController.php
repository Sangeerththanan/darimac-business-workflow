<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class SubmissionController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $submissions = Auth::user()->submissions()->latest()->get();
        return view('submissions.index', compact('submissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('submissions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:1000',
            'contact_number' => 'required|string|regex:/^[\+]?[0-9\s\-\(\)]{10,15}$/',
        ]);

        $validated['user_id'] = Auth::id();

        // Create submission
        $submission = Submission::create($validated);

        // Generate QR code data
        $qrData = json_encode([
            'id' => $submission->id,
            'name' => $submission->name,
            'address' => $submission->address,
            'contact_number' => $submission->contact_number,
            'created_at' => $submission->created_at->toISOString(),
        ]);

        // Generate QR code using SVG backend to avoid Imagick dependency
        $renderer = new ImageRenderer(
            new RendererStyle(300),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);
        $qrCodeSvg = $writer->writeString($qrData);
        
        $fileName = 'qr_codes/submission_' . $submission->id . '.svg';
        
        Storage::disk('public')->put($fileName, $qrCodeSvg);
        
        // Update submission with QR code path
        $submission->update(['qr_code_path' => $fileName]);

        return redirect()->route('submissions.index')
            ->with('success', 'Submission created successfully with QR code!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Submission $submission)
    {
        $this->authorize('view', $submission);
        return view('submissions.show', compact('submission'));
    }

    /**
     * Download PDF for the specified resource.
     */
    public function downloadPdf(Submission $submission)
    {
        $this->authorize('view', $submission);

        $pdf = Pdf::loadView('submissions.pdf', compact('submission'));
        
        return $pdf->download('submission_' . $submission->id . '.pdf');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Submission $submission)
    {
        $this->authorize('delete', $submission);

        // Delete QR code file if exists
        if ($submission->qr_code_path) {
            Storage::disk('public')->delete($submission->qr_code_path);
        }

        $submission->delete();

        return redirect()->route('submissions.index')
            ->with('success', 'Submission deleted successfully!');
    }
}
