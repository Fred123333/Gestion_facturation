<?php

namespace App\Notifications;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InvoicePaid extends Notification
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
            ->subject("Facture {$this->invoice->invoice_number} payée")
            ->greeting("Bonjour {$notifiable->name},")
            ->line("Le règlement de la facture {$this->invoice->invoice_number} a bien été enregistré.")
            ->line('Montant : '.money($this->invoice->total))
            ->salutation('UBM SARL');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'invoice_paid',
            'title' => 'Facture payée',
            'message' => "La facture {$this->invoice->invoice_number} est réglée.",
            'invoice_id' => $this->invoice->id,
            'invoice_number' => $this->invoice->invoice_number,
        ];
    }
}
