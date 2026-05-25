<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactMessageReceived extends Notification
{
    use Queueable;

    public function __construct(public ContactMessage $contactMessage)
    {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $message = $this->contactMessage;

        return (new MailMessage)
            ->subject('Pesan baru dari ' . $message->name)
            ->greeting('Pesan baru masuk ke inbox website')
            ->line('Nama: ' . $message->name)
            ->line('Kontak: ' . $message->email)
            ->line('Tipe: ' . $message->contactLabel())
            ->line('Subjek: ' . ($message->subject ?: '-'))
            ->line('Pesan:')
            ->line($message->message)
            ->line('Buka dashboard admin untuk menandai pesan sudah dibaca.');
    }
}