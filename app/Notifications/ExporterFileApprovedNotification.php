<?php

namespace App\Notifications;

use App\Actions\GenerateOTP;
use App\Models\File;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ExporterFileApprovedNotification extends Notification
{
    use Queueable;

    public User $user;

    public File $file;
    public string $code;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $user, File $file)
    {
        $this->user = $user;
        $this->file = $file;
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
        return (new MailMessage)
                    ->subject( 'File Approved')
                    ->greeting('Dear Member,')
                    ->line('Your submitted file has been approved on the AFCTA Trade Portal!')
                    ->line("File Name: " . $this->file->name)
                    ->line('For more information or enquiry, reach us on +23412345678, 012229933 or send an email to enquires@afcta-portal.gov.ng.')
                    ->line('Regards.');

    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
