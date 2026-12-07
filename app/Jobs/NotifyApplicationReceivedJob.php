<?php

declare(strict_types=1);

namespace App\Jobs;

use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

final class NotifyApplicationReceivedJob
{
    use Queueable;

    public final function __construct(
        private readonly string $subject,
        private readonly string $body,
    )
    {
    }

    public final function handle(): void
    {
        $settings = config('association.notifications');
        $recipient = $settings['applications_email'] ?? null;

        if (!$recipient) {
            return;
        }

        try {
            Mail::mailer($settings['mailer'] ?? 'sendmail')->raw(
                $this->body,
                function ($message) use ($recipient, $settings) {
                    $message
                        ->to($recipient)
                        ->subject($this->subject)
                        ->from(
                            $settings['from_address'] ?? 'no-reply@acti-russia.ru',
                            $settings['from_name'] ?? 'Сайт Ассоциации',
                        );
                },
            );
        } catch (Throwable $e) {
            Log::error('Не отправлено уведомление о заявке: ' . $e->getMessage(), [
                'subject' => $this->subject,
            ]);
        }
    }
}
