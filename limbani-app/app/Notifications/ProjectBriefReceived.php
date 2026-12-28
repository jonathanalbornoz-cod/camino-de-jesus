<?php

namespace App\Notifications;

use App\Models\Project;
use App\Models\Subtask;
use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectBriefReceived extends Notification
{
    use Queueable;

    // Además de la notificación interna, este correo recibe todo brief por email.
    private const MAIL_RECIPIENT = 'direcciongeneral@injoeagencia.com';

    protected Project $project;
    protected Task $monthTask;
    protected Subtask $subtask;
    protected array $client;

    public function __construct(Project $project, Task $monthTask, Subtask $subtask, array $client)
    {
        $this->project = $project;
        $this->monthTask = $monthTask;
        $this->subtask = $subtask;
        $this->client = $client;
    }

    public function via($notifiable)
    {
        $channels = ['database'];

        if ($notifiable->email === self::MAIL_RECIPIENT) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    private function who(): string
    {
        $who = $this->client['client_name'] ?? 'Cliente';
        if (!empty($this->client['company_name'])) {
            $who .= " ({$this->client['company_name']})";
        }

        return $who;
    }

    public function toMail($notifiable)
    {
        $mail = (new MailMessage)
            ->subject("Nuevo brief de planeación: {$this->project->name}")
            ->greeting('Nuevo brief de planeación mensual')
            ->line("Proyecto: {$this->project->name}")
            ->line("Mes: {$this->monthTask->title}")
            ->line("Cliente: {$this->who()}")
            ->line("Correo: {$this->client['email']}");

        if (!empty($this->client['phone'])) {
            $mail->line("Teléfono: {$this->client['phone']}");
        }

        return $mail
            ->line('El brief completo quedó cargado como comentario en la tarjeta "Estrategia y Brief" de ese mes, dentro del proyecto.')
            ->action('Ver proyecto', route('projects.show', $this->project));
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'project_brief_received',
            'project_id' => $this->project->id,
            'subtask_id' => $this->subtask->id,
            'title' => 'Nuevo brief de planeación',
            'message' => "{$this->who()} envió el brief de {$this->monthTask->title} para \"{$this->project->name}\".",
            'link' => route('projects.show', $this->project),
        ];
    }
}
