<?php

namespace App\Http\Controllers;

use App\Models\BriefSubmission;
use App\Models\User;
use App\Notifications\BriefSubmissionReceived;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class PublicBriefSubmissionController extends Controller
{
    public function create()
    {
        return view('briefs.intake');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'answers' => 'nullable|array',
            'attachments' => 'nullable|array|max:10',
            'attachments.*' => 'file|max:10240|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx',
        ]);

        $submission = BriefSubmission::create([
            'client_name' => $validated['client_name'],
            'company_name' => $validated['company_name'] ?? null,
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'message' => '',
            'answers' => $validated['answers'] ?? null,
        ]);

        foreach ($request->file('attachments', []) as $file) {
            $path = $file->store('brief-submissions', 'public');

            $submission->attachments()->create([
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $this->getFileType($file->getMimeType()),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        $recipients = User::all()->filter(function ($user) {
            return in_array($user->role, ['admin', 'ceo', 'rrhh', 'contabilidad']) || $user->canManageSections();
        });

        Notification::send($recipients, new BriefSubmissionReceived($submission));

        return back()->with('success', '¡Gracias! Recibimos tu brief, nuestro equipo lo va a revisar muy pronto.');
    }

    private function getFileType($mime)
    {
        if (str_starts_with($mime, 'image/')) return 'image';
        if (str_contains($mime, 'pdf')) return 'pdf';
        if (str_contains($mime, 'word') || str_contains($mime, 'officedocument.wordprocessingml')) return 'word';
        if (str_contains($mime, 'excel') || str_contains($mime, 'officedocument.spreadsheetml')) return 'excel';
        return 'file';
    }
}
