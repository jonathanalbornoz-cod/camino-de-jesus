<?php

namespace App\Http\Controllers;

use App\Models\BriefSubmission;
use Illuminate\Support\Facades\Auth;

class BriefSubmissionController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->canManageSections(), 403);

        $submissions = BriefSubmission::withCount('attachments')
            ->orderByRaw("CASE WHEN status = 'pendiente' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(15);

        return view('briefs.submissions_index', compact('submissions'));
    }

    public function show(BriefSubmission $briefSubmission)
    {
        abort_unless(Auth::user()->canManageSections(), 403);

        if ($briefSubmission->status === 'pendiente') {
            $briefSubmission->update([
                'status' => 'revisado',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);
        }

        return view('briefs.submissions_show', [
            'submission' => $briefSubmission->load(['attachments', 'reviewedBy']),
        ]);
    }

    public function archive(BriefSubmission $briefSubmission)
    {
        abort_unless(Auth::user()->canManageSections(), 403);

        $briefSubmission->update(['status' => 'archivado']);

        return back()->with('success', 'Brief archivado.');
    }
}
