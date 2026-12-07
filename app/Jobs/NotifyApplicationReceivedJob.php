<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Services\Notifications\ApplicationMailer;
use Illuminate\Foundation\Queue\Queueable;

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
        $mailer = ApplicationMailer::fromConfig();

        $mailer->log($this->subject, $mailer->send($this->subject, $this->body));
    }
}
