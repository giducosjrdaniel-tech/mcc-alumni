<?php

namespace App\Support;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends transactional mail without letting a mail-server problem take the
 * request down with it.
 *
 * Registration and password resets both save to the database first and mail
 * second. An unhandled SMTP failure there produced a 500 on top of a row that
 * had already been written, and on the reset form it also revealed which
 * addresses exist: a crash meant the account was found, the success notice
 * meant it was not. Delivery failures are logged and reported to the caller
 * instead.
 */
class SafeMail
{
    /**
     * @return bool whether the message was handed to the transport
     */
    public static function send(string $to, Mailable $mailable): bool
    {
        try {
            Mail::to($to)->send($mailable);

            return true;
        } catch (Throwable $e) {
            Log::error('Transactional mail failed to send', [
                'mailable' => $mailable::class,
                'recipient' => $to,
                'mailer' => config('mail.default'),
                'from' => config('mail.from.address'),
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * True when the configured mailer actually delivers. The `log` and `array`
     * transports accept everything and deliver nothing, which is the usual
     * reason "the mailer is broken" with no error in sight.
     */
    public static function delivers(): bool
    {
        return ! in_array(config('mail.default'), ['log', 'array'], true);
    }
}
