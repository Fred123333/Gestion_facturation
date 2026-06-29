<?php

namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentRecorded extends Notification
{
    use Queueable;

    public function __construct(public Payment $payment) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Paiement enregistré — facture {$this->payment->invoice->invoice_number}")
            ->greeting("Bonjour {$notifiable->name},")
            ->line('Un paiement de '.money($this->payment->amount).' a été enregistré.')
            ->line('Mode : '.$this->payment->methodLabel())
            ->salutation('UBM SARL');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'payment_recorded',
            'title' => 'Paiement enregistré',
            'message' => money($this->payment->amount).' — facture '.$this->payment->invoice->invoice_number,
            'invoice_id' => $this->payment->invoice_id,
            'payment_id' => $this->payment->id,
        ];
    }
}
