<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BillingProcessUpdated extends Notification
{
    use Queueable;

    protected $billing;
    protected $event; // 'created' | 'status_changed'

    public function __construct($billing, string $event)
    {
        $this->billing = $billing;
        $this->event = $event;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        $billing = $this->billing;
        $statusLabel = $this->statusLabel($billing->status);
        $colaborador = $billing->teamMember->name ?? 'Colaborador';

        $subject = $this->event === 'created'
            ? "Nueva cuenta de cobro: {$billing->reference}"
            : "Cuenta de cobro {$billing->reference} actualizada a {$statusLabel}";

        return (new MailMessage)
            ->subject($subject)
            ->greeting($subject)
            ->line("Colaborador: {$colaborador}")
            ->line("Referencia: {$billing->reference}")
            ->line('Fecha: ' . $billing->billed_at->format('d/m/Y'))
            ->line('Monto: $' . number_format($billing->amount, 2))
            ->line("Estado: {$statusLabel}")
            ->action('Ver en Limbani', route('billing.index'));
    }

    public function toArray($notifiable)
    {
        $billing = $this->billing;
        $statusLabel = $this->statusLabel($billing->status);
        $colaborador = $billing->teamMember->name ?? 'Colaborador';

        $message = $this->event === 'created'
            ? sprintf('Nueva cuenta de cobro de %s: %s ($%s)', $colaborador, $billing->reference, number_format($billing->amount, 2))
            : sprintf('Cuenta de cobro %s de %s cambió a %s', $billing->reference, $colaborador, $statusLabel);

        return [
            'type' => 'billing_update',
            'billing_id' => $billing->id,
            'reference' => $billing->reference,
            'colaborador' => $colaborador,
            'amount' => $billing->amount,
            'status' => $billing->status,
            'message' => $message,
            'link' => route('billing.index'),
        ];
    }

    private function statusLabel(string $status): string
    {
        return [
            'pending' => 'Pendiente',
            'approved' => 'Aprobada',
            'paid' => 'Pagada',
            'rejected' => 'Rechazada',
        ][$status] ?? ucfirst($status);
    }
}
