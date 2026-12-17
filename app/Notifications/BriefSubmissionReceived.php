<?php

namespace App\Notifications;

use App\Models\BriefSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BriefSubmissionReceived extends Notification
{
    use Queueable;

    protected $submission;

    public function __construct(BriefSubmission $submission)
    {
        $this->submission = $submission;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $who = $this->submission->client_name;
        if ($this->submission->company_name) {
            $who .= " ({$this->submission->company_name})";
        }

        return [
            'type' => 'brief_submission',
            'submission_id' => $this->submission->id,
            'title' => 'Nuevo brief recibido',
            'message' => "{$who} envió un brief desde la página pública.",
            'link' => route('brief-submissions.show', $this->submission->id),
        ];
    }
}
