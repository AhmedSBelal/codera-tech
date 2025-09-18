<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;

class VerifyEmailNotification extends BaseVerifyEmail
{
    use Queueable;
    protected $tempPassword = 'password';

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        // $verificationUrl = $this->verificationUrl($notifiable);

        // return (new MailMessage)
        //     ->subject('Verify Your Email Address - ' . config('app.name'))
        //     ->greeting('Hello ' . $notifiable->name . '!')
        //     ->line('Welcome to ' . config('app.name') . '!')
        //     ->line('Thank you for creating an account with us.')
        //     ->line('To get started, please verify your email address by clicking the button below.')
        //     ->action('Verify Email Address', $verificationUrl)
        //     ->line('**Important:** Your account will remain inactive until you verify your email address.')
        //     ->line('This verification link will expire in ' . config('auth.verification.expire', 60) . ' minutes.')
        //     ->line('If you did not create an account, no further action is required and you can safely ignore this email.')
        //     ->salutation('Best regards,')
        //     ->salutation('The ' . config('app.name') . ' Team')
        //     ->with([
        //         'actionColor' => '#007bff',
        //         'displayableActionUrl' => $verificationUrl,
        //     ]);

        $verificationUrl = $this->verificationUrl($notifiable);
        $appName = config('app.name');

        $mailMessage = (new MailMessage)
            ->subject("Your {$appName} Account - Please Verify Your Email Address")
            ->greeting("Hello {$notifiable->name}!")
            ->line("We're pleased to inform you that an account has been created for you on {$appName} by our administration team.")
            ->line('To get started with your account, please verify your email address by clicking the button below:')
            ->action('Verify Email Address', $verificationUrl)
            ->line('**Important:** Your account will remain inactive until you verify your email address.');

        // If there's a temporary password
        if ($this->tempPassword) {
            $mailMessage->line("**Temporary Password:** {$this->tempPassword}")
                ->line('You should change this password after your first login.');
        }

        $mailMessage->line('This verification link will expire in ' . config('auth.verification.expire', 60) . ' minutes.')
            ->line('If you did not request an account creation, no further action is required and you can safely ignore this email.')
            ->salutation("Best regards, The {$appName} Team");

        return $mailMessage;
    }

    /**
     * Get the verification URL for the given notifiable.
     *
     * @param  mixed  $notifiable
     * @return string
     */
    protected function verificationUrl($notifiable)
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(Config::get('auth.verification.expire', 60)),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );
    }


    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'user_id' => $notifiable->id,
            'user_name' => $notifiable->name,
            'user_email' => $notifiable->email,
            'verification_sent_at' => now(),
        ];
    }
}
