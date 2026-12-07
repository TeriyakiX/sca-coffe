<?php

declare(strict_types=1);

return [
    'notifications' => [
        'applications_email' => env('ASSOCIATION_APPLICATIONS_EMAIL', 'academybarista@ya.ru'),

        'mailer' => env('ASSOCIATION_MAIL_MAILER', 'sendmail'),

        'from_address' => env('ASSOCIATION_MAIL_FROM', 'no-reply@acti-russia.ru'),

        'from_name' => env('ASSOCIATION_MAIL_FROM_NAME', 'Сайт Ассоциации'),
    ],
];
