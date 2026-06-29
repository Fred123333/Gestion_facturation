<?php

namespace App\Notifications;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InvoiceOverdue extends Notification
{
    use Queueable;

    public function __construct(public Invoice $invoice) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Rappel : facture {$this->invoice->invoice_number} en retard")
            ->greeting("Bonjour {$notifiable->name},")
            ->line("La facture {$this->invoice->invoice_number} est arrivée à échéance.")
            ->line('Reste à payer : '.money($this->invoice->balanceDue()))
            ->salutation('UBM SARL');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'invoice_overdue',
            'title' => 'Facture en retard',
            'message' => "La facture {$this->invoice->invoice_number} a dépassé son échéance.",
            'invoice_id' => $this->invoice->id,
            'invoice_number' => $this->invoice->invoice_number,
        ];
    }
}
