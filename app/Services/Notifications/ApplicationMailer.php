<?php

declare(strict_types=1);

namespace App\Services\Notifications;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Отправка уведомлений о заявках.
 *
 * На хостинге отключён proc_open, которым Symfony запускает sendmail, и самого
 * бинарника /usr/sbin/sendmail там нет. Рабочей осталась только встроенная
 * функция mail(), поэтому режим 'php' отправляет через неё напрямую, минуя
 * транспорты Laravel. Остальные режимы оставлены на случай, если появится SMTP.
 */
final readonly class ApplicationMailer
{
    public function __construct(
        private string $recipient,
        private string $mailer,
        private string $fromAddress,
        private string $fromName,
    )
    {
    }

    public static function fromConfig(): self
    {
        $settings = (array) config('association.notifications');

        return new self(
            (string) ($settings['applications_email'] ?? ''),
            (string) ($settings['mailer'] ?? 'php'),
            (string) ($settings['from_address'] ?? 'no-reply@acti-russia.ru'),
            (string) ($settings['from_name'] ?? 'Сайт Ассоциации'),
        );
    }

    public function recipient(): string
    {
        return $this->recipient;
    }

    public function mailer(): string
    {
        return $this->mailer;
    }

    public function sender(): string
    {
        return $this->fromName . ' <' . $this->fromAddress . '>';
    }

    /**
     * Возвращает null при успехе или текст ошибки.
     */
    public function send(string $subject, string $body): string|null
    {
        if ($this->recipient === '') {
            return 'Не задан адрес получателя заявок';
        }

        try {
            return $this->mailer === 'php'
                ? $this->sendNative($subject, $body)
                : $this->sendThroughLaravel($subject, $body);
        } catch (Throwable $e) {
            return $e->getMessage();
        }
    }

    private function sendNative(string $subject, string $body): string|null
    {
        if (!function_exists('mail')) {
            return 'Функция mail() отключена на сервере';
        }

        $headers = implode("\r\n", [
            'From: ' . $this->encodeWord($this->fromName) . ' <' . $this->fromAddress . '>',
            'Reply-To: ' . $this->fromAddress,
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
        ]);

        // Переводы строк только \n: некоторые MTA ломают тело на \r\n
        $text = str_replace("\r\n", "\n", $body);

        // -f задаёт Return-Path, без него письмо уходит от системного
        // пользователя хостинга и вернее попадает в спам
        $sent = @mail(
            $this->recipient,
            $this->encodeWord($subject),
            $text,
            $headers,
            '-f' . $this->fromAddress,
        );

        if ($sent) {
            return null;
        }

        // часть хостингов запрещает пятый параметр — пробуем без него
        $sent = @mail($this->recipient, $this->encodeWord($subject), $text, $headers);

        return $sent ? null : 'mail() вернула false, сервер не принял письмо';
    }

    private function sendThroughLaravel(string $subject, string $body): string|null
    {
        Mail::mailer($this->mailer)->raw($body, function ($message) use ($subject) {
            $message
                ->to($this->recipient)
                ->subject($subject)
                ->from($this->fromAddress, $this->fromName);
        });

        return null;
    }

    /**
     * Кириллица в теме и имени отправителя по RFC 2047.
     */
    private function encodeWord(string $value): string
    {
        if (preg_match('//u', $value) && !preg_match('/[^\x20-\x7E]/', $value)) {
            return $value;
        }

        return '=?UTF-8?B?' . base64_encode($value) . '?=';
    }

    public function log(string $subject, string|null $error): void
    {
        if ($error === null) {
            return;
        }

        Log::error('Не отправлено уведомление о заявке: ' . $error, ['subject' => $subject]);
    }
}
