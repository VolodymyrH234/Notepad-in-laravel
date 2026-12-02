<?php

namespace App\Notifications;

use App\Models\Note;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NotePublished extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Note $note)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Нову нотатку опубліковано: ' . $this->note->title)
            ->line('Ви успішно створили нову нотатку у своєму кабінеті.')
            ->line('Заголовок: ' . $this->note->title)
            ->action('Переглянути нотатку', url('/notes/' . $this->note->id));
    }
}