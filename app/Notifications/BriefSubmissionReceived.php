<?php

namespace App\Notifications;

use App\Models\BriefSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BriefSubmissionReceived extends Notification
{
    use Queueable;

    // Además de la notificación interna, este correo recibe todo brief por email.
    private const MAIL_RECIPIENT = 'direcciongeneral@injoeagencia.com';

    protected $submission;

    public function __construct(BriefSubmission $submission)
    {
        $this->submission = $submission;
    }

    public function via($notifiable)
    {
        $channels = ['database'];

        if ($notifiable->email === self::MAIL_RECIPIENT) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail($notifiable)
    {
        $who = $this->submission->client_name;
        if ($this->submission->company_name) {
            $who .= " ({$this->submission->company_name})";
        }

        $mail = (new MailMessage)
            ->subject("Nuevo brief recibido: {$who}")
            ->greeting('Nuevo brief recibido')
            ->line("Cliente: {$who}")
            ->line("Correo: {$this->submission->email}");

        if ($this->submission->phone) {
            $mail->line("Teléfono: {$this->submission->phone}");
        }

        return $mail
            ->line('Entra a Limbani para ver las respuestas completas y los archivos adjuntos.')
            ->action('Ver brief completo', route('brief-submissions.show', $this->submission->id));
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
