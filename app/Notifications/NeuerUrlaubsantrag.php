<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NeuerUrlaubsantrag extends Notification
{
    protected $antrag;

    public function __construct($antrag)
    {
        $this->antrag = $antrag;
    }

    public function via($notifiable)
    {
        return ['mail']; // oder ['database'] für Datenbankbenachrichtigung
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Neuer Urlaubsantrag eingegangen')
            ->greeting('Hallo Admin,')
            ->line('Ein neuer Urlaubsantrag wurde gestellt.')
            ->line('Von: ' . $this->antrag->user->name)
            ->line('Zeitraum: ' . $this->antrag->start_datum . ' bis ' . $this->antrag->end_datum)
            ->action('Zur Übersicht', route('urlaub.index')) // optional
            ->line('Bitte prüfen Sie den Antrag.');
    }

    // Optional: für Datenbankbenachrichtigung
    public function toArray($notifiable)
    {
        return [
            'user' => $this->antrag->user->name,
            'start' => $this->antrag->start_datum,
            'end' => $this->antrag->end_datum,
        ];
    }
}