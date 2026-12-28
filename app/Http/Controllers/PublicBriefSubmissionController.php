<?php

namespace App\Http\Controllers;

use App\Models\BriefSubmission;
use App\Models\Project;
use App\Models\User;
use App\Notifications\BriefSubmissionReceived;
use App\Notifications\ProjectBriefReceived;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class PublicBriefSubmissionController extends Controller
{
    public function create()
    {
        $projects = Project::where('is_template', false)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('briefs.intake', ['projects' => $projects]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'project_id' => 'nullable|exists:projects,id',
            'answers' => 'nullable|array',
            'attachments' => 'nullable|array|max:10',
            'attachments.*' => 'file|max:10240|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx',
        ]);

        if (!empty($validated['project_id'])) {
            $project = Project::find($validated['project_id']);

            if ($project && $this->routeBriefToProject($project, $validated, $request->file('attachments', []))) {
                return back()->with('success', '¡Gracias! Recibimos tu brief, nuestro equipo lo va a revisar muy pronto.');
            }
        }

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

    /**
     * Intenta cargar el brief dentro de la carpeta (mes) del proyecto del cliente,
     * en vez de la bandeja genérica. Solo se archiva ahí si el mes de planeación
     * siguiente y su tarjeta "Estrategia y Brief" ya existen en ese proyecto.
     */
    private function routeBriefToProject(Project $project, array $validated, array $files): bool
    {
        $meses = [
            1 => 'ENERO', 2 => 'FEBRERO', 3 => 'MARZO', 4 => 'ABRIL',
            5 => 'MAYO', 6 => 'JUNIO', 7 => 'JULIO', 8 => 'AGOSTO',
            9 => 'SEPTIEMBRE', 10 => 'OCTUBRE', 11 => 'NOVIEMBRE', 12 => 'DICIEMBRE',
        ];

        $next = now()->addMonthNoOverflow();
        $monthLabel = $meses[(int) $next->format('n')] . ' ' . $next->format('Y');

        $monthTask = $project->tasks()
            ->whereRaw('UPPER(TRIM(title)) = ?', [$monthLabel])
            ->first();

        if (!$monthTask) {
            return false;
        }

        $briefSubtask = $monthTask->subtasks()
            ->whereRaw('UPPER(TRIM(title)) LIKE ?', ['%ESTRATEGIA Y BRIEF%'])
            ->first();

        if (!$briefSubtask) {
            return false;
        }

        $briefSubtask->comments()->create([
            'user_id' => null,
            'content' => $this->formatBriefContent($validated),
        ]);

        foreach ($files as $file) {
            $path = $file->store('attachments', 'public');

            $briefSubtask->attachments()->create([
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

        Notification::send($recipients, new ProjectBriefReceived($project, $monthTask, $briefSubtask, $validated));

        return true;
    }

    private function formatBriefContent(array $validated): string
    {
        $lines = [];
        $lines[] = '📋 BRIEF DE PLANEACIÓN MENSUAL';

        $who = $validated['client_name'];
        if (!empty($validated['company_name'])) {
            $who .= " ({$validated['company_name']})";
        }
        $lines[] = "Cliente: {$who}";
        $lines[] = "Correo: {$validated['email']}";
        if (!empty($validated['phone'])) {
            $lines[] = "Teléfono: {$validated['phone']}";
        }
        $lines[] = '';

        $answers = $validated['answers'] ?? [];

        foreach (\App\Models\Brief::sections() as $section) {
            $sectionLines = [];

            foreach ($section['qs'] as $key => $label) {
                $value = $answers[$key] ?? null;

                if (is_array($value)) {
                    $value = implode(', ', array_filter($value));
                }

                $value = trim((string) $value);

                if ($value === '') {
                    continue;
                }

                $sectionLines[] = "{$label}: {$value}";
            }

            if (!empty($sectionLines)) {
                $lines[] = "— {$section['title']} —";
                $lines = array_merge($lines, $sectionLines);
                $lines[] = '';
            }
        }

        return trim(implode("\n", $lines));
    }
}
