<?php

namespace App\Notifications;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InvoiceCreated extends Notification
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
            ->subject("Nouvelle facture {$this->invoice->invoice_number}")
            ->greeting("Bonjour {$notifiable->name},")
            ->line("La facture {$this->invoice->invoice_number} d'un montant de ".money($this->invoice->total)." est disponible.")
            ->action('Consulter la facture', route('client.invoices.show', $this->invoice))
            ->line('Merci de votre confiance.')
            ->salutation('UBM SARL');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'invoice_created',
            'title' => 'Nouvelle facture',
            'message' => "Facture {$this->invoice->invoice_number} — ".money($this->invoice->total),
            'invoice_id' => $this->invoice->id,
            'invoice_number' => $this->invoice->invoice_number,
        ];
    }
}
