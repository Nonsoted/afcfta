<?php

namespace App\Notifications;

use App\Actions\GenerateOTP;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ExporterVerificationNotification extends Notification
{
    use Queueable;

    public User $user;

    public int $code;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
        $this->code = GenerateOTP::execute($user->email);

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
                    ->subject('Account Verification')

                    ->greeting('Dear Member,')
                    ->line('Thank you for your interest in becoming an Exporter on the AFCTA Trade Portal!')
                    ->line("Inorder to continue with your registration,")
                    ->line("please use $this->code as your verification code.")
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
