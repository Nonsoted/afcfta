<?php

namespace App\Notifications;

use App\Actions\GenerateOTP;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ExporterPasswordNotification extends Notification
{
    use Queueable;

    public User $user;

    public string $code;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $user, $password)
    {
        $this->user = $user;
        $this->code = $password;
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
                    ->subject('Account Created')
                    ->greeting('Dear Member,')
                    ->line('Thank you for your registration on the AFCTA Trade Portal!')
                    ->line("Your default password is below")
                    ->line("$this->code")
                    ->line("Please change your password immediately.")
                    ->action('Change Password', url('/manage/resources/users/' . $this->user->id))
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
